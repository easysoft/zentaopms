<?php
declare(strict_types = 1);

require_once dirname(__FILE__, 5) . '/test/lib/test.class.php';

class upgradeModelTest extends baseTest
{
    protected $moduleName = 'upgrade';
    protected $className  = 'model';

    /**
     * 测试获取升级版本。
     * Test get update version.
     *
     * @param  string $openVersion
     * @param  string $fromEdition
     * @access public
     * @return string
     */
    public function getVersionsToUpdateTest(string $openVersion, string $fromEdition): string
    {
        $versions = $this->instance->getVersionsToUpdate($openVersion, $fromEdition);
        $return   = '';
        foreach($versions[$openVersion] as $edition => $version)
        {
            $versionList = empty($version) ? '0' : implode(',', $version);
            $return     .= "{$edition}:{$versionList};";
        }
        return trim($return, ';');
    }

    /**
     * 测试获取GitFox升级版本。
     * Test get GitFox versions to update.
     *
     * @param  string     $fromVersion
     * @param  string     $toVersion
     * @param  array|null $gitfoxVersions
     * @param  array|null  $openVersions
     * @param  string|null $targetGitfoxVersion
     * @param  string|null $targetVersion
     * @access public
     * @return string
     */
    public function getGitfoxVersionsToUpdateTest(string $fromVersion, string $toVersion, ?array $gitfoxVersions = null, ?array $openVersions = null, ?string $targetGitfoxVersion = null, ?string $targetVersion = null): string
    {
        $oldGitfoxVersions       = $this->instance->config->upgrade->gitfoxVersion;
        $oldOpenVersions         = $this->instance->lang->upgrade->fromVersions;
        $hasTargetGitfoxVersion  = property_exists($this->instance->config, 'gitfoxVersion');
        $oldTargetGitfoxVersion  = $hasTargetGitfoxVersion ? $this->instance->config->gitfoxVersion : null;
        $oldTargetVersion        = $this->instance->config->version;

        if($gitfoxVersions !== null)       $this->instance->config->upgrade->gitfoxVersion = $gitfoxVersions;
        if($openVersions !== null)         $this->instance->lang->upgrade->fromVersions   = $openVersions;
        if($targetGitfoxVersion !== null)  $this->instance->config->gitfoxVersion         = $targetGitfoxVersion;
        if($targetVersion !== null)        $this->instance->config->version               = $targetVersion;

        $versions = $this->instance->getGitfoxVersionsToUpdate($fromVersion, $toVersion);

        $this->instance->config->upgrade->gitfoxVersion = $oldGitfoxVersions;
        $this->instance->lang->upgrade->fromVersions   = $oldOpenVersions;
        $this->instance->config->version               = $oldTargetVersion;
        if($hasTargetGitfoxVersion) $this->instance->config->gitfoxVersion = $oldTargetGitfoxVersion;
        else unset($this->instance->config->gitfoxVersion);
        return implode(',', array_keys($versions));
    }

    /**
     * __call魔术方法，如果比较简单的方法可以直接调用，不需要单独写方法。
     * __call magic method, if the method is simple, you can call it directly, no need to write a method.
     *
     * @param  string $method
     * @param  array  $args
     * @access public
     * @return mixed
     */
    public function __call(string $method, array $args): mixed
    {
        return call_user_func_array(array($this->instance, $method), $args);
    }

    /**
     * 测试通过版本号获取产品版本类型。
     * Test get edition by version.
     *
     * @param  string $version
     * @access public
     * @return string
     */
    public function getEditionByVersionTest(string $version): string
    {
        return $this->instance->getEditionByVersion($version);
    }

    /**
     * 测试获取开源版版本。
     * Test get open version.
     *
     * @param  string $version
     * @access public
     * @return string
     */
    public function getOpenVersionTest(string $version): string
    {
        return $this->instance->getOpenVersion($version);
    }

    /**
     * 测试打开UR开关。
     * Test set UR switch status.
     *
     * @param  string $version
     * @access public
     * @return bool
     */
    public function setURSwitchStatusTest(string $version): bool
    {
        $this->instance->fromVersion = $version;
        return $this->instance->setURSwitchStatus();
    }

    /**
     * 测试处理devOps上线步骤的历史记录。
     * Test process deploy step action.
     *
     * @param  int deployStepID
     * @access public
     * @return object|false
     */
    public function processDeployStepActionTest(int $deployStepID): object|false
    {
        $this->instance->processDeployStepAction();

        global $tester;
        return $tester->dao->select('*')->from(TABLE_ACTION)->where('objectID')->eq($deployStepID)->andWhere('objectType')->eq('deploystep')->fetch();
    }

