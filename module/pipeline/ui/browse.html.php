<?php
declare(strict_types=1);
/**
 * The browse view file of pipeline module of ZenTaoPMS.
 *
 * @copyright   Copyright 2009-2023 禅道软件（青岛）有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Ke Zhao<zhaoke@easycorp.ltd>
 * @package     pipeline
 * @link        https://www.zentao.net
 */

namespace zin;
global $app;
$app->loadLang('runner');

h::css('.status-canceled, .status-killed {color: var(--color-gray-400, #b2b9c5);}');

jsVar('repoID', $repoID);
jsVar('type', $type);

$devopsAllRepos = common::isDevopsHomeMenuPage() && !$inSpace;
$allRepoParam   = $devopsAllRepos ? "&queryID={$queryID}&orderBy={$orderBy}&recTotal=0&recPerPage={$pager->recPerPage}&pageID=1&allRepo=1" : '';

/* 空间级别的代码库流水线或镜像代码库的流水线需显示服务器列。 */
$needServer = (!$repoID && $type != 'space') || !empty($repo->mirror);

$spaceItems = array();
$spaceItems[] = array('text' => $lang->pipeline->allSpace, 'url' => createLink('pipeline', 'browse', "space=0&repoID=0&type={$type}{$allRepoParam}"));
foreach($spaces as $id => $spaceName)
{
    $spaceItems[] = array('text' => $spaceName, 'url' => createLink('pipeline', 'browse', "space={$id}&repoID={$repoID}&type={$type}{$allRepoParam}"));
}

/* 流水线应用会显示空间切换下拉菜单，从空间或代码库进入时不显示。 */
$dropdown = null;
if(!$inSpace && ($app->tab == 'pipeline' || $devopsAllRepos))
{
    $config->pipeline->dtable->fieldList['space']['map'] = $spaces;
    $dropdown = dropdown
    (
        to('trigger', btn(zget($spaces, $spaceID, $lang->pipeline->allSpace), setID('spaceDropdown'), setClass('ghost text-ellipsis text-left'))),
        set::items($spaceItems)
    );
}

if($repoID)
{
    dropmenu(set::objectID($repoID), set::text($repo->name), set::tab('repo'));
    unset($lang->pipeline->featureBar['browse']);
    unset($config->pipeline->dtable->fieldList['repo']);
    if(!empty($repo->mirror))
    {
        unset($config->pipeline->dtable->fieldList['status']);
    }
    featureBar
    (
        $app->tab != 'pipeline' && empty($dropdown) ? null : to::before($dropdown),
        div
        (
            searchToggle(set::module('pipeline'),
            set::open($type == 'bySearch'))
        )
    );
}
else
{
    /* zin: Define the set::module('pipeline') feature bar on main menu. */
    featureBar
    (
        $app->tab != 'pipeline' && empty($dropdown) ? null : to::before($dropdown),
        set::current($type),
        set::link($this->createLink('pipeline', 'browse', "spaceID={$spaceID}&repoID={$repoID}&type={key}{$allRepoParam}")),
        div(searchToggle(set::module('pipeline'), set::open($type == 'bySearch')))
    );
}
if($type == 'space') unset($config->pipeline->dtable->fieldList['repo']);

/* zin: Define the toolbar on main menu. */
$isMirror      = $repoID && !empty($repo->mirror);
$canCreate     = hasPriv('pipeline', 'create') && $app->tab != 'pipeline' && !$devopsAllRepos;
$runnerPriv    = hasPriv('runner', 'browse');
$executionPriv = hasPriv('pipeline', 'execution');

$createItem    = array('text' => $lang->pipeline->createBtn, 'url' => inLink('create', "spaceID={$spaceID}&repoID={$repoID}"), 'class' => 'primary', 'icon' => 'plus', 'data-toggle' => 'modal');
$importItem    = array('text' => $lang->pipeline->importBtn, 'url' => inLink('import', "repoID={$repoID}"), 'class' => 'primary', 'icon' => 'import');
//$runnerItem    = array('text' => $lang->runner->manageRunner, 'url' => createLink('runner', 'browse'), 'class' => 'primary');
$executionItem = array('text' => $lang->pipeline->execution,  'url' => inLink('execution', "spaceID={$spaceID}&repoID={$repoID}&type={$type}"), 'class' => 'primary');
$config->pipeline->dtable->fieldList['actions']['list']['edit']    = array('icon' => 'edit', 'text' => $lang->pipeline->edit, 'hint' => $lang->pipeline->edit, 'url' => helper::createLink('pipeline', 'edit', "id={id}&spaceID={$spaceID}&repoID={$repoID}&type={$type}"));
$config->pipeline->dtable->fieldList['actions']['list']['exec']['url'] = array('module' => 'pipeline', 'method' => 'exec', 'params' => "pipelineID={id}&space={$spaceID}&repoID={$repoID}&type={$type}");

if($executionPriv)
{
    $config->pipeline->dtable->fieldList['name']['link'] = helper::createLink('pipeline', 'execution', "spaceID={spaceID}&repoID={repoID}&type={scope}&pipelineID={id}");
}

$cols = $this->loadModel('datatable')->getSetting('pipeline');
if($needServer)
{
    $cols['server'] = $config->pipeline->dtable->fieldList['server'];
    unset($cols['server']['display']);
}
$tableData = initTableData($pipelineList, $cols, $this->pipeline);
toolbar
(
    $executionPriv ? item(set($executionItem)) : null,
    //$runnerPriv    ? item(set($runnerItem)) : null,
    $isMirror && $canCreate      ? item(set($importItem)) : null,
    !$isMirror && $canCreate     ? item(set($createItem)) : null
);

jsVar('confirmDelete', $lang->pipeline->confirmDelete);
jsVar('confirmExec', $lang->pipeline->confirmExec);
jsVar('confirmExecPending', $lang->pipeline->confirmExecPending);
jsVar('spaceID', $spaceID);

dtable
(
    set::customCols(true),
    set::cols($cols),
    set::data($tableData),
    set::userMap($users),
    set::sortLink(createLink('pipeline', 'browse', "space={$spaceID}&repoID={$repoID}&type={$type}&queryID={$queryID}&orderBy={name}_{sortType}&recTotal={$pager->recTotal}&recPerPage={$pager->recPerPage}&pageID={$pager->pageID}")),
    set::orderBy($orderBy),
    set::onRenderCell(jsRaw('window.renderCell')),
    set::footPager(usePager())
);
