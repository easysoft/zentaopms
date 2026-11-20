<?php
declare(strict_types=1);

/**
 * syslog 模块 JSONL 测试数据。
 */
class syslogTestFixture
{
    /**
     * 初始化独立日志目录。
     *
     * @param  string $name
     * @access public
     * @return string
     */
    public static function init(string $name): string
    {
        $root = sys_get_temp_dir() . '/zentao-log-' . $name . '-' . getmypid() . DIRECTORY_SEPARATOR;
        if(!is_dir($root)) mkdir($root, 0700, true);
        logFileBackend::setRoot($root);
        if(isset($GLOBALS['app']) && is_object($GLOBALS['app'])) $GLOBALS['app']->logRoot = $root;
        return $root;
    }

    /**
     * 构造一条完整的 JSONL 测试事件。
     *
     * @param  string $eventID
     * @param  array  $overrides
     * @access public
     * @return array
     */
    public static function event(string $eventID, array $overrides = array()): array
    {
        $fields = array(
            'module'  => 'bug',
            'method'  => 'browse',
            'account' => 'admin',
            'file'    => 'module/bug/control.php',
            'line'    => '10',
            'trace'   => '#0 test',
        );
        if(isset($overrides['fields']) && is_array($overrides['fields']))
        {
            $fields = array_replace($fields, $overrides['fields']);
            unset($overrides['fields']);
        }

        return array_replace(array(
            'schemaVersion' => 1,
            'time'          => gmdate('Y-m-d\TH:i:s\Z'),
            'date'          => date('Ymd'),
            'eventID'       => $eventID,
            'source'        => 'php',
            'nodeID'        => 'test-node',
            'level'         => 'warning',
            'topic'         => 'error',
            'message'       => 'message-' . $eventID,
            'requestID'     => 'request-1',
            'fields'        => $fields,
        ), $overrides);
    }

    /**
     * 写入测试事件。
     *
     * @param  array $events
     * @access public
     * @return void
     */
    public static function write(array $events): void
    {
        foreach($events as $event) logFileBackend::append($event);
    }

    /**
     * 删除测试文件。
     *
     * @param  string $root
     * @access public
     * @return void
     */
    public static function cleanup(string $root): void
    {
        foreach((array)glob($root . '*.jsonl') as $file) unlink($file);
        if(is_dir($root)) rmdir($root);
    }
}
