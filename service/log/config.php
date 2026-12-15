<?php
/**
 * JSONL 日志 topic 与容量策略。
 */
return array(
    'levels' => array('debug', 'info', 'notice', 'warning', 'error'),
    'defaults' => array(
        'retentionDays'    => 30,
        'defaultQueryDays' => 7,
        'maxBytesPerDay'   => 67108864,
        'maxMessageLength' => 16384,
        'maxFields'        => 32,
        'maxFieldLength'   => 16384,
        'truncateMarker'   => true,
        'pruneProbability' => 1,
    ),
    'topics' => array(
        'error'             => array('levels' => array('debug', 'info', 'notice', 'warning', 'error')),
        'cron'              => array('levels' => array('debug', 'info', 'notice', 'warning', 'error')),
        'http_client'       => array('levels' => array('debug', 'info', 'notice', 'warning', 'error')),
        'zai'               => array('levels' => array('debug', 'info', 'notice', 'warning', 'error'), 'maxMessageLength' => 65536, 'maxFieldLength' => 65536, 'truncateMarker' => false),
        'metric'            => array('levels' => array('debug', 'info', 'notice', 'warning', 'error')),
        'bi_sync'           => array('levels' => array('debug', 'info', 'notice', 'warning', 'error')),
        'upgrade'           => array('levels' => array('debug', 'info', 'notice', 'warning', 'error')),
        'sql'               => array('levels' => array('debug', 'warning', 'error')),
        'debug'             => array('levels' => array('debug')),
        'webhook'           => array('levels' => array('debug', 'info', 'notice', 'warning', 'error'), 'maxMessageLength' => 65536, 'maxFieldLength' => 65536, 'truncateMarker' => false),
        'entry_access'      => array('levels' => array('debug', 'info', 'notice', 'warning', 'error')),
        'api_access'        => array('levels' => array('debug', 'info', 'notice', 'warning', 'error'), 'maxMessageLength' => 32768, 'maxFieldLength' => 32768),
        'report_generation' => array('levels' => array('debug', 'info', 'notice', 'warning', 'error')),
    ),
);
