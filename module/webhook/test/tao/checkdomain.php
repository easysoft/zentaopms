#!/usr/bin/env php
<?php

/**

title=测试 webhookTao::checkDomain();
timeout=0
cid=0

- 执行webhookTest模块的checkDomainTest方法，参数是'https://zentao.example.com'  @1
- 执行webhookTest模块的checkDomainTest方法，参数是'http://zentao.example.com:8080/'  @1
- 执行webhookTest模块的checkDomainTest方法，参数是'https://zentao.example.com/path'  @1
- 执行webhookTest模块的checkDomainTest方法，参数是'ftp://zentao.example.com'  @0
- 执行webhookTest模块的checkDomainTest方法，参数是'https://zentao.example.com?redirect=evil'  @1
- 执行webhookTest模块的checkDomainTest方法，参数是'https://zentao.example.com/#section'  @1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/tao.class.php';

su('admin');

$webhookTest = new webhookTaoTest();
r($webhookTest->checkDomainTest('https://zentao.example.com'))               && p() && e('1');
r($webhookTest->checkDomainTest('http://zentao.example.com:8080/'))          && p() && e('1');
r($webhookTest->checkDomainTest('https://zentao.example.com/path'))          && p() && e('1');
r($webhookTest->checkDomainTest('ftp://zentao.example.com'))                 && p() && e('0');
r($webhookTest->checkDomainTest('https://zentao.example.com?redirect=evil')) && p() && e('1');
r($webhookTest->checkDomainTest('https://zentao.example.com/#section'))      && p() && e('1');
