#!/usr/bin/env php
<?php
error_reporting(E_ERROR);

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

error_reporting(E_ERROR);

$tester->loadModel('artifact');

class artifactNameTestDao
{
    public $table      = '';
    public $conditions = array();
    public $lastField  = '';

    public function select($fields = '*')
    {
        return $this;
    }

    public function from($table)
    {
        $this->table      = $table;
        $this->conditions = array();
        return $this;
    }

    public function where($field)
    {
        $this->lastField = trim($field, '`');
        return $this;
    }

    public function andWhere($field)
    {
        return $this->where($field);
    }

    public function eq($value)
    {
        $this->conditions[$this->lastField] = $value;
        return $this;
    }

    public function fetchAll()
    {
        if($this->table === TABLE_ARTIFACTGROUPS)
        {
            return array(
                (object)array('id' => 1, 'parentID' => 0, 'name' => 'release'),
                (object)array('id' => 2, 'parentID' => 1, 'name' => 'build'),
                (object)array('id' => 3, 'parentID' => 2, 'name' => 'linux')
            );
        }

        if($this->table === TABLE_ARTIFACTASSET)
        {
            $assets = array(
                (object)array('groupID' => 3, 'basename' => 'demo.jar', 'deleted' => 0),
                (object)array('groupID' => 3, 'basename' => 'demo(1).jar', 'deleted' => 0),
                (object)array('groupID' => 3, 'basename' => 'demo(2).jar', 'deleted' => 0),
                (object)array('groupID' => 3, 'basename' => 'demo(3).jar', 'deleted' => 1),
                (object)array('groupID' => 3, 'basename' => 'demo.tar.gz', 'deleted' => 0),
                (object)array('groupID' => 3, 'basename' => 'demo(1).tar.gz', 'deleted' => 0),
                (object)array('groupID' => 3, 'basename' => '.bashrc', 'deleted' => 0),
                (object)array('groupID' => 2, 'basename' => 'report.zip', 'deleted' => 0)
            );
            return array_values(array_filter($assets, function($asset) {
                if($asset->groupID != $this->conditions['groupID']) return false;
                if(isset($this->conditions['deleted']) && $asset->deleted != $this->conditions['deleted']) return false;
                return true;
            }));
        }

        return array();
    }
}

$model = new class extends artifactModel
{
    public function fetchByID(int $objectID, string $moduleName = ''): object|bool
    {
        if($objectID != 1) return false;
        return (object)array('id' => 1, 'type' => 'file');
    }
};
$model->dao = new artifactNameTestDao();
/**

title=测试 artifactModel::getNextArtifactName()
timeout=0
cid=0

- 步骤1：制品库不存在时返回空 @
- 步骤2：目录不存在时返回空 @
- 步骤3：连续名称和已删除记录处理 @demo(3).jar
- 步骤4：文件名大小写不敏感 @DEMO(3).JAR
- 步骤5：复合扩展名处理 @demo(2).tar.gz
- 步骤6：隐藏文件处理 @.bashrc(1)
- 步骤7：只查询当前目录 @report(1).zip

*/

r($model->getNextArtifactName(999, 'release/build/linux', 'demo.jar') === '') && p() && e('1');       // 步骤1：制品库不存在时返回空
r($model->getNextArtifactName(1, 'missing/linux', 'demo.jar') === '') && p() && e('1');              // 步骤2：目录不存在时返回空
r($model->getNextArtifactName(1, 'release/build/linux', 'demo.jar')) && p() && e('demo(3).jar');     // 步骤3：连续名称和已删除记录处理
r($model->getNextArtifactName(1, 'release/build/linux', 'DEMO.JAR')) && p() && e('DEMO(3).JAR');     // 步骤4：文件名大小写不敏感
r($model->getNextArtifactName(1, 'release/build/linux', 'demo.tar.gz')) && p() && e('demo(2).tar.gz'); // 步骤5：复合扩展名处理
r($model->getNextArtifactName(1, 'release/build/linux', '.bashrc')) && p() && e('.bashrc(1)');       // 步骤6：隐藏文件处理
r($model->getNextArtifactName(1, 'release/build', 'report.zip')) && p() && e('report(1).zip');       // 步骤7：只查询当前目录
