<?php
declare(strict_types=1);
/**
 * The control file of branch of ZenTaoPMS.
 *
 * @copyright   Copyright 2009-2024 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.cnezsoft.com)
 * @license     ZPL(http://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Chenxuan Song <songchenxuan@cnezsoft.com>
 * @package     bi
 * @version     $Id$
 * @link        https://www.zentao.net
 */
class bi extends control
{
    /**
     * 触发独立 OLAP sidecar 同步到期数据。
     *
     * @access public
     * @return void
     */
    public function syncData(string $runID = '')
    {
        set_time_limit(0);
        ignore_user_abort(true);
        session_write_close();

        $olap = $this->app->service('olap');
        $olap->refreshConfiguration();
        if($runID !== '')
        {
            $result = $this->bi->processOlapRun($runID);
            echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            if(($result['result'] ?? '') === 'failed') throw new RuntimeException('bi_olap_task_failed');
            return;
        }

        $engineState = new olapEngineState($this->dao);
        $phase = (string)($engineState->get()['phase'] ?? 'idle_business');
        $this->bi->failSupersededEnableRuns();
        if(in_array($phase, array('enabling', 'disabling', 'cleanup_pending'), true))
        {
            $result = $this->bi->processOlapRun();
            if(($result['result'] ?? '') === 'skipped' && ($result['reason'] ?? '') === 'no_queued_run')
            {
                $runID = $this->bi->createOlapRun($phase === 'enabling' ? 'enable' : 'disable', olapSyncConfig::activeTables());
                $result = $this->bi->processOlapRun($runID);
            }
            echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            if(($result['result'] ?? '') === 'failed') throw new RuntimeException('bi_olap_transition_failed');
            return;
        }

        try
        {
            $cleanup = $olap->reconcileCaptureTriggers($phase === 'idle_business');
        }
        catch(Throwable $e)
        {
            $cleanup = array('__reconcile__' => array('result' => 'failed', 'message' => $e->getMessage()));
        }
        $this->bi->logOlapCleanupFailures($cleanup);
        if($olap->engine() !== 'duckdb')
        {
            echo json_encode(array('result' => 'skipped', 'reason' => 'analysis_engine_business', 'triggerCleanup' => $cleanup));
            return;
        }

        $verified = $olap->verifyCaptureTriggers();
        foreach($verified as $table => $item)
        {
            if(!empty($item['valid'])) continue;
            echo json_encode(array('result' => 'failed', 'error' => 'olap_trigger_missing', 'table' => $table), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            throw new RuntimeException('bi_olap_trigger_missing');
        }

        $dueTables = $olap->dueTables();
        if(!$dueTables)
        {
            $result = $this->bi->processOlapRun();
            if(($result['result'] ?? '') === 'skipped' && ($result['reason'] ?? '') === 'no_queued_run')
            {
                $result = array('result' => 'skipped', 'reason' => 'no_due_tables');
            }
            echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            if(($result['result'] ?? '') === 'failed') throw new RuntimeException('bi_olap_sync_failed');
            return;
        }

        $runID  = $this->bi->createOlapRun('cron', $dueTables);
        $result = $this->bi->processOlapRun($runID);
        echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if(($result['result'] ?? '') === 'failed') throw new RuntimeException('bi_olap_sync_failed: ' . $runID);
    }

    /**
     * CLI: 强制重建 OLAP 数据集。
     *
     * @param  string $tables
     * @param  string $confirm
     * @access public
     * @return void
     */
    public function rebuildData(string $tables = '', string $confirm = 'no')
    {
        if(!defined('IN_SHELL')) helper::end('This command can only be executed in shell.');

        $tableList = array_filter(array_map('trim', explode(',', $tables)));
        if($confirm !== 'yes')
        {
            echo json_encode(array('tables' => $tableList ?: array_keys(olapSyncConfig::all()['tables']), 'confirm' => 'yes'));
            return;
        }

        set_time_limit(0);
        $runtime = $this->app->service('olap')->ensureRuntime();
        if(!empty($runtime['error'])) throw new RuntimeException($runtime['error']);
        $result = $this->app->service('olap')->rebuild($tableList);
        echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        $failed = array();
        foreach($result as $table => $status)
        {
            if(zget($status, 'status', '') === 'failed') $failed[] = $table;
        }
        if($failed) throw new RuntimeException('bi_olap_rebuild_failed: ' . implode(',', $failed));
    }

    /**
     * Ajax: get object options.
     *
     * @access public
     * @return void
     */
    public function ajaxGetScopeOptions($type)
    {
        $scopeOptions = $this->bi->getScopeOptions($type);

        $items = array();
        foreach($scopeOptions as $key => $option) $items[] = array('text' => $option, 'value' => $key, 'keys' => $option);

        return print(json_encode($items));
    }

    /**
     * AJAX: Get menu of table fields.
     *
     * @access public
     * @return void
     */
    public function ajaxGetTableFieldsMenu()
    {
        $menu = $this->bi->getTableFieldsMenu();
        echo json_encode($menu);
    }
}
