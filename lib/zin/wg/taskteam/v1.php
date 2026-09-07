<?php
declare(strict_types=1);
namespace zin;

require_once dirname(__DIR__) . DS . 'dtable' . DS . 'v1.php';

class taskTeam extends wg
{
    protected static array $defineProps = array
    (
        'team'       => '?object',   // 团队信息。
        'users'      => '?array'     // 用户列表。
    );

    protected function getData(): array
    {
        $team = $this->prop('team');
        if(is_null($team))
        {
            $task = data('task');
            if(is_object($task) && isset($task->team)) $team = $task->team;
        }

        if(empty($team)) return array();

        $list = array();
        foreach($team as $member)
        {
            $item = is_object($member) ? clone $member : (object)$member;
            $item->estimate = helper::formatEffort((float)$item->estimate);
            $item->consumed = helper::formatEffortSplit((float)$item->consumed);
            $item->left     = helper::formatEffortSplit((float)$item->left);
            $list[] = $item;
        }

        return $list;
    }

    protected function getCols(): array
    {
        global $lang;

        $cols = array();

        $cols['account']  = array('title' => $lang->task->team, 'type' => 'user', 'fixed' => 'left', 'sort' => true);
        $cols['estimate'] = array('title' => $lang->task->estimateAB, 'type' => 'text', 'flex' => 1, 'sort' => true);
        $cols['consumed'] = array('title' => $lang->task->consumedAB, 'type' => 'text', 'flex' => 1, 'sort' => true);
        $cols['left']     = array('title' => $lang->task->leftAB, 'type' => 'text', 'flex' => 1, 'sort' => true);
        $cols['status']   = array('title' => $lang->task->statusAB, 'type' => 'status', 'statusMap' => $this->prop('statusMap', $lang->task->statusList), 'flex' => 1, 'sort' => true);

        return $cols;
    }

    protected function build()
    {
        $users = $this->prop('users', data('users'));
        return new dtable
        (
            set::_className('task-team-table ring'),
            set::cols($this->getCols()),
            set::data($this->getData()),
            set::userMap($users),
            set::horzScrollbarPos('inside'),
            set::scrollbarSize(5)
        );
    }
}
