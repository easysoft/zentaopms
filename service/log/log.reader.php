<?php
/**
 * 本地 JSONL 日志读取器。
 */
class logReader
{
    public const MAX_COLLECT_ROWS = 50000;
    private const MAX_LINE_BYTES = 1048576;

    public static function browse(array $filters = array(), int $offset = 0, int $limit = 20, string $orderBy = 'time_desc'): array
    {
        $limit = max(1, $limit);
        $offset = max(0, $offset);
        if(empty($filters['dedupe']) && in_array($orderBy, array('time_desc', 'time_asc'), true)) return self::browseByTimeWindow($filters, $offset, $limit, $orderBy);

        $rows   = array();
        $capped = false;
        self::eachMatchingRow($filters, static function(array $row) use (&$rows, &$capped): void
        {
            if(count($rows) >= self::MAX_COLLECT_ROWS)
            {
                $capped = true;
                return;
            }
            $rows[] = self::compactRow($row);
        });

        if(!empty($filters['dedupe']))
        {
            $rows = self::dedupe($rows);
        }

        self::sort($rows, $orderBy);
        $total = count($rows);
        return array(
            'list'      => array_slice($rows, $offset, $limit),
            'total'     => $total,
            'truncated' => $capped,
        );
    }

    public static function count(array $filters = array()): int
    {
        $total = 0;
        self::eachMatchingRow($filters, static function() use (&$total): void
        {
            $total++;
        });
        return $total;
    }

    public static function getByEventID(string $eventID, string $topic = ''): ?array
    {
        if($eventID === '') return null;
        $filters = array('eventID' => $eventID);
        $log = self::service();
        $filters['fromDate'] = date('Ymd', strtotime('-' . $log->retentionDays() . ' days'));
        if($topic !== '') $filters['topics'] = array($topic);
        $found = null;
        self::eachMatchingRow($filters, static function(array $row) use (&$found): bool
        {
            $found = $row;
            return false;
        });
        return $found;
    }

    public static function getByRequestID(string $requestID, string $account = ''): array
    {
        if($requestID === '') return array();
        $filters = array('requestID' => $requestID, 'requestIDExact' => true);
        $log = self::service();
        $filters['fromDate'] = date('Ymd', strtotime('-' . $log->retentionDays() . ' days'));
        if($account !== '') $filters['permissionAccount'] = $account;
        $result = self::browse($filters, 0, self::MAX_COLLECT_ROWS, 'time_desc');
        return $result['list'];
    }

    public static function availableTopics(): array
    {
        $topics = array();
        foreach((array)glob(logFileBackend::root() . '*.jsonl') as $file)
        {
            if(preg_match('/^([a-z][a-z0-9_]*)-/', basename($file), $matches)) $topics[$matches[1]] = true;
        }
        $topics = array_keys($topics);
        sort($topics, SORT_STRING);
        return $topics;
    }

    public static function capabilities(): array
    {
        return array(
            'dedupe'             => true,
            'accountPermission'  => true,
            'multiValueFilters'  => true,
            'orderBy'            => true,
            'exactBrowseTotal'   => true,
            'maxPageRows'        => self::MAX_COLLECT_ROWS,
        );
    }

    /**
     * Browse time-ordered logs without retaining the full result set in memory.
     *
     * A bounded heap keeps only the requested page window while still counting
     * every matching row for the pager.
     *
     * @param  array  $filters
     * @param  int    $offset
     * @param  int    $limit
     * @param  string $orderBy
     * @access private
     * @return array
     */
    private static function browseByTimeWindow(array $filters, int $offset, int $limit, string $orderBy): array
    {
        $desc     = $orderBy === 'time_desc';
        $capacity = min(self::MAX_COLLECT_ROWS, max($limit, $offset + $limit));
        $total    = 0;
        $sequence = 0;
        $heap     = new SplPriorityQueue();
        $heap->setExtractFlags(SplPriorityQueue::EXTR_DATA);

        self::eachMatchingRow($filters, static function(array $row) use (&$total, &$sequence, $heap, $capacity, $desc): void
        {
            $total++;
            if($capacity < 1) return;

            $time     = strtotime((string)($row['time'] ?? ''));
            $time     = $time === false ? 0 : $time;
            $sequence++;
            $sortKey  = $time * 1000000 + $sequence;
            $priority = $desc ? -$sortKey : $sortKey;
            $heap->insert(self::compactRow($row), $priority);
            if($heap->count() > $capacity) $heap->extract();
        });

        $rows = array();
        while(!$heap->isEmpty()) $rows[] = $heap->extract();
        self::sort($rows, $orderBy);

        return array(
            'list'      => array_slice($rows, $offset, $limit),
            'total'     => $total,
            'truncated' => false,
        );
    }

    /**
     * Stream matching rows from JSONL files.
     *
     * The callback may return false to stop scanning.
     *
     * @param  array    $filters
     * @param  callable $callback
     * @access private
     * @return void
     */
    private static function eachMatchingRow(array $filters, callable $callback): void
    {
        foreach(self::matchingFiles($filters) as $file)
        {
            $handle = @fopen($file, 'rb');
            if(!$handle) continue;

            while(($line = fgets($handle, self::MAX_LINE_BYTES + 1)) !== false)
            {
                if(strlen($line) >= self::MAX_LINE_BYTES && substr($line, -1) !== "\n")
                {
                    while(($rest = fgets($handle, self::MAX_LINE_BYTES + 1)) !== false && substr($rest, -1) !== "\n");
                    continue;
                }

                $event = json_decode($line, true);
                if(!is_array($event)) continue;
                $row = logRows::normalize($event);
                if(!self::match($row, $filters)) continue;
                if($callback($row) === false)
                {
                    fclose($handle);
                    return;
                }
            }
            fclose($handle);
        }
    }

