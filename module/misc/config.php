<?php
global $lang;
$config->misc->api          = 'https://api.zentao.net';
$config->misc->sendEventAPI = 'https://www.zentao.net/misc-event-install.html';
$config->misc->enApi        = 'https://api.zentao.pm';
$config->misc->qucheng      = 'https://www.qucheng.com';
$config->misc->zentaonet    = 'https://www.zentao.net';
$config->misc->featureLimit = '2024-06-14';

/*
 * 新功能提醒配置。后续新增提醒只需追加一项。
 * - code: 功能代号，唯一
 * - images: 图片列表，可用 {lang} 占位（cn/en）
 *   每项可为图片路径，或 array('src' => 路径, 'title' => 标题, 'desc' => 描述)，title/desc 可选
 * - editions: 可选，适用版本；空表示全部
 * - linkItem: 可选，了解更多跳转 item；可为字符串或按 edition 的数组
 * - editionImages: 可选，按 edition 覆盖 images
 */
$featureNoticeImages  = array();
$featureNoticeSources = array(
    'aichat'      => 'static/svg/ai-chat1.svg',
    'aicode'      => 'static/svg/ai-coding.svg',
    'aiskills'    => 'static/svg/ai-skills1.svg',
    'aiagent'     => 'static/svg/ai-agent.svg',
    'aiauto'      => 'static/svg/ai-auto.svg',
    'aidigital'   => 'static/svg/ai-digital.svg',
    'aiplatform'  => 'static/svg/ai-platform.svg',
    'aiknowledge' => 'static/svg/ai-knowledge.svg'
);
foreach($featureNoticeSources as $name => $src)
{
    if(!isset($lang->misc->featureNotice['aipro'][$name]['title']) or !isset($lang->misc->featureNotice['aipro'][$name]['desc'])) continue;

    $featureNoticeImages[] = array(
        'src'   => $src,
        'title' => $lang->misc->featureNotice['aipro'][$name]['title'],
        'desc'  => $lang->misc->featureNotice['aipro'][$name]['desc']
    );
}

$config->featureNotice = array();
if($featureNoticeImages) $config->featureNotice[] = array('code' => 'aipro', 'images' => $featureNoticeImages);
