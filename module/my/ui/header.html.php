<?php
declare(strict_types=1);
/**
 * The header view file of my module of ZenTaoPMS.
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Mengyi Liu <liumengyi@easycorp.ltd>
 * @package     my
 * @link        https://www.zentao.net
 */
namespace zin;

if($app->rawMethod == 'work')
{
    $badgeMap = array();
    $nameMap  = array('task' =>'task', 'story' =>'story', 'bug' =>'bug', 'testcase' =>'testcase', 'testtask' =>'testtask');

    if($config->URAndSR)  $nameMap = array_merge($nameMap, array('requirement' => 'requirement'));
    if($config->enableER) $nameMap = array_merge($nameMap, array('epic' => 'epic'));

    if(in_array($config->edition, array('biz', 'max', 'ipd')))
    {
        $showMenu = array('feedback' => 'feedback', 'ticket' => 'ticket');
        if(!empty($config->enableAITeammate)) $showMenu = array('aitask' => 'aitask') + $showMenu;
        $nameMap = array_merge($nameMap, $showMenu);
    }
    if(in_array($config->edition, array('max', 'ipd')))
    {
        $nameMap = array_merge($nameMap, array('issue' => 'issue', 'risk' => 'risk', 'reviewissue' => 'reviewissue', 'nc' => 'nc', 'myMeeting' => 'myMeeting'));
    }
    if($config->edition == 'ipd')
    {
        $nameMap = array_merge($nameMap, array('demand' => 'demand'));
    }
    if($config->edition != 'open')
    {
        $flowPairs = $this->loadModel('my')->getFlowPairs();
        foreach($flowPairs as $flowModule => $flowName) $nameMap[$flowModule] = $flowModule;
    }

    foreach($nameMap as $name => $countKey) $badgeMap[$name] = 0;

    /* 当前选中导航的待办数不通过异步来获取。 */
    $module = $mode == 'auditplan' ? 'nc' : $mode;
    $badgeMap[$module] = $app->control->showWorkCount($module);

    mainNavbar
    (
        set::active($mode),
        set::badgeMap($badgeMap),
        set::badgeMode('async'),
        set::badgeMethod('ajaxGetTodoList'),
        css('#mainNavbar {--nav-item-padding: 12px}')
    );
}