    /**
     * Remove the duplicated raw fields map after filters have been applied.
     *
     * @param  array $row
     * @access private
     * @return array
     */
    private static function compactRow(array $row): array
    {
        unset($row['fields']);
        return $row;
    }

    private static function matchingFiles(array $filters): array
    {
        $log   = self::service();
        $topics = $filters['topics'] ?? array();
        if(!is_array($topics)) $topics = array();
        if(empty($topics)) $topics = array_keys($log->topicConfig());
        $topics = array_filter(array_map('strval', $topics));

        $from = isset($filters['fromDate']) && $filters['fromDate'] !== '' ? (string)$filters['fromDate'] : date('Ymd', strtotime('-' . ($log->defaultQueryDays() - 1) . ' days'));
        $to   = isset($filters['toDate']) && $filters['toDate'] !== '' ? (string)$filters['toDate'] : date('Ymd');

        $files = array();
        foreach((array)glob(logFileBackend::root() . '*.jsonl') as $file)
        {
            if(!preg_match('/^([a-z][a-z0-9_]*)-(.+)-(\d{8})\.jsonl$/', basename($file), $matches)) continue;
            if(!in_array($matches[1], $topics, true)) continue;
            if($matches[3] < $from || $matches[3] > $to) continue;
            $files[] = $file;
        }
        sort($files, SORT_STRING);
        return $files;
    }

    private static function match(array $row, array $filters): bool
    {
        if(isset($filters['eventID']) && $filters['eventID'] !== '' && $row['eventID'] !== (string)$filters['eventID']) return false;
        if(!empty($filters['requestIDExact']) && $row['requestID'] !== (string)$filters['requestID']) return false;
        if(isset($filters['requestID']) && $filters['requestID'] !== '' && stripos($row['requestID'], (string)$filters['requestID']) === false) return false;
        if(isset($filters['account']) && $filters['account'] !== '' && $row['account'] !== (string)$filters['account']) return false;
        if(isset($filters['module']) && $filters['module'] !== '' && $row['module'] !== (string)$filters['module']) return false;
        if(isset($filters['method']) && $filters['method'] !== '' && stripos($row['method'], (string)$filters['method']) === false) return false;
        if(isset($filters['message']) && $filters['message'] !== '' && stripos($row['message'], (string)$filters['message']) === false) return false;

        if(!empty($filters['levels']) && is_array($filters['levels']) && !in_array($row['level'], $filters['levels'], true)) return false;
        if(!empty($filters['topics']) && is_array($filters['topics']) && !in_array($row['topic'], $filters['topics'], true)) return false;

        if(!empty($filters['permissionAccount']))
        {
            $permissionAccount = (string)$filters['permissionAccount'];
            if($row['account'] !== '' && $row['account'] !== $permissionAccount) return false;
        }

        if(!empty($filters['fields']) && is_array($filters['fields']))
        {
            foreach($filters['fields'] as $key => $value)
            {
                if($value === '' || $value === null) continue;
                if((string)($row['fields'][$key] ?? '') !== (string)$value) return false;
            }
        }
        return true;
    }

    private static function dedupe(array $rows): array
    {
        $result = array();
        foreach($rows as $row)
        {
            $signature = md5(implode("\n", array($row['topic'], $row['file'], $row['line'], $row['level'], $row['message'])));
            if(!isset($result[$signature]))
            {
                $row['count'] = 1;
                $row['firstTime'] = $row['time'];
                $row['lastTime'] = $row['time'];
                $result[$signature] = $row;
            }
            else
            {
                $result[$signature]['count']++;
                if($row['time'] < $result[$signature]['firstTime']) $result[$signature]['firstTime'] = $row['time'];
                if($row['time'] > $result[$signature]['lastTime']) $result[$signature]['lastTime'] = $row['time'];
            }
        }
        return array_values($result);
    }

    private static function sort(array &$rows, string $orderBy): void
    {
        $columns = array('time', 'level', 'topic', 'module', 'account', 'date');
        $direction = 1;
        if(str_ends_with($orderBy, '_desc'))
        {
            $direction = -1;
            $orderBy = substr($orderBy, 0, -5);
        }
        elseif(str_ends_with($orderBy, '_asc'))
        {
            $orderBy = substr($orderBy, 0, -4);
        }
        if(!in_array($orderBy, $columns, true)) $orderBy = 'time';

        usort($rows, static function(array $left, array $right) use ($orderBy, $direction): int
        {
            $a = (string)($left[$orderBy] ?? '');
            $b = (string)($right[$orderBy] ?? '');
            $cmp = $orderBy === 'time' ? strcmp($a, $b) : strcasecmp($a, $b);
            return $cmp * $direction;
        });
    }

    private static function service(): logService
    {
        $app = $GLOBALS['app'] ?? null;
        return is_object($app) && method_exists($app, 'logService') ? $app->logService() : new logService();
    }
}
