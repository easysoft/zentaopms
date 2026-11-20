<?php
class browsePage extends page
{
    public function __construct($webdriver)
    {
        parent::__construct($webdriver);
        $xpath = array(
            'dropMenu'   => "//*[@id='mainMenu']/button",
            'allProduct' => "//li[@class='menu-item item'][1]",
            /* 标签 */
            'total'      => "//*[@data-id='totalStatus']",
            'myinvolved' => "//*[@data-id='myinvolved']",
            'wait'       => "//*[@data-id='wait']",
            'doing'      => "//*[@data-id='doing']",
            'blocked'    => "//*[@data-id='blocked']",
            'done'       => "//*[@data-id='done']",
            /* 标签后统计数据 */
            'totalNum' => "//*[@data-id='totalStatus']/span[2]",
            /* 列表下方统计数据 */
            'num' => "//*[@id='table-testtask-browse']/div[@class='dtable-footer']/div[1]/strong[1]",
            /* 列表 */
            'firstID'        => "(//*[@id='table-testtask-browse']//div[@data-col='id'])[2]/div",
            'firstName'      => "(//*[@id='table-testtask-browse']//div[@data-col='name'])[2]//a",
            'firstDeleteBtn' => "(//*[@id='table-testtask-browse']//div[@data-col='actions'])[2]//a[contains(@href, 'delete')]"
        );
        $this->dom->xpath = array_merge($this->dom->xpath, $xpath);
    }
}
