#!/usr/bin/env php
<?php
declare(strict_types=1);
/**
 * 自然语言查询的浏览器回归测试，不创建业务数据。
 * Browser regression tests for natural-language queries without business fixtures.
 *
 * @copyright Copyright 2009-2026 禅道软件（青岛）有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license   ZPL(https://zpl.pub/page/zplv12.html)
 * @package   dataview
 *
 * title=自然语言查询的模式切换及跨版本兼容
 * timeout=0
 * cid=1
 * - 旧扩展内部 iframe 的模式切换 @SUCCESS
 * - 当前扩展的请求失效和恢复 @SUCCESS
 * - 外部 iframe 的模式切换 @SUCCESS
 * - 功能关闭时普通查询可用 @SUCCESS
 * - 资源缺失时普通查询可用 @SUCCESS
 */
chdir(__DIR__);
include '../lib/naturallanguagequery.ui.class.php';

$tester = new naturalLanguageQueryTester();
try
{
    foreach(array('legacy', 'current', 'external', 'disabled', 'missing') as $case)
    {
        r($tester->checkCase($case)) && p('status') && e('SUCCESS');
    }
}
finally
{
    $tester->closeBrowser();
}