    /**
     * 测试删除补丁记录。
     * Test delete patch records.
     *
     * @access public
     * @return int
     */
    public function deletePatchTest(): int
    {
        $this->instance->deletePatch();
        global $tester;
        return $tester->dao->select('count(1) as count')->from(TABLE_EXTENSION)->where('type')->eq('patch')->orWhere('code')->in('zentaopatch,patch')->fetch('count');
    }

    /**
     * 测试获取升级 sql 文件路径。
     * Test get the upgrade sql file.
     *
     * @param  string $version
     * @access public
     * @return string
     */
    public function getUpgradeFileTest(string $version): string
    {
        $filepath = $this->instance->getUpgradeFile($version);
        global $tester;
        return str_replace($tester->app->getAppRoot() . 'db' . DS, '', $filepath);
    }

    /**
     * 测试获取项目集下的项目键值对。
     * Test get the project of the program it belongs to.
     *
     * @param  int    $programID
     * @access public
     * @return string
     */
    public function getProjectPairsByProgramTest(int $programID): string
    {
        $projects = $this->instance->getProjectPairsByProgram($programID);
        $return = '';
        foreach($projects as $projectID => $projectName) $return .= "{$projectID}:{$projectName};";
        return trim($return, ';');
    }

    /**
     * 测试将 sql 文件解析为 sql 语句。
     * Test parse sql file to sqls.
     *
     * @param  string $version
     * @access public
     * @return string
     */
    public function parseToSqlsTest(string $version): string
    {
        $sqlFile = $this->instance->getUpgradeFile($version);
        $sqls    = $this->instance->parseToSqls($sqlFile);
        return substr($sqls[0], 0, 30);
    }

    /**
     * 测试将 sql 文件解析为 sql 语句。
     * Test parse sql file to sqls.
     *
     * @access public
     * @return string
     */
    public function addORPrivTest(): string
    {
        $this->instance->addORPriv();

        global $tester;
        $groups     = $tester->dao->select('count(1) as count')->from(TABLE_GROUP)->fetch('count');
        $groupPrivs = $tester->dao->select('count(1) as count')->from(TABLE_GROUPPRIV)->fetch('count');
        return "groups:{$groups},groupPrivs:{$groupPrivs}";
    }

    /**
     * 测试判断是否出现错误。
     * Test judge any error occurs.
     *
     * @param  array  $errors
     * @access public
     * @return bool
     */
    public function isErrorTest(array $errors): bool
    {
        $this->instance::$errors = $errors;
        return $this->instance->isError();
    }

    /**
     * 测试获取升级时的错误。
     * Test get errors during the upgrading.
     *
     * @param  array  $errors
     * @access public
     * @return string
     */
    public function getErrorTest(array $errors): string
    {
        $this->instance::$errors = $errors;
        $return = $this->instance->getError();
        return implode(',', $return);
    }

    /**
     * 测试添加升级错误信息。
     * Test add upgrade error.
     *
     * @param  array  $messages
     * @access public
     * @return string
     */
    public function addErrorTest(array $messages): string
    {
        upgradeModel::$errors = array();
        foreach($messages as $message) $this->instance->addError($message);

        return implode(',', upgradeModel::$errors);
    }

    /**
     * 测试添加升级错误信息后的错误数量。
     * Test the error count after adding upgrade errors.
     *
     * @param  array  $messages
     * @access public
     * @return int
     */
    public function addErrorCountTest(array $messages): int
    {
        upgradeModel::$errors = array();
        foreach($messages as $message) $this->instance->addError($message);

        return count(upgradeModel::$errors);
    }

    /**
     * 测试获取升级来源版本类型。
     * Test get upgrade from edition.
     *
     * @param  string $version
     * @param  string $edition
     * @access public
     * @return string
     */
    public function getUpgradeFromEditionTest(string $version, string $edition = ''): string
    {
        global $config;

        $oldEdition = $config->edition;
        if($edition) $config->edition = $edition;

        $result = $this->instance->getUpgradeFromEdition($version);

        $config->edition = $oldEdition;
        return $result;
    }

    /**
     * 测试获取升级时需要执行的其他方法。
     * Test get the other methods of upgrading.
     *
     * @param  string $fromEdition
     * @param  string $edition
     * @access public
     * @return string
     */
    public function getOtherMethodsTest(string $fromEdition, string $edition): string
    {
        global $config;

        $oldEdition = $config->edition;
        $config->edition = $edition;

        $methods = $this->instance->getOtherMethods($fromEdition);

        $config->edition = $oldEdition;
        return implode(',', array_keys($methods));
    }

    /**
     * 测试获取确认 SQL 内容的长度。
     * Test the length of the confirm SQL content.
     *
     * @param  string $fromVersion
     * @access public
     * @return int
     */
    public function getConfirmLengthTest(string $fromVersion): int
    {
        return strlen($this->instance->getConfirm($fromVersion));
    }

