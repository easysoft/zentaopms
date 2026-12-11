<?php
/**
 * Offline contract checks for task delete API dispatch and failure propagation.
 * Run with: php test/api/tasks/delete.php
 */
define('DS', DIRECTORY_SEPARATOR);
$root = dirname(__DIR__, 3);

require $root . '/framework/api/helper.class.php';
require $root . '/framework/api/router.class.php';
require $root . '/framework/api/control.class.php';
require $root . '/framework/model.class.php';
require $root . '/framework/api/entry.class.php';
require $root . '/api/v1/entries/task.php';

class taskDeleteControlFixture
{
    public $taskID;

    public function delete($taskID)
    {
        $this->taskID = $taskID;
    }
}

class taskDeleteEntryFixture extends taskEntry
{
    public $controller;
    public $data;
    public $error;
    public $success;

    public function loadController(string $moduleName, string $methodName)
    {
        return $this->controller;
    }

    public function getData()
    {
        return $this->data;
    }

    public function sendError(int $code, string|object|array $msg)
    {
        $this->error = array('code' => $code, 'message' => $msg);
        return 'error';
    }

    public function sendSuccess(int $code, string $msg)
    {
        $this->success = array('code' => $code, 'message' => $msg);
        return 'success';
    }
}

$entry = (new ReflectionClass('taskDeleteEntryFixture'))->newInstanceWithoutConstructor();

$entry->controller = new taskDeleteControlFixture();
$entry->data       = (object)array('status' => 'success');
$result            = $entry->delete(723);

$checks = array(
    'dispatch-task-id' => $entry->controller->taskID === 723,
    'success-response'  => $result === 'success',
    'success-code'      => $entry->success === array('code' => 200, 'message' => 'success')
);

$entry->controller = new taskDeleteControlFixture();
$entry->data       = (object)array('status' => 'fail', 'code' => 403, 'message' => 'Delete denied');
$result            = $entry->delete(724);

$checks['failure-propagated'] = $result === 'error';
$checks['failure-error']      = $entry->error === array('code' => 403, 'message' => 'Delete denied');

$failed = array_keys(array_filter($checks, function($passed) {return !$passed;}));
if($failed)
{
    fwrite(STDERR, 'FAILED: ' . implode(', ', $failed) . PHP_EOL);
    exit(1);
}

echo "PASS" . PHP_EOL;
