<?php
/**
 * The model file of cron module of ZenTaoPMS.
 *
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.cnezsoft.com)
 * @license     ZPL(http://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Yidong Wang <yidong@cnezsoft.com>
 * @package     cron
 * @version     $Id$
 * @link        https://www.zentao.net
 */
class cronModel extends model
{
    /**
     * 通过ID获取定时任务。
     * Get by Id.
     *
     * @param  int    $cronID
     * @access public
     * @return object
     */
    public function getById(int $cronID): object
    {
        return $this->dao->select('*')->from(TABLE_CRON)->where('id')->eq($cronID)->fetch();
    }

    /**
     * Get crons.
     *
     * @param  string $params
     * @access public
     * @return array
     */
    public function getCrons(string $params = ''): array
    {
        /* 根据版本显示相关的定时任务。 */
        $showCommands = zget($this->config->cron->showCommands, $this->config->edition, array());
        $hideCommands = zget($this->config->cron->hideCommands, $this->config->edition, array());

        return $this->dao->select('*')->from(TABLE_CRON)
            ->where('1=1')
            ->beginIF(strpos($params, 'nostop') !== false)->andWhere('status')->ne('stop')->fi()
            ->beginIF(!empty($showCommands))->andWhere('command')->in($showCommands)->fi()
            ->beginIF(!empty($hideCommands))->andWhere('command')->notIn($hideCommands)->fi()
            ->fetchAll('id', false);
    }

    /**
     * Parse crons.
     *
     * @param  array    $crons
     * @access public
     * @return array
     */
    public function parseCron(array $crons): array
    {
        $this->app->loadClass('crontab', true);

        $parsedCrons = array();
        foreach($crons as $cron)
        {
            $row = "{$cron->m} {$cron->h} {$cron->dom} {$cron->mon} {$cron->dow} {$cron->command}";
            preg_match_all('/(\S+\s+){5}|.*/', $row, $matches);
            if($matches[0])
            {
                try
                {
                    $runTime = isset($cron->datetime) ? $cron->datetime : date(DT_DATETIME1);

                    $parsedCron = array();
                    $parsedCron['schema']   = trim($matches[0][0]);
                    $parsedCron['command']  = trim($matches[0][1]);
                    $parsedCron['cron']     = crontab::factory($parsedCron['schema']);
                    $parsedCron['time']     = $parsedCron['cron']->getNextRunDate($runTime);
                    $parsedCrons[$cron->id] = $parsedCron;
                }
                catch(InvalidArgumentException $e)
                {
                    $this->dao->update(TABLE_CRON)->set('status')->eq('stop')->where('id')->eq($cron->id)->exec();
                    continue;
                }
            }
        }
        $this->dao->update(TABLE_CRON)->set('`lastTime`')->eq(date(DT_DATETIME1))->where('`lastTime` IS NULL')->andWhere('status')->ne('stop')->exec();
        return $parsedCrons;
    }

    /**
     * 修改定时任务状态。
     * Change cron status.
     *
     * @param  int    $cronID
     * @param  string $status
     * @param  bool   $changeTime
     * @access public
     * @return bool
     */
    public function changeStatus(int $cronID, string $status, bool $changeTime = false): bool
    {
        $data = new stdclass();
        $data->status = $status;
        if($status == 'running' or $changeTime) $data->lastTime = date(DT_DATETIME1);
        $this->dao->update(TABLE_CRON)->data($data)->where('id')->eq($cronID)->exec();
        return dao::isError() ? false : true;
    }

    /**
     * 写入统一 syslog 事件。
     *
     * syslog 是查看模块，写入仍通过统一 log service 完成。调用方可以传入
     * execID、durationMs、traceID 以及 fields，便于在 syslog 中按 cron
     * 和队列任务定位执行记录。
     *
     * @param  string $log
     * @param  bool   $isDebugMode
     * @param  string $level
     * @param  array  $options
     * @access public
     * @return bool
     */
    public function logCron(string $log, bool $isDebugMode = false, string $level = 'info', array $options = array())
    {
        if($isDebugMode && !$this->config->debug) return false;

        $options['topic'] = 'cron';
        $options['level'] = $isDebugMode ? 'debug' : $level;
        return $this->app->service('log')->send(trim($log), $options);
    }

    /**
     * 获取定时任务最后执行时间。
     * Get last executed time.
     *
     * @access public
     * @return string
     */
    public function getLastTime(): string
    {
        $node = $this->dao->select('heartbeatTime')->from(TABLE_SERVERNODE)->where('nodeID')->eq('__runtime_scheduler__')->fetch();
        return $node ? (string)$node->heartbeatTime : '';
    }

    /**
     * 获取当前定时任务执行模式。
     * Get active cron execution mode.
     *
     * @access public
     * @return string
     */
    public function getExecutionMode(): string
    {
        $now  = date(DT_DATETIME1);
        $node = $this->dao->select('role,state,leaderEnd')->from(TABLE_SERVERNODE)->where('nodeID')->eq('__cron_mode__')->fetch();
        if(!$node || $node->state !== 'active' || empty($node->leaderEnd) || $node->leaderEnd <= $now) return '';

        return $this->executionModeGroup((string)$node->role);
    }

    /**
     * 检查定时任务是否还在工作。
     * Runnable cron.
     *
     * @access public
     * @return bool
     */
    public function runnable(): bool
    {
        if(empty($this->config->global->cron)) return false;

        $lastTime = $this->getLastTime();
        if(helper::isZeroDate($lastTime) or ((time() - strtotime($lastTime)) > $this->config->cron->maxRunTime)) return true;

        return false;
    }

    /**
     * 检查定时任务是否已修改。
     * Check change cron.
     *
     * @access public
     * @return bool
     */
    public function checkChange(): bool
    {
        $updatedCron = $this->dao->select('*')->from(TABLE_CRON)->where('`lastTime` IS NULL')->andWhere('status')->ne('stop')->fetch();
        return $updatedCron ? true : false;
    }

    /**
     * 创建定时任务。
     * Create cron.
     *
     * @access public
     * @return int
     */
    public function create(): int
    {
        $cron = fixer::input('post')
            ->add('status', 'normal')
            ->skipSpecial('m,h,dom,mon,dow,command')
            ->get();

        if(!$this->config->features->cronSystemCall and $cron->type == 'system')
        {
            dao::$errors[] = $this->lang->cron->notice->errorType;
            return false;
        }

        $result = $this->checkRule($cron);
        if(!empty($result))
        {
            dao::$errors = $result;
            return false;
        }

        $this->dao->insert(TABLE_CRON)->data($cron)->autoCheck()->exec();

        return $this->dao->lastInsertID();
    }

