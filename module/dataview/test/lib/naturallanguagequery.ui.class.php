<?php
declare(strict_types=1);
/**
 * The browser tester for natural-language query of ZenTaoPMS.
 *
 * @copyright Copyright 2009-2026 禅道软件（青岛）有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license   ZPL(https://zpl.pub/page/zplv12.html)
 * @package   dataview
 */
include dirname(__DIR__, 4) . '/test/lib/ui.php';

class naturalLanguageQueryTester extends tester
{
    /**
     * 在隔离页面中运行真实 DOM 断言。
     * Run real DOM assertions in an isolated browser page.
     *
     * @param  string $case
     * @access public
     * @return array
     */
    public function checkCase(string $case): array
    {
        /* 独立进程隔离模板依赖替身，不覆盖 UI 框架中的类。 */
        /* Isolate template doubles from the UI framework's classes. */
        $fixture = dirname(__DIR__) . '/ui/naturallanguagequery.html.php';
        $process = proc_open(array(PHP_BINARY, '-n', $fixture, $case), array(1 => array('pipe', 'w'), 2 => array('pipe', 'w')), $pipes);
        if(!is_resource($process)) return $this->failed('Cannot render browser fixture.');

        $html  = stream_get_contents($pipes[1]);
        $error = stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        if(proc_close($process) !== 0) return $this->failed($error);

        $driver = $this->webdriver->driver;
        $driver->get('data:text/html;base64,' . base64_encode($html));
        $driver->findElement(\Facebook\WebDriver\WebDriverBy::id('runTests'))->click();
        $driver->wait(10, 50)->until(function() use ($driver)
        {
            return $driver->executeScript("return document.getElementById('testResults').dataset.status !== 'running';");
        });

        $results = $driver->findElement(\Facebook\WebDriver\WebDriverBy::id('testResults'));
        if($results->getAttribute('data-status') !== 'passed') return $this->failed($results->getText());
        return $this->success($results->getText());
    }
}
