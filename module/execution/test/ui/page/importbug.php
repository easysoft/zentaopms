<?php
class importBugPage extends page
{
    public function __construct($webdriver)
    {
        parent::__construct($webdriver);
        $xpath = array(
            'firstCheckbox' => "(//*[@id='table-execution-importbug']//div[@data-col='id'])[2]/div/div",
            'firstId'       => "(//*[@id='table-execution-importbug']//div[@data-col='id'])[2]/div",
            'num'           => "//*[@id='table-execution-importbug']//div[@class='dtable-footer']//strong",
            'saveBtn'       => "//*[@id='table-execution-importbug']//div[@class='dtable-footer']/nav[1]/button"
        );
        $this->dom->xpath = array_merge($this->dom->xpath, $xpath);
    }
}
