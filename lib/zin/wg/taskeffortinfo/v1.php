<?php
declare(strict_types=1);
namespace zin;

require_once dirname(__DIR__) . DS . 'datalist' . DS . 'v1.php';

class taskEffortInfo extends wg
{
    protected static array $defineProps = array
    (
        'task'=> '?object'   // 当前任务。
    );

    protected function getItems(): array
    {
        global $lang;

        $task = $this->prop('task', data('task'));
        if(!$task) return array();

        $items = array();

        $items[$lang->task->estimate] = helper::formatEffort((float)$task->estimate);
        $items[$lang->task->consumed] = helper::formatEffortSplit((float)$task->consumed);
        $items[$lang->task->left]     = helper::formatEffortSplit((float)$task->left);
        $items[$lang->task->estStarted] = array('content' => helper::isZeroDate($task->estStarted) ? '' : $task->estStarted, 'contentClass' => 'estStarted-text');
        $items[$lang->task->realStarted] =
            helper::isZeroDate($task->realStarted) ? '' : substr($task->realStarted, 0, 19);
        $items[$lang->task->deadline] = array('content' => helper::isZeroDate($task->deadline) ? '' : $task->deadline, 'contentClass' => 'deadline-text');
        if(!empty($task->delay)) $items[$lang->task->deadline]['children'] = label(html(sprintf($lang->task->delayWarning, $task->delay)), setClass('danger-pale circle'));

        return $items;
    }

    protected function build()
    {
        global $app;

        return new datalist
        (
            set::className('task-effort-info'),
            set::items($this->getItems()),
            $app->getClientLang() == 'en' ? set::labelWidth('80') : null
        );
    }
}
