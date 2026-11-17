<?php
class taskPage extends page
{
    public function __construct($webdriver)
    {
        parent::__construct($webdriver);
        $xpath = array(
            /* 标签 */
            'all'          => "//*[@id='featureBar']/menu/li[1]/a",
            'unclosed'     => "//*[@id='featureBar']/menu/li[2]/a",
            'assignedtome' => "//*[@id='featureBar']/menu/li[3]/a",
            'myinvolved'   => "//*[@id='featureBar']/menu/li[4]/a",
            'assignedbyme' => "//*[@id='featureBar']/menu/li[5]/a",
            'needconfirm'  => "//*[@id='featureBar']/menu/li[6]/a",
            'more'         => "//*[@id='featureBar']/menu/li[7]/a",
            'wait'         => "//*[@id='status']/menu/menu/li[1]/a",
            'doing'        => "//*[@id='status']/menu/menu/li[2]/a",
            'undone'       => "//*[@id='status']/menu/menu/li[3]/a",
            'finishedbyme' => "//*[@id='status']/menu/menu/li[4]/a",
            'done'         => "//*[@id='status']/menu/menu/li[5]/a",
            'closed'       => "//*[@id='status']/menu/menu/li[6]/a",
            'cancel'       => "//*[@id='status']/menu/menu/li[7]/a",
            'delayed'      => "//*[@id='status']/menu/menu/li[8]/a",
            'num'          => "//*[@id='tasks']/div[@class='dtable-footer']//strong[1]",
            /* 列表 */
            'firstCheckbox'   => "(//*[@id='tasks']//div[@data-col='id'])[2]/div/div",
            'firstName'       => "(//*[@id='tasks']//div[@data-col='name'])[2]/div/a",
            'firstStatus'     => "(//*[@id='tasks']//div[@data-col='status'])[2]//span",
            'firstAssignedTo' => "(//*[@id='tasks']//div[@data-col='assignedTo'])[2]//span",
            'statusBtn'       => "(//div[@class='dtable-footer']//span[@class='caret-up'])[1]",
            'closedBtn'       => "//a[contains(@data-url, 'batchClose')]",
            'cancelBtn'       => "//a[contains(@data-url, 'batchCancel')]",
            'assignedToBtn'   => "(//div[@class='dtable-footer']//span[@class='caret-up'])[3]",
            'users'           => "//div[@class='item-title' and text()='admin']",
            'modal'           => "//div[contains(@id,'modal')]",
        );
        $this->dom->xpath = array_merge($this->dom->xpath, $xpath);
    }
}
