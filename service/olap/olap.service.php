<?php
/**
 * 独立 OLAP sidecar 服务门面。
 */
class olapService
{
    /**
     * 当前应用。
     *
     * @var object
     * @access private
     */
    private object $app;

    private ?olapClient $client = null;
    private ?olapSyncService $syncService = null;
    private ?olapSyncState $syncState = null;
    private ?olapSyncLease $syncLease = null;
    private ?bool $runtimeReady = null;
    private array $customViewSqlCache = array();
    private string $lastError = '';
    private string $syncOwner = '';
    private string $retiredExcludedHash = '';

    /**
     * @param object $app
     * @access public
     */
    public function __construct(object $app)
    {
        $this->app = $app;
        olapConfig::configure($this->app->config->bi->olap ?? null);
        $syncIntervalMinutes = isset($this->app->config->bi->olap->syncInterval) ? (int)$this->app->config->bi->olap->syncInterval : 0;
        olapSyncConfig::configure(
            $this->app->dao ?? null,
            (string)($this->app->config->db->prefix ?? 'zt_'),
            (string)($this->app->config->db->driver ?? 'mysql'),
            (string)($this->app->config->db->name ?? ''),
            (string)($this->app->config->db->schema ?? 'public'),
            $syncIntervalMinutes > 0 ? $syncIntervalMinutes * 60 : null
        );
    }

    /**
     * 当前分析引擎。
     *
     * @access public
     * @return string
     */
    public function engine(): string
    {
        return olapConfig::engine();
    }

    /**
     * 查询桥是否已配置。
     *
     * @access public
     * @return bool
     */
    public function queryEnabled(): bool
    {
        return olapConfig::enabled() && olapConfig::queryURL() !== '' && olapConfig::token() !== '';
    }

    /**
     * 校验 OLAP 数据目录是否安全。
     *
     * @param  string $dataRoot
     * @access public
     * @return string
     */
    public function validateDataRoot(string $dataRoot): string
    {
        $basePath = (string)$this->app->getBasePath();
        $webRoots = array(rtrim($basePath, '/\\') . DIRECTORY_SEPARATOR . 'www');

        $configuredWebRoot = (string)$this->app->getWwwRoot();
        if(olapConfig::isAbsolutePath($configuredWebRoot)) $webRoots[] = $configuredWebRoot;

        foreach(array_unique($webRoots) as $webRoot)
        {
            $error = olapConfig::validateDataRoot($dataRoot, $basePath, $webRoot);
            if($error !== '') return $error;
        }
        return '';
    }

    /**
     * 选择实际查询引擎。
     *
     * @param  string $driver
     * @access public
     * @return string
     */
    public function resolveQueryDriver(string $driver): string
    {
        if(olapConfig::enabled()) return 'duckdb';
        return $driver === 'duckdb' ? (string)($this->app->config->db->driver ?? 'mysql') : $driver;
    }

    /**
     * 兼容带 SQL 参数的查询引擎选择入口。
     *
     * 当前策略按全局分析引擎选择，不根据 SQL 引用的表回退业务库；
     * $sql 参数保留给既有调用方，避免调用契约分裂。
     *
     * @param  string $driver
     * @param  string $sql
     * @access public
     * @return string
     */
    public function resolveQueryDriverForSQL(string $driver, string $sql = ''): string
    {
        return $this->resolveQueryDriver($driver);
    }

    /**
     * 所有白名单表是否完成首次同步。
     *
     * @access public
     * @return bool
     */
    public function allReady(): bool
    {
        if($this->runtimeReady !== null) return $this->runtimeReady;
        try
        {
            $this->runtimeReady = $this->syncState()->allReady();
        }
        catch(Throwable $e)
        {
            $this->runtimeReady = false;
        }
        return $this->runtimeReady;
    }

