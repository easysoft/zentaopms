<?php
/**
 * 分析数据集 Manifest 集合重置。
 *
 * 切换引擎时旧 Manifest 不再可信，因此只允许向前废弃，不恢复到可查询状态。
 */
class olapManifestReset
{
    private string $dataRoot;
    private string $datasetRoot;
    private string $manifestDir;
    private string $garbageDir = '';
    private bool $cleanupPending = false;
    private string $lastError = '';

    public function __construct(string $dataRoot)
    {
        $this->dataRoot    = rtrim($dataRoot, '/\\');
        $this->datasetRoot = $this->join($this->dataRoot, 'dataset');
        $this->manifestDir = $this->join($this->datasetRoot, 'manifests');
    }

    /**
     * 废弃旧 Manifest 集合并创建空目录。
     *
     * @access public
     * @return bool
     */
    public function reset(): bool
    {
        $this->garbageDir     = '';
        $this->cleanupPending = false;
        $this->lastError      = '';

        if($this->dataRoot === '' || !olapConfig::isAbsolutePath($this->dataRoot)) return $this->fail('olap_manifest_reset_data_root_invalid');
        if($this->isFilesystemRoot($this->dataRoot)) return $this->fail('olap_manifest_reset_data_root_invalid');
        if(!$this->ensureDirectory($this->datasetRoot)) return $this->fail('olap_manifest_reset_dataset_create_failed');

        if(file_exists($this->manifestDir) || is_link($this->manifestDir))
        {
            $garbageDir = $this->newGarbagePath();
            if(!@rename($this->manifestDir, $garbageDir)) return $this->fail('olap_manifest_reset_quarantine_failed');
            $this->garbageDir = $garbageDir;
        }

        if(!$this->ensureDirectory($this->manifestDir))
        {
            if($this->garbageDir !== '') $this->cleanupPending = true;
            return $this->fail('olap_manifest_reset_create_failed');
        }

        /* 清理失败不影响本次重置，空 Manifest 目录已经建立；下一轮会再次尝试。 */
        $this->cleanupGarbage();
        return true;
    }

    public function lastError(): string
    {
        return $this->lastError;
    }

    public function garbageDir(): string
    {
        return $this->garbageDir;
    }

    public function cleanupPending(): bool
    {
        return $this->cleanupPending;
    }

    protected function ensureDirectory(string $directory): bool
    {
        if(is_dir($directory) && !is_link($directory)) return true;
        return @mkdir($directory, 0750, true) || is_dir($directory);
    }

    private function cleanupGarbage(): bool
    {
        $paths      = array();
        if($this->garbageDir !== '') $paths[] = $this->garbageDir;

        $entries    = @scandir($this->datasetRoot);
        $scanFailed = $entries === false;
        if($entries !== false)
        {
            foreach($entries as $entry)
            {
                if(!str_starts_with((string)$entry, '.manifests-garbage-')) continue;
                $path = $this->join($this->datasetRoot, (string)$entry);
                if(!in_array($path, $paths, true)) $paths[] = $path;
            }
        }

        $failedPath = '';
        foreach($paths as $path)
        {
            if($this->removePath($path)) continue;
            if($failedPath === '') $failedPath = (string)$path;
        }

        if($scanFailed)
        {
            if($this->garbageDir !== '' && !file_exists($this->garbageDir) && !is_link($this->garbageDir)) $this->garbageDir = '';
            $this->cleanupPending = true;
            $this->lastError = 'olap_manifest_reset_cleanup_scan_failed';
            return false;
        }
        if($failedPath !== '')
        {
            $this->garbageDir = $failedPath;
            $this->cleanupPending = true;
            $this->lastError = 'olap_manifest_reset_cleanup_pending';
            return false;
        }

        $this->garbageDir = '';
        $this->cleanupPending = false;
        return true;
    }

    protected function removePath(string $path): bool
    {
        if(is_link($path) || is_file($path)) return @unlink($path);
        if(!is_dir($path)) return !file_exists($path);

        $entries = @scandir($path);
        if($entries === false) return false;
        foreach($entries as $entry)
        {
            if($entry === '.' || $entry === '..') continue;
            if(!$this->removePath($this->join($path, $entry))) return false;
        }
        return @rmdir($path);
    }

    private function newGarbagePath(): string
    {
        return $this->join($this->datasetRoot, '.manifests-garbage-' . gmdate('YmdHis') . '-' . bin2hex(random_bytes(8)));
    }

    private function isFilesystemRoot(string $path): bool
    {
        $normalized = str_replace('\\', '/', $path);
        return $normalized === '/' || preg_match('/^[A-Za-z]:\/?$/', $normalized) === 1;
    }

    private function join(string $left, string $right): string
    {
        return rtrim($left, '/\\') . DIRECTORY_SEPARATOR . ltrim($right, '/\\');
    }

    private function fail(string $error): false
    {
        $this->lastError = $error;
        return false;
    }
}
