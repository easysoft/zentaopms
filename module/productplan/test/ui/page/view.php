<?php
class viewPage extends page
{
    public function __construct($webdriver)
    {
        parent::__construct($webdriver);
        $xpath = array(
            'planTitle'      => "//*[@id='planInfo']/table/tbody/tr[1]/td",
            'delTag'         => "//*[@id='mainContent']/div[1]/div/span[2]",
            'confirm'        => "//button[@z-key='confirm']",
            'status'         => "//*[@id='planInfo']/table/tbody/tr[last()-1]/td",
            'begin'          => "//*[@id='planInfo']/table/tbody/tr[2]/td",
            'end'            => "//*[@id='planInfo']/table/tbody/tr[3]/td",
            'parent'         => "//*[@id='planInfo']/table/tbody/tr[2]/td/a",
            'selectAllStory' => "//*[@id='unlinkStoryList']/div[4]/div[1]/div/label",
            'selectAllBug'   => "//*[@id='unlinkBugList']/div[4]/div[1]/div/label",
            'checkInfoStory' => "//*[@id='storyDTable']/div[3]/div[2]",
            'checkInfoBug'   => "//*[@id='bugDTable']/div[3]/div[2]",
            'allLinkedStory' => "//*[@id='storyDTable']/div[4]/div[1]/div",
            'allLinkedBug'   => "//*[@id='bugDTable']/div[4]/div[1]/div",
            'unlinkFirStory' => "//*[@id='storyDTable-cell-0-10']/div/nav/a[1]",
            'unlikFirBug'    => "//*[@id='bugDTable-cell-0-6']/div/nav/a",
            'storyLinkNum'   => "//*[@id='storyDTable']/div[4]/nav/div[1]",
            'bugLinkNum'     => "//*[@id='bugDTable']/div[4]/nav/div[1]",
        );
        $this->dom->xpath = array_merge($this->dom->xpath, $xpath);
    }
}