    /**
     * 经 sidecar 执行只读 DuckDB 查询。
     *
     * @param  string $sql
     * @param  int    $maxRows
     * @param  int    $offset
     * @param  bool   $skipCount
     * @access public
     * @return array|false
     */
    public function query(string $sql, int $maxRows = 10000, int $offset = 0, bool $skipCount = false): array|false
    {
        $this->lastError = '';
        try
        {
            $tableMap = array();
            foreach(olapConfig::tables() as $table) $tableMap[$this->app->config->db->prefix . substr($table, 3)] = $table;
            $compiledSql = $this->compileDuckDBSQL($sql, $tableMap);
        }
        catch(Throwable $e)
        {
            $this->lastError = $e->getMessage();
            return false;
        }

        if($maxRows <= 0) $maxRows = olapConfig::maxRows();
        $response = $this->client()->post(
            olapConfig::queryURL(),
            array(
                'schemaVersion' => 1,
                'sql'           => $compiledSql,
                'maxRows'       => max(1, $maxRows),
                'offset'        => max(0, $offset),
                'skipCount'     => $skipCount,
            ),
            30
        );
        if(!is_array($response) || !isset($response['columns'], $response['rows']) || !is_array($response['rows']))
        {
            $this->lastError = $this->client()->lastError();
            return false;
        }
        if((int)($response['schemaVersion'] ?? 0) !== 1) return false;
        if((int)($response['compatibilityVersion'] ?? 0) !== olapCompiler::COMPATIBILITY_VERSION) return false;
        if(!isset($response['generations']) || !is_array($response['generations'])) return false;
        if(!array_key_exists('total', $response))
        {
            $this->lastError = 'olap_query_total_missing';
            return false;
        }

        $rows = array();
        foreach($response['rows'] as $row)
        {
            if(is_array($row)) $rows[] = (object)$this->normalizeResultValue($row);
            if(is_object($row)) $rows[] = $row;
        }
        return array(
            'schemaVersion'        => 1,
            'compatibilityVersion' => olapCompiler::COMPATIBILITY_VERSION,
            'columns'              => array_values((array)$response['columns']),
            'columnTypes'          => is_array($response['columnTypes'] ?? null) ? $response['columnTypes'] : array(),
            'rows'                 => $rows,
            'total'                => $skipCount ? 0 : (int)$response['total'],
            'totalKnown'           => !$skipCount,
            'generations'          => $response['generations'],
            'truncated'            => (bool)($response['truncated'] ?? false),
        );
    }

    /**
     * 编译 DuckDB SQL，并将用户数据视图展开为 WITH 子句。
     *
     * @param  string $sql
     * @param  array  $tableMap
     * @access private
     * @return string
     */
    private function compileDuckDBSQL(string $sql, array $tableMap): string
    {
        $compiled = olapCompiler::compile($sql, 'duckdb', $tableMap)->sql;

        $views       = array();
        $resolving   = array();
        $viewSources = array();
        foreach(olapCompiler::referencedTables($sql) as $table)
        {
            if(str_starts_with(strtolower($table), 'ztv_')) $this->resolveCustomView($table, $views, $resolving, $viewSources, $tableMap);
        }
        if(!$views) return $compiled;

        $ctes = array();
        foreach($views as $view) $ctes[] = '"' . $view['name'] . '" AS (' . $view['sql'] . ')';
        return $this->injectCTEs($compiled, $ctes);
    }

    /**
     * 递归解析用户数据视图，保证依赖视图排在前面。
     *
     * @param  string $view
     * @param  array  $views
     * @param  array  $resolving
     * @param  array  $viewSources
     * @param  array  $tableMap
     * @access private
     * @return void
     */
    private function resolveCustomView(string $view, array &$views, array &$resolving, array &$viewSources, array $tableMap): void
    {
        $key = strtolower($view);
        if(isset($views[$key])) return;
        if(isset($resolving[$key])) throw new InvalidArgumentException('OLAP custom view cycle detected: ' . $view);
        if(in_array($key, olapConfig::logicalViews(), true)) return;

        $resolving[$key] = true;
        try
        {
            if(!array_key_exists($key, $viewSources)) $viewSources[$key] = $this->fetchCustomViewSQL($view);
            $source = (string)$viewSources[$key];
            if(trim($source) === '') throw new InvalidArgumentException('OLAP custom view is unavailable: ' . $view);

            foreach(olapCompiler::referencedTables($source) as $dependency)
            {
                if(str_starts_with(strtolower($dependency), 'ztv_')) $this->resolveCustomView($dependency, $views, $resolving, $viewSources, $tableMap);
            }
            $views[$key] = array(
                'name' => $view,
                'sql'  => olapCompiler::compile($source, 'duckdb', $tableMap, 'mysql')->sql,
            );
        }
        finally
        {
            unset($resolving[$key]);
        }
    }

