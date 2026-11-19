<?php
/**
 * 日志请求上下文。
 */
class logContext
{
    private string $logRoot = '';
    private bool $debug = false;
    private array $fields = array();
    private string $nodeID = '';
    private ?object $app = null;

    public static function fromApp(object $app): self
    {
        $context = new self();
        $context->app = $app;
        if(method_exists($app, 'getLogRoot')) $context->logRoot = (string)$app->getLogRoot();

        $config = isset($app->config) && is_object($app->config) ? $app->config : new stdClass();
        $context->debug = !empty($config->debug) && (int)$config->debug > 0;

        $context->nodeID = logIdentity::forApp($app);
        $context->refresh();
        return $context;
    }

    public static function forCli(string $logRoot, string $basePath): self
    {
        $context = new self();
        $context->logRoot = $logRoot;
        $context->nodeID  = logIdentity::forRoot($basePath);
        $context->debug   = is_numeric(getenv('ZT_DEBUG')) && (int)getenv('ZT_DEBUG') > 0;
        $context->fields['nodeLabel'] = (string)getenv('ZENTAO_NODE_ID');
        return $context;
    }

    public function logRoot(): string { return $this->logRoot; }
    public function debugEnabled(): bool { return $this->debug; }
    public function fields(): array
    {
        if($this->app !== null) $this->refresh();
        return $this->fields;
    }
    public function nodeID(): string { return $this->nodeID; }

    private function refresh(): void
    {
        if($this->app === null) return;
        $app = $this->app;
        $this->fields = array();
        if(!empty($app->rawModule)) $this->fields['module'] = (string)$app->rawModule;
        if(!empty($app->rawMethod)) $this->fields['method'] = (string)$app->rawMethod;
        if(!empty($app->user->account)) $this->fields['account'] = (string)$app->user->account;
        if(!empty($app->requestID)) $this->fields['requestID'] = (string)$app->requestID;
        if(method_exists($app, 'getURI'))
        {
            try
            {
                $uri = $app->getURI();
                if(is_string($uri) && $uri !== '') $this->fields['uri'] = $uri;
            }
            catch(Throwable $exception)
            {
            }
        }
        $this->fields['nodeLabel'] = (string)getenv('ZENTAO_NODE_ID');
    }
}