    /**
     * 测试确认 SQL 内容是否包含指定内容。
     * Test whether the confirm SQL content contains the given string.
     *
     * @param  string $fromVersion
     * @param  string $needle
     * @access public
     * @return int
     */
    public function getConfirmContainsTest(string $fromVersion, string $needle): int
    {
        return strpos($this->instance->getConfirm($fromVersion), $needle) !== false ? 1 : 0;
    }

    /**
     * 测试确认SQL是否包含GitFox迁移内容。
     * Test whether confirm SQL contains GitFox migration content.
     *
     * @access public
     * @return int
     */
    public function getConfirmGitfoxContainsTest(): int
    {
        global $config;

        $oldVersion        = $config->version;
        $oldGitfoxVersions = $config->upgrade->gitfoxVersion;
        $oldOpenVersions   = $this->instance->lang->upgrade->fromVersions;
        $sqlFile           = $this->instance->getUpgradeFile('gitfox99.1');
        if(file_exists($sqlFile)) return 0;

        try
        {
            file_put_contents($sqlFile, "SELECT 'GITFOX_CONFIRM_MARKER';\n");
            $config->version = 'gitfox99.2';
            $config->upgrade->gitfoxVersion = array('gitfox99_1' => '22_7', 'gitfox99_2' => '22_7');
            $this->instance->lang->upgrade->fromVersions = array('22_7' => '22.7');

            return strpos($this->instance->getConfirm('gitfox99_1'), 'GITFOX_CONFIRM_MARKER') !== false ? 1 : 0;
        }
        finally
        {
            if(file_exists($sqlFile)) unlink($sqlFile);
            $config->version = $oldVersion;
            $config->upgrade->gitfoxVersion = $oldGitfoxVersions;
            $this->instance->lang->upgrade->fromVersions = $oldOpenVersions;
        }
    }

    /**
     * 测试执行升级。
     * Test execute upgrade.
     *
     * @param  string $fromVersion
     * @param  string $toVersion
     * @param  string $version
     * @param  string $installedVersion
     * @access public
     * @return string
     */
    public function executeUpgradeTest(string $fromVersion, string $toVersion, string $version, string $installedVersion): string
    {
        global $config;

        $oldVersion          = $config->version;
        $oldInstalledVersion = isset($config->installedVersion) ? $config->installedVersion : '';
        $oldErrors           = upgradeModel::$errors;

        $config->version          = $version;
        $config->installedVersion = $installedVersion;
        upgradeModel::$errors     = array();

        $result = $this->instance->execute($fromVersion, $toVersion);

        $config->version          = $oldVersion;
        $config->installedVersion = $oldInstalledVersion;
        upgradeModel::$errors     = $oldErrors;

        return $result ? '1' : '0';
    }

    /**
     * 测试执行缺失SQL文件的GitFox升级。
     * Test GitFox upgrade with a missing SQL file.
     *
     * @access public
     * @return int
     */
    public function executeGitfoxUpgradesMissingFileTest(): int
    {
        $oldGitfoxVersions = $this->instance->config->upgrade->gitfoxVersion;
        $oldOpenVersions   = $this->instance->lang->upgrade->fromVersions;

        try
        {
            $this->instance->config->upgrade->gitfoxVersion = array('gitfox99_1' => '22_7', 'gitfox99_2' => '22_7');
            $this->instance->lang->upgrade->fromVersions   = array('22_7' => '22.7');
            return $this->instance->executeGitfoxUpgrades('gitfox99_1', 'gitfox99_2') ? 1 : 0;
        }
        finally
        {
            $this->instance->config->upgrade->gitfoxVersion = $oldGitfoxVersions;
            $this->instance->lang->upgrade->fromVersions   = $oldOpenVersions;
        }
    }

    /**
     * 测试执行升级后记录的错误信息。
     * Test the errors after executing upgrade.
     *
     * @param  string $fromVersion
     * @param  string $toVersion
     * @param  string $version
     * @param  string $installedVersion
     * @access public
     * @return string
     */
    public function executeUpgradeErrorTest(string $fromVersion, string $toVersion, string $version, string $installedVersion): string
    {
        global $config;

        $oldVersion          = $config->version;
        $oldInstalledVersion = isset($config->installedVersion) ? $config->installedVersion : '';
        $oldErrors           = upgradeModel::$errors;

        $config->version          = $version;
        $config->installedVersion = $installedVersion;
        upgradeModel::$errors     = array();

        $this->instance->execute($fromVersion, $toVersion);
        $errors = upgradeModel::$errors;

        $config->version          = $oldVersion;
        $config->installedVersion = $oldInstalledVersion;
        upgradeModel::$errors     = $oldErrors;

        return implode(',', $errors);
    }

