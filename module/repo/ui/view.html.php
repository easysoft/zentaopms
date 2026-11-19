<?php
declare(strict_types=1);
/**
 * The view file of repo module of ZenTaoPMS.
 * @copyright   Copyright 2009-2025 禅道软件（青岛）有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Yang Li <liyang@chandao.com>
 * @package     repo
 * @link        https://www.zentao.net
 */
namespace zin;

$module  = $app->tab == 'devops' ? 'repo' : $app->tab;
$inModal = isInModal() || !empty($fromModal);
$inModal ? null : dropmenu
(
    set::module($module),
    set::tab($module),
    set::url(createLink($module, 'ajaxGetDropMenu', "objectID=$objectID&module={$app->rawModule}&method={$app->rawMethod}"))
);

if($inModal)
{
    to::header(false);
    to::main(false);
}

jsVar('window.editorHubRepoID', $repoID);
jsVar('window.editorHubUrl', $viewUrl);
jsVar('window.editorHubObjectID', $objectID);
jsVar('window.editorHubEncoding', $encoding);
jsVar('window.editorHubCurrentRef', $currentRef);

\zin\featureBar();

$disabledApi = array();
if(!$canDownload)    $disabledApi[] = 'resolveFileUrl: undefined';
if(!$canViewHistory) $disabledApi[] = 'resolveHistoryUrl: undefined';
$editorHubApi = empty($disabledApi) ? 'window.editorHubApi' : 'Object.assign({}, window.editorHubApi, {' . implode(', ', $disabledApi) . '})';

$issueTypes = array();
foreach($config->repo->issue->typeList as $issueType => $typeName)
{
    if($issueType === 'all') continue;
    $issueTypes[] = array('value' => $issueType, 'text' => $typeName, 'key' => $issueType);
}
$severities = array();
foreach($config->repo->issue->severityList as $severityID => $severityName)
{
    if($severityID === 'all') continue;
    $severities[] = array('value' => $severityID, 'text' => $severityName, 'key' => $severityID);
}
$statusList = array();
foreach($lang->codescan->issueStatusList as $status => $statusName)
{
    if($status === 'all') continue;
    $statusList[] = array('value' => $status, 'text' => $statusName, 'key' => $status);
}
$annotations = !empty($repo->mirror) ? array() : array('issueTypes' => $issueTypes, 'severities' => $severities, 'statusList' => $statusList);

zui::editorHub
(
    set::paths(array()),
    set::progressive(true),
    set::labels($lang->repo->editorHub->labels),
    set::api(jsRaw($editorHubApi)),
    set::currentRef($currentRef),
    set::refSwitch(!$isSvn),
    set::syncUrl(!$inModal),
    $inModal ? set::branch(helper::safe64Encode($currentRef)) : null,
    $inModal ? set::path(helper::safe64Encode($entry)) : null,
    set::enableAnnotations(empty($repo->mirror) || !$inModal),
    set::showAnnotations(empty($repo->mirror) || !$inModal),
    set::lineBlameEnabled(true),
    set::annotations($annotations),
    $canViewCommit ? set::resolveCommitLink(jsRaw('revision => window.editorHubResolveCommitLink?.(revision)')) : null,
    set::height(!empty($objectID) ? 'calc(100vh - 110px)' : 'calc(100vh - 72px)')
);