    /**
     * 读取用户数据视图 SQL。
     *
     * @param  string $view
     * @access private
     * @return string
     */
    private function fetchCustomViewSQL(string $view): string
    {
        if(empty($this->app->dao)) return '';
        $key = strtolower($view);
        if(array_key_exists($key, $this->customViewSqlCache)) return $this->customViewSqlCache[$key];

        $table = defined('TABLE_DATAVIEW') ? TABLE_DATAVIEW : (string)$this->app->config->db->prefix . 'dataview';
        $row = $this->app->dao->select('view,sql')->from($table)
            ->where('view')->eq($view)
            ->andWhere('deleted')->eq(0)
            ->fetch();
        $this->customViewSqlCache[$key] = $row ? (string)$row->sql : '';
        return $this->customViewSqlCache[$key];
    }

    /**
     * 在已有 WITH 查询前合并用户视图 CTE。
     *
     * @param  string $sql
     * @param  array  $ctes
     * @access private
     * @return string
     */
    private function injectCTEs(string $sql, array $ctes): string
    {
        if(!$ctes) return $sql;

        $offset = $this->leadingTriviaLength($sql);
        $body   = substr($sql, $offset);
        if(preg_match('/^WITH\s+RECURSIVE\b/i', $body, $matches))
        {
            $insertAt = $offset + strlen($matches[0]);
            return substr($sql, 0, $insertAt) . ' ' . implode(', ', $ctes) . ',' . substr($sql, $insertAt);
        }
        if(preg_match('/^WITH\b/i', $body, $matches))
        {
            $insertAt = $offset + strlen($matches[0]);
            return substr($sql, 0, $insertAt) . ' ' . implode(', ', $ctes) . ',' . substr($sql, $insertAt);
        }
        return substr($sql, 0, $offset) . 'WITH ' . implode(', ', $ctes) . ' ' . substr($sql, $offset);
    }

    /**
     * 获取 SQL 开头空白和注释的长度。
     *
     * @param  string $sql
     * @access private
     * @return int
     */
    private function leadingTriviaLength(string $sql): int
    {
        $length = strlen($sql);
        $offset = 0;
        while($offset < $length)
        {
            if(ctype_space($sql[$offset]))
            {
                $offset++;
                continue;
            }
            if($sql[$offset] === '#' || ($sql[$offset] === '-' && $offset + 1 < $length && $sql[$offset + 1] === '-'))
            {
                while($offset < $length && $sql[$offset] !== "\n") $offset++;
                continue;
            }
            if($sql[$offset] === '/' && $offset + 1 < $length && $sql[$offset + 1] === '*')
            {
                $end = strpos($sql, '*/', $offset + 2);
                $offset = $end === false ? $length : $end + 2;
                continue;
            }
            break;
        }
        return $offset;
    }

    /**
     * 将 sidecar 返回的 DuckDB DECIMAL 值转换为标量。
     *
     * @param  mixed $value
     * @access private
     * @return mixed
     */
    private function normalizeResultValue(mixed $value): mixed
    {
        if(is_array($value))
        {
            if(array_key_exists('Width', $value) && array_key_exists('Scale', $value) && array_key_exists('Value', $value))
            {
                $number = (string)$value['Value'];
                $scale  = max(0, (int)$value['Scale']);
                if($scale === 0) return $number;

                $sign   = str_starts_with($number, '-') ? '-' : '';
                $digits = ltrim($number, '+-');
                if(strlen($digits) <= $scale) $digits = str_repeat('0', $scale - strlen($digits) + 1) . $digits;
                $whole    = substr($digits, 0, -$scale);
                $fraction = substr($digits, -$scale);
                return $sign . $whole . '.' . $fraction;
            }

            foreach($value as $key => $item) $value[$key] = $this->normalizeResultValue($item);
            return $value;
        }
        if(is_object($value))
        {
            foreach(get_object_vars($value) as $key => $item) $value->$key = $this->normalizeResultValue($item);
        }
        return $value;
    }

    /**
     * 运行到期的 PHP 数据同步任务。
     *
     * @param  array $tables
     * @param  bool  $force
     * @access public
     * @return array
     */
    public function runDue(array $tables = array(), bool $force = false): array
    {
        return $this->runDueWithProgress($tables, null, $force);
    }