    /**
     * 测试检查流程。
     * Test check weither process or not.
     *
     * @param  string $installedVersion
     * @param  string $systemMode
     * @access public
     * @return string
     */
    public function checkProcessTest(string $installedVersion, string $systemMode, string $processKey = ''): string
    {
        global $tester;
        $tester->config->installedVersion = $installedVersion;
        $tester->config->systemMode       = $systemMode;
        $process = $this->instance->checkProcess();
        if($processKey) return isset($process[$processKey]) ? '1' : '0';

        $return  = '';
        foreach($process as $key => $value) $return .= "{$key}:{$value};";
        return trim($return, ';');
    }

    /**
     * 测试更新BI相关zt_pivot表的sql字段。
     * Update BI SQL for 18.4.stable new function: dataview model.php checkUniColumn().
     *
     * @param  int    $pivotID
     * @param  string $errorValue
     * @param  string $rightValue
     * @param  string $testField
     * @access public
     * @return bool
     */
    public function updateBISQLTest(int $pivotID, string $errorValue, string $rightValue, string $testField): bool
    {
        global $tester;

        /* Init pivot table data. */
        $pivotSqlFile = $tester->app->getAppRoot() . 'test' . DS . 'data' . DS . 'pivot.sql';
        $pivotSQLs     = explode(";", file_get_contents($pivotSqlFile));
        $tester->dao->delete()->from(TABLE_PIVOT)->exec();
        foreach($pivotSQLs as $pivotSQL) if(trim($pivotSQL)) $tester->dbh->exec($pivotSQL);

        $tester->dao->update(TABLE_PIVOT)->set('sql')->eq($errorValue)->where('id')->eq($pivotID)->exec();
        $this->instance->updateBISQL();

        $pivot = $tester->dao->select('*')->from(TABLE_PIVOT)->where('id')->eq($pivotID)->fetch();
        return $pivot->$testField == $rightValue;
    }

    /**
     * 测试初始化用户视图。
     * Test initialize user view.
     *
     * @access public
     * @return int
     */
    public function initUserViewTest(): int
    {
        $this->instance->initUserView();
        global $tester;
        return $tester->dao->select('count(1) as count')->from(TABLE_USERVIEW)->fetch('count');
    }

    /**
     * 测试存储日志。
     * Test save logs.
     *
     * @param  string $log
     * @access public
     * @return string
     */
    public function saveLogsTest(string $log): string
    {
        $this->instance->saveLogs($log);
        $logFile = $this->getLogFile();
        $lines = file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $event = $lines ? json_decode(end($lines), true) : null;
        return is_array($event) ? (string)$event['message'] : '';
    }

    /**
     * 测试设置项目集默认权限。
     * Test set program default priv.
     *
     * @access public
     * @return bool
     */
    public function setDefaultPrivTest(): bool
    {
        $this->instance->setDefaultPriv();
        return true;
    }

    /**
     * 测试更新透视表的阶段。
     * Test update pivot stage.
     *
     * @param  array $changeFields
     * @access public
     * @return void
     */
    public function updatePivotStageTest(array $changeFields)
    {
        global $tester;

        /* Init pivot table data. */
        $pivotSqlFile = $tester->app->getAppRoot() . 'test' . DS . 'data' . DS . 'pivot.sql';
        $pivotSQLs    = explode(";", file_get_contents($pivotSqlFile));
        $tester->dao->delete()->from(TABLE_PIVOT)->exec();
        foreach($pivotSQLs as $pivotSQL) if(trim($pivotSQL)) $tester->dbh->exec($pivotSQL);

        $tester->dao->update(TABLE_PIVOT)->data($changeFields)->where('id')->eq($changeFields['id'])->exec();

        $this->instance->updatePivotStage();

        $afterUpdatePivot = $tester->dao->select('*')->from(TABLE_PIVOT)->where('id')->eq($changeFields['id'])->fetch();
        return $afterUpdatePivot;
    }

    /**
     * 测试获取自定义的模块。
     * Test get custom modules.
     *
     * @param  array  $allModules
     * @access public
     * @return string
     */
    public function getCustomModulesTest(array $allModules): string
    {
        $return = $this->instance->getCustomModules($allModules);
        return implode(',', $return);
    }

    /**
     * 测试为用户故事添加创建动作。
     * Test add create action for story.
     *
     * @param  string $version
     * @access public
     * @return void
     */
    public function addCreateAction4StoryTest(string $version): void
    {
        $this->instance->fromVersion = $version;
        $this->instance->addCreateAction4Story();
    }

