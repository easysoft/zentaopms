<?php
declare(strict_types=1);
/**
 * The activate view file of task module of ZenTaoPMS.
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Sun Guangming<sunguangming@easycorp.ltd>
 * @package     task
 * @link        https://www.zentao.net
 */
namespace zin;

$buildModule  = $app->tab == 'project' ? 'projectbuild' : 'build';
$decodeParam  = helper::safe64Decode($param);
$canBeChanged = common::canBeChanged($buildModule, $build);
if($canBeChanged && $execution) $canBeChanged = common::canModify('execution', $execution);

$buildItems = array();
foreach($buildPairs as $id => $name)
{
    $buildItem['text']     = $name;
    $buildItem['url']      = helper::createLink($buildModule, 'view', "buildID=$id");
    $buildItem['data-app'] = $app->tab;
    $buildItem['active']   = $id == $build->id;

    $buildItems[] = $buildItem;
}

$actions = $build->deleted || !$canBeChanged ? array() : $this->loadModel('common')->buildOperateMenu($build);
foreach($actions as $actionType => $typeActions)
{
    foreach($typeActions as $key => $action)
    {
        $actions[$actionType][$key]['url']       = str_replace('{id}', (string)$build->id, $action['url']);
        $actions[$actionType][$key]['className'] = isset($action['className']) ? $action['className'] . ' ghost' : 'ghost';
        $actions[$actionType][$key]['iconClass'] = isset($action['iconClass']) ? $action['iconClass'] . ' text-primary' : 'text-primary';
        if(isset($action['action']) && $action['icon'] == 'edit')  $actions[$actionType][$key]['text'] = $lang->edit;
        if(isset($action['action']) && $action['icon'] == 'trash') $actions[$actionType][$key]['text'] = $lang->delete;
    }
}

$extendItems  = array();
$extendFields = $this->printExtendFields($build, 'items', 'position=all', false);
if(is_array($extendFields))
{
    foreach($extendFields as $field) $extendItems[] = item(set::name($field['text']), html($field['value']));
}

detailHeader
(
    to::prefix
    (
        backBtn
        (
            set::icon('back'),
            set::type('secondary'),
            $lang->goback
        ),
        dropdown
        (
            btn
            (
                setClass('ghost text-primary bg-gray-200 bg-opacity-50'),
                entityLabel
                (
                    set::entityID($build->id),
                    set::level(2),
                    set::text($build->name),
                    set::textClass('text-primary'),
                    set::idClass('id-label'),
                ),
                $build->deleted ? span(setClass('label danger'), $lang->bug->deleted) : null
            ),
            set::items($buildItems),
        )
    ),
    !empty($actions['mainActions']) || !empty($actions['suffixActions']) ? to::suffix
    (
        btnGroup(set::items($actions['mainActions'])),
        !empty($actions['mainActions']) && !empty($actions['suffixActions']) ? div(setClass('divider')): null,
        btnGroup(set::items($actions['suffixActions']))
    ) : null
);

jsVar('initLink',       $link);
jsVar('type',           $type == 'story' ? 'linkStory' : $type);
jsVar('linkParams',     $decodeParam);
jsVar('buildID',        $build->id);
jsVar('confirmDelete',  $lang->build->confirmDelete);
jsVar('currentAccount', $app->user->account);
jsVar('buildProduct',   $build->product);
jsVar('buildModule',    $buildModule);
jsVar('grades',         $grades);
jsVar('showGrade',      $showGrade);

/* Story's batch btn. */
$canBatchUnlinkStory = $canBeChanged && common::hasPriv($buildModule, 'batchUnlinkStory');
$canBatchCloseStory  = $canBeChanged && common::hasPriv('story', 'batchClose');

$storyFootToolbar = array();
if($canBatchUnlinkStory) $storyFootToolbar['items'][] = array('className' => 'btn size-sm batch-btn ajax-btn', 'text' => $lang->build->batchUnlink, 'btnType' => 'secondary', 'data-type' => 'story', 'data-url' => createLink($buildModule, 'batchUnlinkStory', "build={$build->id}"));
if($canBatchCloseStory)  $storyFootToolbar['items'][] = array('className' => 'btn size-sm batch-btn',          'text' => $lang->story->batchClose,  'btnType' => 'secondary', 'data-type' => 'story', 'data-url' => createLink('story', 'batchClose', "productID={$build->product}&executionID={$objectID}"));

/* Bug's batch btn. */
$canBatchUnlinkBug = $canBeChanged && common::hasPriv($buildModule, 'batchUnlinkBug');
$canBatchCloseBug  = $canBeChanged && common::hasPriv('bug', 'batchClose');

