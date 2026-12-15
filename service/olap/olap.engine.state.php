<?php
/**
 * OLAP 全局切换状态。
 *
 * 当前引擎继续复用 system.bi.olap.engine，切换目标、phase 和 epoch
 * 保存在单个 system.bi.olap.state 配置值中。
 */
class olapEngineState
{
    private ?object $dao;

    public function __construct(?object $dao = null)
    {
        $this->dao = $dao;
    }

    /**
     * 获取当前引擎。
     *
     * @access public
     * @return string
     */
    public function engine(): string
    {
        $raw = $this->getConfig('state');
        $state = $raw === '' ? array() : json_decode($raw, true);
        $value = is_array($state) ? (string)($state['activeEngine'] ?? '') : '';
        if(!in_array($value, array('business', 'duckdb'), true)) $value = $this->getConfig('engine');
        return in_array($value, array('business', 'duckdb'), true) ? $value : 'business';
    }

    /**
     * 获取切换状态。
     *
     * @access public
     * @return array
     */
    public function get(): array
    {
        $raw = $this->getConfig('state');
        $state = $raw === '' ? array() : json_decode($raw, true);
        if(!is_array($state)) $state = array();
        return array_merge(array(
            'activeEngine'  => $this->engine(),
            'desiredEngine' => $this->engine(),
            'phase'         => 'idle_business',
            'captureEpoch'  => 0,
            'lastErrorCode' => '',
            'lastError'     => '',
        ), $state);
    }

    public function captureEpoch(): int
    {
        return max(0, (int)($this->get()['captureEpoch'] ?? 0));
    }

    /**
     * 开始启用 DuckDB。
     *
     * @param  bool $force
     * @access public
     * @return array
     */
    public function beginEnabling(bool $force = false): array
    {
        $state = $this->get();
        if(!$force
            && (string)($state['phase'] ?? '') === 'enabling'
            && (string)($state['desiredEngine'] ?? '') === 'duckdb'
            && (string)($state['activeEngine'] ?? '') === 'duckdb')
        {
            return $state;
        }
        $state['desiredEngine'] = 'duckdb';
        $state['activeEngine'] = 'duckdb';
        $state['phase'] = 'enabling';
        $state['captureEpoch'] = (int)$state['captureEpoch'] + 1;
        $state['lastErrorCode'] = '';
        $state['lastError'] = '';
        $this->save($state);
        $this->setConfig('engine', 'duckdb');
        return $state;
    }

    /**
     * 激活 DuckDB。
     *
     * @access public
     * @return bool
     */
    public function activateDuckDB(): bool
    {
        $state = $this->get();
        $state['activeEngine'] = 'duckdb';
        $state['desiredEngine'] = 'duckdb';
        $state['phase'] = 'active_duckdb';
        $saved = $this->save($state);
        $this->setConfig('engine', 'duckdb');
        return $saved;
    }

    /**
     * 开始切回业务库。
     *
     * @access public
     * @return bool
     */
    public function beginDisabling(): bool
    {
        $state = $this->get();
        $state['activeEngine'] = 'business';
        $state['desiredEngine'] = 'business';
        $state['phase'] = 'disabling';
        $saved = $this->save($state);
        $this->setConfig('engine', 'business');
        return $saved;
    }

    /**
     * 标记业务库空闲状态。
     *
     * @access public
     * @return bool
     */
    public function finishDisabling(): bool
    {
        $state = $this->get();
        $state['activeEngine'] = 'business';
        $state['desiredEngine'] = 'business';
        $state['phase'] = 'idle_business';
        $state['lastErrorCode'] = '';
        $state['lastError'] = '';
        return $this->save($state);
    }

    /**
     * 保存一次切换失败。
     *
     * @param  string $code
     * @param  string $message
     * @access public
     * @return bool
     */
    public function fail(string $code, string $message = ''): bool
    {
        $state = $this->get();
        $state['activeEngine'] = 'business';
        $state['phase'] = 'enabling_failed';
        $state['lastErrorCode'] = $code;
        $state['lastError'] = substr($message, 0, 1000);
        $saved = $this->save($state);
        $this->setConfig('engine', 'business');
        return $saved;
    }

    /**
     * 采集链路损坏时立即降级到业务库。
     *
     * @param  string $code
     * @param  string $message
     * @access public
     * @return bool
     */
    public function captureBroken(string $code = 'olap_capture_broken', string $message = ''): bool
    {
        $state = $this->get();
        $state['activeEngine'] = 'business';
        $state['desiredEngine'] = 'duckdb';
        $state['phase'] = 'capture_broken';
        $state['lastErrorCode'] = $code;
        $state['lastError'] = substr($message, 0, 1000);
        $saved = $this->save($state);
        $this->setConfig('engine', 'business');
        return $saved;
    }

    /**
     * 保存状态。
     *
     * @param  array $state
     * @access public
     * @return bool
     */
    public function save(array $state): bool
    {
        return $this->setConfig('state', json_encode($state, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    private function getConfig(string $key): string
    {
        if($this->dao === null || !defined('TABLE_CONFIG')) return '';
        $value = $this->dao->select('value')->from(TABLE_CONFIG)
            ->where('vision')->eq('')
            ->andWhere('owner')->eq('system')
            ->andWhere('module')->eq('bi')
            ->andWhere('section')->eq('olap')
            ->andWhere('`key`')->eq($key)
            ->fetch('value');
        return is_scalar($value) ? (string)$value : '';
    }

    private function setConfig(string $key, string $value): bool
    {
        if($this->dao === null || !defined('TABLE_CONFIG')) return false;
        $data = (object)array(
            'vision'  => '',
            'owner'   => 'system',
            'module'  => 'bi',
            'section' => 'olap',
            'key'     => $key,
            'value'   => $value,
        );
        $this->dao->replace(TABLE_CONFIG)->data($data)->exec();
        return !dao::isError();
    }
}
