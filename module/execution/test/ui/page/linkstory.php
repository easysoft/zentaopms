<?php
class linkStoryPage extends page
{
    public function __construct($webdriver)
    {
        parent::__construct($webdriver);
        $xpath = array(
        'firstCheckbox' => "(//*[@id='table-execution-linkstory']//div[@data-col='id'])[2]/div/div",
        'firstName'     => "(//*[@id='table-execution-linkstory']//div[@data-col='title'])[2]//a",
        'saveBtn'       => "//*[@id='table-execution-linkstory']//div[@class='dtable-footer']/nav[1]/button",
        );
        $this->dom->xpath = array_merge($this->dom->xpath, $xpath);
    }
}
