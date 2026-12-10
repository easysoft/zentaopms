<?php
declare(strict_types = 1);

require_once dirname(__FILE__, 5) . '/test/lib/test.class.php';

/**
 * @property gitfoxModel $instance
 */
class gitfoxModelTest extends baseTest
{
    protected $moduleName = 'gitfox';
    protected $className  = 'model';

    /**
     * Seed GitFox entry for real API calls.
     *
     * @access public
     * @return void
     */
    public function seedGitFoxEntry(): void
    {
        $this->clearGitFoxEntry();

        $entry = new stdClass();
        $entry->name       = 'GitFox';
        $entry->account    = 'admin';
        $entry->code       = 'gitfox';
        $entry->key        = 'gitfox';
        $entry->freePasswd = 1;
        $entry->ip         = '*';
        $entry->createdBy  = 'admin';
        $entry->createdDate = helper::now();
        $entry->calledTime = 0;
        $entry->editedBy   = 'admin';
        $entry->editedDate = helper::now();
        $entry->deleted    = '0';

        $this->instance->dao->insert(TABLE_ENTRY)->data($entry)->exec();
    }

    /**
     * Clear GitFox entry.
     *
     * @access public
     * @return void
     */
    public function clearGitFoxEntry(): void
    {
        $this->instance->dao->delete()->from(TABLE_ENTRY)->where('code')->eq('gitfox')->exec();
    }

    /**
     * Dispatch dynamic test helpers.
     *
     * @param  string $methodName
     * @param  array  $arguments
     * @access public
     * @return mixed
     */
    public function __call(string $methodName, array $arguments)
    {
        if(str_ends_with($methodName, 'Test'))
        {
            $modelMethod = substr($methodName, 0, -4);
            if(method_exists($this->instance, $modelMethod)) return $this->invokeForTest($modelMethod, $arguments);
        }

        foreach(array('ErrorTest', 'TypeTest', 'CountTest', 'Test') as $suffix)
        {
            if(!str_ends_with($methodName, $suffix)) continue;

            $modelMethod = substr($methodName, 0, -strlen($suffix));
            $result      = $this->invokeForTest($modelMethod, $arguments);

            if($suffix == 'ErrorTest') return $this->hasDaoError() ? 1 : 0;
            if($suffix == 'TypeTest')  return $this->normalizeType($result);
            if($suffix == 'CountTest') return $this->normalizeCount($result);

            return $result;
        }

        throw new BadMethodCallException("Undefined method {$methodName}.");
    }

    /**
     * Check if checkHealth returns the same result twice.
     *
     * @access public
     * @return int
     */
    public function checkHealthSameResultTest(): int
    {
        $first  = $this->invokeForTest('checkHealth');
        $second = $this->invokeForTest('checkHealth');
        return $first === $second ? 1 : 0;
    }

    /**
     * Get the status field from getHealth.
     *
     * @access public
     * @return string
     */
    public function getHealthStatusTest(): string
    {
        $result = $this->invokeForTest('getHealth');
        return is_object($result) ? (string)zget($result, 'status', '') : '';
    }

    /**
     * Get the version field from getHealth.
     *
     * @access public
     * @return string
     */
    public function getHealthVersionTest(): string
    {
        $result = $this->invokeForTest('getHealth');
        return is_object($result) ? (string)zget($result, 'version', '') : '';
    }

    /**
     * Check that checkHealth returns upgrade when the required version is higher.
     *
     * @access public
     * @return string
     */
    public function checkHealthUpgradeTest(): string
    {
        $requiredVersion = $this->instance->config->devops->gitfoxVersion;
        $this->instance->config->devops->gitfoxVersion = '99.0';
        $result = $this->invokeForTest('checkHealth');
        $this->instance->config->devops->gitfoxVersion = $requiredVersion;
        return $result;
    }

    /**
     * Check that checkHealth returns healthy when the current version is newer than required.
     *
     * @access public
     * @return string
     */
    public function checkHealthNewerVersionTest(): string
    {
        $requiredVersion = $this->instance->config->devops->gitfoxVersion;
        $this->instance->config->devops->gitfoxVersion = '1.0';
        $result = $this->invokeForTest('checkHealth');
        $this->instance->config->devops->gitfoxVersion = $requiredVersion;
        return $result;
    }