    /**
     * 修改定时任务。
     * Update cron.
     *
     * @param  int    $cronID
     * @access public
     * @return bool
     */
    public function update(int $cronID): bool
    {
        $cron = fixer::input('post')
            ->add('lastTime', NULL)
            ->skipSpecial('m,h,dom,mon,dow,command')
            ->get();

        if(!$this->config->features->cronSystemCall and $cron->type == 'system')
        {
            dao::$errors[] = $this->lang->cron->notice->errorType;
            return false;
        }

        $result = $this->checkRule($cron);
        if(!empty($result))
        {
            dao::$errors = $result;
            return false;
        }

        $this->dao->update(TABLE_CRON)->data($cron)->autoCheck()->where('id')->eq($cronID)->exec();
        return dao::isError() ? false : true;
    }

    /**
     * 检查定时任务是否符合规则。
     * Check cron rule.
     *
     * @param  object $cron
     * @access public
     * @return array
     */
    public function checkRule(object $cron): array
    {
        if($cron->m   === '' || $cron->m[0]   == '-' || preg_match('/[^0-9\*\-\/,]/', $cron->m))       return array('m' => sprintf($this->lang->cron->notice->errorRule, $this->lang->cron->m));
        if($cron->h   === '' || $cron->h[0]   == '-' || preg_match('/[^0-9\*\-\/,]/', $cron->h))       return array('h' => sprintf($this->lang->cron->notice->errorRule, $this->lang->cron->h));
        if($cron->dom === '' || $cron->dom[0] == '-' || preg_match('/[^0-9\*\-\/,\?LWC]/', $cron->dom))return array('dom' => sprintf($this->lang->cron->notice->errorRule, $this->lang->cron->dom));
        if($cron->mon === '' || $cron->mon[0] == '-' || preg_match('/[^0-9\*\-\/,]/', $cron->mon))     return array('mon' => sprintf($this->lang->cron->notice->errorRule, $this->lang->cron->mon));
        if($cron->dow === '' || $cron->dow[0] == '-' || preg_match('/[^0-9\*\-\/,\?LC#]/', $cron->dow))return array('dow' => sprintf($this->lang->cron->notice->errorRule, $this->lang->cron->dow));

        if(is_numeric($cron->m)   && ($cron->m < 0   || $cron->m > 59))   return array('m' => sprintf($this->lang->cron->notice->errorRule, $this->lang->cron->m));
        if(is_numeric($cron->h)   && ($cron->h < 0   || $cron->h > 23))   return array('h' => sprintf($this->lang->cron->notice->errorRule, $this->lang->cron->h));
        if(is_numeric($cron->dom) && ($cron->dom < 1 || $cron->dom > 31)) return array('dom' => sprintf($this->lang->cron->notice->errorRule, $this->lang->cron->dom));
        if(is_numeric($cron->mon) && ($cron->mon < 1 || $cron->mon > 12)) return array('mon' => sprintf($this->lang->cron->notice->errorRule, $this->lang->cron->mon));
        if(is_numeric($cron->dow) && ($cron->dow < 0 || $cron->dow > 6))  return array('dow' => sprintf($this->lang->cron->notice->errorRule, $this->lang->cron->dow));

        if(empty($cron->command)) return array('command' => sprintf($this->lang->error->notempty, $this->lang->cron->command));

        return array();
    }

    /**
     * 重启cron，更新scheduler的execId。
     * Restart cron.
     *
     * @param  int    $execId
     * @param  bool   $keepMode
     * @access public
     * @return bool
     */
    public function restartCron($execId, bool $keepMode = false): bool
    {
        if($this->executionModeActive('runtime')) return false;

        $now = date(DT_DATETIME1);
        $this->dao->update(TABLE_SERVERNODE)
            ->set('tokenHash')->eq('')
            ->set('heartbeatTime')->eq(null)
            ->set('state')->eq('stopped')
            ->set('role')->eq('scheduler')
            ->set('leaderEnd')->eq(null)
            ->set('version')->eq('0')
            ->set('editedDate')->eq($now)
            ->where('nodeID')->eq('__runtime_scheduler__')
            ->exec();
        if(!$keepMode)
        {
            $this->dao->update(TABLE_SERVERNODE)
                ->set('tokenHash')->eq('')
                ->set('heartbeatTime')->eq(null)
                ->set('state')->eq('stopped')
                ->set('role')->eq('')
                ->set('leaderEnd')->eq(null)
                ->set('version')->eq('0')
                ->set('editedDate')->eq($now)
                ->where('nodeID')->eq('__cron_mode__')
                ->exec();
        }
        $this->dao->delete()->from(TABLE_SERVERNODE)->where('nodeID')->like('consumer:%')->exec();
        $this->pruneQueueHistory((int)$this->config->cron->historyRetentionDays, (int)$this->config->cron->historyPruneBatch);

        $this->logCron(date('G:i:s') . " restart\n\n");
        return !dao::isError();
    }

    /**
     * 更新定时任务的最后执行时间。
     * Update last time of cron.
     *
     * @param  string $role
     * @param  int    $execId
     * @access public
     * @return void
     */
    public function updateTime(string $role, int $execId)
    {
        $now = date(DT_DATETIME1);

        $settings = $this->dao->select('*')->from(TABLE_CONFIG)->where('owner')->eq('system')->andWhere('module')->eq('cron')->andWhere('section')->eq($role)->fetchAll('key', false);
        if($role == 'scheduler')
        {
            if(isset($settings['execId']))
            {
                $setting = $settings['execId'];
                if($setting->value != strval($execId)) $this->dao->update(TABLE_CONFIG)->set('value')->eq($execId)->where('id')->eq($setting->id)->exec();
            }
            else
            {
                $data = new stdclass();
                $data->owner   = 'system';
                $data->module  = 'cron';
                $data->section = 'scheduler';
                $data->key     = 'execId';
                $data->value   = $execId;

                $this->dao->insert(TABLE_CONFIG)->data($data)->exec();
            }

            if(isset($settings['lastTime']))
            {
                $setting = $settings['lastTime'];
                $this->dao->update(TABLE_CONFIG)->set('value')->eq($now)->where('id')->eq($setting->id)->exec();
            }
            else
            {
                $data = new stdclass();
                $data->owner   = 'system';
                $data->module  = 'cron';
                $data->section = 'scheduler';
                $data->key     = 'lastTime';
                $data->value   = $now;

                $this->dao->insert(TABLE_CONFIG)->data($data)->exec();
            }
        }
        else
        {
            if(isset($settings[strval($execId)]))
            {
                $setting = $settings[strval($execId)];
                $this->dao->update(TABLE_CONFIG)->set('value')->eq($now)->where('id')->eq($setting->id)->exec();
            }
            else
            {
                $data = new stdclass();
                $data->owner   = 'system';
                $data->module  = 'cron';
                $data->section = 'consumer';
                $data->key     = $execId;
                $data->value   = $now;

                $this->dao->insert(TABLE_CONFIG)->data($data)->exec();
            }
        }
    }

