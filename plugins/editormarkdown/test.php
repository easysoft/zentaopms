<?php
declare(strict_types=1);
/**
 * Exercise the packaged extension with the checkout's installer, router and Zin.
 * Keep all writes in a temporary site. No database, web server or installed site is used.
 */
if(PHP_SAPI !== 'cli') exit;
define('DS', DIRECTORY_SEPARATOR);
$root = dirname(__DIR__, 2) . DS;
require $root . 'framework/base/router.class.php';
require $root . 'framework/base/control.class.php';
require $root . 'framework/base/helper.class.php';
require $root . 'lib/base/filter/filter.class.php';

function verify(bool $condition, string $message): void
{
    if(!$condition) throw new RuntimeException($message);
}

/* Only replace the site-specific and database-backed parts of the framework. */
class helper extends baseHelper
{
    public static function header(string $key, string $value, bool $replace = true, int $response_code = 0) {}
    public static function getBrowser() {return array('name' => 'chrome');}
    public static function createLink(string $moduleName, string $methodName = 'index', string|array $vars = '', string $viewType = '', bool $onlyBody = false) {return '#';}
}
class html {}
class model
{
    public $app, $config, $classFile;
    public function __construct()
    {
        global $app, $config;
        $this->app    = $app;
        $this->config = $config;
    }
    public function loadModel($name) {return $this;}
    public function getItem($key) {return false;}
}
class extension extends baseControl
{
    public $extension;
    public function __construct() {}
}
require $root . 'module/extension/model.php';
require $root . 'module/extension/zen.php';

$code = 'editormarkdown';
$zip  = $root . "release/$code.zip";
verify(is_file($zip), 'Run build.php first.');
$site = realpath(sys_get_temp_dir()) . DS . 'zentao-plugin-' . bin2hex(random_bytes(8)) . DS;
verify(mkdir($site, 0700), 'Cannot create temporary site.');
$app = new class extends baseRouter
{
    public function __construct() {}
    public function checkModuleName(string $var, bool $exit = true) {return true;}
};
$app->basePath    = $app->appRoot = $site;
$app->appName     = '';
$app->tmpRoot     = $site . 'tmp/';
$app->moduleRoot  = $root . 'module/';
$app->coreLibRoot = $root . 'lib/';
$app->clientLang  = 'zh-cn';
$app->moduleName  = 'story';
$app->methodName  = 'create';
preg_match('/\$config->version\s*=\s*\'([^\']+)\'/', file_get_contents($root . 'config/config.php'), $match);
$config = $app->config = (object)array(
    'version' => $match[1], 'edition' => 'open', 'vision' => 'rnd', 'debug' => 0, 'charset' => 'utf-8',
    'allowedTags' => '<div><pre>', 'CSPs' => array(), 'clientCache' => false, 'webRoot' => 'www/',
    'framework' => (object)array('extensionLevel' => 1, 'purifier' => true, 'sendXCTO' => false, 'sendXXP' => false,
        'sendHSTS' => false, 'sendRP' => false, 'sendXPCDP' => false, 'sendXDO' => false),
    'extension' => (object)array('apiRoot' => '')
);
$lang = (object)array('noticePasteImg' => '', 'extension' => (object)array('executeCommands' => ''));
$installer = new class extends extensionZen
{
    public function unpack($code) {return $this->extractPackage($code);}
    public function copyFiles($code) {return $this->copyPackageFiles($code);}
};
$installer->app = $app;
$installer->lang = $lang;
$installer->appName = $installer->devicePrefix = '';
$plugin = $installer->extension = new class extends extensionModel
{
    public $record;
    public function getInfoFromDB(string $extension): object|false {return $this->record;}
};

try
{
    mkdir($app->getExtensionRoot());
    mkdir($app->getTmpRoot() . 'extension/', 0700, true);
    copy($zip, $plugin->getPackageFile($code));
    $paths = (new ReflectionMethod(extensionZen::class, 'checkExtensionPaths'))->invoke($installer, $code);
    verify($paths->result === 'ok', $paths->errors);
    $result = $installer->unpack($code);
    verify($result->result === 'ok', $result->error);
    foreach(array('en', 'zh-tw', 'zh-cn') as $locale)
    {
        $app->clientLang = $locale;
        $info = $plugin->getInfoFromPackage($code);
        verify($info->code === $code && $info->version !== 'unknown' && $info->type === 'extension', 'Invalid manifest.');
        verify($plugin->checkVersion($info->zentaoCompatible), 'Version not declared compatible. Check the integration before updating the manifests.');
    }

    $files = $installer->copyFiles($code);
    verify(count($files) > 0 && count($files) === count($plugin->getFilesFromPackage($code)), 'Incomplete installation.');
    $relative = static fn($path) => substr($path, strlen($site));
    foreach($files as $path => $hash)
    {
        verify(str_starts_with($path, $site . 'extension/custom/'), "Unexpected installation path: $path");
        verify($hash === md5_file(__DIR__ . '/src/' . $relative($path)), "Stale file in ZIP: $path");
    }
    $plugin->record = (object)array(
        'type'  => $info->type,
        'dirs'  => json_encode(array_map($relative, $paths->dirs2Created)),
        'files' => json_encode(array_combine(array_map($relative, array_keys($files)), array_values($files)))
    );

    /* Use the router's normal extension discovery and merged common model. */
    foreach(array('lang', 'config') as $type)
    {
        foreach($app->getMainAndExtFiles('common', '', $type) as $file)
        {
            if(is_string($file) && str_starts_with($file, $site)) require $file;
        }
    }
    verify(!empty($lang->editorMarkdown['rich']) && str_contains($config->allowedTags, '<code>'), 'Language or config not loaded.');
    $modelFile = $app->setModelFile('common');
    verify(str_starts_with($modelFile, $app->getTmpRoot()), 'Common model hook not found.');
    require $modelFile;
    $_POST['spec'] = '<div data-zt-markdown="YWJj"><p>abc</p></div>';
    (new extCommonModel())->sendHeader();
    verify(str_contains(baseFixer::stripDataTags($_POST['spec']), 'data-zt-markdown="YWJj"'), 'Lost Markdown after filtering.');

    zin\loadConfig();
    $context = zin\context();
    verify(str_contains($context->getJS(), 'ztEditorMarkdownDiagrams') && !isset($context->pageJS['editorMarkdown']), 'Detail page resources missing or excessive.');
    foreach(array('spec', 'verify', 'comment') as $field) zin\editor(zin\set::name($field))->render();
    verify(substr_count($context->getJS(), 'window.initEditorMarkdown = init;') === 1, 'Expected one script for three editors.');
    verify(str_contains($context->getCSS(), '.editor-formats'), 'Missing editor styles.');
    verify(str_contains($installer->getJS('story', 'create', '.ui'), 'editorMarkdownTmp'), 'Missing story extension.');

    verify($plugin->removePackage($code) === array(), 'Uninstall failed.');
    foreach($files as $path => $hash) verify(!file_exists($path), "File left after uninstall: $path");
    verify(!file_exists($modelFile), 'Stale model cache.');
    echo "PASS ZenTao $config->version / $code $info->version / " . count($files) . " files / install, hooks, filter, UI and uninstall\n";
}
finally
{
    $plugin->classFile->removeDir($site);
}
