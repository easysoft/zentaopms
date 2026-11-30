<?php
declare(strict_types = 1);

require_once dirname(__FILE__, 5) . '/test/lib/test.class.php';

class testreportModelTest extends baseTest
{
    protected $moduleName = 'testreport';
    protected $className  = 'model';

    /**
     * 测试创建一个测试报告。
     * Test create a test report.
     *
     * @param  array        $param
     * @access public
     * @return array|object
     */
    public function createTest(array $param): array|object
    {
        $begin_date = date('Y-m-d');
        $end_date   = date('Y-m-d',strtotime("+7 day"));
        $builds     = '11';

        $testreport = new stdclass();
        $createFields = array('begin' => $begin_date, 'end' => $end_date, 'product' => '1', 'execution' => '101', 'tasks' => '1', 'objectID' => '1', 'objectType' => 'testtask', 'owner' => '', 'title' => '', 'report' => '', 'builds' => $builds, 'cases' => '');
        foreach($createFields as $field => $defaultValue) $testreport->{$field} = $defaultValue;
        foreach($param as $key => $value) $testreport->{$key} = $value;

        $reportID = $this->instance->create($testreport);
        if(dao::isError()) return dao::getError();
        $object = $this->instance->getByID($reportID);
        return $object;
    }

    /**
     * 测试更新一个测试报告。
     * Test update a test report.
     *
     * @param  int    $reportID
     * @param  array  $param
     * @access public
     * @return array|object
     */
    public function updateTest(int $reportID, array $param): array|object
    {
        $report = $oldReport = $this->instance->getByID($reportID);

        $begin_date = $report->begin;
        $end_date   = $report->end;
        $builds     = $report->builds;

        $createFields = array('begin' => $begin_date, 'end' => $end_date, 'product' => $report->product, 'execution' => $report->execution, 'tasks' => $report->tasks, 'objectID' => $report->objectID, 'objectType' => $report->objectType, 'owner' => '', 'title' => '', 'report' => '', 'builds' => $builds, 'cases' => '');
        foreach($createFields as $field => $defaultValue) $report->{$field} = $defaultValue;
        foreach($param as $key => $value) $report->{$key} = $value;

        unset($report->files);
        unset($oldReport->files);
        $this->instance->update($report, $oldReport);

        if(dao::isError()) return dao::getError();

        $object = $this->instance->getByID($reportID);
        return $object;
    }

    /**
     * 测试通过 id 获取测试报告。
     * Test get report by id.
     *
     * @param  int          $reportID
     * @access public
     * @return array|object|false
     */
    public function getByIdTest(int $reportID): array|object|false
    {
        $object = $this->instance->getById($reportID);

        if(dao::isError()) return dao::getError();

        return $object;
    }

    /**
     * 测试检查测试报告权限。
     * Test check report privilege.
     *
     * @param  int  $reportID
     * @param  bool $allowDeleted
     * @access public
     * @return bool
     */
    public function checkPrivTest(int $reportID, bool $allowDeleted = false): bool
    {
        $report = $this->instance->getById($reportID);
        return $report && $this->instance->checkPriv($report, $allowDeleted);
    }

    /**
     * 测试获取测试报告列表。
     * Test get report list.
     *
     * @param  int    $objectID
     * @param  string $objectType
     * @param  int    $extra
     * @param  string $orderBy
     * @param  object $pager
     * @access public
     * @return array|string
     */
    public function getListTest(int $objectID, string $objectType, int $extra = 0, string $orderBy = 'id_desc', ?object $pager = null): array|string
    {
        $objects = $this->instance->getList($objectID, $objectType, $extra, '', 0, $orderBy, $pager);

        if(dao::isError()) return dao::getError();

        return implode(',', array_keys($objects));
    }

    /**
     * 测试获取测试单的用例。
     * Test get task cases.
     *
     * @param  int    $taskID
     * @param  int    $reportID
     * @param  string $idList
     * @param  object $pager
     * @access public
     * @return array
     */
    public function getTaskCasesTest(int $taskID, int $reportID, string $idList = '', ?object $pager = null): array
    {
        $tasks   = $taskID ? array($taskID => $taskID) : array();
        $report  = $this->instance->getByID($reportID);
        $objects = $this->instance->getTaskCases($tasks, $report->begin, $report->end, $idList, $pager);
        if(dao::isError()) return dao::getError();

        return $objects;
    }

     /**
     * 测试获取测试报告的 caseID 列表。
     * Get case id list.
     *
     * @param  int    $reportID
     * @access public
     * @return array
     */
    public function getCaseIdListTest(int $reportID): array
    {
        $objects = $this->instance->getCaseIdList($reportID);

        if(dao::isError()) return dao::getError();

        return $objects;
    }

   /**
     * 获取报告的概况。
     * Get result summary.
     *
     * @param  int          $taskID
     * @param  int          $reportID
     * @access public
     * @return string|array
     */
    public function getResultSummaryTest(int $taskID, int $reportID): array|string
    {
        $tasks  = $taskID ? $this->instance->loadModel('testtask')->getByList((array)$taskID) : array();
        $report = $this->instance->getByID($reportID);
        $cases  = $this->instance->getTaskCases($tasks, $report->begin, $report->end);

        $resultSummary = $this->instance->getResultSummary($tasks, $cases, $report->begin, $report->end);

        if(dao::isError()) return dao::getError();

        return $resultSummary;
    }

