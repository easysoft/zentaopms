#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

/**

title=测试 kanbanModel->splitColumn();
timeout=0
cid=0

- 子列数量 @3
- 首个子列继承父列背景色 @123456
- 第二个子列使用下一个背景色 @e3e9f9
- 第三个子列使用再下一个背景色 @f2e6f9
- 父列背景色保持不变 @123456

*/

$kanban = new kanbanModelTest();
$kanban->instance->dao->delete()->from(TABLE_KANBANCOLUMN)->where('`group`')->eq(999994)->exec();

$parent = new stdclass();
$parent->region          = 999994;
$parent->group           = 999994;
$parent->name            = '父列';
$parent->color           = '#333';
$parent->backgroundColor = '#123456';
$parent->limit           = -1;
$parent->order           = 1;
$parent->parent          = 0;
$kanban->instance->dao->insert(TABLE_KANBANCOLUMN)->data($parent)->exec();
$parentID = $kanban->instance->dao->lastInsertID();

$children = array();
for($i = 0; $i < 3; $i++)
{
    $child = new stdclass();
    $child->name    = "子列{$i}";
    $child->limit   = '-1';
    $child->noLimit = '1';
    $child->color   = '#333';
    $children[] = $child;
}

$result = $kanban->splitColumnTest($parentID, $children);
$parentColumn = $kanban->instance->dao->select('*')->from(TABLE_KANBANCOLUMN)->where('id')->eq($parentID)->fetch();

r(count($result)) && p() && e('3');
r(ltrim($result[0]->backgroundColor, '#')) && p() && e('123456');
r(ltrim($result[1]->backgroundColor, '#')) && p() && e('e3e9f9');
r(ltrim($result[2]->backgroundColor, '#')) && p() && e('f2e6f9');
r(ltrim($parentColumn->backgroundColor, '#')) && p() && e('123456');
