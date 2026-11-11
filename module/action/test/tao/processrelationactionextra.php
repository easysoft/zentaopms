#!/usr/bin/env php
<?php

/**

title=测试 actionTao::processRelationActionExtra();
timeout=0
cid=24959

- 关系名称和对象类型解析 @相关任务
- 带标题的对象链接包含标题 @1
- 带标题的对象链接生成 URL @1
- 无标题对象只显示编号 @1
- 非法 JSON 保持原值 @invalid
- 缺少对象 ID 保持原值 @{"relationName":"依赖"}
- 标题和 URL 中的 HTML 被转义 @1
- 站内相对 URL 生成链接 @1
- javascript URL 退化为纯文本 @1
- data URL 退化为纯文本 @1
- 非法工作流模块名不加载语言 @依赖
- 空工作流模块名不加载语言 @依赖

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/tao.class.php';

su('admin');

$actionTest = new actionTaoTest();
$action     = new stdclass();
$action->extra = json_encode(array
(
    'relationName' => '相关',
    'objectType'   => 'task',
    'objectID'     => 182,
    'objectTitle'  => '商品基础信息展示',
    'objectURL'    => 'https://example.com/task/182'
), JSON_UNESCAPED_UNICODE);

$result = $actionTest->processRelationActionExtraTest($action);
r($result->relationName) && p() && e('相关任务'); // 关系名称和对象类型解析
r(strpos($result->extra, '#182 商品基础信息展示') !== false) && p() && e(1); // 带标题的对象链接包含标题
r(strpos($result->extra, "href='https://example.com/task/182'") !== false) && p() && e(1); // 带标题的对象链接生成 URL

$action->extra = json_encode(array('relationName' => '依赖', 'objectID' => 3, 'objectTitle' => '', 'objectURL' => ''));
$result = $actionTest->processRelationActionExtraTest($action);
r($result->extra === '#3') && p() && e(1); // 无标题对象只显示 ID

$action->extra = 'invalid';
$result = $actionTest->processRelationActionExtraTest($action);
r($result->extra) && p() && e('invalid'); // 非法 JSON 保持原值

$action->extra = '{"relationName":"依赖"}';
$result = $actionTest->processRelationActionExtraTest($action);
r($result->extra) && p() && e('{"relationName":"依赖"}'); // 缺少对象 ID 保持原值

$action->extra = json_encode(array
(
    'relationName' => '依赖',
    'objectID'     => 4,
    'objectTitle'  => '<script>alert(1)</script>',
    'objectURL'    => "https://example.com/?value='\"><script>"
));
$result = $actionTest->processRelationActionExtraTest($action);
r(strpos($result->extra, '<script>') === false && strpos($result->extra, '&lt;script&gt;') !== false) && p() && e(1); // 标题和 URL 中的 HTML 被转义

$action->extra = json_encode(array('relationName' => '依赖', 'objectID' => 5, 'objectURL' => '/task-view-5.html'));
$result = $actionTest->processRelationActionExtraTest($action);
r(strpos($result->extra, "href='/task-view-5.html'") !== false) && p() && e(1); // 站内相对 URL 生成链接

$action->extra = json_encode(array('relationName' => '依赖', 'objectID' => 6, 'objectURL' => 'javascript:alert(1)'));
$result = $actionTest->processRelationActionExtraTest($action);
r($result->extra === '#6') && p() && e(1); // javascript URL 退化为纯文本

$action->extra = json_encode(array('relationName' => '依赖', 'objectID' => 7, 'objectURL' => 'data:text/html,<script>alert(1)</script>'));
$result = $actionTest->processRelationActionExtraTest($action);
r($result->extra === '#7') && p() && e(1); // data URL 退化为纯文本

$action->extra = json_encode(array('relationName' => '依赖', 'objectType' => 'workflow_../task', 'objectID' => 8));
$result = $actionTest->processRelationActionExtraTest($action);
r($result->relationName) && p() && e('依赖'); // 非法工作流模块名不加载语言

$action->extra = json_encode(array('relationName' => '依赖', 'objectType' => 'workflow_', 'objectID' => 9));
$result = $actionTest->processRelationActionExtraTest($action);
r($result->relationName) && p() && e('依赖'); // 空工作流模块名不加载语言
