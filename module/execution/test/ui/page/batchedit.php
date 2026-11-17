<?php
class batchEditPage extends page
{
    public function __construct($webdriver)
    {
        parent::__construct($webdriver);
        $xpath = array(
            'nameTip'   => "(//td[@data-name='name']//div[contains(@class, 'form-tip')])[1]",
            'beginTip'  => "(//td[@data-name='begin']//div[contains(@class, 'form-tip')])[1]",
            'endTip'    => "(//td[@data-name='end']//div[contains(@class, 'form-tip')])[1]",
            'submitBtn' => "//button[@type='submit']",
        );
        $this->dom->xpath = array_merge($this->dom->xpath, $xpath);
    }
}
