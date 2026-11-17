<?php
class testtaskPage extends page
{
    public function __construct($webdriver)
    {
        parent::__construct($webdriver);
        $xpath = array(
            'totalCheckbox' => "//*[@id='taskTable']/div[@class='dtable-footer']/div/div",
            'report'        => "(//*[@id='taskTable']/div[@class='dtable-footer']//button)[1]",
            'total'         => "//*[@id='taskTable']/div[@class='dtable-footer']/div[2]/strong[1]",
            'waiting'       => "//*[@id='taskTable']/div[@class='dtable-footer']/div[2]/strong[2]",
            'doing'         => "//*[@id='taskTable']/div[@class='dtable-footer']/div[2]/strong[3]",
            'blocked'       => "//*[@id='taskTable']/div[@class='dtable-footer']/div[2]/strong[4]",
            'done'          => "//*[@id='taskTable']/div[@class='dtable-footer']/div[2]/strong[5]",
            'modalInfo'     => "//div[@class='modal-body']"
        );
        $this->dom->xpath = array_merge($this->dom->xpath, $xpath);
    }
}