    /**
     * Acquire or renew the global cron execution mode.
     *
     * Runtime has the highest priority, daemon/RoadRunner comes next, and
     * request-scoped Web fallback has the lowest priority.
     *
     * @param  string $mode web|daemon|roadrunner|runtime
     * @param  string $owner
     * @param  int    $leaseSeconds
     * @access public
     * @return bool
     */
    public function acquireExecutionMode(string $mode, string $owner, int $leaseSeconds = 90): bool
    {
        if(!in_array($mode, array('web', 'daemon', 'roadrunner', 'runtime'), true) || $owner === '') return false;
        $modeGroup = $this->executionModeGroup($mode);
        $priority  = $this->executionModePriority($modeGroup);
        if($priority <= 0) return false;

        $now       = date(DT_DATETIME1);
        $leaseEnd  = date(DT_DATETIME1, time() + max(10, $leaseSeconds));
        $ownerHash = hash('sha256', $owner);

        for($attempt = 0; $attempt < 2; $attempt++)
        {
            $this->dao->begin();
            $this->dao->clearCache();
            $node = $this->dao->select('*')->from(TABLE_SERVERNODE)->where('nodeID')->eq('__cron_mode__')->fetch();
            try
            {
                if(!$node)
                {
                    $data = new stdclass();
                    $data->nodeID        = '__cron_mode__';
                    $data->nodeType      = 'control';
                    $data->tokenHash     = $ownerHash;
                    $data->heartbeatTime = $now;
                    $data->state         = 'active';
                    $data->role          = $mode;
                    $data->leaderEnd     = $leaseEnd;
                    $data->startedDate   = $now;
                    $data->editedDate    = $now;
                    $data->version       = '1';
                    $this->dao->insert(TABLE_SERVERNODE)->data($data)->exec();
                    if(dao::isError()) throw new RuntimeException('execution mode insert failed');
                    $this->dao->commit();
                    return true;
                }

                $active      = $node->state === 'active' && !empty($node->leaderEnd) && $node->leaderEnd > $now;
                $activeGroup = $this->executionModeGroup((string)$node->role);
                if($active && $this->executionModePriority($activeGroup) > $priority)
                {
                    $this->dao->rollback();
                    return false;
                }

                $oldVersion = (string)$node->version;
                $affected   = $this->dao->update(TABLE_SERVERNODE)
                    ->set('nodeType')->eq('control')
                    ->set('tokenHash')->eq($ownerHash)
                    ->set('heartbeatTime')->eq($now)
                    ->set('state')->eq('active')
                    ->set('role')->eq($modeGroup)
                    ->set('leaderEnd')->eq($leaseEnd)
                    ->set('editedDate')->eq($now)
                    ->set('version')->eq((string)(max(0, (int)$oldVersion) + 1))
                    ->where('id')->eq($node->id)
                    ->andWhere('version')->eq($oldVersion)
                    ->exec();
                if($affected !== 1 || dao::isError())
                {
                    $this->dao->rollback();
                    dao::getError();
                    continue;
                }

                $this->dao->commit();
                return true;
            }
            catch(Throwable $e)
            {
                if($this->dao->inTransaction()) $this->dao->rollback();
                dao::getError();
                usleep(10000);
            }
        }

        return false;
    }

    /**
     * Check whether one execution mode currently owns the global lease.
     *
     * @param  string $mode
     * @access public
     * @return bool
     */
    public function executionModeActive(string $mode): bool
    {
        $now       = date(DT_DATETIME1);
        $modeGroup = $this->executionModeGroup($mode);
        $node      = $this->dao->select('role,state,leaderEnd')->from(TABLE_SERVERNODE)->where('nodeID')->eq('__cron_mode__')->fetch();
        return $node && $this->executionModeGroup((string)$node->role) === $modeGroup && $node->state === 'active' && !empty($node->leaderEnd) && $node->leaderEnd > $now;
    }

    /**
     * Normalize execution-mode aliases.
     *
     * @param  string $mode
     * @access protected
     * @return string
     */
    protected function executionModeGroup(string $mode): string
    {
        return $mode === 'roadrunner' ? 'daemon' : $mode;
    }

    /**
     * Return execution-mode priority. Higher values can take over lower ones.
     *
     * @param  string $mode
     * @access protected
     * @return int
     */
    protected function executionModePriority(string $mode): int
    {
        $priorities = array('web' => 1, 'daemon' => 2, 'runtime' => 3);
        return $priorities[$mode] ?? 0;
    }

    /**
     * Acquire or renew the cluster-wide scheduler lease.
     *
     * The lease is stored in a dedicated row so every web or CLI node uses the
     * same compare-and-set boundary. A crashed scheduler is replaced only
     * after its lease expires.
     *
     * @param  string $owner
     * @param  int    $leaseSeconds
     * @access public
     * @return bool
     */
    public function acquireSchedulerLease(string $owner, int $leaseSeconds = 90): bool
    {
        if($owner === '') return false;

        $ownerHash = hash('sha256', $owner);
        for($attempt = 0; $attempt < 2; $attempt++)
        {
            $now       = date(DT_DATETIME1);
            $leaseEnd  = date(DT_DATETIME1, time() + max(10, $leaseSeconds));
            $this->dao->begin();
            $this->dao->clearCache();

            $node = $this->dao->select('*')->from(TABLE_SERVERNODE)->where('nodeID')->eq('__runtime_scheduler__')->fetch();
            try
            {
                if(!$node)
                {
                    $data = new stdclass();
                    $data->nodeID        = '__runtime_scheduler__';
                    $data->nodeType      = 'control';
                    $data->instanceID    = '';
                    $data->bootID        = '';
                    $data->tokenHash     = $ownerHash;
                    $data->heartbeatTime = $now;
                    $data->state         = 'active';
                    $data->role          = 'scheduler';
                    $data->leaderEnd     = $leaseEnd;
                    $data->startedDate   = $now;
                    $data->editedDate    = $now;
                    $data->version       = '1';
                    $this->dao->insert(TABLE_SERVERNODE)->data($data)->exec();
                    if(dao::isError()) throw new RuntimeException('scheduler lease insert failed');
                    $this->dao->commit();
                    return true;
                }

                $active = $node->state === 'active' && !empty($node->leaderEnd) && $node->leaderEnd > $now;
                if($active && $node->tokenHash !== $ownerHash)
                {
                    $this->dao->rollback();
                    return false;
                }

                $oldVersion = (string)$node->version;
                $version    = (string)(max(0, (int)$oldVersion) + 1);
                $update     = $this->dao->update(TABLE_SERVERNODE)
                    ->set('nodeType')->eq('control')
                    ->set('tokenHash')->eq($ownerHash)
                    ->set('state')->eq('active')
                    ->set('role')->eq('scheduler')
                    ->set('heartbeatTime')->eq($now)
                    ->set('leaderEnd')->eq($leaseEnd)
                    ->set('editedDate')->eq($now)
                    ->set('version')->eq($version)
                    ->where('id')->eq($node->id)
                    ->andWhere('version')->eq($oldVersion);
                $affected = $update->exec();
                if($affected !== 1 || dao::isError())
                {
                    $this->dao->rollback();
                    dao::getError();
                    continue;
                }

                $this->dao->commit();
                return true;
            }
            catch(Throwable $e)
            {
                if($this->dao->inTransaction()) $this->dao->rollback();
                dao::getError();
                usleep(10000);
            }
        }

        return false;
    }

