<?php
$config->zai->zaiTokenTTL        = 1200;
$config->zai->installUrl         = 'https://www.zentao.net/book/zentaopms/zai-install-1774.html';
$config->zai->vectorEnqueueLimit = 1000; // 向量化每次入队最大数量
$config->zai->vectorQueueLimit   = 5000; // 向量化每次出队最大数量
$config->zai->vectorBatchSize    = 250; // 向量化每次同步ZAI最大数量
$config->zai->vectorMaxRetries   = 3; // 向量化每次同步ZAI失败后重试次数

/* ZAI 请求日志：开启后把与 ZAI 交互的原始请求与响应写入 tmp/log/zai[_cli].<Ymd>.log.php，便于排查问题（开启 debug 时同样记录）。
   可在 config/my.php 里单独打开而不开 debug：$config->zai = new stdclass(); $config->zai->log = true;
   日志中请求头里的密钥会掩码，上传文件只记录文件信息，请求体与响应体超过 logBodyLimit 时截断。 */
/* ZAI request log: write the raw requests and responses to tmp/log/zai[_cli].<Ymd>.log.php for troubleshooting (debug mode also logs).
   Turn it on alone in config/my.php: $config->zai = new stdclass(); $config->zai->log = true;
   Keys in the headers are masked, uploads are logged with the file information only, bodies are truncated at logBodyLimit. */
if(!isset($config->zai->log))          $config->zai->log          = false;
if(!isset($config->zai->logBodyLimit)) $config->zai->logBodyLimit = 30000;
