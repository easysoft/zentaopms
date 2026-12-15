<?php
declare(strict_types=1);
/**
 * The edit view file of pipeline module of ZenTaoPMS.
 *
 * @copyright   Copyright 2009-2023 禅道软件（青岛）有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Yang Li <liyang@chandao.com>
 * @package     pipeline
 * @link        https://www.zentao.net
 */
namespace zin;
if($repoID)
{
    dropmenu(set::objectID($repoID), set::text($repo->name), set::tab('repo'));
}

$backApp = !empty($fromApp) ? $fromApp : $app->tab;
$backRepoID = $backApp == 'space' ? 0 : $repoID;
$backUrl = createLink('pipeline', "browse", "space={$spaceID}&repoID={$backRepoID}&type={$type}") . "#app={$backApp}";
$backScript = $spaceID ? "() => {openUrl('{$backUrl}', {app: '{$backApp}'})}" : "() => {goBack('{$backApp}', '{$backUrl}')}";

panel
(
    zui::FlowApp
    (
        set::id('flowApp'),
        set::height('calc(100vh - 96px)'),
        set::goBack(jsRaw($backScript)),
        set::id($pipeline->id),
        set::name($pipeline->name),
        set::published($pipeline->status == 'active'),
        set::labels($lang->pipeline->flowApp->labels),
    )
);
