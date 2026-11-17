<?php
class viewPage extends page
{
    public function __construct($webdriver)
    {
        parent::__construct($webdriver);
        $xpath = array(
            'basic'               => "//*[@id='releaseTabs']/div[1]/ul/li[5]",
            'basicSystemName'     => "//*[@class='section']/table/tbody/tr[2]/td",
            'basicreleasename'    => "//*[@class='section']/table/tbody/tr[3]/td",
            'basicstatus'         => "//*[@class='section']/table/tbody/tr[4]/td",
            'basicplandate'       => "//*[@class='section']/table/tbody/tr[5]/td",
            'linkStoryBtn'        => "//*[@id='finishedStory']//span[text()='关联研发需求']",
            'linkStoryBtnBottom'  => "//*[@id='unlinkStoryList']/div[4]/nav/button/span",
            'basicreleasedate'    => "//*[@id='releaseInfo']/div[2]/div[1]/table/tbody/tr[6]/td",
            'searchBtn'           => "//*[@class='btn primary']",
            'selectAllStory'      => "//*[@id='unlinkStoryList']/div[4]/div/div/label",
            'finishedStoryNum'    => "//*[@id='finishedStoryDTable']/div[4]/div[2]/strong[1]",
            'unlinkFirBtn'        => "//*[@id='finishedStoryDTable']/div[3]/div[3]/div/div/div/nav/a/i",
            'allFinishedStoryBtn' => "//*[@id='finishedStoryDTable']/div[4]/div/div/label",
            'batchUnlinkBtn'      => "//*[@id='finishedStoryDTable']/div[4]/nav[1]/button[1]/span",
            /*发布关联Bug的元素*/
            'resolvedBugTab'    => "//*[@id='mainContent']/div[2]/div/div/div/div/ul/li[2]/a/span",
            'linkBugBtn'        => "//*[@id='mainContent']/div[2]/div/div/div/div[2]/div[2]/div/button/span",
            'selectAllBug'      => "//*[@id='linkBugList']/div[4]/div/div/label",
            'linkBugBtnBottom'  => "//*[@id='linkBugList']/div[4]/nav[1]/button/span",
            'resolvedBugNum'    => "//*[@id='resolvedBugDTable']/div[4]/div[2]/strong",
            'unlinkFirBugBtn'   => "//*[@id='resolvedBugDTable']/div[3]/div[3]/div/div/div/nav/a/i",
            'allResolvedBugBtn' => "//*[@id='resolvedBugDTable']/div[4]/div/div/label",
            'batchUnlinkBugBtn' => "//*[@id='resolvedBugDTable']/div[4]/nav[1]/button[1]/span"
        );
        $this->dom->xpath = array_merge($this->dom->xpath, $xpath);
    }
}