    /**
     * 获取当前到期的同步表。
     *
     * @param  array $tables
     * @access public
     * @return array
     */
    public function dueTables(array $tables = array()): array
    {
        if(!$this->syncState()->ensureAll()) throw new RuntimeException('olap_state_unavailable');
        return $this->syncRunner()->dueTables($tables ?: null);
    }

    /**
     * 运行到期同步并逐表报告进度。
     *
     * @param  array         $tables
     * @param  callable|null $progress
     * @param  bool          $force
     * @access public
     * @return array
     */
    public function runDueWithProgress(array $tables = array(), ?callable $progress = null, bool $force = false): array
    {
        $owner = $this->syncOwner();
        $this->runtimeReady = null;
        if(!$this->syncLease()->acquire($owner)) return array('__global__' => array('status' => 'skipped', 'reason' => 'global_sync_locked'));
        $this->syncService()->setProgressCallback($progress);
        try
        {
            if(!$this->syncState()->ensureAll()) return array('state' => array('status' => 'failed', 'error' => 'olap_state_unavailable'));
            try
            {
                $this->retireExcludedTables();
            }
            catch(Throwable $e)
            {
                return array('__retired__' => array('status' => 'failed', 'error' => 'olap_unpublish_failed', 'message' => $e->getMessage()));
            }
            $tables = $tables ?: array_keys(olapSyncConfig::all()['tables']);
            $result = array();
            $runner = $this->syncRunner();
            foreach($tables as $table)
            {
                $table = (string)$table;
                if(is_callable($progress)) call_user_func($progress, $table, 'export', null);
                $tableResult = $runner->runDue($owner, array($table), $force);
                $result[$table] = $tableResult[$table] ?? array('status' => 'failed', 'error' => 'olap_sync_result_missing');
                if(is_callable($progress)) call_user_func($progress, $table, 'done', $result[$table]);
            }
            return $result;
        }
        finally
        {
            $this->syncService()->setProgressCallback(null);
            $this->syncLease()->release($owner);
        }
    }

    /**
     * 强制完整重建。
     *
     * @param  array $tables
     * @access public
     * @return array
     */
    public function rebuild(array $tables = array()): array
    {
        return $this->rebuildWithProgress($tables);
    }

    /**
     * 逐表完整重建并报告进度。
     *
     * @param  array    $tables
     * @param  callable $progress
     * @access public
     * @return array
     */
    public function rebuildWithProgress(array $tables = array(), ?callable $progress = null): array
    {
        $owner = $this->syncOwner();
        $this->runtimeReady = null;
        if(!$this->syncLease()->acquire($owner)) return array('__global__' => array('status' => 'skipped', 'reason' => 'global_sync_locked'));
        $this->syncService()->setProgressCallback($progress);
        try
        {
            if(!$this->syncState()->ensureAll()) return array('state' => array('status' => 'failed', 'error' => 'olap_state_unavailable'));
            try
            {
                $this->retireExcludedTables();
            }
            catch(Throwable $e)
            {
                return array('__retired__' => array('status' => 'failed', 'error' => 'olap_unpublish_failed', 'message' => $e->getMessage()));
            }
            $tables = $tables ?: array_keys(olapSyncConfig::all()['tables']);
            $result = array();
            $runner = $this->syncRunner();
            foreach($tables as $table)
            {
                $table = (string)$table;
                if(is_callable($progress)) call_user_func($progress, $table, 'export', null);
                $tableResult = $runner->rebuild($owner, array($table));
                $result[$table] = $tableResult[$table] ?? array('status' => 'failed', 'error' => 'olap_sync_result_missing');
                if(is_callable($progress)) call_user_func($progress, $table, 'done', $result[$table]);
            }
            return $result;
        }
        finally
        {
            $this->syncService()->setProgressCallback(null);
            $this->syncLease()->release($owner);
        }
    }

    /**
     * 发布 PHP 生成的 staging 数据集。
     *
     * @param  array $payload
     * @access public
     * @return array|null
     */
    public function publish(array $payload): ?array
    {
        $result = $this->client()->post(olapConfig::publishURL(), $payload, 300);
        if($result === null) $this->lastError = $this->client()->lastError();
        return $result;
    }

    /**
     * 从查询目录中移除退役表。
     *
     * @param  string $table
     * @access public
     * @return array|null
     */
    public function unpublish(string $table): ?array
    {
        $result = $this->client()->post(
            olapConfig::unpublishURL(),
            array('schemaVersion' => 1, 'table' => $table),
            30
        );
        if($result === null) $this->lastError = $this->client()->lastError();
        return $result;
    }