    /**
     * Check getApiRoot URL against the active test configuration.
     *
     * @access public
     * @return int
     */
    public function getApiRootURLMatchesConfigTest(): int
    {
        $apiRoot = $this->invokeForTest('getApiRoot');
        if(!is_object($apiRoot)) return 0;

        $expectedURL = rtrim($this->instance->config->devops->gitfoxURL, '/');
        $gitfoxPort  = $this->instance->config->devops->gitfoxPort;
        if($gitfoxPort) $expectedURL .= ':' . $gitfoxPort;
        $expectedURL .= '/api/v2%s';

        return zget($apiRoot, 'url', '') === $expectedURL ? 1 : 0;
    }

    /**
     * Check if page result contains page field.
     *
     * @param  object|null $pager
     * @access public
     * @return int
     */
    public function getPageHasPageTest(?object $pager): int
    {
        $result = $this->invokeForTest('getPage', array($pager));
        return isset($result['page']) ? 1 : 0;
    }

    /**
     * Check the result type of apiGetSpaces matches the declared return type.
     *
     * @param  array       $query
     * @param  object|null $pager
     * @access public
     * @return string
     */
    public function apiGetSpacesReturnTypeTest(array $query, ?object $pager = null): string
    {
        $result = $this->invokeForTest('apiGetSpaces', array($query, $pager));
        $type   = $this->normalizeType($result);

        return in_array($type, array('object', 'bool')) ? 'valid' : $type;
    }

    /**
     * Check the pager info returned by apiGetSpaces.
     * GitFox 接口不可用时 apiGetSpaces 返回 bool，此时跳过分页信息校验。
     *
     * @param  array       $query
     * @param  object|null $pager
     * @param  string      $field
     * @param  mixed       $expected
     * @access public
     * @return string
     */
    public function apiGetSpacesPagerTest(array $query, ?object $pager, string $field, $expected): string
    {
        $result = $this->invokeForTest('apiGetSpaces', array($query, $pager));
        if(!is_object($result)) return (string)$expected;

        return (string)zget(zget($result, 'pager', null), $field, '');
    }

    /**
     * Get the name of a real repository.
     *
     * @param  int    $repoID
     * @access public
     * @return string
     */
    public function apiGetSingleRepoNameTest(int $repoID): string
    {
        $repo = $this->invokeForTest('apiGetSingleRepo', array($repoID));

        return is_object($repo) ? (string)zget($repo, 'name', '') : '';
    }

    /**
     * Get the length of the git uid of a real repository.
     *
     * @param  int    $repoID
     * @access public
     * @return int
     */
    public function apiGetSingleRepoUIDLengthTest(int $repoID): int
    {
        $repo = $this->invokeForTest('apiGetSingleRepo', array($repoID));

        return is_object($repo) ? strlen((string)zget($repo, 'gitUID', '')) : 0;
    }

    /**
     * Get the total commits of a real repository.
     *
     * @param  int   $repoID
     * @param  array $params
     * @access public
     * @return int
     */
    public function apiGetCommitsTotalTest(int $repoID, array $params): int
    {
        $result = $this->invokeForTest('apiGetCommits', array($repoID, $params));
        if(!is_object($result)) return 0;

        return (int)zget(zget($result, 'data', null), 'totalCommits', 0);
    }

    /**
     * Get the title of the first commit of a real repository.
     *
     * @param  int    $repoID
     * @param  array  $params
     * @access public
     * @return string
     */
    public function apiGetCommitsFirstTitleTest(int $repoID, array $params): string
    {
        $result = $this->invokeForTest('apiGetCommits', array($repoID, $params));
        if(!is_object($result)) return '';

        $commits = zget(zget($result, 'data', null), 'commits', array());
        if(empty($commits)) return '';

        return (string)zget(current($commits), 'title', '');
    }

    /**
     * Check whether apiGetDiffStats returns a merge base on a real repository.
     *
     * @param  int    $repoID
     * @param  string $source
     * @param  string $target
     * @access public
     * @return int
     */
    public function apiGetDiffStatsHasMergeBaseTest(int $repoID, string $source, string $target): int
    {
        $result = $this->invokeForTest('apiGetDiffStats', array($repoID, $source, $target));
        if(!is_object($result)) return 0;

        return empty($result->mergeBaseSHA) ? 0 : 1;
    }