    /**
     * 测试更新透视表中字段的类型。
     * Test update pivot fields type.
     *
     * @access public
     * @return bool
     */
    public function updatePivotFieldsTypeTest(int $pivotID, array $changeFields, array $rightValue): bool
    {
        global $tester;

        /* Init pivot table data. */
        $pivotSqlFile = $tester->app->getAppRoot() . 'test' . DS . 'data' . DS . 'pivot.sql';
        $pivotSQLs    = explode(";", file_get_contents($pivotSqlFile));
        $tester->dao->delete()->from(TABLE_PIVOT)->exec();
        foreach($pivotSQLs as $pivotSQL) if(trim($pivotSQL)) $tester->dbh->exec($pivotSQL);

        $tester->dao->update(TABLE_PIVOT)->data($changeFields)->where('id')->eq($pivotID)->exec();

        $this->instance->updatePivotFieldsType();

        $afterUpdatePivot = $tester->dao->select('*')->from(TABLE_PIVOT)->where('id')->eq($pivotID)->fetch();

        $result = $afterUpdatePivot->fields == $rightValue[$pivotID]['fields'];
        if(isset($rightValue[$pivotID]['langs'])) $result = $afterUpdatePivot->langs == $rightValue[$pivotID]['langs'];
        return  $result;
    }

    /**
     * 测试为项目创建项目主库。
     * Test create doc lib for project.
     *
     * @param  object  $project
     * @access public
     * @return object
     */
    public function createProjectDocLibTest(int $projectID): object
    {
         global $tester;
         $project = $tester->loadModel('project')->getByID($projectID);
         $this->instance->createProjectDocLib($project);

         return $tester->dao->select('*')->from(TABLE_DOCLIB)->where('project')->eq($projectID)->fetch();
    }

    /**
     * 测试更新在编辑器中的文件 objectID。
     * Test update file objectID in editor.
     *
     * @param  string $type
     * @param  int    $lastID
     * @access public
     * @return string
     */
    public function updateFileObjectIDTest(string $type, int $lastID): object
    {
        global $tester;
        $tester->dao->update(TABLE_FILE)->set('extra')->eq('editor')->exec();

        $result = $this->instance->updateFileObjectID($type, $lastID);

        $return = new stdclass();
        foreach($result as $key => $value) $return->$key = $value;
        $files = $tester->dao->select('id')->from(TABLE_FILE)->where('extra')->eq('editor')->beginIF($type != '' && $type != 'comment')->andWhere('objectType')->eq($type)->fi()->fetchPairs();
        $return->files = implode(',', $files);
        return $return;
    }

    /**
     * 测试更新文件对象。
     * Test update file objects.
     *
     * @param  string $type
     * @param  int    $lastID
     * @param  int    $limit
     * @access public
     * @return string
     */
    public function updateFileObjectsTest(string $type, int $lastID, int $limit): string
    {
        global $tester;
        $tester->dao->update(TABLE_FILE)->set('extra')->eq('editor')->exec();

        list($objectCount, $lastID) = $this->instance->updateFileObjects($type, $lastID, $limit);

        $files = $tester->dao->select('id')->from(TABLE_FILE)->where('objectType')->eq($type)->andWhere('extra')->eq('editor')->fetchPairs();

        return "count:{$objectCount},lastID:{$lastID},fileID:" . implode(',', $files);
    }

    /**
     * 测试获取没有合并的产品的数量。
     * Get no merged product count test.
     *
     * @access public
     * @return int
     */
    public function getNoMergedProductCountTest(): int
    {
        return $this->instance->getNoMergedProductCount();
    }

    /**
     * 测试计算项目、产品、迭代的成员。
     * Test compute project, product and sprint members.
     *
     * @param  bool   $execute
     * @param  int    $objectID
     * @param  string $objectType
     * @access public
     * @return string
     */
    public function computeObjectMembersTest(bool $execute = false, int $objectID = 0, string $objectType = ''): string
    {
        if($execute) $this->instance->computeObjectMembers();
        $return = '';
        if($objectID && $objectType)
        {
            global $tester;
            $acls  = $tester->dao->select('account')->from(TABLE_ACL)->where('objectType')->eq($objectType)->andWhere('objectID')->eq($objectID)->fetchPairs();
            $teams = $tester->dao->select('account')->from(TABLE_TEAM)->where('type')->eq($objectType)->andWhere('root')->eq($objectID)->fetchPairs();
            $return = 'acls:' . implode(',', $acls) . ';' . 'teams:' . implode(',', $teams);
        }
        return $return;
    }

    /**
     * 测试获取没有合并的迭代的数量。
     * Get no merged sprint count test.
     *
     * @access public
     * @return int
     */
    public function getNoMergedSprintCountTest(): int
    {
        return $this->instance->getNoMergedSprintCount();
    }

