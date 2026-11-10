<?php
if($config->vision == 'gitfox')
{
    /* 后台设置区块的卡片分别对应 repobranchtype、variable 页面。 */
    $config->admin->menuGroup['branchType'] = array('repobranchtype');
    $config->admin->menuGroup['variable']   = array('variable');
}

$config->admin->apiSite       = 'https://www.gitfox.net/';
$config->admin->dynamicAPIURL = $config->admin->apiSite . 'dynamic-activities.json';
$config->admin->dynamicURL    = $config->admin->apiSite . 'activity.html';