    /**
     * Acquire or renew one bounded consumer slot for this cluster.
     *
     * @param  string $owner
     * @param  int    $maxConsumers
     * @param  int    $leaseSeconds
     * @access public
     * @return bool
     */
    public function acquireConsumerLease(string $owner, int $maxConsumers = 4, int $leaseSeconds = 90): bool
    {
        if($owner === '') return false;

        $now        = date(DT_DATETIME1);
        $expireDate = date(DT_DATETIME1, time() - max(10, $leaseSeconds));
        $leaseEnd   = date(DT_DATETIME1, time() + max(10, $leaseSeconds));
        $ownerHash  = hash('sha256', $owner);
        $nodeID     = 'consumer:' . substr($ownerHash, 0, 55);

        $this->dao->begin();
        $this->dao->clearCache();
        try
        {
            $guard = $this->dao->select('id')->from(TABLE_SERVERNODE)->where('nodeID')->eq('__cron_mode__')->fetch();
            if(!$guard)
            {
                $data = new stdclass();
                $data->nodeID        = '__cron_mode__';
                $data->nodeType      = 'control';
                $data->tokenHash     = '';
                $data->state         = 'stopped';
                $data->role          = '';
                $data->editedDate    = $now;
                $data->version       = '0';
                $this->dao->insert(TABLE_SERVERNODE)->data($data)->exec();
                if(dao::isError()) throw new RuntimeException('consumer guard insert failed');
                $guard = $this->dao->select('id')->from(TABLE_SERVERNODE)->where('nodeID')->eq('__cron_mode__')->fetch();
            }

            /* A no-op update locks one stable row until the transaction ends. */
            $this->dao->update(TABLE_SERVERNODE)->set('editedDate')->eq($now)->where('id')->eq($guard->id)->exec();

            $this->dao->delete()->from(TABLE_SERVERNODE)
                ->where('nodeID')->like('consumer:%')
                ->andWhere('heartbeatTime')->le($expireDate)
                ->exec();

            $nodes   = $this->dao->select('id,nodeID,tokenHash,version')->from(TABLE_SERVERNODE)->where('nodeID')->like('consumer:%')->fetchAll();
            $current = null;
            foreach($nodes as $node)
            {
                if($node->tokenHash === $ownerHash)
                {
                    $current = $node;
                    break;
                }
            }

            if($current)
            {
                $oldVersion = (string)$current->version;
                $affected   = $this->dao->update(TABLE_SERVERNODE)
                    ->set('nodeType')->eq('consumer')
                    ->set('state')->eq('active')
                    ->set('role')->eq('consumer')
                    ->set('heartbeatTime')->eq($now)
                    ->set('leaderEnd')->eq($leaseEnd)
                    ->set('editedDate')->eq($now)
                    ->set('version')->eq((string)(max(0, (int)$oldVersion) + 1))
                    ->where('id')->eq($current->id)
                    ->andWhere('version')->eq($oldVersion)
                    ->exec();
                if($affected !== 1) throw new RuntimeException('consumer lease renew failed');
            }
            elseif(count($nodes) < max(1, $maxConsumers))
            {
                $data = new stdclass();
                $data->nodeID        = $nodeID;
                $data->nodeType      = 'consumer';
                $data->instanceID    = '';
                $data->bootID        = '';
                $data->tokenHash     = $ownerHash;
                $data->state         = 'active';
                $data->role          = 'consumer';
                $data->heartbeatTime = $now;
                $data->leaderEnd     = $leaseEnd;
                $data->startedDate   = $now;
                $data->editedDate    = $now;
                $data->version       = '1';
                $this->dao->insert(TABLE_SERVERNODE)->data($data)->exec();
                if(dao::isError()) throw new RuntimeException('consumer lease insert failed');
            }
            else
            {
                $this->dao->rollback();
                return false;
            }

            $this->dao->commit();
            return true;
        }
        catch(Throwable $e)
        {
            if($this->dao->inTransaction()) $this->dao->rollback();
            dao::getError();
            return false;
        }
    }

    /**
     * Release all leases owned by one runner.
     *
     * @param  string $owner
     * @access public
     * @return void
     */
    public function releaseCronLeases(string $owner): void
    {
        if($owner === '') return;
        $ownerHash = hash('sha256', $owner);
        $now       = date(DT_DATETIME1);
        $scheduler = $this->dao->select('id,version,tokenHash')->from(TABLE_SERVERNODE)->where('nodeID')->eq('__runtime_scheduler__')->fetch();
        if($scheduler && $scheduler->tokenHash === $ownerHash)
        {
            $this->dao->update(TABLE_SERVERNODE)
                ->set('tokenHash')->eq('')
                ->set('heartbeatTime')->eq(null)
                ->set('state')->eq('stopped')
                ->set('leaderEnd')->eq(null)
                ->set('editedDate')->eq($now)
                ->set('version')->eq((string)(max(0, (int)$scheduler->version) + 1))
                ->where('id')->eq($scheduler->id)
                ->andWhere('version')->eq((string)$scheduler->version)
                ->exec();
        }
        $this->dao->delete()->from(TABLE_SERVERNODE)->where('nodeID')->like('consumer:%')->andWhere('tokenHash')->eq($ownerHash)->exec();
    }

