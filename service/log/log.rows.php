<?php
/**
 * JSONL 行归一化。
 */
class logRows
{
    public static function normalize(array $event): array
    {
        $fields = isset($event['fields']) && is_array($event['fields']) ? $event['fields'] : array();
        return array(
            'eventID'   => (string)($event['eventID'] ?? ''),
            'time'      => (string)($event['time'] ?? ''),
            'date'      => (string)($event['date'] ?? ''),
            'level'     => (string)($event['level'] ?? ''),
            'topic'     => (string)($event['topic'] ?? ($fields['topic'] ?? '')),
            'message'   => (string)($event['message'] ?? ''),
            'nodeID'    => (string)($event['nodeID'] ?? ''),
            'requestID' => (string)($event['requestID'] ?? ($fields['requestID'] ?? '')),
            'execID'    => (string)($event['execID'] ?? ($fields['execID'] ?? '')),
            'durationMs'=> (string)($event['durationMs'] ?? ''),
            'statusCode'=> (string)($event['statusCode'] ?? ''),
            'module'    => (string)($fields['module'] ?? ''),
            'method'    => (string)($fields['method'] ?? ''),
            'account'   => (string)($fields['account'] ?? ''),
            'uri'       => (string)($fields['uri'] ?? ''),
            'file'      => (string)($fields['file'] ?? ''),
            'line'      => (string)($fields['line'] ?? ''),
            'trace'     => (string)($fields['trace'] ?? ''),
            'fields'    => $fields,
        );
    }
}
