#!/usr/bin/env php
<?php
$langType = 'zh-tw';
$langDesc = 'zh-tw';
if(empty($langType)) die('lang') . "\n";

$basePath = dirname(dirname(__FILE__));

foreach(glob($basePath . '/module/*') as $moduleName)
{
    $realModulePath  = realpath($moduleName);
    $moduleLangPath  = $realModulePath . '/lang/';
    $defaultLangFile = $moduleLangPath . 'zh-cn.php';
    $targetLangFile  = $moduleLangPath . $langType . '.php';
    if(file_exists($defaultLangFile))
    {
        system("cconv -f utf-8 -t UTF8-TW $defaultLangFile > $targetLangFile");
    }
}

foreach(glob($basePath . '/extension/*') as $extType)
{
    foreach(glob($extType . '/*') as $moduleName)
    {
        $realModulePath  = realpath($moduleName);
        $moduleLangPath  = $realModulePath . '/lang/';
        $defaultLangFile = $moduleLangPath . 'zh-cn.php';
        $targetLangFile  = $moduleLangPath . $langType . '.php';
        if(file_exists($defaultLangFile))
        {
            system("cconv -f utf-8 -t UTF8-TW $defaultLangFile > $targetLangFile");
        }

        $extModuleLangPath  = $realModulePath . '/ext/lang/zh-cn/*.php';
        foreach(glob($extModuleLangPath) as $extModuleLang)
        {
            $fileName = basename($extModuleLang);
            if(!is_dir("{$realModulePath}/ext/lang/{$langType}/")) `mkdir -p {$realModulePath}/ext/lang/{$langType}/`;
            $targetLangFile  = $realModulePath . "/ext/lang/{$langType}/" . $fileName;

            system("cconv -f utf-8 -t UTF8-TW $extModuleLang > $targetLangFile");
        }
    }
}
?>
