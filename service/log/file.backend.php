<?php
/**
 * 本地 JSONL 文件后端。
 */
class logFileBackend
{
    private static ?string $root = null;
    private static ?string $configuredRoot = null;

    public static function setRoot(?string $root): void
    {
        self::$root = null;
        self::$configuredRoot = $root === null || $root === '' ? null : rtrim($root, '/\\') . DIRECTORY_SEPARATOR;
    }

    public static function root(): string
    {
        if(self::$root !== null) return self::$root;

        if(self::$configuredRoot !== null)
        {
            self::$root = self::$configuredRoot;
        }
        else
        {
            $envRoot = getenv('ZENTAO_LOG_DIR');
            self::$root = is_string($envRoot) && $envRoot !== ''
                ? rtrim($envRoot, '/\\') . DIRECTORY_SEPARATOR
                : dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'tmp' . DIRECTORY_SEPARATOR . 'log' . DIRECTORY_SEPARATOR;
        }

        if(!is_dir(self::$root)) @mkdir(self::$root, 0700, true);
        return self::$root;
    }

    public static function path(string $topic, string $nodeID, string $ymd = ''): string
    {
        if($ymd === '') $ymd = date('Ymd');
        $topic  = self::safeSegment($topic, 'log');
        $nodeID = self::safeSegment($nodeID, 'node');
        return self::root() . $topic . '-' . $nodeID . '-' . $ymd . '.jsonl';
    }

    public static function append(array $event): bool
    {
        $topic = (string)($event['topic'] ?? '');
        if(!preg_match('/^[a-z][a-z0-9_]*$/', $topic)) return false;

        $file = self::path($topic, (string)($event['nodeID'] ?? ''), (string)($event['date'] ?? date('Ymd')));
        $flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;
        if(defined('JSON_INVALID_UTF8_SUBSTITUTE')) $flags |= JSON_INVALID_UTF8_SUBSTITUTE;
        $json = json_encode($event, $flags);
        if($json === false) return false;

        $dir = dirname($file);
        if(!is_dir($dir)) @mkdir($dir, 0700, true);
        if(!is_writable($dir)) return false;
        $existed = is_file($file);
        $written = @file_put_contents($file, $json . "\n", FILE_APPEND | LOCK_EX);
        if($written !== false && !$existed) @chmod($file, 0600);
        return $written !== false;
    }

    public static function prune(int $retentionDays): int
    {
        if($retentionDays <= 0) return 0;
        $cutoff  = date('Ymd', strtotime('-' . $retentionDays . ' days'));
        $removed = 0;
        foreach((array)glob(self::root() . '*.jsonl') as $file)
        {
            if(!preg_match('/-(\d{8})\.jsonl$/', basename($file), $matches)) continue;
            if($matches[1] < $cutoff && @unlink($file)) $removed++;
        }
        return $removed;
    }

    private static function safeSegment(string $value, string $fallback): string
    {
        if($value === '') return $fallback;
        $value = preg_replace('/[^A-Za-z0-9_.-]/', '_', $value);
        return $value === '' ? $fallback : substr($value, 0, 96);
    }
}