    /**
     * Materialize every due cron occurrence into the durable queue.
     *
     * @param  string $owner
     * @access public
     * @return int
     */
    public function scheduleDueTasks(string $owner): int
    {
        if(empty($this->config->global->cron)) return 0;

        $this->dao->clearCache();
        $tasks = $this->dao->select('cron,MAX(`createdDate`) `datetime`')->from(TABLE_QUEUE)->groupBy('cron')->fetchAll('cron');
        $crons = $this->getCrons('nostop');
        foreach($crons as $cron)
        {
            $cron->datetime = isset($tasks[$cron->id]) ? $tasks[$cron->id]->datetime : '1970-01-01';
        }

        $parsedCrons = $this->parseCron($crons);
        $now         = date(DT_DATETIME1);
        $scheduled   = 0;
        foreach($parsedCrons as $id => $parsedCron)
        {
            $cron = $crons[$id];
            if(empty($cron) || $cron->status === 'stop' || empty($parsedCron['command'])) continue;
            if($now < $parsedCron['time']->format(DT_DATETIME1)) continue;

            $scheduledAt = $parsedCron['time']->format(DT_DATETIME1);
            if($this->enqueueCronTask($cron, $parsedCron['command'], $scheduledAt, $now))
            {
                $scheduled++;
                $this->dao->update(TABLE_CRON)->set('lastTime')->eq($now)->where('id')->eq($id)->exec();
                $this->logCron(date('G:i:s') . " schedule\ncronId: $id\nowner: $owner\nscheduledAt: $scheduledAt\n\n", false, 'info', array(
                    'fields' => array(
                        'cronID'      => (string)$id,
                        'owner'       => $owner,
                        'scheduledAt' => $scheduledAt,
                    ),
                ));
            }
        }

        return $scheduled;
    }

