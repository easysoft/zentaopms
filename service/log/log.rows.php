<?php
/**
 * JSONL 行归一化。
 */
class logRows
{
    public static function normalize(array $event): array
    {
        $fields  = isset($event['fields']) && is_array($event['fields']) ? $event['fields'] : array();
        $topic   = (string)($event['topic'] ?? ($fields['topic'] ?? ''));
        $account = (string)($fields['account'] ?? '');

        if(in_array($topic, array('cron', 'metric', 'bi_sync'), true) && ($account === '' || $account === 'guest')) $account = 'system';

        return array(
            'eventID'   => (string)($event['eventID'] ?? ''),
            'time'      => (string)($event['time'] ?? ''),
            'date'      => (string)($event['date'] ?? ''),
            'level'     => (string)($event['level'] ?? ''),
            'topic'     => $topic,
            'message'   => (string)($event['message'] ?? ''),
            'nodeID'    => (string)($event['nodeID'] ?? ''),
            'requestID' => (string)($event['requestID'] ?? ($fields['requestID'] ?? '')),
            'execID'    => (string)($event['execID'] ?? ($fields['execID'] ?? '')),
            'durationMs'=> (string)($event['durationMs'] ?? ''),
            'statusCode'=> (string)($event['statusCode'] ?? ''),
            'module'    => (string)($fields['module'] ?? ''),
            'method'    => (string)($fields['method'] ?? ''),
            'account'   => $account,
            'uri'       => (string)($fields['uri'] ?? ''),
            'apiVersion'=> (string)($fields['apiVersion'] ?? ''),
            'entry'     => (string)($fields['entry'] ?? ''),
            'action'    => (string)($fields['action'] ?? ''),
            'httpMethod'=> (string)($fields['httpMethod'] ?? ''),
            'file'      => (string)($fields['file'] ?? ''),
            'line'      => (string)($fields['line'] ?? ''),
            'trace'     => (string)($fields['trace'] ?? ''),
            'fields'    => $fields,
        );
    }

    /**
     * 格式化模块方法，API 日志附带版本号。
     *
     * @param  array|object $row
     * @access public
     * @return string
     */
    public static function moduleMethod(array|object $row): string
    {
        $row    = (array)$row;
        $module = trim((string)($row['module'] ?? ''));
        $method = trim((string)($row['method'] ?? ''));
        if($module === '') $module = trim((string)($row['entry'] ?? ''));
        if($method === '') $method = trim((string)($row['action'] ?? ($row['httpMethod'] ?? '')));

        $moduleMethod = trim($module . ($method !== '' ? '/' . $method : ''), '/');
        $apiVersion   = trim((string)($row['apiVersion'] ?? ''));
        if($apiVersion === '') return $moduleMethod;
        return $apiVersion . ($moduleMethod !== '' ? '/' . $moduleMethod : '');
    }
}
