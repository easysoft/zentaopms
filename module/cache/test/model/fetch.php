#!/usr/bin/env php
<?php

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 5) . '/lib/cache/cache.class.php';

$user = zenData('user');
$user->id->range('1-1');
$user->account->range('1-1');
$user->last->range('(M)-(w)')->type('timestamp')->format('YYYY-MM-DD hh:mm:ss');
$user->feedback->range('0');
$user->resetExpired->range('0');
$user->jira->range('0');
$user->deleted->range('0');
$user->gen(1);

$project = zenData('project');
$project->id->range('1-2');
$project->name->range('缓存命中项目,数据库回填项目');
$project->type->range('project');
$project->model->range('scrum');
$project->begin->range('`2026-01-01`');
$project->end->range('`2026-12-31`');
$project->status->range('doing');
$project->deleted->range('0');
$project->vision->range('rnd');
$project->gen(2);

su('admin');

global $tester;
$reflection = new ReflectionClass('Zentao\Cache\cache');
$cache      = $reflection->newInstanceWithoutConstructor();

$cacheConfig = new stdClass();
$cacheConfig->debug = 0;
$cacheConfig->db    = new stdClass();
$cacheConfig->db->prefix = $tester->config->db->prefix;
$cacheConfig->cache = new stdClass();
$cacheConfig->cache->raw = array(TABLE_PROJECT => 'id');

$driver = new class
{
    public $values = array();

    public function get($key, $default = null)
    {
        return array_key_exists($key, $this->values) ? $this->values[$key] : $default;
    }

    public function set($key, $value, $ttl = null)
    {
        $this->values[$key] = $value;
        return true;
    }

    public function setMultiple($values, $ttl = null)
    {
        foreach($values as $key => $value) $this->values[$key] = $value;
        return true;
    }
};

$statusProperty    = new ReflectionProperty($cache, 'status');
$configProperty    = new ReflectionProperty($cache, 'config');
$daoProperty       = new ReflectionProperty($cache, 'dao');
$driverProperty    = new ReflectionProperty($cache, 'cache');
$namespaceProperty = new ReflectionProperty($cache, 'namespace');
$connectorProperty = new ReflectionProperty($cache, 'connector');

$statusProperty->setAccessible(true);
$configProperty->setAccessible(true);
$daoProperty->setAccessible(true);
$driverProperty->setAccessible(true);
$namespaceProperty->setAccessible(true);
$connectorProperty->setAccessible(true);

$configProperty->setValue($cache, $cacheConfig);
$daoProperty->setValue($cache, $tester->dao);
$driverProperty->setValue($cache, $driver);
$namespaceProperty->setValue($cache, 'cache-test');
$connectorProperty->setValue($cache, '-');

/**

title=测试 cache::fetch();
timeout=0
cid=0

- 缓存禁用时直接返回 null @1
- 空表名直接返回 null @1
- 主键为 0 时直接返回 null @1
- 主键为空字符串时直接返回 null @1
- 缓存命中时直接返回缓存对象 @缓存命中项目
- 缓存未命中时从数据表初始化并返回对象 @数据库回填项目
- 初始化缓存后仍找不到主键时返回 null @1

*/

$statusProperty->setValue($cache, 'disabled');
r($cache->fetch(TABLE_PROJECT, 1) === null) && p() && e('1'); // 缓存禁用时直接返回 null

$statusProperty->setValue($cache, 'enabled');
r($cache->fetch('', 1) === null)             && p() && e('1'); // 空表名直接返回 null
r($cache->fetch(TABLE_PROJECT, 0) === null)  && p() && e('1'); // 主键为 0 时直接返回 null
r($cache->fetch(TABLE_PROJECT, '') === null) && p() && e('1'); // 主键为空字符串时直接返回 null

$tableCode = str_replace(array('`', $cacheConfig->db->prefix), '', TABLE_PROJECT);
$hitKey    = $cache->createKey('raw', $tableCode, 1);
$driver->set($hitKey, (object)array('id' => 1, 'name' => '缓存命中项目'));
r($cache->fetch(TABLE_PROJECT, 1)) && p('name') && e('缓存命中项目'); // 缓存命中时直接返回缓存对象

r($cache->fetch(TABLE_PROJECT, 2)) && p('name') && e('数据库回填项目'); // 缓存未命中时从数据表初始化并返回对象
r($cache->fetch(TABLE_PROJECT, 999) === null) && p() && e('1');    // 初始化缓存后仍找不到主键时返回 null
