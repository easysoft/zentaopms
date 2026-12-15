<?php
declare(strict_types=1);
/**
 * The control file of example module of ZenTaoPMS.
 *
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      lijie
 * @package     story
 * @link        http://www.zentao.net
 */
include dirname(__FILE__, 6).'/test/lib/ui.php';
class changeStoryTester extends tester
{
    /**
     * 变更研发需求、业务需求或用户需求。
     *
     * @param  string $module     story|epic|requirement
     * @param  int    $id         需求ID
     * @param  string $storyName  变更后的需求名称
     * @param  array  $reviewer   评审人
     * @access public
     * @return object
     */
    public function change($module, $id, $storyName, $reviewer)
    {
        $typeNames = array('story' => '研发需求', 'epic' => '业务需求', 'requirement' => '用户需求');
        $typeName  = zget($typeNames, $module, '研发需求');//zget() 是禅道框架的辅助函数，作用相当于“安全地取数组值”，用法是 zget($数组, $键, $默认值)。

        $form = $this->initForm($module, 'change', array('id' => $id), 'appIframe-product');
        $form->wait(1);

        if($form->dom->driver->executeScript('return $(".modal-alert .modal-footer button").length > 0;'))
        {
            $form->dom->alertModal('dismiss');
            $form->wait(1);
        }

        $form->dom->title->setValue($storyName);
        $form->wait(1);
        $form->dom->{'reviewer[]'}->multiPicker($reviewer);
        $form->dom->btn($this->lang->save)->click();
        $form->wait(1);

        if($this->response('method') != 'view')
        {
            if($reviewer == array())
            {
                if($form->dom->reviewerTip->getText() == '『评审人员』不能为空。') return $this->success('变更需求表单页面评审人不为空提示信息正确');
                return $this->failed('变更需求表单页面提示信息不正确');
            }

            if($storyName == null)
            {
                if($form->dom->titleTip->getText() == '『' . $typeName . '名称』不能为空。') return $this->success('变更需求表单页面需求名称不为空提示信息正确');
                return $this->failed('变更需求表单页面提示信息不正确');
            }
        }

        /* 跳转到需求列表页面搜索创建需求并进入该需求详情页。 */

        $viewPage = $this->initForm($module, 'view', array('id' => $id), 'appIframe-product');
        if($viewPage->dom->storyName->getText() != $storyName) return $this->failed('需求名称不正确');
        if($viewPage->dom->status->getText()    != '评审中') return $this->failed('需求状态不正确');

        return $this->success('变更' . $typeName . '成功');
    }

}