$bugFootToolbar = array();
if($canBatchUnlinkBug) $bugFootToolbar['items'][] = array('className' => 'btn size-sm batch-btn', 'text' => $lang->build->batchUnlink, 'btnType' => 'secondary', 'data-type' => 'bug', 'data-url' => createLink($buildModule, 'batchUnlinkBug', "build={$build->id}"));
if($canBatchCloseBug)  $bugFootToolbar['items'][] = array('className' => 'btn size-sm batch-btn', 'text' => $lang->bug->batchClose, 'btnType' => 'secondary', 'data-type' => 'bug', 'data-url' => createLink('bug', 'batchClose'));

/* Integrated builds or single build. */
if($build->execution)
{
    $executionTitle = empty($multipleProject) ? $lang->build->project : ($execution->type ? $lang->build->executionAB : $lang->build->execution);
    $executionName  = zget($executions, $build->execution, '');
}
else
{
    $builds = '';
    foreach(explode(',', $build->builds) as $buildID)
    {
        if($buildID) $builds .= html::a($this->createLink($buildModule, 'view', "buildID=$buildID") . "#app={$app->tab}", zget($buildPairs, $buildID)) . $lang->comma;
    }
}

$storyCols = $this->loadModel('datatable')->getSetting('build', 'story');

/* Init table data for dtable. */
$config->build->bug->dtable->fieldList['actions']['list']['unlinkBug']['url'] = array('module' => $buildModule, 'method' => 'unlinkBug',   'params' => "buildID={$build->id}&bugID={id}");
$storyCols['actions']['list']['unlinkStory']['url'] = array('module' => $buildModule, 'method' => 'unlinkStory', 'params' => "buildID={$build->id}&storyID={id}");
if(!$canBeChanged)
{
    unset($config->build->bug->dtable->fieldList['actions']['list']);
    unset($storyCols['actions']['list']);
}

$bugCols          = $this->loadModel('datatable')->getSetting('build', 'bug');
$generatedBugCols = $this->loadModel('datatable')->getSetting('build', 'generatedBug');
if(isset($bugCols['branch']))         $bugCols['branch']['map']         = array(BRANCH_MAIN => $lang->trunk) + $bugBranchPairs;
if(isset($bugCols['module']))         $bugCols['module']['map']         = $bugModulePairs;
if(isset($bugCols['project']))        $bugCols['project']['map']        = array('') + $bugProjectPairs;
if(isset($bugCols['execution']))      $bugCols['execution']['map']      = array('') + $executions;
if(isset($bugCols['plan']))           $bugCols['plan']['map']           = $bugPlans;
if(isset($bugCols['story']))          $bugCols['story']['map']          = array('') + $bugStories;
if(isset($bugCols['task']))           $bugCols['task']['map']           = array('') + $bugTasks;
if(isset($bugCols['toTask']))         $bugCols['toTask']['map']         = array('') + $bugTasks;
if(isset($bugCols['activatedCount'])) $bugCols['activatedCount']['map'] = array('');

if(isset($generatedBugCols['branch']))         $generatedBugCols['branch']['map']         = array(BRANCH_MAIN => $lang->trunk) + $bugBranchPairs;
if(isset($generatedBugCols['module']))         $generatedBugCols['module']['map']         = $bugModulePairs;
if(isset($generatedBugCols['project']))        $generatedBugCols['project']['map']        = array('') + $bugProjectPairs;
if(isset($generatedBugCols['execution']))      $generatedBugCols['execution']['map']      = array('') + $executions;
if(isset($generatedBugCols['plan']))           $generatedBugCols['plan']['map']           = $bugPlans;
if(isset($generatedBugCols['story']))          $generatedBugCols['story']['map']          = array('') + $bugStories;
if(isset($generatedBugCols['task']))           $generatedBugCols['task']['map']           = array('') + $bugTasks;
if(isset($generatedBugCols['toTask']))         $generatedBugCols['toTask']['map']         = array('') + $bugTasks;
if(isset($generatedBugCols['activatedCount'])) $generatedBugCols['activatedCount']['map'] = array('');

$bugModel      = $this->loadModel('bug');
$stories       = initTableData($stories, $storyCols, $this->build);
foreach($stories as $story) $story->estimate = helper::formatHours((float)$story->estimate) . $config->hourUnit;
$bugs          = initTableData($bugs, $bugCols, $this->build);
$generatedBugs = initTableData($generatedBugs, $generatedBugCols, $bugModel);
if(isset($bugCols['actions']))
{
    $bugCols['actions']['width']    = $config->build->bug->dtable->fieldList['actions']['width'];
    $bugCols['actions']['minWidth'] = $config->build->bug->dtable->fieldList['actions']['minWidth'];
}

