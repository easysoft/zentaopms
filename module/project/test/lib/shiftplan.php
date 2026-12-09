<?php
function initShiftPlanData()
{
    $project = zenData('project')->loadYaml('project', false, 2);
    $project->id->range('1-6');
    $project->project->range('0,1,1,1,1,1');
    $project->type->range('project,stage,stage,stage,stage,sprint');
    $project->parent->range('0,1,1,2,1,1');
    $project->path->range('`,1,`,`,1,2,`,`,1,3,`,`,1,2,4,`,`,1,5,`,`,1,6,`');
    $project->grade->range('1,1,1,2,1,1');
    $project->name->range('项目1,阶段2,阶段3,阶段4,阶段5,迭代6');
    $project->status->range('doing,wait,wait,wait,closed,wait');
    $project->begin->range('`2026-01-01`,`2026-03-01`,`2026-04-01`,`2026-03-05`,`2026-05-01`,`2026-06-01`');
    $project->end->range('`2026-12-31`,`2026-03-31`,`2026-04-30`,`2026-03-20`,`2026-05-31`,`2026-06-30`');
    $project->model->range('scrum');
    $project->days->range('10');
    $project->order->range('1,1,2,1,3,4');
    $project->enabled->range('on');
    $project->parallel->range('1');
    $project->taskDateLimit->range('limit');
    $project->deleted->range('0');
    $project->gen(6);

    $task = zenData('task')->loadYaml('task', false, 2);
    $task->id->range('1-8');
    $task->project->range('1');
    $task->execution->range('2,2,2,5,3,2,3,3');
    $task->parent->range('0,1,0,0,0,2,0,0');
    $task->path->range('`,1,`,`,1,2,`,`,3,`,`,4,`,`,5,`,`,1,2,6,`,`,3,7,`,`,3,8,`');
    $task->name->range('任务1,任务2,任务3,任务4,任务5,任务6,任务7,任务8');
    $task->status->range('wait,wait,wait,closed,wait,wait,wait,wait');
    $task->estStarted->range('`2026-03-02`,`2026-03-03`,`2026-03-01`,`2026-05-02`,`2026-04-02`,`2026-03-04`,`2026-03-05`,`2026-04-02`');
    $task->deadline->range('`2026-03-10`,`2026-03-08`,`2026-03-11`,`2026-05-10`,`2026-04-10`,`2026-03-06`,`2026-04-10`,`2026-04-11`');
    $task->deleted->range('0');
    $task->gen(8);

    global $tester;
    $tester->dao->exec('UPDATE ' . TABLE_TASK . ' SET `estStarted` = NULL, `deadline` = NULL WHERE `id` = 3');
    $tester->dao->exec('UPDATE ' . TABLE_TASK . ' SET `estStarted` = NULL WHERE `id` = 7');
    $tester->dao->exec('UPDATE ' . TABLE_TASK . ' SET `deadline` = NULL WHERE `id` = 8');
}

function shiftPlanState(string $taskDateLimit = 'limit', string $model = 'scrum', $parallel = 1, string $begin = '2026-01-01', string $end = '2026-12-31'): array
{
    $project = new stdclass();
    $project->id            = 1;
    $project->begin         = $begin;
    $project->end           = $end;
    $project->taskDateLimit = $taskDateLimit;
    $project->model         = $model;
    $project->parallel      = $parallel;
    $project->status        = 'doing';

    return array(
        'project'       => $project,
        'executionList' => array(),
        'taskList'      => array(),
        'filtered'      => array('project' => array(), 'execution' => array(), 'parentStage' => array(), 'serial' => array(), 'parentTask' => array(), 'emptyDate' => array(), 'closed' => array(), 'childStageOverflow' => array(), 'childTaskOverflow' => array(), 'dateOrder' => array()),
        'execProposed'  => array(),
        'taskProposed'  => array(),
        'extend'        => array(),
        'widen'         => array(),
        'widenTasks'    => array(),
        'extendNames'   => array(),
    );
}

function shiftPlanExec(int $id, int $parent, string $type, string $begin, string $end, string $status = 'wait', int $grade = 1, int $order = 1): object
{
    $exec = new stdclass();
    $exec->id       = $id;
    $exec->parent   = $parent;
    $exec->type     = $type;
    $exec->begin    = $begin;
    $exec->end      = $end;
    $exec->status   = $status;
    $exec->grade    = $grade;
    $exec->order    = $order;
    $exec->enabled  = 'on';
    $exec->schedule = '';
    $exec->name     = 'exec' . $id;
    return $exec;
}

function shiftPlanTask(int $id, int $parent, int $execution, string $begin, string $end, string $status = 'wait'): object
{
    $task = new stdclass();
    $task->id         = $id;
    $task->parent     = $parent;
    $task->execution  = $execution;
    $task->project    = 1;
    $task->estStarted = $begin;
    $task->deadline   = $end;
    $task->status     = $status;
    $task->name       = 'task' . $id;
    return $task;
}
