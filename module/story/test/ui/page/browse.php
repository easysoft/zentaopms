<?php
class browsePage extends page
{
    public function __construct($webdriver)
    {
        parent::__construct($webdriver);

        $xpath = array(
            'browseStoryName' => "(//*[@id='stories']/div[contains(@class,'dtable-body')]/div[contains(@class,'dtable-fixed-left')]/div//a)[1]"
        );
        $this->dom->xpath = array_merge($this->dom->xpath, $xpath);
    }
}
