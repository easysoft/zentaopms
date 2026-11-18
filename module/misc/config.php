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
$config->featureNotice = array();
$config->featureNotice[] = array(
    'code'     => 'aipro',
    'editions' => array('biz', 'max', 'ipd'),
    'images'   => array(
        array('src' => 'static/svg/ai-chat1.svg',      'title' => $lang->misc->featureNotice['aipro']['aichat']['title'],       'desc' => $lang->misc->featureNotice['aipro']['aichat']['desc']),
        array('src' => 'static/svg/ai-coding.svg',     'title' => $lang->misc->featureNotice['aipro']['aicode']['title'],       'desc' => $lang->misc->featureNotice['aipro']['aicode']['desc']),
        array('src' => 'static/svg/ai-skills1.svg',    'title' => $lang->misc->featureNotice['aipro']['aiskills']['title'],     'desc' => $lang->misc->featureNotice['aipro']['aiskills']['desc']),
        array('src' => 'static/svg/ai-agent.svg',      'title' => $lang->misc->featureNotice['aipro']['aiagent']['title'],      'desc' => $lang->misc->featureNotice['aipro']['aiagent']['desc']),
        array('src' => 'static/svg/ai-auto.svg',       'title' => $lang->misc->featureNotice['aipro']['aiauto']['title'],       'desc' => $lang->misc->featureNotice['aipro']['aiauto']['desc']),
        array('src' => 'static/svg/ai-digital.svg',    'title' => $lang->misc->featureNotice['aipro']['aidigital']['title'],    'desc' => $lang->misc->featureNotice['aipro']['aidigital']['desc']),
        array('src' => 'static/svg/ai-platform.svg',   'title' => $lang->misc->featureNotice['aipro']['aiplatform']['title'],   'desc' => $lang->misc->featureNotice['aipro']['aiplatform']['desc']),
        array('src' => 'static/svg/ai-knowledge.svg',  'title' => $lang->misc->featureNotice['aipro']['aiknowledge']['title'],  'desc' => $lang->misc->featureNotice['aipro']['aiknowledge']['desc'])
    )
);
