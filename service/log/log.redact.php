<?php
/**
 * 日志脱敏与长度控制。
 */
class logRedact
{
    private const SENSITIVE_MARKERS = array(
        'password', 'passwd', 'secret', 'token', 'cookie', 'session',
        'authorization', 'private_key', 'credential', 'apikey', 'api_key', 'access_key',
        'private-key', 'api-key', 'access-token', 'refresh-token', 'id-token', 'client-secret',
        'signature', 'authkey', 'license', 'csrf', 'xsrf',
    );

    public static function isSensitiveKey(string $key): bool
    {
        $key = self::normalizeKey($key);
        foreach(self::SENSITIVE_MARKERS as $marker)
        {
            if(str_contains($key, self::normalizeKey($marker))) return true;
        }
        return false;
    }

    public static function redactText(string $text): string
    {
        $text = (string)preg_replace('/\b(bearer|basic)\s+[^"\s,}]+/i', '$1 [REDACTED]', $text);
        $text = (string)preg_replace('#(https?://)[^/@\s]+@#i', '$1[REDACTED]@', $text);
        return (string)preg_replace(
            '/((?:password|passwd|pwd|secret|token|api[_-]?key|access[_-]?key|client[_-]?secret)\s*[=:]\s*)(?:"(?:\\.|[^"])*"|\'(?:\\.|[^\'])*\'|[^\s&,;}]+)/i',
            '$1[REDACTED]',
            $text
        );
    }

    public static function redactMap(array $values, int $limit = 32, int $valueLimit = 16384, bool $withMarker = true, int $depth = 0, int $maxDepth = 8): array
    {
        $result = array();
        foreach($values as $key => $value)
        {
            if(count($result) >= $limit) break;
            if(self::isSensitiveKey((string)$key))
            {
                $result[$key] = '[REDACTED]';
                continue;
            }

            if(is_array($value) || is_object($value))
            {
                if($depth >= $maxDepth)
                {
                    $result[$key] = '[TRUNCATED_DEPTH]';
                    continue;
                }
                $nested = self::redactMap((array)$value, $limit, $valueLimit, $withMarker, $depth + 1, $maxDepth);
                $value  = self::stringify($nested);
            }
            else
            {
                $value = self::stringify($value);
            }

            $trimmed = ltrim((string)$value);
            if($trimmed !== '' && ($trimmed[0] === '{' || $trimmed[0] === '['))
            {
                $decoded = json_decode($trimmed, true);
                if(json_last_error() === JSON_ERROR_NONE && is_array($decoded))
                {
                    $value = self::stringify(self::redactMap($decoded, $limit, $valueLimit, $withMarker, $depth + 1, $maxDepth));
                }
            }
            $lower = strtolower((string)$value);
            if(str_starts_with($lower, 'bearer ') || str_starts_with($lower, 'basic '))
            {
                $result[$key] = '[REDACTED]';
                continue;
            }
            $result[$key] = self::truncate(self::redactText((string)$value), $valueLimit, $withMarker);
        }
        return $result;
    }

    private static function normalizeKey(string $key): string
    {
        return (string)preg_replace('/[^a-z0-9]+/', '', strtolower($key));
    }

    public static function stringify(mixed $value): string
    {
        if(is_scalar($value) || $value === null) return (string)$value;
        $flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;
        if(defined('JSON_INVALID_UTF8_SUBSTITUTE')) $flags |= JSON_INVALID_UTF8_SUBSTITUTE;
        $json = json_encode($value, $flags);
        if($json !== false) return $json;
        if(is_resource($value)) return '[resource]';
        return '[unserializable]';
    }

    public static function truncate(string $text, int $maxLength, bool $withMarker = true): string
    {
        if($maxLength <= 0 || strlen($text) <= $maxLength) return $text;
        $marker = $withMarker ? '...[truncated]' : '';
        $budget = $maxLength - strlen($marker);
        if($budget <= 0) return substr($text, 0, $maxLength);

        $cut = substr($text, 0, $budget);
        if(function_exists('mb_check_encoding'))
        {
            while($cut !== '' && !mb_check_encoding($cut, 'UTF-8')) $cut = substr($cut, 0, -1);
        }
        return $cut . $marker;
    }
}