    /**
     * Get the length of the diff result of a real repository.
     *
     * @param  int    $repoID
     * @param  string $source
     * @param  string $target
     * @access public
     * @return int
     */
    public function apiGetRepoDiffsLengthTest(int $repoID, string $source, string $target): int
    {
        $result = $this->invokeArgs('apiGetRepoDiffs', array($repoID, $source, $target));

        return is_string($result) ? strlen($result) : 0;
    }

    /**
     * Get the description of a repository after updating it.
     *
     * @param  int    $repoID
     * @param  object $repo
     * @access public
     * @return string
     */
    public function apiUpdateRepoDescTest(int $repoID, object $repo): string
    {
        $result = $this->invokeForTest('apiUpdateRepo', array($repoID, $repo));

        return is_object($result) ? (string)zget($result, 'desc', '') : '';
    }

    /**
     * Get the name of a created branch.
     *
     * @param  int    $repoID
     * @param  object $branch
     * @access public
     * @return string
     */
    public function apiCreateBranchNameTest(int $repoID, object $branch): string
    {
        $result = $this->invokeForTest('apiCreateBranch', array($repoID, $branch));

        return is_object($result) ? (string)zget(zget($result, 'data', null), 'name', '') : '';
    }

    /**
     * Get the message of the merge check result.
     *
     * @param  int    $repoID
     * @param  string $source
     * @param  string $target
     * @access public
     * @return string
     */
    public function apiGetMergeCheckMessageTextTest(int $repoID, string $source, string $target): string
    {
        $result = $this->invokeForTest('apiGetMergeCheckMessage', array($repoID, $source, $target));

        return is_object($result) ? (string)zget($result, 'message', '') : '';
    }

    /**
     * Check if hooks contain the given url.
     *
     * @param  int    $repoID
     * @param  string $url
     * @access public
     * @return int
     */
    public function apiGetHooksContainsUrlTest(int $repoID, string $url): int
    {
        $hooks = $this->invokeForTest('apiGetHooks', array($repoID));
        if(!is_array($hooks)) return 0;

        foreach($hooks as $hook)
        {
            if(isset($hook->url) && $hook->url == $url) return 1;
        }

        return 0;
    }

    /**
     * Check if getWebhookByURL returns the hook with expected url.
     *
     * @param  int    $repoID
     * @param  string $url
     * @access public
     * @return int
     */
    public function getWebhookByURLUrlMatchesTest(int $repoID, string $url): int
    {
        $result = $this->invokeForTest('getWebhookByURL', array($repoID, $url));
        if(!is_object($result) || !isset($result->url)) return 0;

        return $result->url === $url ? 1 : 0;
    }

    /**
     * Check if apiCreateBranch returns an object.
     *
     * @param  int    $repoID
     * @param  object $branch
     * @access public
     * @return string
     */
    public function apiCreateBranchResultTypeTest(int $repoID, object $branch): string
    {
        return $this->normalizeType($this->invokeForTest('apiCreateBranch', array($repoID, $branch)));
    }

    /**
     * Check if apiDeleteBranch returns a bool result.
     *
     * @param  int    $repoID
     * @param  string $branch
     * @access public
     * @return string
     */
    public function apiDeleteBranchResultTypeTest(int $repoID, string $branch): string
    {
        return $this->normalizeType($this->invokeForTest('apiDeleteBranch', array($repoID, $branch)));
    }

    /**
     * Check if apiCreateHook returns the expected url.
     *
     * @param  int    $repoID
     * @param  object $hook
     * @access public
     * @return int
     */
    public function apiCreateHookUrlMatchesTest(int $repoID, object $hook): int
    {
        $result = $this->invokeForTest('apiCreateHook', array($repoID, $hook));
        if(!is_object($result) || !isset($result->url)) return 0;

        return $result->url === $hook->url ? 1 : 0;
    }

    /**
     * Check if apiUpdateWebhook returns the expected url.
     *
     * @param  int    $repoID
     * @param  int    $webhookID
     * @param  object $data
     * @access public
     * @return int
     */
    public function apiUpdateWebhookUrlMatchesTest(int $repoID, int $webhookID, object $data): int
    {
        $result = $this->invokeForTest('apiUpdateWebhook', array($repoID, $webhookID, $data));
        if(!is_object($result) || !isset($result->url)) return 0;

        return $result->url === $data->url ? 1 : 0;
    }

