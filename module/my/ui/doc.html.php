<?php
declare(strict_types=1);
/**
 * The doc view file of my module of ZenTaoPMS.
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Yuting Wang <wangyuting@easycorp.ltd>
 * @package     my
 * @link        https://www.zentao.net
 */
namespace zin;
jsVar('account', $app->user->account);
jsVar('draftLabel', $lang->doc->draft);
jsVar('canCollect', common::hasPriv('doc', 'collect'));
jsVar('objectIconList', $config->doc->objectIconList);

featureBar
(
    set::current($browseType),
    set::linkParams("mode=doc&browseType={key}&param=&orderBy={$orderBy}"),
    li(searchToggle(set::module('contributeDoc'), set::open($browseType == 'bysearch')))
);

if($browseType == 'openedbyme') unset($config->my->doc->dtable->fieldList['createdBy']);
if($browseType == 'editedbyme') unset($config->my->doc->dtable->fieldList['editedBy']);

$cols = $this->loadModel('datatable')->getSetting('my', 'doc');
if(isset($cols['lib'])) $cols['lib']['map'] = $libs;

$docs = initTableData($docs, $cols, $this->doc);
$data = array_values($docs);

foreach($data as $doc)
{
    if(!isset($doc->actions)) continue;
    foreach($doc->actions as &$action)
    {
        $actionName = $action['name'];
        if(!empty($doc->frozen) && in_array($actionName, array('edit', 'delete'))) $action['hint'] = sprintf($this->lang->doc->frozenTips, $this->lang->doc->{$actionName});
    }
}

dtable
(
    set::cols($cols),
    set::data($data),
    set::userMap($users),
    set::customCols(true),
    set::onRenderCell(jsRaw('window.renderCell')),
    set::orderBy($orderBy),
    set::sortLink(createLink('my', $app->rawMethod, "mode=doc&browseType={$browseType}&param={$param}&orderBy={name}_{sortType}&recTotal={$pager->recTotal}&recPerPage={$pager->recPerPage}&pageID={$pager->pageID}")),
    set::footPager(usePager()),
    set::emptyTip($lang->doc->noDoc)
);

render();
