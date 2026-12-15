<?php
include dirname(__FILE__, 6) . '/test/lib/ui.php';
class runCaseTester extends tester
{
    /**
     * 单个执行测试用例.
     * Run testcase.
     *
     * @param  bool   $hasStep
     * @param  string $expectRusult
     * @access public
     * @return void
     */
    public function runCase($hasStep, $expectRusult)
    {
        $form = $this->initForm('testtask', 'cases', array('taskID' => '1'), 'appIframe-qa');
        if($hasStep)  $form->dom->firstRunBtn->click();
        if(!$hasStep) $form->dom->lastRunBtn->click();
        $form->wait(3);
        $form->dom->result->picker($this->lang->testcase->resultList->$expectRusult);
        $form->dom->submitBtn->click();
        $form->wait(2);
        if(is_object($form->dom->close)) $form->dom->close->click();
        $form->wait(1);

        if($hasStep)
        {
            if(!is_object($form->dom->firstResult)) return $this->failed('有步骤的用例执行后没有获取到result');
                $result = $form->dom->firstResult->getText();
        }
        if(!$hasStep)
        {
            if(!is_object($form->dom->lastResult)) return $this->failed('没有步骤的用例执行后没有获取到result');
            $result = $form->dom->lastResult->getText();
        }
        if($expectRusult == 'n/a' && $result == $this->lang->testcase->resultList->pass) return $this->success('用例执行成功');
        if($result == $this->lang->testcase->resultList->$expectRusult) return $this->success('用例执行成功');
        return $this->failed('用例执行失败,result为'. $result);
    }
}
