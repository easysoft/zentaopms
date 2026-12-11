<?php
/**
 * Offline contract checks for APIV1 method dispatch and 404/405 responses.
 * Run with: php test/api/v1/router/method-not-allowed.php
 */
define('DS', DIRECTORY_SEPARATOR);
$root = dirname(__DIR__, 4);

require $root . '/framework/api/helper.class.php';
require $root . '/framework/api/router.class.php';
require $root . '/framework/api/control.class.php';
require $root . '/framework/model.class.php';
require $root . '/framework/api/entry.class.php';

class apiV1RouterFixture extends api
{
    public $appRoot = '';
    public $entry   = 'apiV1Inline';
    public $action  = '';
    public $params  = array();

    public function run(string $action, array $params = array(), string $entry = 'apiV1Inline'): string
    {
        $this->entry  = $entry;
        $this->action = $action;
        $this->params = $params;

        ob_start();
        $this->loadModule();
        return ob_get_clean();
    }

    public function outputXhprof(): bool
    {
        return true;
    }

    protected function applyRouteResponseTransform(string $output): string
    {
        return $output;
    }
}

class apiV1InlineEntry
{
    public static $instances = 0;

    public function __construct()
    {
        self::$instances++;
    }

    public function get()
    {
        return 'GET response';
    }

    private function post()
    {
        return 'POST response';
    }

    public function send(int $code)
    {
        return (string)$code;
    }

    public function sendError(int $code, string $message)
    {
        return json_encode(array('error' => $message));
    }
}

$router = (new ReflectionClass('apiV1RouterFixture'))->newInstanceWithoutConstructor();
$router->appRoot = $root . '/';
$router->apiVersion = 'v1';

$checks['post-rejected']       = $router->run('post') === '{"error":"Method Not Allowed"}';
$checks['get-response']        = $router->run('get') === 'GET response';
$checks['non-public-rejected'] = $router->run('post') === '{"error":"Method Not Allowed"}';
$optionsInstances = apiV1InlineEntry::$instances;
$checks['options-dispatched']    = $router->run('options') === '';
$checks['options-no-instance']   = apiV1InlineEntry::$instances === $optionsInstances;
$checks['unmatched-route']     = $router->run('get', array(), 'error') === '{"error":"Entry not found"}';
$checks['missing-entry-class'] = $router->run('get', array(), 'missing') === '{"error":"Entry class not found"}';

$failed = array_keys(array_filter($checks, function($passed) {return !$passed;}));
if($failed)
{
    fwrite(STDERR, 'FAILED: ' . implode(', ', $failed) . PHP_EOL);
    exit(1);
}

echo "PASS" . PHP_EOL;
