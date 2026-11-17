<?php
class storyPage extends page
{
    public function __construct($webdriver)
    {
        parent::__construct($webdriver);
        $xpath = array(
            /* 标签 */
            'allTab'       => "//*[@data-page='execution-story']//div[@id='featureBar']/menu/li[1]/a",
            'unclosedTab'  => "//*[@data-page='execution-story']//div[@id='featureBar']/menu/li[2]/a",
            'draftTab'     => "//*[@data-page='execution-story']//div[@id='featureBar']/menu/li[3]/a",
            'reviewingTab' => "//*[@data-page='execution-story']//div[@id='featureBar']/menu/li[4]/a",
            'num'          => "//*[@id='table-execution-story']//div[@class='dtable-check-info']//strong[1]",
            /* 搜索 */
            'searchBtn'       => "//*[@id='featureBar']/menu/li[5]/button",
            'value1Picker'    => "//*[@name='value1[]']//parent::div",
            'searchSubmitBtn' => "//*[@id='mainContentCell']/div[1]/div/form/div[2]/button[1]",
            'searchResetBtn'  => "//*[@id='mainContentCell']/div[1]/div/form/div[2]/button[2]",
            /* 列表 */
            'firstCheckbox'  => "(//*[@id='table-execution-story']//div[@data-col='id'])[2]/div/div",
            'firstName'      => "(//*[@id='table-execution-story']//div[@data-col='title'])[2]//a",
            'firstPhase'     => "(//*[@id='table-execution-story']//div[@data-col='stage'])[2]//span",
            'firstAssignTo'  => "(//*[@id='table-execution-story']//div[@data-col='assignedTo'])[2]//a",
            'firstUnlinkBtn' => "(//*[@id='table-execution-story']//div[@data-col='actions']//a[contains(@href, 'unlinkStory')])[1]",
            /* 批量操作按钮 */
            'batchAssignBtn' => "//*[@id='table-execution-story']//div[@class='dtable-footer']/nav[1]/button[1]",
            'assignToAdmin'  => "//li//div[text() = 'admin']",
            'phaseBtn'       => "//*[@id='table-execution-story']//div[@class='dtable-footer']/nav[1]/button[4]",
            'phases'         => "//*[@data-page='execution-story']/div[4]/menu/menu",
            /* 需求指派弹窗 */
            'submitBtn' => "//div[contains(@id,'modal')]//button[@type='submit']",
            /* 需求估算弹窗 */
            'reestimate' => "//*[@id='storyEstimateTable']/../../div/button",
            'estimateA'  => "//*[@id='storyEstimateTable']/tbody/tr[2]/td[last()]/input",
            'estimateB'  => "//*[@id='storyEstimateTable']/tbody/tr[3]/td[last()]/input",
            'estimateC'  => "//*[@id='storyEstimateTable']/tbody/tr[4]/td[last()]/input",
            'average'    => "//*[@id='storyEstimateTable']/tbody/tr[5]/td[last()]/input",
            'saveBtn'    => "//*[@id='storyEstimateTable']/../div/button",
            'noTeamInfo' => "//*[@id='storyEstimateModal']/div/div/div[3]/div/p/span",
        );
        $this->dom->xpath = array_merge($this->dom->xpath, $xpath);
    }
}