    /**
     * Insert one cron occurrence using its scheduled time as idempotency key.
     *
     * @param  object $cron
     * @param  string $command
     * @param  string $scheduledAt
     * @param  string $now
     * @access public
     * @return bool
     */
    public function enqueueCronTask(object $cron, string $command, string $scheduledAt, string $now): bool
    {
        $payload = json_encode(array('type' => $cron->type, 'command' => $command), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if($payload === false) return false;

        $task = new stdclass();
        $task->uuid            = $this->createUUID();
        $task->channel         = (string)$this->config->cron->queueChannel;
        $task->cron            = $cron->id;
        $task->handler         = 'cron';
        $task->payload         = $payload;
        $task->status          = 'queued';
        $task->priority        = 0;
        $task->attempts        = 0;
        $task->maxAttempts     = max(1, (int)$this->config->cron->maxAttempts);
        $task->availableDate   = $now;
        $task->timeoutSeconds  = !empty($cron->timeout) ? (int)$cron->timeout : (int)$this->config->cron->defaultTimeout;
        $task->idempotencyKey  = 'cron:' . $cron->id . ':' . date('YmdHis', strtotime($scheduledAt));
        $task->traceID         = $this->createUUID();
        $task->cancelRequested = 0;
        $task->createdBy       = 'system';
        $task->createdDate     = $now;
        $task->editedDate      = $now;
        $task->version         = 1;

        $oldThrowError = $this->app->throwError;
        $this->app->throwError = true;
        try
        {
            $this->dao->insert(TABLE_QUEUE)->data($task)->exec();
            return !dao::isError();
        }
        catch(Throwable $e)
        {
            dao::getError();
            return false;
        }
        finally
        {
            $this->app->throwError = $oldThrowError;
        }
    }

    /**
     * 将一次 OLAP 运行加入持久队列，由 daemon consumer 执行。
     *
     * @param  string $runID
     * @param  string $createdBy
     * @access public
     * @return bool
     */
    public function enqueueOlapTask(string $runID, string $createdBy = 'system'): bool
    {
        $runID = trim($runID);
        if($runID === '' || strlen($runID) > 64) return false;

        $payload = json_encode(array('type' => 'olap', 'runID' => $runID), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if($payload === false) return false;

        $now            = date(DT_DATETIME1);
        $channel        = (string)$this->config->cron->queueChannel;
        $key            = 'olap:' . $runID;
        $timeoutSeconds = max(1, (int)($this->config->cron->olapTaskTimeout ?? 86400));
        $retryDelay     = (int)($this->config->cron->retryDelay ?? 30);
        if($retryDelay <= 0) $retryDelay = 30;
        $maxAttempts    = min(10000, max(3, (int)ceil($timeoutSeconds / $retryDelay) + 1));
        $existing = $this->dao->select('id,status,maxAttempts,version')->from(TABLE_QUEUE)
            ->where('channel')->eq($channel)
            ->andWhere('idempotencyKey')->eq($key)
            ->fetch();
        if($existing)
        {
            if(in_array((string)$existing->status, array('queued', 'retrying', 'running'), true))
            {
                if((int)$existing->maxAttempts >= $maxAttempts) return true;

                $update = $this->dao->update(TABLE_QUEUE)
                    ->set('maxAttempts')->eq($maxAttempts)
                    ->set('editedDate')->eq($now)
                    ->where('id')->eq((int)$existing->id)
                    ->andWhere('channel')->eq($channel)
                    ->andWhere('status')->eq((string)$existing->status)
                    ->andWhere('version')->eq((int)$existing->version);
                if((string)$existing->status !== 'running') $update->set('version')->eq((int)$existing->version + 1);
                $affected = $update->exec();
                if(dao::isError()) return false;

                /* CAS 失败说明任务已被领取或已流转，不能覆盖 worker 的状态。 */
                if((int)$affected === 0) return true;
                return true;
            }

            $this->dao->update(TABLE_QUEUE)
                ->set('status')->eq('queued')
                ->set('priority')->eq(100)
                ->set('attempts')->eq(0)
                ->set('maxAttempts')->eq($maxAttempts)
                ->set('availableDate')->eq($now)
                ->set('leaseOwner')->eq('')
                ->set('leaseToken')->eq('')
                ->set('leaseEnd')->eq(null)
                ->set('heartbeatTime')->eq(null)
                ->set('cancelRequested')->eq(0)
                ->set('lastErrorCode')->eq(null)
                ->set('lastError')->eq(null)
                ->set('startedDate')->eq(null)
                ->set('finishedDate')->eq(null)
                ->set('editedDate')->eq($now)
                ->set('version = version + 1')
                ->where('id')->eq((int)$existing->id)
                ->exec();
            return !dao::isError();
        }

        $task = new stdclass();
        $task->uuid            = $this->createUUID();
        $task->channel         = $channel;
        $task->cron            = 0;
        $task->handler         = 'olap';
        $task->payload         = $payload;
        $task->status          = 'queued';
        $task->priority        = 100;
        $task->attempts        = 0;
        $task->maxAttempts     = $maxAttempts;
        $task->availableDate   = $now;
        $task->timeoutSeconds  = $timeoutSeconds;
        $task->idempotencyKey  = $key;
        $task->traceID         = $this->createUUID();
        $task->cancelRequested = 0;
        $task->createdBy       = substr($createdBy === '' ? 'system' : $createdBy, 0, 64);
        $task->createdDate     = $now;
        $task->editedDate      = $now;
        $task->version         = 1;

        $oldThrowError = $this->app->throwError;
        $this->app->throwError = true;
        try
        {
            $this->dao->insert(TABLE_QUEUE)->data($task)->exec();
            return !dao::isError();
        }
        catch(Throwable $e)
        {
            dao::getError();
            $existing = $this->dao->select('status')->from(TABLE_QUEUE)
                ->where('channel')->eq($channel)
                ->andWhere('idempotencyKey')->eq($key)
                ->fetch();
            return is_object($existing) && in_array((string)$existing->status, array('queued', 'retrying', 'running'), true);
        }
        finally
        {
            $this->app->throwError = $oldThrowError;
        }
    }

    /**
     * Claim one queued task using a version compare-and-set.
     *
     * @param  string $owner
     * @param  int    $leaseSeconds
     * @access public
     * @return object|false
     */
    public function claimNextTask(string $owner, int $leaseSeconds = 90)
    {
        if($owner === '') return false;

        $now      = date(DT_DATETIME1);
        $handlers = (array)($this->config->cron->queueHandlers ?? array('cron', 'olap'));
        $this->dao->begin();
        $this->dao->clearCache();
        try
        {
            $task = $this->dao->select('*')->from(TABLE_QUEUE)
                ->where('channel')->eq((string)$this->config->cron->queueChannel)
                ->andWhere('handler')->in($handlers)
                ->andWhere('status')->in(array('queued', 'retrying'))
                ->andWhere('availableDate')->le($now)
                ->orderBy('priority_desc,availableDate,id')
                ->limit(1)
                ->fetch();
            if(!$task)
            {
                $this->dao->rollback();
                return false;
            }

            /* leaseToken 字段为 CHAR(36)，使用 UUID 避免 PostgreSQL 补齐尾部空格。 */
            $token          = $this->createUUID();
            $attempts       = (int)$task->attempts + 1;
            $effectiveLease = $this->taskLeaseSeconds($task, $leaseSeconds);
            $leaseEnd       = date(DT_DATETIME1, time() + $effectiveLease);
            $version        = (int)$task->version + 1;

            $affected = $this->dao->update(TABLE_QUEUE)
                ->set('status')->eq('running')
                ->set('leaseOwner')->eq($owner)
                ->set('leaseToken')->eq($token)
                ->set('leaseEnd')->eq($leaseEnd)
                ->set('heartbeatTime')->eq($now)
                ->set('attempts')->eq($attempts)
                ->set('startedDate')->eq($task->startedDate ? $task->startedDate : $now)
                ->set('editedDate')->eq($now)
                ->set('version')->eq($version)
                ->where('id')->eq($task->id)
                ->andWhere('version')->eq((int)$task->version)
                ->andWhere('channel')->eq((string)$this->config->cron->queueChannel)
                ->andWhere('handler')->in($handlers)
                ->andWhere('status')->in(array('queued', 'retrying'))
                ->andWhere('availableDate')->le($now)
                ->exec();
            if($affected !== 1 || dao::isError()) throw new RuntimeException('task claim lost');

            $exec = new stdclass();
            $exec->queueID             = $task->id;
            $exec->attempt             = $attempts;
            $exec->leaseToken          = $token;
            $exec->nodeID              = substr($owner, 0, 64);
            $exec->instanceID          = 'php';
            $exec->workerID            = substr($owner, 0, 64);
            $exec->startedDate         = $now;
            $exec->result              = 'running';
            $exec->errorCode           = '';
            $exec->errorMessage        = '';
            $exec->retryAfterSeconds   = 0;
            $exec->durationMs          = 0;
            $exec->outputSummary       = '';
            $this->dao->insert(TABLE_QUEUEEXEC)->data($exec)->exec();
            if(dao::isError()) throw new RuntimeException('task execution record failed');

            $this->dao->commit();
            $task->status          = 'running';
            $task->leaseOwner      = $owner;
            $task->leaseToken      = $token;
            $task->leaseEnd        = $leaseEnd;
            $task->heartbeatTime   = $now;
            $task->attempts        = $attempts;
            $task->version         = $version;
            $task->leaseSeconds    = $effectiveLease;
            return $task;
        }
        catch(Throwable $e)
        {
            if($this->dao->inTransaction()) $this->dao->rollback();
            dao::getError();
            return false;
        }
    }

    /**
     * 选择任务租约。OLAP 同步依靠进度续租，不再使用两小时固定租约。
     *
     * @param  object $task
     * @param  int    $leaseSeconds
     * @access private
     * @return int
     */
    private function taskLeaseSeconds(object $task, int $leaseSeconds): int
    {
        if($this->isOlapSyncTask($task))
        {
            return max(60, (int)($this->config->cron->olapTaskLeaseTime ?? 300));
        }
        return max(10, $leaseSeconds, (int)$task->timeoutSeconds + 60);
    }

    /**
     * 判断队列任务是否为 OLAP 同步。
     *
     * @param  object $task
     * @access private
     * @return bool
     */
    private function isOlapSyncTask(object $task): bool
    {
        if((string)($task->handler ?? '') === 'olap') return true;

        $payload = json_decode((string)($task->payload ?? ''), true);
        $command = is_array($payload) ? (string)($payload['command'] ?? '') : '';
        return str_contains($command, 'moduleName=bi') && str_contains($command, 'methodName=syncData');
    }

    /**
     * 续期当前正在执行的队列任务。
     *
     * @param  object   $task
     * @param  int|null $leaseSeconds
     * @access public
     * @return bool
     */
    public function heartbeatTask(object $task, ?int $leaseSeconds = null): bool
    {
        $leaseSeconds = max(60, $leaseSeconds ?? (int)($task->leaseSeconds ?? $this->config->cron->olapTaskLeaseTime));
        $now   = date(DT_DATETIME1);
        $end   = date(DT_DATETIME1, time() + $leaseSeconds);
        $count = $this->dao->update(TABLE_QUEUE)
            ->set('heartbeatTime')->eq($now)
            ->set('leaseEnd')->eq($end)
            ->set('editedDate')->eq($now)
            ->where('id')->eq((int)$task->id)
            ->andWhere('status')->eq('running')
            ->andWhere('leaseToken')->eq((string)$task->leaseToken)
            ->exec();
        if($count === 1 && !dao::isError()) return true;

        $row = $this->dao->select('status,leaseToken,leaseEnd')->from(TABLE_QUEUE)
            ->where('id')->eq((int)$task->id)
            ->andWhere('status')->eq('running')
            ->andWhere('leaseToken')->eq((string)$task->leaseToken)
            ->fetch();
        return is_object($row) && !empty($row->leaseEnd) && (string)$row->leaseEnd >= $now;
    }

    /**
     * Persist one execution result and apply retry/failure transitions.
     *
     * @param  object $task
     * @param  string $result success|retry|failed|canceled
     * @param  string $code
     * @param  string $message
     * @param  int    $elapsedMs
     * @access public
     * @return bool
     */
    public function finishTask(object $task, string $result, string $code, string $message, int $elapsedMs): bool
    {
        $now = date(DT_DATETIME1);
        $this->dao->begin();
        $this->dao->clearCache();
        try
        {
            $current = $this->dao->select('*')->from(TABLE_QUEUE)->where('id')->eq($task->id)->fetch();
            /* 兼容存量 32 位 token：PostgreSQL 的 CHAR 字段返回时会补齐尾部空格。 */
            $leaseMatches = $current && rtrim((string)$current->leaseToken) === rtrim((string)$task->leaseToken);
            if(!$current || $current->status !== 'running' || !$leaseMatches || empty($current->leaseEnd) || $current->leaseEnd <= $now)
            {
                $this->recordExecution($task, 'stale_result', 'stale_lease', 'lease is no longer valid', 0, $now, $elapsedMs);
                $this->dao->commit();
                return false;
            }

            $retryAfter = max(0, (int)$this->config->cron->retryDelay);
            if($result === 'retry' && (int)$current->attempts >= (int)$current->maxAttempts)
            {
                $result = 'failed';
                $code   = 'attempts_exhausted';
                $message = 'maximum attempts reached';
                $this->failOlapRunAfterTaskExhaustion($current, $message);
            }
            if($result === 'retry' && $retryAfter === 0) $retryAfter = 30;

            $status = 'failed';
            if($result === 'success') $status = 'succeeded';
            if($result === 'retry')   $status = 'retrying';
            if($result === 'canceled')$status = 'canceled';

            $update = $this->dao->update(TABLE_QUEUE)
                ->set('status')->eq($status)
                ->set('leaseOwner')->eq('')
                ->set('leaseToken')->eq('')
                ->set('leaseEnd')->eq(null)
                ->set('heartbeatTime')->eq(null)
                ->set('lastErrorCode')->eq($result === 'success' ? '' : $code)
                ->set('lastError')->eq($result === 'success' ? '' : $message)
                ->set('editedDate')->eq($now)
                ->set('version')->eq((int)$current->version + 1)
                ->beginIF($status === 'retrying')->set('availableDate')->eq(date(DT_DATETIME1, time() + $retryAfter))->fi()
                ->beginIF(in_array($status, array('succeeded', 'failed', 'canceled'), true))->set('finishedDate')->eq($now)->fi()
                ->where('id')->eq($current->id)
                ->andWhere('version')->eq((int)$current->version)
                ->andWhere('status')->eq('running')
                ->andWhere('leaseToken')->eq($task->leaseToken);
            $affected = $update->exec();
            if($affected !== 1) throw new RuntimeException('stale task result');

            $this->recordExecution($task, $result, $code, $message, $retryAfter, $now, $elapsedMs);
            if(dao::isError()) throw new RuntimeException('execution record update failed');
            $this->dao->commit();
            return true;
        }
        catch(Throwable $e)
        {
            if($this->dao->inTransaction()) $this->dao->rollback();
            dao::getError();
            return false;
        }
    }

    /**
     * Reap running tasks whose worker lease expired.
     *
     * @param  int $limit
     * @access public
     * @return int
     */
    public function reapExpiredTasks(int $limit = 100): int
    {
        $now    = date(DT_DATETIME1);
        $cutoff = date(DT_DATETIME1, time() - max(60, (int)($this->config->cron->olapTaskLeaseTime ?? 300)));
        $this->dao->clearCache();
        $rows = $this->dao->select('*')->from(TABLE_QUEUE)
            ->where('status')->eq('running')
            ->orderBy('id')
            ->limit(max(100, $limit * 10))
            ->fetchAll();

        $reaped = 0;
        foreach($rows as $task)
        {
            $fresh = $this->dao->select('*')->from(TABLE_QUEUE)->where('id')->eq($task->id)->fetch();
            if(!$fresh || $fresh->status !== 'running') continue;
            $leaseExpired     = empty($fresh->leaseEnd) || (string)$fresh->leaseEnd < $now;
            $heartbeatExpired = $this->isOlapSyncTask($fresh) && (empty($fresh->heartbeatTime) || (string)$fresh->heartbeatTime < $cutoff);
            if(!$leaseExpired && !$heartbeatExpired) continue;

            $retry = (int)$fresh->attempts < (int)$fresh->maxAttempts;
            $status = $retry ? 'retrying' : 'failed';
            $code   = $retry ? 'lease_lost' : 'attempts_exhausted';
            $reason = $heartbeatExpired ? 'worker heartbeat expired' : 'worker lease expired';
            $message = $retry ? $reason : $reason . ' and attempts exhausted';
            $update = $this->dao->update(TABLE_QUEUE)
                ->set('status')->eq($status)
                ->set('leaseOwner')->eq('')
                ->set('leaseToken')->eq('')
                ->set('leaseEnd')->eq(null)
                ->set('heartbeatTime')->eq(null)
                ->set('lastErrorCode')->eq($code)
                ->set('lastError')->eq($message)
                ->set('editedDate')->eq($now)
                ->set('version')->eq((int)$fresh->version + 1)
                ->beginIF($retry)->set('availableDate')->eq(date(DT_DATETIME1, time() + max(1, (int)$this->config->cron->retryDelay)))->fi()
                ->beginIF(!$retry)->set('finishedDate')->eq($now)->fi()
                ->where('id')->eq($fresh->id)
                ->andWhere('version')->eq((int)$fresh->version)
                ->andWhere('status')->eq('running')
                ->andWhere('leaseToken')->eq($fresh->leaseToken);
            if($heartbeatExpired) $update->andWhere('heartbeatTime')->lt($cutoff);
            else $update->andWhere('leaseEnd')->lt($now);
            $affected = $update->exec();
            if($affected !== 1) continue;

            if(!$retry) $this->failOlapRunAfterTaskExhaustion($fresh, $message);
            $this->recordExecution($fresh, $retry ? 'lost' : 'failed', $code, $message, 0, $now, 0);
            $reaped++;
        }

        return $reaped;
    }

    /**
     * Fail the queued OLAP run when its durable queue task cannot continue.
     *
     * @param  object $task
     * @param  string $message
     * @access private
     * @return void
     */
    private function failOlapRunAfterTaskExhaustion(object $task, string $message): void
    {
        if((string)($task->handler ?? '') !== 'olap') return;

        $payload = json_decode((string)($task->payload ?? ''), true);
        $runID   = is_array($payload) ? trim((string)($payload['runID'] ?? '')) : '';
        if(!preg_match('/^[a-f0-9-]{16,64}$/i', $runID)) return;

        try
        {
            $this->loadModel('bi')->failOlapRun($runID, 'olap_queue_retry_exhausted', $message);
        }
        catch(Throwable $e)
        {
            error_log('OLAP queue exhaustion cleanup failed: ' . $e->getMessage());
        }
    }

    /**
     * Return recent queue execution records for diagnostics.
     *
     * @param  int $cronID
     * @param  object|null $pager
     * @access public
     * @return array
     */
    public function getQueueTasks(int $cronID = 0, ?object $pager = null): array
    {
        $stmt = $this->dao->select('*')->from(TABLE_QUEUE)->where('1=1');
        if($cronID > 0) $stmt->andWhere('cron')->eq($cronID);
        return $stmt->orderBy('id_desc')->page($pager)->fetchAll();
    }

    /**
     * Delete completed queue tasks and their execution records after the retention period.
     *
     * @param  int $days
     * @param  int $limit
     * @access public
     * @return int
     */
    public function pruneQueueHistory(int $days = 14, int $limit = 5000): int
    {
        $days  = max(1, $days);
        $limit = max(1, $limit);
        $end   = date(DT_DATETIME1, strtotime("-{$days} days"));

        $tasks = $this->dao->select('id')->from(TABLE_QUEUE)
            ->where('status')->in(array('succeeded', 'failed', 'canceled'))
            ->andWhere('createdDate')->lt($end)
            ->orderBy('id')
            ->limit($limit)
            ->fetchAll('id');
        if(empty($tasks)) return 0;

        $taskIDs = array_map('intval', array_keys($tasks));
        $this->dao->begin();
        try
        {
            $this->dao->delete()->from(TABLE_QUEUEEXEC)->where('queueID')->in($taskIDs)->exec();
            if(dao::isError()) throw new RuntimeException('queue execution history delete failed');

            $executions = $this->dao->select('id')->from(TABLE_QUEUEEXEC)
                ->where('finishedDate')->lt($end)
                ->orderBy('id')
                ->limit($limit)
                ->fetchAll('id');
            if(!empty($executions))
            {
                $executionIDs = array_map('intval', array_keys($executions));
                $this->dao->delete()->from(TABLE_QUEUEEXEC)->where('id')->in($executionIDs)->exec();
                if(dao::isError()) throw new RuntimeException('orphan queue execution history delete failed');
            }

            $deleted = (int)$this->dao->delete()->from(TABLE_QUEUE)
                ->where('id')->in($taskIDs)
                ->andWhere('status')->in(array('succeeded', 'failed', 'canceled'))
                ->exec();
            if(dao::isError()) throw new RuntimeException('queue history delete failed');

            $this->dao->commit();
            return $deleted;
        }
        catch(Throwable $e)
        {
            if($this->dao->inTransaction()) $this->dao->rollback();
            dao::getError();
            return 0;
        }
    }

    /**
     * Return execution attempts for one queue task.
     *
     * @param  int $queueID
     * @access public
     * @return array
     */
    public function getTaskExecutions(int $queueID): array
    {
        return $this->dao->select('*')->from(TABLE_QUEUEEXEC)->where('queueID')->eq($queueID)->orderBy('attempt,id')->fetchAll('', false);
    }

    /**
     * Return execution attempts grouped by queue id.
     *
     * @param  array $queueIDs
     * @access public
     * @return array
     */
    public function getTaskExecutionsByQueue(array $queueIDs): array
    {
        if(empty($queueIDs)) return array();

        $rows  = $this->dao->select('*')->from(TABLE_QUEUEEXEC)->where('queueID')->in($queueIDs)->orderBy('queueID,attempt,id')->fetchAll('', false);
        $group = array();
        foreach($rows as $row) $group[$row->queueID][] = $row;
        return $group;
    }

    /**
     * Write or update the execution row for one task attempt.
     *
     * @param  object $task
     * @param  string $result
     * @param  string $code
     * @param  string $message
     * @param  int    $retryAfter
     * @param  string $now
     * @param  int    $elapsedMs
     * @access protected
     * @return void
     */
    protected function recordExecution(object $task, string $result, string $code, string $message, int $retryAfter, string $now, int $elapsedMs): void
    {
        $query = $this->dao->select('id')->from(TABLE_QUEUEEXEC)
            ->where('queueID')->eq($task->id)
            ->andWhere('attempt')->eq((int)$task->attempts)
            ->andWhere('leaseToken')->eq($task->leaseToken);
        $row = $query->fetch();
        if($row)
        {
            $this->dao->update(TABLE_QUEUEEXEC)
                ->set('finishedDate')->eq($now)
                ->set('result')->eq($result)
                ->set('errorCode')->eq($code)
                ->set('errorMessage')->eq(substr($message, 0, 8192))
                ->set('retryAfterSeconds')->eq($retryAfter)
                ->set('durationMs')->eq(max(0, $elapsedMs))
                ->set('outputSummary')->eq(substr($message, 0, 2048))
                ->where('id')->eq($row->id)
                ->exec();
            return;
        }

        $data = new stdclass();
        $data->queueID           = $task->id;
        $data->attempt           = (int)$task->attempts;
        $data->leaseToken        = (string)$task->leaseToken;
        $data->nodeID            = substr((string)$task->leaseOwner, 0, 64);
        $data->instanceID        = 'php';
        $data->workerID          = substr((string)$task->leaseOwner, 0, 64);
        $data->startedDate       = !empty($task->startedDate) ? $task->startedDate : $now;
        $data->finishedDate      = $now;
        $data->result            = $result;
        $data->errorCode         = $code;
        $data->errorMessage      = substr($message, 0, 8192);
        $data->retryAfterSeconds = $retryAfter;
        $data->durationMs        = max(0, $elapsedMs);
        $data->outputSummary     = substr($message, 0, 2048);
        $this->dao->insert(TABLE_QUEUEEXEC)->data($data)->exec();
    }

    /**
     * Create a UUID v4 for queue external identity and trace correlation.
     *
     * @access protected
     * @return string
     */
    protected function createUUID(): string
    {
        $bytes    = random_bytes(16);
        $bytes[6] = chr((ord($bytes[6]) & 0x0f) | 0x40);
        $bytes[8] = chr((ord($bytes[8]) & 0x3f) | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($bytes), 4));
    }
}