    /**
     * 测试计算产品的 acl。
     * Test compute product acl.
     *
     * @param  array      $productIdList
     * @param  int        $programID
     * @param  int|object $lineID
     * @access public
     * @return string
     */
    public function computeProductAclTest(array $productIdList = array(), int $programID = 0, int|object $lineID = null): string
    {
        $this->instance->computeProductAcl($productIdList, $programID, $lineID);

        global $tester;
        $return = '';
        $products = $tester->dao->select('id,program,acl,line')->from(TABLE_PRODUCT)->where('id')->in($productIdList)->fetchAll();
        foreach($products as $product) $return .= "{$product->id}:{$product->program},{$product->acl},{$product->line}; ";
        return $return;
    }

    /**
     * 测试将历史的项目作为执行升级。
     * Test historical projects are upgraded by execution.
     *
     * @param  int    $programID
     * @access public
     * @return array
     */
    public function upgradeInExecutionModeTest(int $programID): array
    {
        $_POST['projectType'] = 'execution';

        $this->instance->upgradeInExecutionMode($programID);

        global $tester;
        return $tester->dao->select('*')->from(TABLE_PROJECT)->fetchAll('id');
    }

    /**
     * 测试创建一个项目。
     * Test create a project.
     *
     * @param  int           $programID
     * @param  object        $data
     * @access public
     * @return string|array
     */
    public function createProjectTest(int $programID = 0, ?object $data = null): string|array
    {
        $projectID = $this->instance->createProject($programID, $data);
        if(dao::isError()) return dao::getError();
        global $tester;
        $actionCount = $tester->dao->select('count(1) as count')->from(TABLE_ACTION)->where('objectType')->eq('project')->andWhere('objectID')->eq($projectID)->fetch('count');
        $project     = $tester->dao->select('*')->from(TABLE_PROJECT)->where('id')->eq($projectID)->fetch();
        $program     = $tester->dao->select('*')->from(TABLE_PROJECT)->where('id')->eq($programID)->fetch();
        return "project:{$project->id},{$project->team},{$project->end},{$project->acl}; program:{$program->begin},{$program->end}; actionCount:{$actionCount}";
    }

    /**
     * 测试计算开始和结束日期中间的工作日数。
     * Test compute delta between the begin and end date.
     *
     * @param  string $begin
     * @param  string $end
     * @access public
     * @return int
     */
    public function computeDaysDeltaTest(string $begin, string $end): int
    {
        return $this->instance->computeDaysDelta($begin, $end);
    }

    /**
     * 测试将历史的项目作为香米升级。
     * Test historical projects are upgraded by project.
     *
     * @param  int    $programID
     * @param  string $fromMode
     * @access public
     * @return string
     */
    public function upgradeInProjectModeTest(int $programID, string $fromMode): string
    {
        $this->instance->upgradeInProjectMode($programID, $fromMode);

        global $tester;
        $return   = '';
        $projects = $tester->dao->select('id,parent,multiple')->from(TABLE_PROJECT)->where('type')->eq('project')->fetchAll();
        foreach($projects as $project) $return .= "{$project->id}:{$project->parent},{$project->multiple};";
        return trim($return, ';');
    }

    /**
     * 测试安装IPD。
     * Test install IPD.
     *
     * @param  string $version
     * @access public
     * @return void
     */
    public function installIPDTest(string $version): void
    {
        $this->instance->fromVersion = $version;
        $this->instance->installIPD();
    }

    /**
     * 测试新建项目集。
     * Test create program.
     *
     * @param  object $data
     * @param  array  $projectIdList
     * @access public
     * @return array|bool
     */
    public function createProgramTest(object $data, array $projectIdList): bool|array
    {
        foreach($data as $key => $value) $_POST[$key] = $value;

        $result = $this->instance->createProgram($projectIdList);
        return $result;
    }

    /**
     * 测试新建一个项目集。
     * Test create a program.
     *
     * @param  object $data
     * @param  array  $projectIdList
     * @access public
     * @return array|object
     */
    public function createNewProgramTest(object $data, array $projectIdList): array|object
    {
        $result = $this->instance->createNewProgram($data, $projectIdList);
        if(dao::isError()) return dao::getError();

        if(is_array($result) && isset($result['result']) && $result['result'] == 'fail') return $result;

        global $tester;
        $programID = $result;
        return $tester->dao->select('*')->from(TABLE_PROJECT)->where('id')->eq($programID)->fetch();
    }

