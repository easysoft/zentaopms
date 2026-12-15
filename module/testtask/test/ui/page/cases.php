<?php
class casesPage extends page
{
    public function __construct($webdriver)
    {
        parent::__construct($webdriver);
        $xpath = array(
            /* 标签 */
            'allCasesNum' => "//*[@id='featureBar']/menu/li[1]/a/span[2]",
            'num'         => "//*[@id='table-testtask-cases']/div[@class='dtable-footer']/div[2]/strong",
            'firstSuite'  => "//menu/menu/li[1]/a/div/div",
            /* 列表 */
            'firstCheckbox'      => "(//*[@id='table-testtask-cases']//div[@data-col='case'])[2]/div/div",
            'firstId'            => "(//*[@id='table-testtask-cases']//div[@data-col='case'])[2]/div",
            'firstAssignedTo'    => "(//*[@id='table-testtask-cases']//div[@data-col='assignedTo'])[2]//span",
            'firstResult'        => "(//*[@id='table-testtask-cases']//div[@data-col='lastRunResult'])[2]//span",
            'firstRunBtn'        => "(//*[@id='table-testtask-cases']//div[@data-col='actions']//a[contains(@href, 'runCase')])[1]",
            'dropDownBtn'        => "//*[@id='table-testtask-cases']/div[@class='dtable-footer']/nav[1]/nav/button[2]",
            'batchUnlinkBtn'     => "//menu/menu/li[1]/a/div/div",
            'batchAssignedToBtn' => "//*[@id='table-testtask-cases']//div[@class='dtable-footer']/nav[1]/button[1]",
            'batchRunBtn'        => "//*[@id='table-testtask-cases']//div[@class='dtable-footer']/nav[1]/button[2]",
            'secondUser'         => "//menu/menu/li[2]/a/div/div",
            'lastCheckbox'       => "(//*[@id='table-testtask-cases']//div[@data-col='case'])[last()]/div/div",
            'lastId'             => "(//*[@id='table-testtask-cases']//div[@data-col='case'])[last()]/div",
            'lastResult'         => "(//*[@id='table-testtask-cases']//div[@data-col='lastRunResult'])[last()]//span",
            'lastRunBtn'         => "(//*[@id='table-testtask-cases']//div[@data-col='actions']//a[contains(@href, 'runCase')])[last()]",
            'lastresultsBtn'     => "(//*[@id='table-testtask-cases']//div[@data-col='actions']//a[contains(@href, 'results')])[last()]",
            /* 执行弹窗 */
            'result'    => "//*[@id='zin_testtask_runcase_picker']/div/input",
            'submitBtn' => "//*[@id='caseStepForm']//button[@type='submit']",
            'close'     => "//*[@id='runCaseModal']/div/div[2]/button/span",
            /* 批量执行modal */
            'modalText' => "//*[@data-key='__alert']/div/div/div[2]",
            /* 概况按钮 */
            'viewBtn' => "//*[@id='actionBar']/a[contains(@href, 'view')]",
        );
        $this->dom->xpath = array_merge($this->dom->xpath, $xpath);
    }
}
