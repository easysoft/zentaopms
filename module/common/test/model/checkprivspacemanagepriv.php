#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';

/**

title=测试空间分配权限时校验相关权限接口。
timeout=0
cid=0

- 有空间分配权限时允许调用相关权限接口 @allow
- 没有空间上下文时不允许使用空间分配权限 @deny
- 没有空间分配权限时拒绝调用相关权限接口 @deny
- 非当前空间的权限上下文拒绝调用相关权限接口 @deny
- 恢复空间分配权限后允许调用相关权限接口 @allow

*/

function checkGroupAjaxPriv(int $spaceID = 0): string
{
    global $app, $tester;

    su('user1');
    $app->tab        = 'devops';
    $app->moduleName = 'group';
    $app->methodName = 'ajaxgetrelatedprivs';
    $app->params     = $spaceID ? array('spaceID' => $spaceID) : array();

    ob_start();
    try
    {
        $result = $tester->loadModel('common')->checkPriv();
    }
    catch(Throwable $e)
    {
        $result = false;
    }
    ob_end_clean();

    return $result === true ? 'allow' : 'deny';
}

zenData('company')->gen(1);
zenData('user')->gen(2);
zenData('ops_space')->gen(0);
zenData('ops_spaceuser')->gen(0);
zenData('group')->gen(0);
zenData('usergroup')->gen(0);
zenData('grouppriv')->gen(0);

$space = zenData('ops_space');
$space->id->range('1');
$space->name->range('space1');
$space->code->range('space1');
$space->acl->range('open');
$space->auth->range('extend');
$space->deleted->range('0');
$space->gen(1);

$spaceUser = zenData('ops_spaceuser');
$spaceUser->id->range('1');
$spaceUser->space->range('1');
$spaceUser->account->range('user1');
$spaceUser->role->range('member');
$spaceUser->gen(1);

$group = zenData('group');
$group->id->range('1-2');
$group->name->range('global,space');
$group->vision->range('rnd{2}');
$group->project->range('0{2}');
$group->devopsSpace->range('0,1');
$group->role->range('0{2}');
$group->acl->range('0{2}');
$group->developer->range('1{2}');
$group->gen(2);

$userGroup = zenData('usergroup');
$userGroup->account->range('user1{2}');
$userGroup->group->range('1,2');
$userGroup->gen(2);

$groupPriv = zenData('grouppriv');
$groupPriv->group->range('1,2,2');
$groupPriv->module->range('index,index,space');
$groupPriv->method->range('index,index,managePriv');
$groupPriv->gen(3);

su('user1');

r(checkGroupAjaxPriv(1)) && p() && e('allow');
r(checkGroupAjaxPriv(0)) && p() && e('deny');

$tester->dao->delete()->from(TABLE_GROUPPRIV)->where('`group`')->eq(2)->andWhere('module')->eq('space')->andWhere('method')->eq('managePriv')->exec();
su('user1');
r(checkGroupAjaxPriv(1)) && p() && e('deny');

$tester->dao->insert(TABLE_GROUPPRIV)->data(array('group' => 2, 'module' => 'space', 'method' => 'managePriv'))->exec();
su('user1');
r(checkGroupAjaxPriv(999)) && p() && e('deny');
r(checkGroupAjaxPriv(1)) && p() && e('allow');
