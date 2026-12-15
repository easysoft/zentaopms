<?php
/**
 * 集群级 OLAP 同步租约。
 */
/**
 * 数据库时间查询失败，保留底层异常用于诊断。
 */
class olapSyncLeaseDatabaseTimeException extends RuntimeException
{
}

class olapSyncLease
{
    private const NODE_ID = '__olap_sync__';
    private const ROLE = 'olapSync';

    private ?object $dao;
    private int $leaseSeconds;
    private string $lastError = '';

    public function __construct(?object $dao, int $leaseSeconds = 300)
    {
        $this->dao          = $dao;
        $this->leaseSeconds = max(60, $leaseSeconds);
    }

    /**
     * 获取全局同步租约。
     *
     * @param  string $owner
     * @access public
     * @return bool
     */
    public function acquire(string $owner): bool
    {
        $this->lastError = '';
        if($this->dao === null || !defined('TABLE_SERVERNODE'))
        {
            $this->lastError = 'olap_sync_lease_unavailable';
            return false;
        }
        if($this->dao->inTransaction())
        {
            $this->lastError = 'olap_sync_lease_transaction_conflict';
            return false;
        }

        $ownerHash = hash('sha256', 'olap:' . $owner);
        try
        {
            $this->dao->clearCache();
            $this->ensure();
            $this->dao->clearCache();
        }
        catch(olapSyncLeaseDatabaseTimeException $e)
        {
            $this->lastError = 'olap_database_time_failed';
            $this->logException('initialization database time query', $e->getPrevious() ?? $e);
            return false;
        }
        catch(Throwable $e)
        {
            $this->recordInternalFailure('initialization', $e);
            return false;
        }

        for($attempt = 0; $attempt < 3; $attempt++)
        {
            $ownsTransaction = false;
            try
            {
                $this->dao->clearCache();
                $ownsTransaction = $this->dao->begin();
                if(!$ownsTransaction)
                {
                    $this->lastError = 'olap_sync_lease_transaction_failed';
                    return false;
                }
                $row = $this->dao->select('*')->from(TABLE_SERVERNODE)->where('nodeID')->eq(self::NODE_ID)->fetch();
                if(!is_object($row))
                {
                    $this->rollbackOwned($ownsTransaction);
                    $this->lastError = 'olap_sync_lease_unavailable';
                    return false;
                }

                $now = $this->databaseNow();
                if(!empty($row->leaderEnd) && (string)$row->leaderEnd >= $now && (string)$row->tokenHash !== $ownerHash)
                {
                    $this->rollbackOwned($ownsTransaction);
                    $this->lastError = 'olap_sync_in_progress';
                    return false;
                }

                $leaseEnd = $this->addSeconds($now, $this->leaseSeconds);
                $affected = $this->dao->update(TABLE_SERVERNODE)
                    ->set('state')->eq('active')
                    ->set('role')->eq(self::ROLE)
                    ->set('tokenHash')->eq($ownerHash)
                    ->set('heartbeatTime')->eq($now)
                    ->set('leaderEnd')->eq($leaseEnd)
                    ->set('editedDate')->eq($now)
                    ->set('version')->eq((string)((int)$row->version + 1))
                    ->where('id')->eq((int)$row->id)
                    ->andWhere('version')->eq((string)$row->version)
                    ->exec();
                if((int)$affected === 1)
                {
                    if(!$this->dao->commit()) throw new RuntimeException('olap_sync_lease_commit_failed');
                    $this->lastError = '';
                    return true;
                }

                $this->rollbackOwned($ownsTransaction);
                $this->lastError = 'olap_sync_lease_conflict';
            }
            catch(olapSyncLeaseDatabaseTimeException $e)
            {
                $this->rollbackOwned($ownsTransaction);
                $this->lastError = 'olap_database_time_failed';
                $this->logException('database time query', $e->getPrevious() ?? $e);
            }
            catch(Throwable $e)
            {
                $this->rollbackOwned($ownsTransaction);
                $this->recordInternalFailure('acquisition', $e);
                return false;
            }
            usleep(10000 * ($attempt + 1));
        }
        return false;
    }

    /**
     * 最近一次获取租约失败的原因。
     *
     * @access public
     * @return string
     */
    public function lastError(): string
    {
        return $this->lastError;
    }

    /**
     * 判断全局同步租约是否被占用。
     *
     * @access public
     * @return bool
     */
    public function isLocked(): bool
    {
        $this->lastError = '';
        if($this->dao === null || !defined('TABLE_SERVERNODE'))
        {
            $this->lastError = 'olap_sync_lease_unavailable';
            return false;
        }
        if($this->dao->inTransaction())
        {
            $this->lastError = 'olap_sync_lease_transaction_conflict';
            return false;
        }

        try
        {
            $this->dao->clearCache();
            $row = $this->dao->select('*')->from(TABLE_SERVERNODE)->where('nodeID')->eq(self::NODE_ID)->fetch();
            if(!is_object($row)) return false;
            $now = $this->databaseNow();
        }
        catch(olapSyncLeaseDatabaseTimeException $e)
        {
            $this->lastError = 'olap_database_time_failed';
            $this->logException('lock status database time query', $e->getPrevious() ?? $e);
            return false;
        }
        catch(Throwable $e)
        {
            $this->recordInternalFailure('lock status', $e);
            return false;
        }

        return !empty($row->leaderEnd) && (string)$row->leaderEnd >= $now;
    }