    public function lastError(): string
    {
        return $this->lastError;
    }

    /**
     * 获取当前节点 sidecar 状态。
     *
     * @access public
     * @return array|null
     */
    public function status(): ?array
    {
        $result = $this->client()->get(olapConfig::statusURL(), 3);
        if($result === null) $this->lastError = $this->client()->lastError();
        return $result;
    }

    /**
     * 确保本机 manager 和 sidecar 使用当前配置运行。
     *
     * @param  int|null    $port
     * @param  string|null $dataRoot
     * @access public
     * @return array
     */
    public function ensureRuntime(?int $port = null, ?string $dataRoot = null): array
    {
        $dataRoot = $dataRoot ?? olapConfig::dataRoot();
        $dataRootError = $this->validateDataRoot($dataRoot);
        if($dataRootError !== '')
        {
            $this->lastError = $dataRootError;
            return array('running' => false, 'available' => true, 'error' => $dataRootError);
        }

        $this->restartManagerIfBinaryChanged();
        $result = $this->runJSONCommand(array(
            'ensure',
            '--port', (string)($port ?? olapConfig::port()),
            '--data-root', $dataRoot,
        ), 45);
        if(isset($result['error'])) $this->lastError = $result['error'];
        return $result;
    }

    /**
     * 获取本机 manager 和 sidecar 状态。
     *
     * @param  int $timeout
     * @access public
     * @return array
     */
    public function managerStatus(int $timeout = 5): array
    {
        $result = $this->runJSONCommand(array('manager-status'), $timeout);
        if(isset($result['error'])) $this->lastError = $result['error'];
        return $result;
    }

    /**
     * 数据目录切换后重置所有同步状态。
     *
     * @access public
     * @return bool
     */
    public function resetSyncState(): bool
    {
        $owner = $this->syncOwner();
        $this->runtimeReady = null;
        if(!$this->syncLease()->acquire($owner))
        {
            $this->lastError = 'olap_sync_in_progress';
            return false;
        }

        try
        {
            $reset = $this->syncState()->resetAllForDataRootChange();
            if(!$reset) $this->lastError = 'olap_sync_state_reset_failed';
            return $reset;
        }
        finally
        {
            $this->syncLease()->release($owner);
        }
    }

    /**
     * 调用当前发布目录中的 olap 二进制获取节点运行状态。
     *
     * @access public
     * @return array
     */
    public function binaryStatus(): array
    {
        $result = $this->managerStatus();
        if(empty($result['available'])) return $result;
        if(isset($result['error']))
        {
            return array(
                'running'   => false,
                'available' => true,
                'error'     => $result['error'],
                'binary'    => $result['binary'],
            );
        }

        $service = is_array($result['service'] ?? null) ? $result['service'] : array();
        return array(
            'running'   => !empty($service['running']),
            'available' => true,
            'healthy'   => !empty($service['healthy']),
            'port'      => (int)($service['port'] ?? 0),
            'pid'       => (int)($service['pid'] ?? 0),
            'manager'   => $result,
            'binary'    => $result['binary'],
        );
    }

    /**
     * 执行 olap 子命令并按 JSON 解析结果。
     *
     * @param  array $arguments
     * @param  int   $timeout
     * @access private
     * @return array
     */
    private function runJSONCommand(array $arguments, int $timeout): array
    {
        $binary = $this->binaryPath();
        if(!is_file($binary) || !is_executable($binary))
        {
            return array('running' => false, 'available' => false, 'error' => 'olap_binary_missing', 'binary' => $binary);
        }

        $command = array_merge(array($binary), $arguments);
        $descriptors = array(1 => array('pipe', 'w'), 2 => array('pipe', 'w'));
        $process = @proc_open($command, $descriptors, $pipes, null, null, array('bypass_shell' => true));
        if(!is_resource($process))
        {
            return array('running' => false, 'available' => true, 'error' => 'olap_command_spawn_failed', 'binary' => $binary);
        }

        stream_set_blocking($pipes[1], false);
        stream_set_blocking($pipes[2], false);
        $stdout = '';
        $stderr = '';
        $start  = microtime(true);
        while(true)
        {
            $stdout .= stream_get_contents($pipes[1]);
            $stderr .= stream_get_contents($pipes[2]);
            $state   = proc_get_status($process);
            if(!$state['running']) break;
            if(microtime(true) - $start > $timeout)
            {
                proc_terminate($process);
                break;
            }
            usleep(50000);
        }
        $stdout .= stream_get_contents($pipes[1]);
        $stderr .= stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        proc_close($process);

        $status = json_decode(trim($stdout), true);
        if(!is_array($status))
        {
            return array('running' => false, 'available' => true, 'error' => trim($stderr) ?: 'olap_command_invalid_output', 'binary' => $binary);
        }
        $status['available'] = true;
        $status['binary']    = $binary;
        return $status;
    }

