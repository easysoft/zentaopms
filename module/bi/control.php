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
    public function syncData()
    {
        set_time_limit(0);
        ignore_user_abort(true);
        session_write_close();

        $olap = $this->app->service('olap');
        if($olap->engine() !== 'duckdb')
        {
            echo json_encode(array('result' => 'skipped', 'reason' => 'analysis_engine_business'));
            return;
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
     * 使用 duckDB 生成最新的 parquet 文件。
     * Use duckDB gen lastest parquet.
     *
     * @access public
     * @return void
     */
    public function syncParquetFile()
    {
        $startTime = microtime(true);
        $result    = $this->bi->generateParquetFile();
        $endTime   = microtime(true);
        $runTime   = $endTime - $startTime;
        echo "$runTime \n";

        if($result !== true)
        {
            echo $result;
            return;
        }
        echo 'success';
    }

    /**
     * Init parquet.
     *
     * @access public
     * @return void
     */
    public function initParquet()
    {
        $startTime = microtime(true);
        $this->bi->initParquet();
        $endTime   = microtime(true);
        $runTime   = $endTime - $startTime;
        echo "$runTime \n";
        echo 'success';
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
     * 安装DuckDB引擎。
     * AJAX: Install duckdb.
     *
     * @access public
     * @return void
     */
    public function ajaxInstallDuckdb()
    {
        ignore_user_abort(true);
        set_time_limit(0);
        session_write_close();
        $this->bi->downloadDuckdb();
        echo 'success';
    }

    /**
     * 检查duckdb文件是否下载完成。
     * AJAX: Check duckdb.
     *
     * @access public
     * @return void
     */
    public function ajaxCheckDuckdb()
    {
        $check = $this->bi->checkDuckdbInstall();
        echo(json_encode($check));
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
