<?php
class linkCasePage extends page
{
    public function __construct($webdriver)
    {
        parent::__construct($webdriver);
        $xpath = array(
            'num'      => "//*[@id='table-testtask-linkcase']/div[@class='dtable-footer']/div[2]/strong",
            'checkbox' => "(//*[@id='table-testtask-linkcase']//div[@data-col='id'])[2]/div/div",
            'saveBtn'  => "//*[@id='table-testtask-linkcase']/div[@class='dtable-footer']/nav[1]/button"
        );
        $this->dom->xpath = array_merge($this->dom->xpath, $xpath);
    }
}
