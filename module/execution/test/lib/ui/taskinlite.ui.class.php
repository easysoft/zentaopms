<?php
include dirname(__FILE__, 6) . '/test/lib/ui.php';
class taskExecutionTester extends tester
{
    /**
     * 检查Tab标签下的数据。
     * Check the data of the Tab tag.
     *
     * @access public
     * @return object
     */
    public function checkTab()
    {
        $currentVision = $this->page->getCookie('vision');
        if(!isset($currentVision) || $currentVision != 'lite') $this->switchVision('lite');
        $form = $this->initForm('execution', 'task', array('execution' => '2'), 'appIframe-project');
        $form->wait(2);
        $tabList = array(
            array('all', '11'),
            array('unclosed', '9'),
            array('assignedtome', '2'),
            array('myinvolved', '4'),
            array('assignedbyme', '1'),
            array('needconfirm', '1'),
            array('wait', '3'),
            array('doing', '3'),
            array('undone', '7'),
            array('finishedbyme', '2'),
            array('done', '2'),
            array('closed', '2'),
            array('cancel', '1'),
            array('delayed', '1')
        );
        $params     = array('all', 'unclosed', 'assignedtome', 'myinvolved', 'assignedbyme', 'needconfirm');
        foreach($tabList as list($tab, $expectNum))
        {
            if(!in_array($tab, $params)) $form->dom->more->click();
            $form->wait(1);
            $form->dom->$tab->click();
            $form->wait(1);
            if($form->dom->num->getText() != $expectNum) $failedTabs[] = $tab;
        }
        if(!empty($failedTabs)) return $this->failed('以下标签显示条数不正确：' . implode('、',$failedTabs));
        return $this->success('各标签下显示条数正确');
    }

    /**
     * 批量编辑状态
     * Batch edit status
     *
     * @param  string $status closed|cancel
     * @access public
     * @return object
     */
    public function batchEditStatus($status)
    {
        $form = $this->initForm('execution', 'task', array('execution' => '2'), 'appIframe-project');
        $form->wait(1);
        $name = $form->dom->firstName->getText();
        $btn  = $status . 'Btn';
        $form->dom->firstCheckbox->click();
        $form->dom->statusBtn->click();
        $form->wait(1);
        $form->dom->$btn->click();
        $form->wait(1);
        if(is_object($form->dom->modal)) $form->dom->alertModal();
        $form->wait(1);
        $form->dom->search(array("{$this->lang->task->name},=,{$name}"));
        $form->wait(2);
        $statusAfter = $form->dom->firstStatus->getText();
        if($this->lang->task->statusList->$status == $statusAfter) return $this->success("批量修改状态为{$status}成功");
        return $this->failed("批量修改状态为{$status}失败");
    }

    /**
     * 批量指派
     * Batch assign
     *
     * @access public
     * @return object
     */
    public function batchAssign()
    {
        $form = $this->initForm('execution', 'task', array('execution' => '2'), 'appIframe-project');
        $form->wait(1);
        $name = $form->dom->firstName->getText();
        $form->dom->firstCheckbox->click();
        $form->dom->assignedToBtn->click();
        $form->wait(1);
        $form->dom->users->click();
        $form->wait(1);
        $form->dom->search(array("{$this->lang->task->name},=,{$name}"));
        $form->wait(1);
        $assignedToAfter = $form->dom->firstAssignedTo->getText();
        if($assignedToAfter == 'admin') return $this->success('批量指派成功');
        return $this->failed('批量指派失败');
    }
}