    /**
     * 测试合并项目。
     * Test merge project.
     *
     * @param  object $data
     * @param  int    $programID
     * @param  array  $projectIdList
     * @access public
     * @return array|object|bool
     */
    public function createNewProjectTest(object $data, int $programID, array $projectIdList): array|object|bool
    {
        $result = $this->instance->createNewProject($data, $programID, $projectIdList);
        if(dao::isError()) return dao::getError();

        if(is_array($result) && isset($result['result']) && $result['result'] == 'fail') return $result;

        if($data->projectType == 'execution')
        {
            $projectID = $result;
            global $tester;
            return $tester->dao->select('*')->from(TABLE_PROJECT)->where('id')->eq($projectID)->fetch();
        }

        if($data->projectType == 'project') return $result;
    }

    /**
     * 测试新建产品线。
     * Test create new line.
     *
     * @param  string       $lineName
     * @param  int          $programID
     * @access public
     * @return array|object
     */
    public function createNewLineTest(string $lineName, int $programID): array|object
    {
        $result = $this->instance->createNewLine($lineName, $programID);
        if(dao::isError()) return dao::getError();

        $lineID = $result;
        global $tester;
        $productLine = $tester->dao->select('*')->from(TABLE_MODULE)->where('id')->eq($lineID)->fetch();
        return $productLine;
    }

    /**
     * 测试检查必填项。
     * Test check program required.
     *
     * @param  object     $data
     * @param  string     $projectType
     * @access public
     * @return array|bool
     */
    public function checkProgramRequiredTest(object $data, string $projectType): array|bool
    {
        $this->instance->checkProgramRequired($data, $projectType);
        if(dao::isError()) return dao::getError();
        return true;
    }

    /**
     * 测试获取重复名称的项目 id 列表。
     * Test get duplicate project name.
     *
     * @param  array  $projectIdList
     * @access public
     * @return string
     */
    public function getDuplicateProjectNameTest(array $projectIdList): string
    {
        return $this->instance->getDuplicateProjectName($projectIdList);
    }

    /**
     * Test revert story custom fields.
     *
     * @access public
     * @return void
     */
    public function revertStoryCustomFieldsTest()
    {
        $this->instance->revertStoryCustomFields();
        return $this->instance->dao->select('*')->from(TABLE_CONFIG)->where('module')->eq('datatable')->andWhere('section')->eq('productBrowse')->andWhere('key')->eq('cols')->fetch();
    }

    /**
     * 测试补充模型分类项。
     * Test complete classify lang.
     *
     * @param  string $section
     * @param  string $key
     * @access public
     * @return string
     */
    public function completeClassifyLangTest(string $section, string $key): string
    {
        $this->instance->completeClassifyLang();
        return $this->instance->dao->select('value')->from(TABLE_LANG)
            ->where('lang')->eq('all')
            ->andWhere('module')->eq('process')
            ->andWhere('section')->eq($section)
            ->andWhere('`key`')->eq($key)
            ->andWhere('system')->eq(1)
            ->andWhere('vision')->eq('rnd')
            ->fetch('value');
    }

    /**
     * 测试更新任务关系权限。
     * Test update the priv of task relation.
     *
     * @access public
     * @return array
     */
    public function updateTaskRelationPrivTest()
    {
        $this->instance->updateTaskRelationPriv();
        return $this->instance->dao->select('method')->from(TABLE_GROUPPRIV)
            ->where('module')->eq('execution')
            ->fetchPairs();
    }

    /**
     * 将旧的度量指标转换为新的度量指标。
     * Convert old metrics to new metrics.
     *
     * @access public
     * @return bool
     */
    public function processOldMetricsTest(string $checkField)
    {
        $oldMetrics = $this->instance->dao->select('*')->from(TABLE_BASICMEAS)->where('deleted')->eq('0')->orderBy('order_asc')->fetchAll();
        $check      = true;
        foreach($oldMetrics as $oldMetric)
        {
            $metric = $this->instance->dao->select('*')->from(TABLE_METRIC)->where('fromID')->eq($oldMetric->id)->fetch();
            if(!$metric)
            {
                $check = false;
                break;
            }

            if($metric->$checkField != zget($scopeMap, $oldMetric->checkField, 'other'))
            {
                $check = false;
                break;
            }
        }
        return $check;
    }

    /**
     * 转换数据库的字符集。
     * Convert database charset.
     *
     * @access public
     * @return bool
     */
    public function convertCharsetTest(string $tableName)
    {
        $tableInfo = $this->instance->dbh->query("SHOW TABLE STATUS LIKE '$tableName'")->fetch();
        return $tableInfo->Collation;
    }

    /**
     * 修改执行模块工作流动作名称
     * Fix workflow action and field name for execution.
     *
     * @param  string $action
     * @access public
     * @return bool
     */
    public function fixWorkflowNameForExecutionTest(string $action)
    {
        $this->instance->fixWorkflowNameForExecution();
        return $this->instance->dao->select('name')->from(TABLE_WORKFLOWACTION)->where('module')->eq('execution')->andWhere('action')->eq($action)->fetch('name');
    }

