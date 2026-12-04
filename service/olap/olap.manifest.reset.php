<?php
/**
 * 分析数据集 Manifest 集合重置。
 *
 * 切换引擎时旧 Manifest 不再参与查询，因此无需解析或逐表取消发布。
 * 整个 manifests 目录先原子改名隔离，失败时可恢复，成功后删除隔离目录。
 */
class olapManifestReset
{
    private string $dataRoot;
    private string $datasetRoot;
    private string $manifestDir;
    private string $quarantineDir = '';
    private bool $hadManifests = false;
    private string $lastError = '';

    public function __construct(string $dataRoot)
    {
        $this->dataRoot    = rtrim($dataRoot, '/\\');
        $this->datasetRoot = $this->join($this->dataRoot, 'dataset');
        $this->manifestDir = $this->join($this->datasetRoot, 'manifests');
    }

    /**
     * 开始重置 Manifest 集合。
     *
     * @access public
     * @return bool
     */
    public function begin(): bool
    {
        $this->lastError = '';
        $this->quarantineDir = '';
        $this->hadManifests = false;

        if($this->dataRoot === '' || !olapConfig::isAbsolutePath($this->dataRoot)) return $this->fail('olap_manifest_reset_data_root_invalid');
        if($this->isFilesystemRoot($this->dataRoot)) return $this->fail('olap_manifest_reset_data_root_invalid');
        if(!$this->ensureDirectory($this->datasetRoot)) return $this->fail('olap_manifest_reset_dataset_create_failed');

        if(!file_exists($this->manifestDir) && !is_link($this->manifestDir))
        {
            return $this->ensureDirectory($this->manifestDir) || $this->fail('olap_manifest_reset_create_failed');
        }

        $this->quarantineDir = $this->join($this->datasetRoot, '.manifests-reset-' . gmdate('YmdHis') . '-' . bin2hex(random_bytes(8)));
        if(!@rename($this->manifestDir, $this->quarantineDir)) return $this->fail('olap_manifest_reset_quarantine_failed');
        $this->hadManifests = true;

        if($this->ensureDirectory($this->manifestDir)) return true;

        @rename($this->quarantineDir, $this->manifestDir);
        $this->quarantineDir = '';
        $this->hadManifests = false;
        return $this->fail('olap_manifest_reset_create_failed');
    }

    /**
     * 数据库重置失败时恢复原 Manifest 集合。
     *
     * @access public
     * @return bool
     */
    public function restore(): bool
    {
        if(!$this->hadManifests) return true;
        if($this->quarantineDir === '' || !file_exists($this->quarantineDir)) return $this->fail('olap_manifest_reset_restore_missing');

        if(file_exists($this->manifestDir) || is_link($this->manifestDir))
        {
            if(!is_dir($this->manifestDir) || is_link($this->manifestDir) || $this->directoryHasEntries($this->manifestDir)) return $this->fail('olap_manifest_reset_restore_conflict');
            if(!@rmdir($this->manifestDir)) return $this->fail('olap_manifest_reset_restore_conflict');
        }

        if(!@rename($this->quarantineDir, $this->manifestDir)) return $this->fail('olap_manifest_reset_restore_failed');
        $this->quarantineDir = '';
        $this->hadManifests = false;
        return true;
    }

    /**
     * 提交重置并删除隔离目录。
     *
     * 删除失败不会回滚已经完成的数据库重置；隔离目录位于 manifests 之外，
     * 不会参与查询。
     *
     * @access public
     * @return bool
     */
    public function commit(): bool
    {
        if(!$this->hadManifests) return true;
        if($this->quarantineDir === '' || !$this->removePath($this->quarantineDir)) return $this->fail('olap_manifest_reset_cleanup_failed');

        $this->quarantineDir = '';
        $this->hadManifests = false;
        return true;
    }

    public function lastError(): string
    {
        return $this->lastError;
    }

    public function quarantineDir(): string
    {
        return $this->quarantineDir;
    }

    private function ensureDirectory(string $directory): bool
    {
        if(is_dir($directory) && !is_link($directory)) return true;
        return @mkdir($directory, 0750, true) || is_dir($directory);
    }

    private function directoryHasEntries(string $directory): bool
    {
        $entries = @scandir($directory);
        if($entries === false) return true;
        return count($entries) > 2;
    }

    private function removePath(string $path): bool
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
