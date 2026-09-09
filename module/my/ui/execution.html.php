<?php
declare(strict_types=1);
/**
 * The execution view file of my module of ZenTaoPMS.
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Tingting Dai <daitingting@easycorp.ltd>
 * @package     execution
 * @link        https://www.zentao.net
 */
namespace zin;

jsVar('systemMode', $config->systemMode);
jsVar('typeList', $lang->execution->typeList);
jsVar('delayWarning', $lang->task->delayWarning);
jsVar('effortUnit',      zget($config->execution, 'effortUnit', 'hour'));
jsVar('effortWorkhours', !empty($config->execution->defaultWorkhours) ? (float)$config->execution->defaultWorkhours : 8);
jsVar('effortUnitShort', helper::getEffortUnit('short'));
jsVar('effortUnitLong',  helper::getEffortUnit('long'));

featurebar
(
    set::current($browseType),
    set::linkParams("browseType={key}&orderBy={$orderBy}")
);

foreach($executions as $execution)
{
    $execution->isParent      = isset($parentGroup[$execution->id]);
    $execution->totalEstimate = zget($execution, 'estimate', 0);
    $execution->totalConsumed = zget($execution, 'consumed', 0);
    $execution->totalLeft     = zget($execution, 'left', 0);
}

$settings = $this->loadModel('datatable')->getSetting('my');

dtable
(
    set::cols($settings),
    set::data(array_values($executions)),
    set::customCols(true),
    set::onRenderCell(jsRaw('window.onRenderExecutionCell')),
    set::orderBy($orderBy),
    set::sortLink(createLink('my', 'execution', "browseType={$browseType}&orderBy={name}_{sortType}&recTotal={$pager->recTotal}&recPerPage={$pager->recPerPage}&pageID={$pager->pageID}")),
    set::footPager(usePager(array(
        'recPerPage'  => $pager->recPerPage,
        'recTotal'    => $pager->recTotal,
        'linkCreator' => createLink('my', 'execution', "browseType={$browseType}&orderBy={$orderBy}&recTotal={$pager->recTotal}&recPerPaga={recPerPage}&page={page}")
    ))),
    set::emptyTip($lang->execution->noExecutions)
);

render();
