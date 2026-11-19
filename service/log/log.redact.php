<?php
/**
 * 日志脱敏与长度控制。
 */
class logRedact
{
    private const SENSITIVE_MARKERS = array(
        'password', 'passwd', 'secret', 'token', 'cookie', 'session',
        'authorization', 'private_key', 'credential', 'apikey', 'api_key', 'access_key',
    );

    public static function isSensitiveKey(string $key): bool
    {
        $key = strtolower($key);
        foreach(self::SENSITIVE_MARKERS as $marker)
        {
            if(str_contains($key, $marker)) return true;
        }
        return false;
    }

    public static function redactText(string $text): string
    {
        return (string)preg_replace('/\b(bearer|basic)\s+[^"\s,}]+/i', '$1 [REDACTED]', $text);
    }

    public static function redactMap(array $values, int $limit = 32, int $valueLimit = 16384, bool $withMarker = true): array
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
                $nested = self::redactMap((array)$value, $limit, $valueLimit, $withMarker);
                $value  = self::stringify($nested);
            }
            else
            {
                $value = self::stringify($value);
            }

            $lower = strtolower((string)$value);
            if(str_starts_with($lower, 'bearer ') || str_starts_with($lower, 'basic '))
            {
                $result[$key] = '[REDACTED]';
                continue;
            }
            $result[$key] = self::truncate((string)$value, $valueLimit, $withMarker);
        }
        return $result;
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
