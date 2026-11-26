<?php
/**
 * DuckDB 查询依赖门禁。
 */
class olapQueryGate
{
    private ?object $dao;
    private olapSyncState $state;
    private ?olapSyncRunState $runState;
    private $backlog;
    private string $tablePrefix;

    public function __construct(?object $dao, olapSyncState $state, string $tablePrefix = 'zt_', ?olapSyncRunState $runState = null, ?callable $backlog = null)
    {
        $this->dao         = $dao;
        $this->state       = $state;
        $this->runState    = $runState;
        $this->backlog     = $backlog;
        $this->tablePrefix = $tablePrefix === '' ? 'zt_' : $tablePrefix;
    }

    /**
     * 检查 SQL 依赖表是否可查询。
     *
     * @param  string $sql
     * @access public
     * @return array
     */
    public function ensure(string $sql): array
    {
        $tables = array();
        $this->collectTables($sql, $tables);
        if(empty($tables)) return array('ready' => true, 'missing' => array());

        $missing    = array();
        $syncTables = array();
        foreach(array_keys($tables) as $table)
        {
            if(str_starts_with($table, 'ztv_'))
            {
                if(in_array($table, olapConfig::logicalViews(), true)) continue;
                continue;
            }

            $logical = $this->logicalTable($table);
            $row = $this->state->get($logical);
            $spec = olapSyncConfig::get($logical);
            if($spec === null)
            {
                $forbidden = in_array($logical, olapSyncConfig::excludedTables(), true)
                    || ($row !== null && (string)($row->enabledPolicy ?? 'disabled') === 'forbidden');
                $active = $row !== null && in_array((string)($row->enabledPolicy ?? 'disabled'), array('core', 'on_demand'), true);
                $code = $forbidden ? 'olap_table_forbidden' : ($active ? 'olap_table_missing' : 'olap_table_disabled');
                return array('ready' => false, 'code' => $code, 'tables' => array($logical));
            }
            if($row === null) $this->state->ensure($logical, $spec);
            $row = $this->state->get($logical);
            if($row === null) return array('ready' => false, 'code' => 'olap_sync_state_unavailable', 'tables' => array($logical));

            $policy = (string)($row->enabledPolicy ?? $spec['enabledPolicy'] ?? 'disabled');
            if($policy === 'forbidden') return array('ready' => false, 'code' => 'olap_table_forbidden', 'tables' => array($logical));
            if($policy === 'disabled') return array('ready' => false, 'code' => 'olap_table_disabled', 'tables' => array($logical));
            if((string)($row->status ?? '') !== 'ready' || (int)($row->activeGeneration ?? 0) < 1)
            {
                if($policy === 'on_demand')
                {
                    $syncTables[] = $logical;
                }
                $missing[] = $logical;
            }
            elseif((string)($row->triggerState ?? 'absent') !== 'installed')
            {
                return array('ready' => false, 'code' => 'olap_capture_broken', 'tables' => array($logical));
            }
        }

        if(empty($missing)) return array('ready' => true, 'missing' => array());
        if($syncTables && $this->backlog !== null)
        {
            $backlog = (int)call_user_func($this->backlog);
            if($backlog >= olapConfig::changeBacklogLimit())
            {
                return array(
                    'ready'   => false,
                    'code'    => 'olap_change_backlog_too_large',
                    'tables'  => array_values(array_unique($missing)),
                    'backlog' => $backlog,
                    'limit'   => olapConfig::changeBacklogLimit(),
                );
            }
        }
        $runID = $syncTables ? $this->requestSync(array_values(array_unique($syncTables)), $spec) : '';
        return array(
            'ready'      => false,
            'code'       => 'olap_table_syncing',
            'tables'     => array_values(array_unique($missing)),
            'runID'      => $runID,
            'retryAfter' => 15,
        );
    }

    /**
     * 解析 SQL 及其数据视图依赖。
     *
     * @param  string $sql
     * @param  array  $tables
     * @param  array  $resolving
     * @access private
     * @return void
     */
    private function collectTables(string $sql, array &$tables, array $resolving = array()): void
    {
        foreach(olapCompiler::referencedTables($sql) as $table)
        {
            if(isset($tables[$table])) continue;
            $tables[$table] = true;
            if(str_starts_with($table, 'ztv_') && in_array($table, olapConfig::logicalViews(), true))
            {
                foreach(olapConfig::logicalViewSources()[$table] ?? array() as $source)
                {
                    if(!isset($tables[$source])) $this->collectTables('SELECT * FROM ' . $source, $tables, $resolving);
                }
                continue;
            }
            if(!str_starts_with($table, 'ztv_')) continue;
            if(isset($resolving[$table])) continue;
            $resolving[$table] = true;
            $viewSQL = $this->viewSQL($table);
            if($viewSQL !== '') $this->collectTables($viewSQL, $tables, $resolving);
        }
    }

    private function viewSQL(string $view): string
    {
        if($this->dao === null || !defined('TABLE_DATAVIEW')) return '';
        try
        {
            $row = $this->dao->select('sql')->from(TABLE_DATAVIEW)
                ->where('`view`')->eq($view)
                ->andWhere('deleted')->eq(0)
                ->orderBy('id_desc')
                ->fetch();
            return is_object($row) ? (string)($row->sql ?? '') : '';
        }
        catch(Throwable $e)
        {
            return '';
        }
    }

    private function requestSync(array $tables, array $spec): string
    {
        $runID = '';
        if($this->runState !== null)
        {
            try
            {
                $runID = $this->runState->create('on_demand', $tables);
            }
            catch(Throwable $e)
            {
                $runID = '';
            }
        }

        if($this->dao === null || !defined('TABLE_OLAPSYNC')) return $runID;
        foreach($tables as $table)
        {
            $tableSpec = olapSyncConfig::resolved($table) ?? $spec;
            try
            {
                $this->dao->update(TABLE_OLAPSYNC)
                    ->set('status')->eq('queued')
                    ->set('triggerState')->eq('requested')
                    ->set('lastErrorCode')->eq(null)
                    ->set('lastError')->eq(null)
                    ->set('editedDate')->eq(date('Y-m-d H:i:s'))
                    ->set('version = version + 1')
                    ->where('sourceTable')->eq($table)
                    ->exec();
            }
            catch(Throwable $e)
            {
            }
        }
        return $runID;
    }

    private function logicalTable(string $table): string
    {
        $prefix = $this->tablePrefix;
        return $prefix !== 'zt_' && str_starts_with($table, $prefix) ? 'zt_' . substr($table, strlen($prefix)) : $table;
    }
}