    /**
     * 获取需要升级的文档。
     * Get docs need to upgrade.
     *
     * @access public
     * @return array
     */
    public function getUpgradeDocsTest(): array
    {
        $docs = $this->instance->getUpgradeDocs();
        if(dao::isError()) return dao::getError();
        return $docs;
    }

    /**
     * Process object relations.
     * 将系统内原有关联关系合并到relation表中：需求关联需求、bug关联bug、用例关联用例、问题关联风险、风险关联问题.
     *
     * @param  string $aType
     * @param  int    $aID
     * @access public
     * @return object
     */
    public function processObjectRelationTest(string $aType, int $aID)
    {
        $this->instance->processObjectRelation();
        return $this->instance->dao->select('*')->from(TABLE_RELATION)->where('BType')->eq($aType)->andWhere('BID')->eq($aID)->fetchAll();
    }

    /**
     * 升级文档模板，设置新编辑器文档的 html。
     * Upgrade doc template, set doc html generated by new editor.
     *
     * @param  int    $docID
     * @param  int    $version
     * @param  string $content
     * @return bool
     */
    public function upgradeDocTemplateTest(int $docID, int $version)
    {
        $this->instance->upgradeDocTemplate($docID, $version);
        return $this->instance->dao->select('*')->from(TABLE_DOCCONTENT)->where('doc')->eq($docID)->orderBy('id_desc')->fetch();
    }

    /**
     * 计算立项的分支。
     * Process charter branch.
     *
     * @param  int    $charterID
     * @access public
     * @return bool
     */
    public function processCharterBranchTest(int $charterID)
    {
        $this->instance->processCharterBranch();
        return $this->instance->dao->select('*')->from(TABLE_CHARTERPRODUCT)->where('charter')->eq($charterID)->fetch();
    }

    /**
     * 升级wiki类型的文档模板。
     * Upgrade templates of wiki.
     *
     * @param  int  $wikiTemplateID
     * @return bool
     */
    public function upgradeWikiTemplatesTest(int $wikiTemplateID)
    {
        $this->instance->upgradeWikiTemplates(array($wikiTemplateID));
        return $this->instance->dao->select('*')->from(TABLE_DOCCONTENT)->where('doc')->eq($wikiTemplateID)->orderBy('id_desc')->fetch();
    }

    /**
     * 升级项目报告数据。
     * Upgrade project report data.
     *
     * @param  array  $data
     * @access public
     * @return object
     */
    public function upgradeProjectReportTest(array $data): object
    {
        $this->instance->upgradeProjectReport($data);
        return $this->instance->dao->select('*')->from(TABLE_DOC)->orderBy('id_desc')->limit(1)->fetch();
    }

    /**
     * 给项目和执行生成默认的日历数据。
     * Compute default schedule.
     *
     * @access public
     * @return bool
     */
    public function computeDefaultScheduleTest(): array
    {
        $this->instance->computeDefaultSchedule();
        return $this->instance->dao->select('*')->from(TABLE_PROJECT)->fetchAll();
    }

    /**
     * 处理项目组下的风险数据。
     * Process PI's risk data.
     *
     * @access public
     * @return array
     */
    public function processPIRiskDataTest(): array
    {
        $this->instance->processPIRiskData();
        return $this->instance->dao->select('*')->from(TABLE_RISK)->where('PI')->ne('0')->fetchAll();
    }

    /**
     * 测试获取数据库视图列表。
     * Test get the database view list.
     *
     * @access public
     * @return string
     */
    public function getViewsTest(): string
    {
        global $tester;

        /* 视图条目数应与定义文件里的 CREATE VIEW 语句数一致，且每条视图都配有删除语句。*/
        /* The view count should equal the CREATE VIEW statements of the definition file, and every view should have a drop statement. */
        $viewFile = $tester->app->getAppRoot() . 'db' . DS . 'dbviews.sql';
        $creates  = array();
        foreach(explode(';', file_get_contents($viewFile)) as $sql)
        {
            if(preg_match('/^CREATE\s+(OR\s+REPLACE\s+)?VIEW\s+`?([^`\s]+)`?/i', trim($sql), $matches)) $creates[] = $matches[2];
        }

        $views = $this->instance->getViews();
        $names = array_column($views, 'name');

        $dropped = 0;
        foreach($views as $view) if(count($view['statements']) > 1) $dropped++;

        return 'views:' . count($views) . ';creates:' . count($creates) . ';missing:' . count(array_diff($creates, $names)) . ';dropped:' . $dropped;
    }
}