    /**
     * 测试为测试报告获取用例执行结果。
     * Get per run result for testreport.
     *
     * @param  string       $taskIdList
     * @param  int          $reportID
     * @access public
     * @return string|array
     */
    public function getPerCaseResult4ReportTest(string $taskIdList, int $reportID): string|array
    {
        $tasks  = $taskIdList ? $this->instance->loadModel('testtask')->getByList(explode(',', $taskIdList)) : array();
        $report = $this->instance->getByID($reportID);

        $objects = $this->instance->getPerCaseResult4Report($tasks, explode(',', $report->cases), $report->begin, $report->end);

        if(dao::isError()) return dao::getError();

        krsort($objects);
        $return = '';
        foreach($objects as $object) $return .= "{$object->name}:{$object->value},";
        return trim($return, ',');
    }

    /**
     * 测试获取测试报告的用例执行者。
     * Get per case runner for testreport.
     *
     * @param  string       $taskIdList
     * @param  int          $reportID
     * @access public
     * @return string|array
     */
    public function getPerCaseRunner4ReportTest(string $taskIdList, int $reportID): string|array
    {
        $tasks   = $taskIdList ? $this->instance->loadModel('testtask')->getByList(explode(',', $taskIdList)) : array();
        $report  = $this->instance->getByID($reportID);
        $objects = $this->instance->getPerCaseRunner4Report($tasks, $report->cases, $report->begin, $report->end);

        if(dao::isError()) return dao::getError();

        $return = '';
        ksort($objects);
        foreach($objects as $object) $return .= "{$object->name}:{$object->value},";
        return trim($return, ',');
    }

    /**
     * 测试获取测试报告的 bugs。
     * Get bugs for test.
     *
     * @param  array              $buildIdList
     * @param  int                $product
     * @param  int                $taskID
     * @param  string             $type
     * @access public
     * @return array|string|false
     */
    public function getBugs4TestTest(array $buildIdList, int $productID, int $taskID, string $type = 'build'): array|string|false
    {
        $task    = $this->instance->loadModel('testtask')->getByID($taskID);
        $builds  = $this->instance->loadModel('build')->getByList($buildIdList);
        if(empty($builds)) $builds = false;
        $objects = $this->instance->getBugs4Test($builds, $productID, $task->begin, $task->end, $type);

        if(dao::isError()) return dao::getError();

        return $objects ? implode(',', array_keys($objects)) : '';
    }

    /**
     * 测试获取测试报告的需求。
     * Get stories for test
     *
     * @param  string             $buildIdList
     * @param  array  $builds
     * @return array|string|false
     */
    public function getStories4TestTest(string $buildIdList): array|string|false
    {
        $builds  = $this->instance->loadModel('build')->getByList(explode(',', $buildIdList));
        $objects = $this->instance->getStories4Test($builds);

        if(dao::isError()) return dao::getError();

        return implode(',', array_keys($objects));
    }

    /**
     * 测试获取测试报告键对。
     * Test get pairs.
     *
     * @param  int          $productID
     * @param  int          $appendID
     * @access public
     * @return array|string
     */
    public function getPairsTest(int $productID = 0, int $appendID = 0): array|string
    {
        $objects = $this->instance->getPairs($productID, $appendID);
        if(dao::isError()) return dao::getError();
        return implode(',', array_keys($objects));
    }

    /**
     * 测试判断操作是否可以点击。
     * Test judge an action is clickable or not.
     *
     * @param  object     $report
     * @param  string     $action
     * @access public
     * @return int|array
     */
    public function isClickableTest(object $report, string $action): int|array
    {
        $isClickable = $this->instance->isClickable($report, $action);
        if(dao::isError()) return dao::getError();
        return $isClickable ? 1 : 0;
    }

    /**
     * Test getChildBuilds method.
     *
     * @param  array $buildIdList
     * @access public
     * @return array|string
     */
    public function getChildBuildsTest(array $buildIdList): array|string
    {
        $builds = $this->instance->loadModel('build')->getByList($buildIdList);
        $childBuilds = $this->instance->getChildBuilds($builds);

        if(dao::isError()) return dao::getError();

        if(empty($childBuilds)) return '';

        $result = array();
        foreach($childBuilds as $childBuild)
        {
            $result[] = $childBuild->id . ':' . $childBuild->name;
        }

        return implode(',', $result);
    }

    /**
     * Test buildTestreportSearchForm method.
     *
     * @param  int    $objectID
     * @param  string $objectType
     * @param  int    $queryID
     * @param  string $actionURL
     * @param  bool   $cacheSearchFunc
     * @access public
     * @return object|string
     */
    public function buildTestreportSearchFormTest(int $objectID = 0, string $objectType = 'product', int $queryID = 0, string $actionURL = '', bool $cacheSearchFunc = true): object|string
    {
        $searchConfig = $this->instance->buildTestreportSearchForm($objectID, $objectType, $queryID, $actionURL, $cacheSearchFunc);
        if(dao::isError()) return dao::getError();

        $result = new stdclass();
        $result->module             = $searchConfig['module'];
        $result->hasProductField    = isset($searchConfig['fields']['product']) ? 1 : 0;
        $result->hasProjectField    = isset($searchConfig['fields']['project']) ? 1 : 0;
        $result->hasExecutionField  = isset($searchConfig['fields']['execution']) ? 1 : 0;
        $result->hasTitleParam      = isset($searchConfig['params']['title']) ? 1 : 0;

        return $result;
    }
}
