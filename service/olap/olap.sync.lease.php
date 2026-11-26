<?php
/**
 * 集群级 OLAP 同步租约。
 */
class olapSyncLease
{
    private const NODE_ID = '__olap_sync__';
    private const ROLE = 'olapSync';

    private ?object $dao;
    private int $leaseSeconds;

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
        if($this->dao === null || !defined('TABLE_SERVERNODE')) return false;
        $this->ensure();

        $row = $this->dao->select('*')->from(TABLE_SERVERNODE)->where('nodeID')->eq(self::NODE_ID)->fetch();
        if(!is_object($row)) return false;

        $now      = $this->databaseNow();
        $ownerHash = hash('sha256', 'olap:' . $owner);
        if(!empty($row->leaderEnd) && (string)$row->leaderEnd >= $now && (string)$row->tokenHash !== $ownerHash) return false;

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
        return (int)$affected === 1;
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
            /* 并发插入由 nodeID 唯一索引兜底。 */
        }
    }

    private function databaseNow(): string
    {
        $statement = $this->dao->query('SELECT CURRENT_TIMESTAMP AS server_time');
        $row = $statement === false ? false : $statement->fetch(PDO::FETCH_ASSOC);
        if(!is_array($row) || empty($row['server_time'])) throw new RuntimeException('olap_database_time_failed');
        return (string)$row['server_time'];
    }

    private function addSeconds(string $timestamp, int $seconds): string
    {
        $date = new DateTimeImmutable($timestamp, new DateTimeZone('UTC'));
        return $date->modify('+' . max(0, $seconds) . ' seconds')->format('Y-m-d H:i:s');
    }
}
