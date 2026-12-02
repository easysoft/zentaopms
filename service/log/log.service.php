<?php
/**
 * 统一 JSONL 日志写入入口。
 */
class logService
{
    protected ?logContext $context = null;
    protected ?array $config = null;
    protected array $dropCounts = array();
    protected int $debugCount = 0;
    protected float $debugLastTime = 0.0;

    public function __construct(?logContext $context = null)
    {
        $this->context = $context;
        if($context !== null && $context->logRoot() !== '') logFileBackend::setRoot($context->logRoot());
    }

    public static function forCli(string $logRoot, string $basePath): self
    {
        return new self(logContext::forCli($logRoot, $basePath));
    }

    public function send(string $message, array $options = array()): bool
    {
        $this->load();
        $topic = array_key_exists('topic', $options) ? (string)$options['topic'] : 'error';
        if(!isset($this->config['topics'][$topic])) return false;

        $policy = $this->config['topics'][$topic];
        $level  = $this->normalizeLevel($options['level'] ?? 'info');
        if(!in_array($level, $policy['levels'], true)) return false;
        if($level === 'debug' && !$this->debugEnabled()) return false;

        $message = logRedact::redactText((string)$message);
        $message = logRedact::truncate($message, $this->limitFor($policy, 'maxMessageLength'), $this->truncateMarker($policy));
        $fields  = $this->normalizeFields($options, $policy);
        $nodeID  = $this->nodeID();
        $date    = date('Ymd');
        $event   = array(
            'schemaVersion' => 1,
            'time'          => gmdate('Y-m-d\TH:i:s\Z'),
            'date'          => $date,
            'eventID'       => $this->eventID(),
            'source'        => 'php',
            'nodeID'        => $nodeID,
            'level'         => $level,
            'topic'         => $topic,
            'message'       => $message,
        );

        if(!empty($options['traceID'])) $event['traceID'] = (string)$options['traceID'];
        $requestID = isset($options['requestID']) && $options['requestID'] !== '' ? (string)$options['requestID'] : ($fields['requestID'] ?? '');
        if($requestID !== '') $event['requestID'] = $requestID;
        if(isset($options['execID']) && $options['execID'] !== '') $event['execID'] = (string)$options['execID'];
        if(isset($options['durationMs']) && is_numeric($options['durationMs'])) $event['durationMs'] = (string)$options['durationMs'];
        if(isset($options['statusCode']) && is_numeric($options['statusCode'])) $event['statusCode'] = (string)(int)$options['statusCode'];
        if(!empty($fields)) $event['fields'] = $fields;

        return $this->persist($event);
    }

    public function debug(mixed ...$messages): void
    {
        if(empty($messages)) return;
        if(count($messages) > 1)
        {
            foreach($messages as $message) $this->debug($message);
            return;
        }

        $message  = current($messages);
        $now      = microtime(true);
        $duration = $this->debugLastTime > 0 ? $now - $this->debugLastTime : 0;
        $this->debugLastTime = $now;
        $this->debugCount++;

        $uid = (string)($_SERVER['HTTP_X_ZIN_UID'] ?? '');
        $duration = max(0.001, round($duration, 3));
        if(is_array($message) || is_object($message)) $message = logRedact::stringify($message);

        $text = sprintf('%04d%s time=%s duration=%.3fs message=%s', $this->debugCount, $uid !== '' ? " uid={$uid}" : '', date('H:i:s'), $duration, (string)$message);
        $this->send($text, array('topic' => 'debug', 'level' => 'debug'));
    }

    public function prune(): int
    {
        $this->load();
        return logFileBackend::prune((int)$this->config['defaults']['retentionDays']);
    }

    public function topicConfig(): array
    {
        $this->load();
        return $this->config['topics'];
    }

    public function retentionDays(): int
    {
        $this->load();
        return max(1, (int)$this->config['defaults']['retentionDays']);
    }

    public function setRetentionDays(int $days): void
    {
        if($days <= 0) return;
        $this->load();
        $this->config['defaults']['retentionDays'] = $days;
    }

    public function defaultQueryDays(): int
    {
        $this->load();
        return max(1, (int)$this->config['defaults']['defaultQueryDays']);
    }

