<?php
declare(strict_types=1);
/**
 * The kanban view file of project module of ZenTaoPMS.
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Yuting Wang <wangyuting@easycorp.ltd>
 * @package     project
 * @link        https://www.zentao.net
 */
namespace zin;

$privs = array
(
    'canViewExecution'   => common::hasPriv('execution', 'task'),
    'canViewProject'     => common::hasPriv('project', 'index'),
    'canStartProject'    => common::hasPriv('project', 'start'),
    'canActivateProject' => common::hasPriv('project', 'activate'),
    'canCloseProject'    => common::hasPriv('project', 'close'),
);

foreach($kanbanList as $current => $region)
{
    $kanbanList[$current]['kanbanProps']['backgroundPattern'] = 'horizontal';

    foreach($region['items'] as $index => $group)
    {
        $group['draggable']  = true;
        $group['colWidth']   = 'auto';
        $group['getCol']     = jsRaw('window.getCol');
        $group['getItem']    = jsRaw('window.getItem');
        $group['itemRender'] = jsRaw('window.itemRender');
        $group['canDrop']    = jsRaw('window.canDrop');
        $group['onDrop']     = jsRaw('window.onDrop');
        $kanbanList[$current]['items'][$index] = $group;
    }
}

jsVar('privs',        $privs);
jsVar('delayInfo',    $lang->project->delayInfo);
jsVar('toText',       $lang->to);
jsVar('longTimeText', $lang->program->longTime);
jsVar('LONG_TIME',    LONG_TIME);

$buildContent = function(array $kanbanList, object $lang)
{
    if(empty($kanbanList))
    {
        return panel
        (
            div
            (
                setClass('dtable-empty-tip'),
                div
                (
                    setClass('row gap-4 items-center'),
                    span
                    (
                        setClass('text-gray'),
                        $lang->noData
                    ),
                )
            )
        );
    }

    return zui::kanbanList
    (
        set::key('kanban'),
        set::items($kanbanList),
        set::height('calc(100vh - 80px)')
    );
};

div
(
    setID('projectKanban'),
    $buildContent($kanbanList, $lang)
);
