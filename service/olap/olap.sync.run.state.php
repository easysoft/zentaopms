<?php
/**
 * OLAP 同步运行记录。
 */
class olapSyncRunState
{
    private ?object $dao;
    private $clock;
    private string $startedBy;
    private string $nodeID;

    public function __construct(?object $dao = null, ?callable $clock = null, string $startedBy = '', string $nodeID = '')
    {
        $this->dao       = $dao;
        $this->clock     = $clock;
        $this->startedBy = $startedBy === '' ? 'system' : $startedBy;
        if($nodeID === '') $nodeID = (string)getenv('ZENTAO_NODE_ID');
        if($nodeID === '') $nodeID = (string)gethostname();
        $this->nodeID = $nodeID;
    }

    /**
     * 创建或复用一条同步运行。
     *
     * @param  string $triggerType
     * @param  array  $tables
     * @access public
     * @return string
     */
    public function create(string $triggerType, array $tables = array()): string
    {
        if($this->dao === null || !defined('TABLE_OLAPSYNCRUN')) throw new RuntimeException('olap_run_state_unavailable');

        if($tables)
        {
            $allowed = array_keys(olapSyncConfig::all()['tables']);
            if($triggerType === 'trigger_disable') $allowed = array_keys(olapSyncConfig::candidates());
            $tables  = array_values(array_unique(array_intersect(array_map('strval', $tables), $allowed)));
            if(!$tables) throw new InvalidArgumentException('no valid OLAP table selected');
        }
        if(!$tables) $tables = array_keys(olapSyncConfig::all()['tables']);
        sort($tables);

        $active = in_array($triggerType, array('cron', 'enable', 'disable', 'on_demand', 'trigger_disable'), true)
            ? $this->activeRun($triggerType, $tables)
            : '';
        if($active !== '') return $active;

        $now   = $this->now();
        $runID = sprintf('%s-%s-%s-%s-%s', bin2hex(random_bytes(4)), bin2hex(random_bytes(2)), bin2hex(random_bytes(2)), bin2hex(random_bytes(2)), bin2hex(random_bytes(6)));
        $items = array();
        foreach($tables as $table)
        {
            $spec = olapSyncConfig::resolved($table);
            $items[] = array(
                'table'        => $table,
                'sourceType'   => $spec['sourceType'] ?? 'builtin',
                'status'       => 'queued',
                'phase'        => 'queued',
                'rows'         => 0,
                'generation'   => 0,
                'errorCode'    => '',
                'errorMessage' => '',
            );
        }
        $data = (object)array(
            'runID'           => $runID,
            'triggerType'     => $triggerType,
            'status'          => 'queued',
            'items'           => json_encode($items, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'totalTables'     => count($tables),
            'completedTables' => 0,
            'failedTables'    => 0,
            'currentTable'    => '',
            'currentPhase'    => 'queued',
            'processedRows'   => 0,
            'startedBy'       => $this->startedBy,
            'nodeID'          => substr($this->nodeID, 0, 64),
            'createdDate'     => $now,
            'editedDate'      => $now,
            'version'         => 1,
        );
        $this->dao->insert(TABLE_OLAPSYNCRUN)->data($data)->exec();
        if(dao::isError()) throw new RuntimeException('olap_run_create_failed');
        return $runID;
    }

    private function activeRun(string $triggerType, array $tables): string
    {
        $query = $this->dao->select('runID,items')->from(TABLE_OLAPSYNCRUN)->where('status')->in(array('queued', 'running'));
        if($triggerType !== 'cron' && $triggerType !== 'on_demand') $query->andWhere('triggerType')->eq($triggerType);
        if($triggerType === 'on_demand') $query->andWhere('triggerType')->eq('on_demand');
        $rows = $query->orderBy('id_desc')->fetchAll();

        foreach($rows as $row)
        {
            if($triggerType !== 'on_demand') return (string)$row->runID;

            $items = json_decode((string)($row->items ?? ''), true);
            if(!is_array($items)) continue;
            $runTables = array();
            foreach($items as $item)
            {
                if(!is_array($item) || empty($item['table'])) continue;
                $runTables[] = (string)$item['table'];
            }
            sort($runTables);
            if($runTables === $tables) return (string)$row->runID;
        }
        return '';
    }

    private function now(): string
    {
        if(is_callable($this->clock))
        {
            $value = call_user_func($this->clock);
            return is_int($value) ? gmdate('Y-m-d H:i:s', $value) : (string)$value;
        }
        if($this->dao !== null && method_exists($this->dao, 'query'))
        {
            $statement = $this->dao->query('SELECT CURRENT_TIMESTAMP AS server_time');
            $row       = $statement === false ? false : $statement->fetch(PDO::FETCH_ASSOC);
            if(is_array($row) && !empty($row['server_time'])) return (string)$row['server_time'];
        }
        throw new RuntimeException('olap_database_time_failed');
    }
}
