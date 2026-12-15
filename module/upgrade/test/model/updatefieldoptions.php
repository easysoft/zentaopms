#!/usr/bin/env php
<?php

include dirname(__FILE__, 5) . '/test/lib/init.php';

/**

title=测试 upgradeModel->updateFieldOptions() 使用表常量。
timeout=0
cid=0

- 执行$valid @1

*/

class upgradeFieldOptionsDao
{
    public $sqls = [];

    public function exec($sql = '')
    {
        if($sql) $this->sqls[] = $sql;
        return true;
    }

    public function update($table)
    {
        return $this;
    }

    public function set($field)
    {
        return $this;
    }

    public function eq($value)
    {
        return $this;
    }

    public function where($field)
    {
        return $this;
    }

    public function andWhere($field)
    {
        return $this;
    }
}

global $tester;
$upgrade = $tester->loadModel('upgrade');

$daoProperty = new ReflectionProperty($upgrade, 'dao');
$daoProperty->setAccessible(true);

$dao = $daoProperty->getValue($upgrade);

$testDao = new upgradeFieldOptionsDao();
$daoProperty->setValue($upgrade, $testDao);

$upgrade->app->loadLang('workflowfield');
$upgrade->lang->workflowfield->buildinList = array();

$upgrade->updateFieldOptions('22.6');

$daoProperty->setValue($upgrade, $dao);

$valid = count($testDao->sqls) === 10;
foreach($testDao->sqls as $sql)
{
    $pgsql = $tester->dbh->formatPgSQL($sql);
    if(strpos($sql, TABLE_WORKFLOWFIELD) === false) $valid = false;
    if(strpos($sql, TABLE_WORKFLOWDATASOURCE) === false) $valid = false;
    if(strpos($pgsql, '`') !== false) $valid = false;
    if(strpos($pgsql, '"' . trim(TABLE_WORKFLOWFIELD, '`') . '"') === false) $valid = false;
    if(strpos($pgsql, '"' . trim(TABLE_WORKFLOWDATASOURCE, '`') . '"') === false) $valid = false;
}

r($valid) && p() && e('1');