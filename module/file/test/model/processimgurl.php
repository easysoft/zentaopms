#!/usr/bin/env php
<?php

/**

title=测试 fileModel->processImgURL();
timeout=0
cid=16521

- 正则解析失败返回 Web 失败标识
 - 属性result @fail
 - 属性code @editor_image_parse_failed
- 正则解析失败不发布部分使用标记
 - 属性used @0
 - 属性album @101
- 正则解析失败保留原始正文 @1
- 不传入 editorList 时保持原内容
 - 属性content @<img src="/zentao/file-read-101.png" />
 - 属性used @0
- 字段中不存在 editorList 参数时保持原内容
 - 属性content @<img src="/zentao/file-read-101.png" />
 - 属性used @0
- PATH_INFO 相对地址转换为内部引用
 - 属性content @<img src="{101.png}" />
 - 属性used @101
- PATH_INFO 同站绝对地址转换为内部引用
 - 属性content @<img src="{101.png}" />
 - 属性used @101
- 同站绝对地址后跟换行时保留可渲染空格 @1
- 同站绝对地址后跟制表符时保留可渲染空格 @1
- 同站 HTTP 地址转换为内部引用
 - 属性content @<img src="{101.png}" />
 - 属性used @101
- 同站默认 HTTPS 端口转换为内部引用
 - 属性content @<img src="{101.png}" />
 - 属性used @101
- 协议相对地址转换为内部引用
 - 属性content @<img src="{101.png}" />
 - 属性used @101
- HTML 转义的同站绝对地址转换为内部引用
 - 属性content @<img src="{101.png}" />
 - 属性used @101
- 已有内部引用保持幂等
 - 属性content @<img src="{101.png}" />
 - 属性used @101
- 重复处理已规范化的内容保持幂等
 - 属性content @<img src="{101.png}" />
 - 属性used @101
- 外站绝对地址保持原内容且不标记使用
 - 属性content @<img src="https://external.example/zentao/file-read-101.png" />
 - 属性used @0
- 相似域名保持原内容且不标记使用
 - 属性content @<img src="https://retention.example.external.example/zentao/file-read-101.png" />
 - 属性used @0
- 非默认端口保持原内容且不标记使用
 - 属性content @<img src="https://retention.example:8443/zentao/file-read-101.png" />
 - 属性used @0
- 带用户凭据的地址保持原内容且不标记使用 @1
- 非文件读取路径保持原内容且不标记使用
 - 属性content @<img src="https://retention.example/other/file-read-101.png" />
 - 属性used @0
- data-src 不作为图片引用
 - 属性content @<img data-src="/zentao/file-read-101.png" />
 - 属性used @0
- 普通链接不作为图片引用
 - 属性content @<a href="/zentao/file-read-101.png">image</a>
 - 属性used @0

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

global $config;
zenData('file')->gen(0);

$config->requestType = 'PATH_INFO';
$config->webRoot     = '/zentao/';
$_SERVER['HTTP_HOST']   = 'retention.example';
$_SERVER['SCRIPT_NAME'] = '/zentao/index.php';

$uid      = 'editor-image';
$albums   = array($uid => array(101));
$fileTest = new fileModelTest();
$relative = helper::createLink('file', 'read', 'fileID=101', 'png');
$absolute = 'https://retention.example' . $relative;

$originalJit       = ini_get('pcre.jit');
$originalLimit     = ini_get('pcre.recursion_limit');
$originalBacktrack = ini_get('pcre.backtrack_limit');
$html = '<img ' . str_repeat('data-x="x" ', 100) . 'src="/zentao/file-read-101.png" />';
$data = (object)array('spec' => $html);
ini_set('pcre.jit', '0');
ini_set('pcre.recursion_limit', '50');
ini_set('pcre.backtrack_limit', '1000');
$failure = $fileTest->processImgURLTest($data, 'spec', $uid, $albums);

r($failure) && p('result,code') && e('fail,editor_image_parse_failed'); // 正则解析失败返回 Web 失败标识
r($failure) && p('used,album') && e('0,101'); // 正则解析失败不发布部分使用标记
$contentRetained = $failure['content'] === $html ? 1 : 0;
r($contentRetained) && p() && e('1'); // 正则解析失败保留原始正文

ini_set('pcre.jit', $originalJit);
ini_set('pcre.recursion_limit', $originalLimit);
ini_set('pcre.backtrack_limit', $originalBacktrack);

$data   = (object)array('spec' => '<img src="' . $relative . '" />');
$result = $fileTest->processImgURLTest($data, '', $uid, $albums);
r($result) && p('content,used') && e('<img src="/zentao/file-read-101.png" />,0'); // 不传入 editorList 时保持原内容

$data   = (object)array('spec' => '<img src="' . $relative . '" />');
$result = $fileTest->processImgURLTest($data, 'content', $uid, $albums);
r($result) && p('content,used') && e('<img src="/zentao/file-read-101.png" />,0'); // 字段中不存在 editorList 参数时保持原内容

$data   = (object)array('spec' => '<img src="' . $relative . '" />');
$result = $fileTest->processImgURLTest($data, 'spec', $uid, $albums);
r($result) && p('content,used') && e('<img src="{101.png}" />,101'); // PATH_INFO 相对地址转换为内部引用

$data   = (object)array('spec' => '<img src="' . $absolute . '" />');
$result = $fileTest->processImgURLTest($data, 'spec', $uid, $albums);
r($result) && p('content,used') && e('<img src="{101.png}" />,101'); // PATH_INFO 同站绝对地址转换为内部引用

$data   = (object)array('spec' => "<img src=\"{$absolute}\"\nalt=\"sample\">");
$result = $fileTest->processImgURLTest($data, 'spec', $uid, $albums);
$newlineProcessed = $result['content'] === "<img src=\"{101.png}\" \nalt=\"sample\">" && $result['used'] === '101' ? 1 : 0;
r($newlineProcessed) && p() && e('1'); // 同站绝对地址后跟换行时保留可渲染空格

$data   = (object)array('spec' => "<img src=\"{$absolute}\"\talt=\"sample\">");
$result = $fileTest->processImgURLTest($data, 'spec', $uid, $albums);
$tabProcessed = $result['content'] === "<img src=\"{101.png}\" \talt=\"sample\">" && $result['used'] === '101' ? 1 : 0;
r($tabProcessed) && p() && e('1'); // 同站绝对地址后跟制表符时保留可渲染空格

$data   = (object)array('spec' => '<img src="http://retention.example/zentao/file-read-101.png" />');
$result = $fileTest->processImgURLTest($data, 'spec', $uid, $albums);
r($result) && p('content,used') && e('<img src="{101.png}" />,101'); // 同站 HTTP 地址转换为内部引用

$data   = (object)array('spec' => '<img src="https://retention.example:443/zentao/file-read-101.png" />');
$result = $fileTest->processImgURLTest($data, 'spec', $uid, $albums);
r($result) && p('content,used') && e('<img src="{101.png}" />,101'); // 同站默认 HTTPS 端口转换为内部引用

$data   = (object)array('spec' => '<img src="//retention.example/zentao/file-read-101.png" />');
$result = $fileTest->processImgURLTest($data, 'spec', $uid, $albums);
r($result) && p('content,used') && e('<img src="{101.png}" />,101'); // 协议相对地址转换为内部引用

$config->requestType = 'GET';
$config->webRoot     = '/';
$_SERVER['SCRIPT_NAME'] = '/index.php';
$getRelative = helper::createLink('file', 'read', 'fileID=101', 'png');
$data   = (object)array('spec' => '<img src="' . htmlspecialchars('https://retention.example' . $getRelative, ENT_QUOTES) . '" />');
$result = $fileTest->processImgURLTest($data, 'spec', $uid, $albums);
r($result) && p('content,used') && e('<img src="{101.png}" />,101'); // HTML 转义的同站绝对地址转换为内部引用

$config->requestType = 'PATH_INFO';
$config->webRoot     = '/zentao/';
$_SERVER['SCRIPT_NAME'] = '/zentao/index.php';
$data   = (object)array('spec' => '<img src="{101.png}" />');
$result = $fileTest->processImgURLTest($data, 'spec', $uid, $albums);
r($result) && p('content,used') && e('<img src="{101.png}" />,101'); // 已有内部引用保持幂等

$data = (object)array('spec' => '<img src="' . $absolute . '" />');
$fileTest->processImgURLTest($data, 'spec', $uid, $albums);
$result = $fileTest->processImgURLTest($data, 'spec', $uid, $albums);
r($result) && p('content,used') && e('<img src="{101.png}" />,101'); // 重复处理已规范化的内容保持幂等

$data   = (object)array('spec' => '<img src="https://external.example/zentao/file-read-101.png" />');
$result = $fileTest->processImgURLTest($data, 'spec', $uid, $albums);
r($result) && p('content,used') && e('<img src="https://external.example/zentao/file-read-101.png" />,0'); // 外站绝对地址保持原内容且不标记使用

$data   = (object)array('spec' => '<img src="https://retention.example.external.example/zentao/file-read-101.png" />');
$result = $fileTest->processImgURLTest($data, 'spec', $uid, $albums);
r($result) && p('content,used') && e('<img src="https://retention.example.external.example/zentao/file-read-101.png" />,0'); // 相似域名保持原内容且不标记使用

$data   = (object)array('spec' => '<img src="https://retention.example:8443/zentao/file-read-101.png" />');
$result = $fileTest->processImgURLTest($data, 'spec', $uid, $albums);
r($result) && p('content,used') && e('<img src="https://retention.example:8443/zentao/file-read-101.png" />,0'); // 非默认端口保持原内容且不标记使用

$data   = (object)array('spec' => '<img src="https://user@retention.example/zentao/file-read-101.png" />');
$result = $fileTest->processImgURLTest($data, 'spec', $uid, $albums);
$credentialsUnchanged = $result['content'] === '<img src="https://user@retention.example/zentao/file-read-101.png" />' && $result['used'] === '0' ? 1 : 0;
r($credentialsUnchanged) && p() && e('1'); // 带用户凭据的地址保持原内容且不标记使用

$data   = (object)array('spec' => '<img src="https://retention.example/other/file-read-101.png" />');
$result = $fileTest->processImgURLTest($data, 'spec', $uid, $albums);
r($result) && p('content,used') && e('<img src="https://retention.example/other/file-read-101.png" />,0'); // 非文件读取路径保持原内容且不标记使用

$data   = (object)array('spec' => '<img data-src="/zentao/file-read-101.png" />');
$result = $fileTest->processImgURLTest($data, 'spec', $uid, $albums);
r($result) && p('content,used') && e('<img data-src="/zentao/file-read-101.png" />,0'); // data-src 不作为图片引用

$data   = (object)array('spec' => '<a href="/zentao/file-read-101.png">image</a>');
$result = $fileTest->processImgURLTest($data, 'spec', $uid, $albums);
r($result) && p('content,used') && e('<a href="/zentao/file-read-101.png">image</a>,0'); // 普通链接不作为图片引用