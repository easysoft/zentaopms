<?php
class browsePage extends page
{
    public function __construct($webdriver)
    {
        parent::__construct($webdriver);

        $xpath = array(
            'settings'        => "//*[@id='navbar']//a[@data-id='settings']/span",
            'browseStoryName' => "(//*[@id='stories']/div[contains(@class,'dtable-body')]/div[contains(@class,'dtable-fixed-left')]/div//a)[1]",
            /*业务需求列表中可点击的拆分按钮*/
            'decompose'       => "//*[@id='stories']//nav[contains(@class, 'toolbar')]/a[./i[contains(@class, 'icon-split')]]",
            /*业务需求列表中不可点击的拆分按钮*/
            'subdivide'       => "//*[@id='stories']//nav[contains(@class, 'toolbar')]/button[./i[contains(@class,'icon-split')]]",
            /*批量操作*/
            'firstSelect'       => "//*[@id='stories']/div[2]/div[1]/div/div[1]/div/div",
            'batchEdit'         => "//*[@id='stories']//button[contains(@data-formaction,'batchEdit')]",
            'batchMore'         => "//*[@id='stories']//div[@class='dtable-footer']//button[./span[@class='caret-up']]",
            'batchAssign'       => "//*[@class='dtable-footer']//button[contains(@class,'batchAssignToBtn')]",
            'batchAssignSearch' => "//*[@type='text']",
            'batchAssignAdmin'  => "//*[@data-page='product-browse']//menu/menu//a[@data-account= 'admin']",
            /*需求列表tab及数量*/
            'all'             => '//*[@id="featureBar"]/menu/li[1]/a',
            'open'            => '//*[@id="featureBar"]/menu/li[2]/a',
            'assignedToMe'    => '//*[@id="featureBar"]/menu/li[3]/a',
            'createdByMe'     => '//*[@id="featureBar"]/menu/li[4]/a',
            'reviewByMe'      => '//*[@id="featureBar"]/menu/li[5]/a',
            'draft'           => '//*[@id="featureBar"]/menu/li[6]/a',
            'more'            => '//*[@id="featureBar"]/menu/li[9]',
            'moreSR'          => '//*[@id="featureBar"]/menu/li[7]',
            'reviewedByMe'    => '//a[@data-id="reviewedbyme"]',
            'assignedByMe'    => '//a[@data-id="assignedbyme"]',
            'closedByMe'      => '//a[@data-id="closedbyme"]',
            'activated'       => '//a[@data-id="activestory"]',
            'changing'        => '//a[@data-id="changingstory"]',
            'reviewing'       => '//a[@data-id="reviewingstory"]',
            'toBeClosed'      => '//a[@data-id="willclose"]',
            'closed'          => '//a[@data-id="closedstory"]',
            'allNum'          => '//*[@id="featureBar"]/menu/li[1]/a/span[2]',
            'openNum'         => '//*[@id="featureBar"]/menu/li[2]/a/span[2]',
            'assignedToMeNum' => '//*[@id="featureBar"]/menu/li[3]/a/span[2]',
            'createdByMeNum'  => '//*[@id="featureBar"]/menu/li[4]/a/span[2]',
            'reviewByMeNum'   => '//*[@id="featureBar"]/menu/li[5]/a/span[2]',
            'draftNum'        => '//*[@id="featureBar"]/menu/li[6]/a/span[2]',
            'moreNum'         => '//*[@id="featureBar"]/menu/li[9]/a/span[2]',
            'moreNumSR'       => '//*[@id="featureBar"]/menu/li[7]/a/span[2]',
            'exportBtn'       => "//*[@id='exportBtn']",
            'firstStory'      => '//*[@id="stories"]/div[2]/div[1]/div/div[1]',
        );
        $this->dom->xpath = array_merge($this->dom->xpath, $xpath);
    }
}