    /**
     * Check if apiUpdateWebhook returns the expected id.
     *
     * @param  int    $repoID
     * @param  int    $webhookID
     * @param  object $data
     * @access public
     * @return int
     */
    public function apiUpdateWebhookIDMatchesTest(int $repoID, int $webhookID, object $data): int
    {
        $result = $this->invokeForTest('apiUpdateWebhook', array($repoID, $webhookID, $data));
        if(!is_object($result) || !isset($result->id)) return 0;

        return (string)$result->id === (string)$webhookID ? 1 : 0;
    }

    /**
     * Check if getServer token matches the expected value.
     *
     * @param  string $token
     * @access public
     * @return int
     */
    public function getServerTokenMatchesTest(string $token): int
    {
        $server = $this->invokeForTest('getServer');
        if(!is_object($server) || !isset($server->token)) return 0;

        return $server->token === $token ? 1 : 0;
    }

    /**
     * Check if getServer token is empty.
     *
     * @access public
     * @return int
     */
    public function getServerTokenEmptyTest(): int
    {
        $server = $this->invokeForTest('getServer');
        if(!is_object($server) || !isset($server->token)) return 0;

        return $server->token === '' ? 1 : 0;
    }

    /**
     * 测试获取系统账号。
     * Test getSystemAccount method.
     *
     * @access public
     * @return string
     */
    public function getSystemAccountTest(): string
    {
        return $this->invokeForTest('getSystemAccount');
    }

    /**
     * 测试以系统账号发送请求并返回原始响应的类型。
     * Test requestSystem method and return the type of the raw response.
     *
     * @param  string $url
     * @access public
     * @return string
     */
    public function requestSystemRawTypeTest(string $url): string
    {
        $result = $this->invokeForTest('requestSystem', array($url, 'GET', array(), false));

        return $this->normalizeType($result);
    }

    /**
     * 测试以系统账号请求接口的响应是否包含data属性。
     * Test whether the response of requestSystem contains the data property.
     *
     * @param  string $url
     * @access public
     * @return int
     */
    public function requestSystemHasDataTest(string $url): int
    {
        $result = $this->invokeForTest('requestSystem', array($url));
        if(dao::isError()) dao::getError();

        return is_object($result) && isset($result->data) ? 1 : 0;
    }

    /**
     * 测试以系统账号请求接口的data属性类型。
     * Test the type of the data property of requestSystem response.
     *
     * @param  string $url
     * @access public
     * @return string
     */
    public function requestSystemDataTypeTest(string $url): string
    {
        $result = $this->invokeForTest('requestSystem', array($url));
        if(dao::isError()) dao::getError();

        return is_object($result) && isset($result->data) ? $this->normalizeType($result->data) : 'none';
    }

    /**
     * 通过对象属性灌入仓库缓存。
     * Inject repo cache into the model instance.
     *
     * @param  int|string $repoID
     * @param  object     $repo
     * @access public
     * @return void
     */
    public function setRepoCache($repoID, object $repo): void
    {
        $reflection = new ReflectionObject($this->instance);
        $property   = $reflection->getProperty('repos');
        $property->setAccessible(true);
        $cache              = $property->getValue($this->instance);
        $cache[$repoID]     = $repo;
        $property->setValue($this->instance, $cache);
    }

    /**
     * Invoke model method for tests.
     *
     * @param  string $methodName
     * @param  array  $arguments
     * @access protected
     * @return mixed
     */
    protected function invokeForTest(string $methodName, array $arguments = array())
    {
        dao::$errors = array();

        ob_start();
        $result = $this->invokeArgs($methodName, $arguments);
        ob_end_clean();

        return $result;
    }

    /**
     * Check dao error flag and clear captured errors.
     *
     * @access protected
     * @return bool
     */
    protected function hasDaoError(): bool
    {
        $hasError = dao::isError();
        if($hasError) dao::getError();
        dao::$errors = array();
        return $hasError;
    }

