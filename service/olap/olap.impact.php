<?php
/**
 * BI 对象来源表影响分析。
 */
class olapImpactAnalyzer
{
    private array $views;
    private array $resolvedViews = array();
    private string $tablePrefix;

    public function __construct(array $views, string $tablePrefix = 'zt_')
    {
        $this->views       = $views;
        $this->tablePrefix = $tablePrefix === '' ? 'zt_' : $tablePrefix;
    }

    /**
     * 分析 BI 对象依赖。
     *
     * @param  array $objects
     * @access public
     * @return array
     */
    public static function analyze(array $objects, array $views, string $tablePrefix = 'zt_'): array
    {
        $analyzer = new self($views, $tablePrefix);
        $impacts  = array();
        foreach($objects as $object)
        {
            $type = (string)($object['type'] ?? '');
            $id   = (int)($object['id'] ?? 0);
            $name = trim((string)($object['name'] ?? ''));
            $sql  = (string)($object['sql'] ?? '');
            if($type === '' || $sql === '') continue;

            $item = array('id' => $id, 'name' => $name === '' ? $type . '-' . $id : $name);
            foreach($analyzer->resolve($sql) as $table)
            {
                $impacts[$table][$type][] = $item;
            }
        }
        foreach($impacts as $table => $types)
        {
            foreach($types as $type => $items)
            {
                usort($items, static fn(array $left, array $right): int => strcmp($left['name'], $right['name']));
                $impacts[$table][$type] = $items;
            }
            ksort($impacts[$table]);
        }
        ksort($impacts);
        return $impacts;
    }

    private function resolve(string $sql, array $stack = array()): array
    {
        $tables      = array();
        $builtInView = olapConfig::logicalViewSources();
        foreach(olapCompiler::referencedTables($sql) as $table)
        {
            $table = strtolower(trim($table, '`" '));
            if(str_starts_with($table, $this->tablePrefix) && $this->tablePrefix !== 'zt_') $table = 'zt_' . substr($table, strlen($this->tablePrefix));

            if(isset($builtInView[$table]))
            {
                foreach($builtInView[$table] as $source) $tables[$source] = true;
                continue;
            }
            if(str_starts_with($table, 'ztv_'))
            {
                foreach($this->resolveView($table, $stack) as $source) $tables[$source] = true;
                continue;
            }
            if(str_starts_with($table, 'zt_')) $tables[$table] = true;
        }
        return array_keys($tables);
    }

    private function resolveView(string $view, array $stack): array
    {
        if(isset($stack[$view])) return array();
        if(isset($this->resolvedViews[$view])) return $this->resolvedViews[$view];
        if(!isset($this->views[$view])) return array();

        $stack[$view] = true;
        $resolved = $this->resolve((string)$this->views[$view], $stack);
        $this->resolvedViews[$view] = $resolved;
        return $resolved;
    }
}