    public function nodeID(): string
    {
        return $this->context !== null ? $this->context->nodeID() : logIdentity::forRoot(dirname(__DIR__, 2));
    }

    public function resetRequestState(): void
    {
        $this->dropCounts = array();
        $this->debugCount = 0;
        $this->debugLastTime = 0.0;
    }

    public function flushEnabled(): bool { return false; }
    public function observabilityEnabled(): bool { return false; }

    public function levelName(int $level): string
    {
        static $map = null;
        if($map === null)
        {
            $map = array();
            foreach(array('E_ERROR', 'E_USER_ERROR', 'E_RECOVERABLE_ERROR', 'E_PARSE', 'E_CORE_ERROR', 'E_COMPILE_ERROR') as $constant)
            {
                if(defined($constant)) $map[constant($constant)] = 'error';
            }
            foreach(array('E_WARNING', 'E_USER_WARNING', 'E_CORE_WARNING', 'E_COMPILE_WARNING') as $constant)
            {
                if(defined($constant)) $map[constant($constant)] = 'warning';
            }
            foreach(array('E_NOTICE', 'E_USER_NOTICE', 'E_DEPRECATED', 'E_USER_DEPRECATED') as $constant)
            {
                if(defined($constant)) $map[constant($constant)] = 'notice';
            }
            $map[2048] = 'notice';
        }
        return $map[$level] ?? 'info';
    }

    protected function normalizeLevel(mixed $level): string
    {
        if(is_numeric($level)) return $this->levelName((int)$level);
        $level = strtolower((string)$level);
        return in_array($level, $this->config['levels'], true) ? $level : 'info';
    }

    protected function normalizeFields(array $options, array $policy): array
    {
        $fields = isset($options['fields']) && is_array($options['fields']) ? $options['fields'] : array();
        $context = $this->context === null ? array() : $this->context->fields();
        foreach(array('module', 'method', 'account', 'uri', 'requestID', 'nodeLabel') as $key)
        {
            if(isset($fields[$key])) continue;
            if(isset($context[$key]) && $context[$key] !== '') $fields[$key] = $context[$key];
        }
        return logRedact::redactMap($fields, (int)$this->config['defaults']['maxFields'], $this->limitFor($policy, 'maxFieldLength'), $this->truncateMarker($policy));
    }

    protected function persist(array $event): bool
    {
        $topic = (string)$event['topic'];
        $ymd   = (string)$event['date'];
        $node  = (string)$event['nodeID'];
        $file  = logFileBackend::path($topic, $node, $ymd);
        $maxBytes = (int)$this->config['defaults']['maxBytesPerDay'];
        if($maxBytes > 0 && is_file($file) && @filesize($file) >= $maxBytes)
        {
            $key = $topic . '|' . $ymd;
            $this->dropCounts[$key] = ($this->dropCounts[$key] ?? 0) + 1;
            return false;
        }

        $stored = logFileBackend::append($event);
        if($stored)
        {
            $probability = (int)$this->config['defaults']['pruneProbability'];
            if($probability > 0 && mt_rand(1, 100) <= $probability) $this->prune();
        }
        return $stored;
    }

    protected function limitFor(array $policy, string $key): int
    {
        $value = isset($policy[$key]) ? (int)$policy[$key] : (int)$this->config['defaults'][$key];
        return $value > 0 ? $value : (int)$this->config['defaults'][$key];
    }

    protected function truncateMarker(array $policy): bool
    {
        return array_key_exists('truncateMarker', $policy) ? !empty($policy['truncateMarker']) : !empty($this->config['defaults']['truncateMarker']);
    }

    protected function debugEnabled(): bool
    {
        if($this->context !== null && $this->context->debugEnabled()) return true;
        $value = getenv('ZT_DEBUG');
        return is_numeric($value) && (int)$value > 0;
    }

    protected function eventID(): string
    {
        try
        {
            return bin2hex(random_bytes(12));
        }
        catch(Throwable $exception)
        {
            return md5(uniqid('', true));
        }
    }

    protected function load(): void
    {
        if($this->config === null)
        {
            $this->config = require __DIR__ . '/config.php';
            $retentionDays = $this->context === null ? 0 : $this->context->retentionDays();
            if($retentionDays > 0) $this->config['defaults']['retentionDays'] = $retentionDays;
        }
    }
}
