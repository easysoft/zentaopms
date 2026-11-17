<?php
class importTaskPage extends page
{
    public function __construct($webdriver)
    {
        parent::__construct($webdriver);
        $xpath = array(
            'firstCheckbox' => "(//*[@id='table-execution-importtask']//div[@data-col='id'])[2]/div/div",
            'firstId'       => "(//*[@id='table-execution-importtask']//div[@data-col='id'])[2]/div",
            'firstName'     => "(//*[@id='table-execution-importtask']//div[@data-col='name'])[2]/div/a",
            'num'           => "//*[@id='table-execution-importtask']//div[@class='dtable-footer']//strong",
            'saveBtn'       => "//*[@id='table-execution-importtask']//div[@class='dtable-footer']/nav[1]/button"
        );
        $this->dom->xpath = array_merge($this->dom->xpath, $xpath);
    }
}