$onlyNoCheckCount = 0;
if(!empty($build->builds))
{
    $buildStories = explode(',', $build->stories);
    $buildStories = array_combine($buildStories, $buildStories);
    foreach($stories as $index => $story)
    {
        if(empty($story->actions)) break;
        if(!isset($buildStories[$story->id]))
        {
            $story->noCheckBox = true;
            $story->actions[0]['disabled'] = true;
        }
    }

    $buildBugs = explode(',', $build->bugs);
    $buildBugs = array_combine($buildBugs, $buildBugs);

    foreach($bugs as $index => $bug)
    {
        if(empty($bug->actions)) break;
        if(!isset($buildBugs[$bug->id]))
        {
            $bug->noCheckBox = true;
            $bug->actions[0]['disabled'] = true;
            $onlyNoCheckCount++;
        }
    }
}

detailBody
(
    set::hasExtraMain(false),
    on::click('.batch-btn')->call('window.handleBatchBtnClick', jsRaw('target')),
    sectionList(
        tabs
        (
            set::className('w-full'),
            set::id('buildTabs'),
            on::shown('.tab-pane')->call('$.apps.updateAppUrl', jsRaw('$this.data("url")')),

            /* Linked story table. */
            tabPane
            (
                to::prefix(icon('lightbulb')),
                set::key('linkStory'),
                set::title($lang->build->stories),
                set::active($type == 'story'),
                setData('url', sprintf($tabUrl, 'story')),
                div
                (
                    setClass('tab-actions'),
                    $canBeChanged && common::hasPriv($buildModule, 'linkStory') ? btn
                    (
                        set::text($lang->build->linkStory),
                        set::icon('link'),
                        set::type('primary'),
                        bind::click("window.showLink('linkStory')")
                    ) : null
                ),
                dtable
                (
                    setID('linkStoryDTable'),
                    set::methodName('story'),
                    set::style(array('min-width' => '100%')),
                    set::userMap($users),
                    set::cols(array_values($storyCols)),
                    set::customCols(true),
                    set::data($stories),
                    set::checkable($canBatchUnlinkStory || $canBatchCloseStory),
                    set::canRowCheckable(jsRaw("function(rowID){return this.getRowInfo(rowID).data.noCheckBox ? 'disabled' : true;}")),
                    set::sortLink(createLink($buildModule, 'view', "buildID={$build->id}&type=story&link={$link}&param={$param}&orderBy={name}_{sortType}")),
                    set::orderBy($orderBy),
                    set::onRenderCell(jsRaw('window.renderStoryCell')),
                    set::extraHeight('+144'),
                    set::footToolbar($storyFootToolbar),
                    set::footPager(usePager('storyPager', '', array(
                        'recPerPage'  => $storyPager->recPerPage,
                        'recTotal'    => $storyPager->recTotal,
                        'linkCreator' => helper::createLink($buildModule, 'view', "buildID={$build->id}&type=story&link={$link}&param={$param}&orderBy={$orderBy}&recTotal={$storyPager->recTotal}&recPerPage={recPerPage}&page={page}")
                    )))
                )
            ),

            /* Resolved bugs table. */
            tabPane
            (
                to::prefix(icon('bug')),
                set::key('bug'),
                set::title($lang->build->bugs),
                set::active($type == 'bug'),
                setData('url', sprintf($tabUrl, 'bug')),
                div
                (
                    setClass('tab-actions'),
                    $canBeChanged && common::hasPriv($buildModule, 'linkBug') ? btn
                    (
                        set::text($lang->build->linkBug),
                        set::type('primary'),
                        set::icon('link'),
                        bind::click("window.showLink('bug')")
                    ) : null
                ),
                dtable
                (
                    setID('bugDTable'),
                    set::style(array('min-width' => '100%')),
                    set::userMap($users),
                    set::cols($bugCols),
                    set::data($bugs),
                    set::checkable(($canBatchUnlinkBug || $canBatchCloseBug) && $onlyNoCheckCount != count($bugs)),
                    set::canRowCheckable(jsRaw("function(rowID){return this.getRowInfo(rowID).data.noCheckBox ? 'disabled' : true;}")),
                    set::sortLink(createLink($buildModule, 'view', "buildID={$build->id}&type=bug&link={$link}&param={$param}&orderBy={name}_{sortType}")),
                    set::orderBy($orderBy),
                    set::customCols(array(
                        'url'            => createLink('datatable', 'ajaxcustom', 'module=build&method=bug'),
                        'globalUrl'      => createLink('datatable', 'ajaxsaveglobal', 'module=build&method=bug'),
                        'resetUrl'       => createLink('datatable', 'ajaxreset', 'module=build&method=bug'),
                        'resetGlobalUrl' => createLink('datatable', 'ajaxreset', 'module=build&method=bug&system=1')
                    )),
                    set::extraHeight('+144'),
                    set::footToolbar($bugFootToolbar),
                    set::footPager(usePager('bugPager', '', array(
                        'recPerPage'  => $bugPager->recPerPage,
                        'recTotal'    => $bugPager->recTotal,
                        'linkCreator' => helper::createLink($buildModule, 'view', "buildID={$build->id}&type=bug&link={$link}&param={$param}&orderBy={$orderBy}&recTotal={$bugPager->recTotal}&recPerPage={recPerPage}&page={page}")
                    )))
                )
            ),

            /* Generated bugs table. */
            tabPane
            (
                to::prefix(icon('bug')),
                set::key('generatedBug'),
                set::title($lang->build->generatedBugs),
                set::active($type == 'generatedBug'),
                setData('url', sprintf($tabUrl, 'generatedBug')),
                dtable
                (
                    setID('table-build-generatedBug'),
                    set::style(array('min-width' => '100%')),
                    set::userMap($users),
                    set::cols($generatedBugCols),
                    set::data(array_values($generatedBugs)),
                    set::sortLink(createLink($buildModule, 'view', "buildID={$build->id}&type=generatedBug&link={$link}&param={$param}&orderBy={name}_{sortType}")),
                    set::orderBy($orderBy),
                    set::customCols(array(
                        'url'            => createLink('datatable', 'ajaxcustom', 'module=build&method=generatedBug'),
                        'globalUrl'      => createLink('datatable', 'ajaxsaveglobal', 'module=build&method=generatedBug'),
                        'resetUrl'       => createLink('datatable', 'ajaxreset', 'module=build&method=generatedBug'),
                        'resetGlobalUrl' => createLink('datatable', 'ajaxreset', 'module=build&method=generatedBug&system=1')
                    )),
                    set::footPager(usePager('generatedBugPager', '', array(
                        'recPerPage'  => $generatedBugPager->recPerPage,
                        'recTotal'    => $generatedBugPager->recTotal,
                        'linkCreator' => helper::createLink($buildModule, 'view', "buildID={$build->id}&type=generatedBug&link={$link}&param={$param}&orderBy={$orderBy}&recTotal={$generatedBugPager->recTotal}&recPerPage={recPerPage}&page={page}")
                    )))
                )
            ),

            /* Basic info block. */
            tabPane
            (
                to::prefix(icon('flag')),
                set::key('buildInfo'),
                set::title($lang->build->basicInfo),
                set::active($type == 'buildInfo'),
                setData('url', sprintf($tabUrl, 'buildInfo')),
                div(
                    section(
                        set::title($lang->build->basicInfo),
                        tableData
                        (
                            !$hidden ? item
                            (
                                set::name($lang->build->product),
                                $build->productName
                            ) : null,
                            $build->productType != 'normal' ? item
                            (
                                set::name($lang->build->branch),
                                $branchName
                            ) : null,
                            $build->system ? item
                            (
                                set::name($lang->build->system),
                                zget($systemList, $build->system)
                            ) : null,
                            item
                            (
                                set::name($lang->build->name),
                                $build->name
                            ),
                            $build->execution ? item
                            (
                                set::name($executionTitle),
                                ltrim($executionName, '/')
                            ) : item
                            (
                                set::name($lang->build->builds),
                                html(rtrim($builds, $lang->comma))
                            ),
                            item
                            (
                                set::name($lang->build->builder),
                                zget($users, $build->builder)
                            ),
                            item
                            (
                                set::name($lang->build->date),
                                $build->date
                            ),
                            item
                            (
                                set::name($lang->build->scmPath),
                                set::trClass('scmPath'),
                                h::a
                                (
                                    $build->scmPath,
                                    set('href', $build->scmPath),
                                    set('target', '_blank'),
                                    set('rel', 'nooperner noreferrer')
                                )
                            ),
                            item
                            (
                                set::name($lang->build->filePath),
                                set::trClass('filePath'),
                                h::a
                                (
                                    $build->filePath,
                                    set('href', $build->filePath),
                                    set('target', '_blank'),
                                    set('rel', 'nooperner noreferrer')
                                )
                            ),
                            item
                            (
                                set::name($lang->build->desc),
                                html($build->desc)
                            ),
                            $extendItems
                        ),
                        $build->files ? h::hr(set::className('mt-6')) : null,
                        section
                        (
                            $build->files ? fileList(set::files($build->files), set::showEdit(true), set::showDelete(true)) : null
                        ),
                        h::hr(set::className('mt-6')),
                        history(set::objectID($build->id), set::objectType('build'))
                    )
                )
            )
        )
    )
);

render();
