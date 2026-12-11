<?php
/**
 * Offline contract checks for forwarding a Bug edit comment to the controller.
 * Run with: php test/api/bugs/update-comment.php
 */
define('DS', DIRECTORY_SEPARATOR);
$root = dirname(__DIR__, 3);

require $root . '/framework/api/helper.class.php';
require $root . '/framework/api/router.class.php';
require $root . '/framework/api/control.class.php';
require $root . '/framework/model.class.php';
require $root . '/framework/api/entry.class.php';
require $root . '/api/v1/entries/bug.php';

class bugCommentModelFixture
{
    public $bug;

    public function getByID($bugID)
    {
        return $this->bug;
    }
}

class bugCommentControlFixture
{
    public $bugID;
    public $post;

    public function edit($bugID)
    {
        $this->bugID = $bugID;
        $this->post  = $_POST;
    }
}

class bugCommentEntryFixture extends bugEntry
{
    public $controller;
    public $bug;
    public $data;
    public $response;

    public function loadController(string $moduleName, string $methodName)
    {
        return $this->controller;
    }

    public function loadModel(string $moduleName = '', string $appName = '')
    {
        return $this->bug;
    }

    public function getData()
    {
        return $this->data;
    }

    public function format(object|array $data, string $fields)
    {
        return $data;
    }

    public function send(int $code, mixed $data = '')
    {
        $this->response = array('code' => $code, 'data' => $data);
        return 'response';
    }
}

$entry = (new ReflectionClass('bugCommentEntryFixture'))->newInstanceWithoutConstructor();
$entry->config = (object)array(
    'edition' => 'open',
    'bug'     => (object)array('editor' => (object)array('edit' => array('id' => 'steps')))
);
$entry->requestBody = (object)array('comment' => 'API comment');
$entry->controller  = new bugCommentControlFixture();
$entry->bug         = new bugCommentModelFixture();
$entry->bug->bug    = (object)array('id' => 83, 'uid' => '');
$entry->data        = (object)array('status' => 'success');

$_POST  = array();
$result = $entry->put(83);

$checks = array(
    'controller-called' => $entry->controller->bugID === 83,
    'comment-forwarded' => isset($entry->controller->post['comment']) && $entry->controller->post['comment'] === 'API comment',
    'response-returned' => $result === 'response',
    'response-code'     => $entry->response['code'] === 200
);

$failed = array_keys(array_filter($checks, function($passed) {return !$passed;}));
if($failed)
{
    fwrite(STDERR, 'FAILED: ' . implode(', ', $failed) . PHP_EOL);
    exit(1);
}

echo "PASS" . PHP_EOL;
