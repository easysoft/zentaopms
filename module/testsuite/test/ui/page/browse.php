<?php
class browsePage extends page
{
    public function __construct($webdriver)
    {
        parent::__construct($webdriver);

        $xpath = array(
            'sumCount' => '//*[@id="featureBar"]/menu/li/a/span[2]',
            'type'     => '//*[@id="table-testsuite-browse"]//div[@class="dtable-cell-html"]/span',
            'name'     => '//*[@id="table-testsuite-browse"]//div[@class="dtable-cell-html"]/a',
            /*列表底部统计数*/
            'footerSumCount'     => '//*[@id="table-testsuite-browse"]/div[@class="dtable-footer"]/div/strong[1]',
            'footerPublicCount'  => '//*[@id="table-testsuite-browse"]/div[@class="dtable-footer"]/div/strong[2]',
            'footerPrivateCount' => '//*[@id="table-testsuite-browse"]/div[@class="dtable-footer"]/div/strong[3]'
        );
        $this->dom->xpath = array_merge($this->dom->xpath, $xpath);
    }
}