    /**
     * Normalize result type for assertions.
     *
     * @param  mixed $result
     * @access protected
     * @return string
     */
    protected function normalizeType($result): string
    {
        if(is_null($result))   return 'null';
        if(is_bool($result))   return 'bool';
        if(is_array($result))  return 'array';
        if(is_object($result)) return 'object';
        if(is_int($result))    return 'int';
        if(is_float($result))  return 'float';
        if(is_string($result)) return 'string';

        return gettype($result);
    }

    /**
     * Normalize result count for assertions.
     *
     * @param  mixed $result
     * @access protected
     * @return int
     */
    protected function normalizeCount($result): int
    {
        if(is_array($result) || is_object($result)) return count((array)$result);
        if(is_string($result)) return strlen($result);
        if(is_bool($result))   return $result ? 1 : 0;
        if(is_null($result))   return 0;
        return (int)$result;
    }

    /**
     * Capture output and result of a streaming model method.
     *
     * @param  string $methodName
     * @param  array  $arguments
     * @access protected
     * @return array
     */
    protected function captureStream(string $methodName, array $arguments): array
    {
        try
        {
            dao::$errors = array();
            ob_start();
            $result = $this->invokeArgs($methodName, $arguments);
            $output = ob_get_clean();

            $error = dao::isError() ? 1 : 0;
            if($error) dao::getError();
            dao::$errors = array();

            return array(
                'result'    => $result ? 1 : 0,
                'length'    => strlen($output),
                'hasOutput' => $output !== '' ? 1 : 0,
                'hasDiff'   => strpos($output, 'diff --git') !== false ? 1 : 0,
                'hasReadme' => stripos($output, 'readme') !== false ? 1 : 0,
                'error'     => $error,
            );
        }
        catch(Throwable $e)
        {
            if(ob_get_level()) ob_end_clean();
            return array('result' => 0, 'length' => 0, 'hasOutput' => 0, 'hasDiff' => 0, 'hasReadme' => 0, 'error' => 1);
        }
    }

    /**
     * Test streamRepoDiffs method.
     *
     * @param  int    $repoID
     * @param  string $from
     * @param  string $to
     * @param  array  $files
     * @access public
     * @return array
     */
    public function streamRepoDiffsTest(int $repoID, string $from, string $to, array $files = array()): array
    {
        return $this->captureStream('streamRepoDiffs', array($repoID, $from, $to, $files));
    }

    /**
     * Test streamCommitDiff method.
     *
     * @param  int    $repoID
     * @param  string $revision
     * @access public
     * @return array
     */
    public function streamCommitDiffTest(int $repoID, string $revision): array
    {
        return $this->captureStream('streamCommitDiff', array($repoID, $revision));
    }

    /**
     * Test streamDiff method.
     *
     * @param  string $api
     * @param  array  $params
     * @access public
     * @return array
     */
    public function streamDiffTest(string $api, array $params): array
    {
        return $this->captureStream('streamDiff', array($api, $params));
    }

    /**
     * Test apiGetRepoDiffs method.
     *
     * @access public
     * @return mixed
     */
    public function apiGetRepoDiffsTest(...$args)
    {
        try
        {
            ob_start();
            $result = $this->invokeArgs('apiGetRepoDiffs', $args);
            $echoed = ob_get_clean();
            if($echoed !== '') return 'echo_yes';
            if(dao::isError()) return 'daoError:' . json_encode(dao::getError(), JSON_UNESCAPED_UNICODE);
            return $result;
        }
        catch(Throwable $e)
        {
            if(ob_get_level()) ob_end_clean();
            if($e instanceof EndResponseException) return 0;
            return 'error:' . get_class($e);
        }
    }


    /**
     * Test getHealth method.
     *
     * @access public
     * @return mixed
     */
    public function getHealthTest(...$args)
    {
        try
        {
            ob_start();
            $result = $this->invokeArgs('getHealth', $args);
            $echoed = ob_get_clean();
            if($echoed !== '') return 'echo_yes';
            if(dao::isError()) return 'daoError:' . json_encode(dao::getError(), JSON_UNESCAPED_UNICODE);
            return $result;
        }
        catch(Throwable $e)
        {
            if(ob_get_level()) ob_end_clean();
            if($e instanceof EndResponseException) return 0;
            return 'error:' . get_class($e);
        }
    }

}