    /**
     * 续期当前节点持有的全局同步租约。
     *
     * @param  string $owner
     * @access public
     * @return bool
     */
    public function renew(string $owner): bool
    {
        if($this->dao === null || !defined('TABLE_SERVERNODE')) return false;

        $ownerHash = hash('sha256', 'olap:' . $owner);
        $now       = $this->databaseNow();
        $leaseEnd  = $this->addSeconds($now, $this->leaseSeconds);
        $affected  = $this->dao->update(TABLE_SERVERNODE)
            ->set('heartbeatTime')->eq($now)
            ->set('leaderEnd')->eq($leaseEnd)
            ->set('editedDate')->eq($now)
            ->where('nodeID')->eq(self::NODE_ID)
            ->andWhere('tokenHash')->eq($ownerHash)
            ->andWhere('state')->eq('active')
            ->exec();
        if((int)$affected === 1) return true;

        $row = $this->dao->select('tokenHash,state,leaderEnd')->from(TABLE_SERVERNODE)->where('nodeID')->eq(self::NODE_ID)->fetch();
        return is_object($row) && (string)$row->tokenHash === $ownerHash && (string)$row->state === 'active' && !empty($row->leaderEnd) && (string)$row->leaderEnd >= $now;
    }

    /**
     * 释放全局同步租约。
     *
     * @param  string $owner
     * @access public
     * @return bool
     */
    public function release(string $owner): bool
    {
        if($this->dao === null || !defined('TABLE_SERVERNODE')) return false;
        $ownerHash = hash('sha256', 'olap:' . $owner);
        $now       = $this->databaseNow();
        return (int)$this->dao->update(TABLE_SERVERNODE)
            ->set('state')->eq('stopped')
            ->set('tokenHash')->eq('')
            ->set('leaderEnd')->eq(null)
            ->set('editedDate')->eq($now)
            ->where('nodeID')->eq(self::NODE_ID)
            ->andWhere('tokenHash')->eq($ownerHash)
            ->exec() === 1;
    }

    private function ensure(): void
    {
        $row = $this->dao->select('id')->from(TABLE_SERVERNODE)->where('nodeID')->eq(self::NODE_ID)->fetch();
        if($row) return;

        $now = $this->databaseNow();
        try
        {
            $this->dao->insert(TABLE_SERVERNODE)->data((object)array(
                'nodeID'       => self::NODE_ID,
                'nodeType'     => 'control',
                'tokenHash'    => '',
                'state'        => 'stopped',
                'role'         => self::ROLE,
                'version'      => '0',
                'startedDate'  => $now,
                'editedDate'   => $now,
            ))->exec();
        }
        catch(Throwable $e)
        {
            /* 并发插入由 nodeID 唯一索引兜底，其他写入失败必须继续抛出。 */
            $this->dao->clearCache();
            $row = $this->dao->select('id')->from(TABLE_SERVERNODE)->where('nodeID')->eq(self::NODE_ID)->fetch();
            if(!$row) throw $e;
        }
    }

    private function databaseNow(): string
    {
        try
        {
            $statement = $this->dao->query('SELECT LOCALTIMESTAMP AS server_time');
            $row = $statement === false ? false : $statement->fetch(PDO::FETCH_ASSOC);
        }
        catch(Throwable $e)
        {
            throw new olapSyncLeaseDatabaseTimeException('olap_database_time_failed', 0, $e);
        }
        if(!is_array($row) || empty($row['server_time'])) throw new olapSyncLeaseDatabaseTimeException('olap_database_time_failed');
        return (string)$row['server_time'];
    }

    private function addSeconds(string $timestamp, int $seconds): string
    {
        $date = new DateTimeImmutable($timestamp, new DateTimeZone('UTC'));
        return $date->modify('+' . max(0, $seconds) . ' seconds')->format('Y-m-d H:i:s');
    }

    private function rollbackOwned(bool $ownsTransaction): void
    {
        try
        {
            if(!$ownsTransaction || !$this->dao->inTransaction()) return;
            $this->dao->rollback();
        }
        catch(Throwable $e)
        {
            $this->logException('rollback', $e);
        }
    }

    private function recordInternalFailure(string $operation, Throwable $e): void
    {
        $this->lastError = 'olap_sync_lease_internal_error';
        $this->logException($operation, $e);
    }

    private function logException(string $operation, Throwable $e): void
    {
        error_log(
            'OLAP sync lease ' . $operation . ' failed: ' . get_class($e) . ': ' . $e->getMessage()
            . ' at ' . $e->getFile() . ':' . $e->getLine()
        );
    }
}
