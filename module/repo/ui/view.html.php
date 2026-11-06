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

jsVar('window.editorHubRepoID', $repoID);
jsVar('window.editorHubUrl', $viewUrl);
jsVar('window.editorHubObjectID', $objectID);
jsVar('window.editorHubEncoding', $encoding);

$disabledApi = array();
if(!$canDownload)    $disabledApi[] = 'resolveFileUrl: undefined';
if(!$canViewHistory) $disabledApi[] = 'resolveHistoryUrl: undefined';
$editorHubApi = empty($disabledApi) ? 'window.editorHubApi' : 'Object.assign({}, window.editorHubApi, {' . implode(', ', $disabledApi) . '})';

zui::editorHub
(
    set::paths(array()),
    set::progressive(true),
    set::api(jsRaw($editorHubApi)),
    set::currentRef($currentRef),
    set::refSwitch(!$isSvn),
    set::syncUrl(true),
    set::enableAnnotations(true),
    set::showAnnotations(true),
    set::lineBlameEnabled(true),
    $canViewCommit ? set::resolveCommitLink(jsRaw('revision => window.editorHubResolveCommitLink?.(revision)')) : null,
    set::height(!empty($objectID) ? 'calc(100vh - 110px)' : 'calc(100vh - 72px)')
);
