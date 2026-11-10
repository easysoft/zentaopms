#!/usr/bin/env php
<?php

/**

title=测试 fileModel::sendEditorImageError();
timeout=0
cid=0

- Web 请求返回稳定的失败响应
 - 属性result @fail
 - 属性status @fail
 - 属性code @editor_image_parse_failed
- Web 请求提示用户简化图片格式并重试属性hasRetry @1
- API 请求返回错误对象、失败标识和 HTTP 400
 - 属性error @1
 - 属性code @editor_image_parse_failed
 - 属性httpCode @400
- API 请求提示用户简化图片格式并重试属性hasRetry @1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

$fileTest = new fileModelTest();
$web      = $fileTest->sendEditorImageErrorTest('spec');
$api      = $fileTest->sendEditorImageErrorTest('spec', true);

r($web) && p('result,status,code') && e('fail,fail,editor_image_parse_failed'); // Web 请求返回稳定的失败响应
r($web) && p('hasRetry') && e('1'); // Web 请求提示用户简化图片格式并重试
r($api) && p('error,code,httpCode') && e('1,editor_image_parse_failed,400'); // API 请求返回错误对象、失败标识和 HTTP 400
r($api) && p('hasRetry') && e('1'); // API 请求提示用户简化图片格式并重试