    private function client(): olapClient
    {
        return $this->client ??= new olapClient();
    }

    private function syncState(): olapSyncState
    {
        return $this->syncState ??= new olapSyncState($this->app->dao, 7200);
    }

    private function syncService(): olapSyncService
    {
        if($this->syncService === null)
        {
            $this->syncService = new olapSyncService(
                $this->app->dao,
                function(array $payload): ?array
                {
                    $result = $this->publish($payload);
                    if($result === null) throw new RuntimeException($this->lastError ?: 'olap_publish_failed');
                    return $result;
                },
                olapConfig::stagingDir(),
                $this->app->config->db->prefix,
                null,
                fn(string $table): ?array => $this->unpublish($table)
            );
        }
        return $this->syncService;
    }

    private function syncRunner(): olapSyncRunner
    {
        return new olapSyncRunner($this->app->dao, $this->syncState(), $this->syncService(), null, $this->app->config->db->prefix);
    }

    private function syncLease(): olapSyncLease
    {
        return $this->syncLease ??= new olapSyncLease($this->app->dao, 7200);
    }

    private function syncOwner(): string
    {
        if($this->syncOwner !== '') return $this->syncOwner;
        $host = preg_replace('/[^A-Za-z0-9._-]/', '-', (string)gethostname());
        $node = preg_replace('/[^A-Za-z0-9._-]/', '-', (string)getenv('ZENTAO_NODE_ID'));
        $base = $node !== '' ? $node : $host;
        if($base === '') $base = 'node';
        $this->syncOwner = substr($base . '-' . getmypid() . '-' . bin2hex(random_bytes(4)), 0, 128);
        return $this->syncOwner;
    }

    private function binaryPath(): string
    {
        $name = PHP_OS_FAMILY === 'Windows' ? 'olap.exe' : 'olap';
        return $this->app->getBasePath() . 'bin' . DIRECTORY_SEPARATOR . $name;
    }

    private function retireExcludedTables(): void
    {
        $tables = olapSyncConfig::excludedTables();
        $hash   = hash('sha256', olapConfig::dataRoot() . "\n" . implode("\n", $tables));
        if($this->retiredExcludedHash === $hash) return;

        $marker = self::joinDataPath('retired-tables');
        if(is_file($marker) && trim((string)@file_get_contents($marker)) === $hash)
        {
            $this->retiredExcludedHash = $hash;
            return;
        }

        foreach($tables as $table)
        {
            if($this->unpublish($table) !== null) continue;
            throw new RuntimeException('olap_unpublish_failed: ' . $table . ': ' . $this->lastError);
        }
        if(@file_put_contents($marker, $hash . "\n", LOCK_EX) === false)
        {
            throw new RuntimeException('olap_retired_tables_marker_failed');
        }
        $this->retiredExcludedHash = $hash;
    }

    private static function joinDataPath(string $file): string
    {
        return rtrim(olapConfig::dataRoot(), '/\\') . DIRECTORY_SEPARATOR . $file;
    }

    private function restartManagerIfBinaryChanged(): void
    {
        $status = $this->managerStatus(2);
        if(isset($status['error']) || empty($status['startedAt'])) return;

        $startedAt = strtotime((string)$status['startedAt']);
        $binaryAt  = @filemtime($this->binaryPath());
        if($startedAt === false || $binaryAt === false || $binaryAt <= $startedAt + 1) return;

        $this->runJSONCommand(array('manager-stop'), 15);
        $deadline = microtime(true) + 5;
        while(microtime(true) < $deadline)
        {
            usleep(100000);
            $current = $this->managerStatus(1);
            if(isset($current['error'])) break;
        }
        $this->lastError = '';
    }
}
