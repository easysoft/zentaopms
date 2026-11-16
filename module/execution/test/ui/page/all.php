<?php
class allPage extends page
{
    public function __construct($webdriver)
    {
        parent::__construct($webdriver);
        $xpath = array(
            /* 列表字段 */
            'allCheckbox'   => "(//*[@id='table-execution-all']//div[@class='dtable-footer']/div[1]/div)",
            'firstCheckbox' => "(//*[@id='table-execution-all']//div[@data-col='rawID'])[2]/div/div",
            'firstId'       => "(//*[@id='table-execution-all']//div[@data-col='rawID'])[2]/div",
            'firstName'   => "(//*[@id='table-execution-all']//div[@data-col='nameCol'])[2]//a",
            'firstBegin'  => "(//*[@id='table-execution-all']//div[@data-col='begin'])[2]",
            'firstEnd'    => "(//*[@id='table-execution-all']//div[@data-col='end'])[2]",
            /* 标签 */
            'allTab'       => "//*[@id='featureBar']/menu/li[1]/a",
            'undoneTab'    => "//*[@id='featureBar']/menu/li[2]/a",
            'waitTab'      => "//*[@id='featureBar']/menu/li[3]/a",
            'doingTab'     => "//*[@id='featureBar']/menu/li[4]/a",
            'suspendedTab' => "//*[@id='featureBar']/menu/li[5]/a",
            'delayedTab'   => "//*[@id='featureBar']/menu/li[6]/a",
            'closedTab'    => "//*[@id='featureBar']/menu/li[7]/a",
            /* 搜索不到执行数据的提示信息 */
            'tips' => "//*[@id='table-execution-all']/div/div/div",
            /* 批量编辑状态 */
            'statusBtn' => "//*[@id='table-execution-all']/div[@class='dtable-footer']/nav[1]/button",
            'wait'      => "//*[@data-page='execution-all']/div[2]/menu/menu/li[1]/a",
            'doing'     => "//*[@data-page='execution-all']/div[2]/menu/menu/li[2]/a",
            'suspended' => "//*[@data-page='execution-all']/div[2]/menu/menu/li[3]/a",
            'closed'    => "//*[@data-page='execution-all']/div[2]/menu/menu/li[4]/a",
            'modalBtn'  => "//div[@class='modal-footer']/nav/button[1]",
            /* 列表底部统计数据 */
            'num' => "//*[@id='table-execution-all']//div[@class='dtable-check-info']/strong",

        );
        $this->dom->xpath = array_merge($this->dom->xpath, $xpath);
    }
}
