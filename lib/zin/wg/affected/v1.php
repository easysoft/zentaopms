<?php
declare(strict_types=1);

namespace zin;

class affected extends wg
{
    /**
     * Define widget properties.
     *
     * @var    array
     * @access protected
     */
    protected static array $defineProps = array(
        'tasks?: array',       // 影响的任务。
        'executions?: array',  // 影响的执行。
        'teams?: array',       // 影响的团队成员。
        'bugs?: array',        // 影响的bug。
        'cases?: array',       // 影响的用例。
        'twins?: array',       // 影响的孪生需求。
        'stories?: array',     // 影响的研发需求。
        'affectedStories?: array', // 需求池需求变更：受影响的需求扁平列表（parent 为直接父 ID，含父子层级）
        'module?: string'      // 场景：demand（需求池需求变更，单一列表展示父子层级）
    );

    protected function build()
    {
        global $lang, $config;
        list($tasks, $executions, $teams, $bugs, $cases, $twins, $stories, $affectedStories, $module) = $this->prop(array('tasks', 'executions', 'teams', 'bugs', 'cases', 'twins', 'stories', 'affectedStories', 'module'));

        # 需求池需求变更：module=demand 时走单一列表 + 父子层级分支。
        if($module == 'demand') return $this->buildAffectedStories($affectedStories ?: array());

        $affectedProjects  = array();
        $affectedTaskCount = 0;
        foreach($executions as $executionID => $execution)
        {
            $teamAccounts = '';
            if(isset($teams[$executionID]))
            {
                foreach($teams[$executionID] as $member) $teamAccounts .= zget(data('users'), $member->account) . ' ';
            }

            $executionTasks     = array_values(zget($tasks, $executionID, array()));
            $affectedTaskCount += count($executionTasks);
            $affectedProjects[] = h6
            (
                $execution->name,
                $teamAccounts ? h::small(icon('group'), $teamAccounts) : null
            );
            $affectedProjects[] = empty($executionTasks) ? div(setClass('dtable-empty-tip'), div(setClass('text-gray'), $lang->noData)) : dtable
            (
                set::cols($config->story->affect->projects->fields),
                set::data($executionTasks)
            );
        }

        return formGroup
        (
            setClass('w-full'),
            set::label($lang->story->checkAffection),
            tabs
            (
                setClass('w-full'),
                tabPane
                (
                    to::suffix(label($affectedTaskCount)),
                    set::key('affectedProjects'),
                    set::title($lang->story->affectedProjects),
                    set::active(true),
                    empty($affectedProjects) ? div(setClass('dtable-empty-tip'), div(setClass('text-gray'), $lang->noData)) : $affectedProjects
                ),
                tabPane
                (
                    to::suffix(label(empty($stories) ? 0 : count($stories))),
                    set::key('affectedStories'),
                    set::title($lang->story->affectedStories),
                    empty($stories) ? div(setClass('dtable-empty-tip'), div(setClass('text-gray'), $lang->noData)) : dtable
                    (
                        set::cols($config->story->affect->stories->fields),
                        set::data(array_values($stories)),
                        set::style(array('min-width' => '100%'))
                    )
                ),
                tabPane
                (
                    to::suffix(label(empty($bugs) ? 0 : count($bugs))),
                    set::key('affectedBugs'),
                    set::title($lang->story->affectedBugs),
                    empty($bugs) ? div(setClass('dtable-empty-tip'), div(setClass('text-gray'), $lang->noData)) : dtable
                    (
                        set::cols($config->story->affect->bugs->fields),
                        set::data(array_values($bugs)),
                        set::style(array('min-width' => '100%'))
                    )
                ),
                tabPane
                (
                    to::suffix(label(empty($cases) ? 0 : count($cases))),
                    set::key('affectedCases'),
                    set::title($lang->story->affectedCases),
                    empty($cases) ? div(setClass('dtable-empty-tip'), div(setClass('text-gray'), $lang->noData)) : dtable
                    (
                        set::cols($config->story->affect->cases->fields),
                        set::data(array_values($cases)),
                        set::style(array('min-width' => '100%'))
                    )
                ),
                empty($twins) ? null : tabPane
                (
                    to::suffix(label(count($twins))),
                    set::key('affectedTwins'),
                    set::title($lang->story->affectedTwins),
                    empty($twins) ? div(setClass('dtable-empty-tip'), div(setClass('text-gray'), $lang->noData)) : dtable
                    (
                        set::cols($config->story->affect->twins->fields),
                        set::data(array_values($twins)),
                        set::style(array('min-width' => '100%'))
                    )
                )
            )
        );
    }

    #region
    #
    # 需求池需求变更影响范围：单一「影响的需求」列表，按父子层级展示
    # 需求池需求变更时，影响范围 = 已分发的业务需求(epic)、用户需求(requirement)、研发需求(story) 及其细分后代。
    # affectedStories 由 demand model 的 getAffectedStories() 提供，是扁平列表，每项 parent 为直接父 ID（顶层为 0）。
    #
    # 设计：
    # 1. 单个 tab（标题 $lang->demand->affectedStories，即「影响的需求」），用 to::suffix(label(count(...))) 显示数量。
    # 2. tab 内用 dtable 列出全部受影响需求，title 列设 nestedToggle 展示父子层级（参考 story 列表）。
    #    列：id / title(带链接 createLink('{type}','view','storyID={id}') + nestedToggle) / pri / status / openedBy。
    # 3. 层级标签：dtable 用 set::onRenderCell(jsRaw('renderChildCell'))，由调用方（demand change）提供
    #    renderChildCell 与 jsVar('gradeGroup', $gradeGroup)，参照 module/story/js/change.ui.js。
    # 4. 无数据时显示 div.dtable-empty-tip + $lang->noData。
    # 5. 返回的 formGroup 不设 set::label，标签由 checkAffection 字段提供（避免与字段标签重复）。

    /**
     * 渲染需求池需求变更的影响范围（单一列表 + 父子层级）。
     * Build affected stories list with parent-child hierarchy.
     *
     * @param  array $stories
     * @access protected
     * @return node
     */
    protected function buildAffectedStories(array $stories)
    {
        global $lang;

        $cols = array
        (
            array('name' => 'id',       'title' => $lang->idAB, 'type' => 'id', 'sortType' => false),
            array('name' => 'title',    'title' => $lang->story->name, 'link' => createLink('{type}', 'view', 'storyID={id}'), 'type' => 'title', 'sortType' => false, 'nestedToggle' => true, 'data-toggle' => 'modal', 'data-size' => 'lg'),
            array('name' => 'pri',      'title' => $lang->priAB, 'type' => 'pri', 'sortType' => false),
            array('name' => 'status',   'title' => $lang->story->status, 'type' => 'status', 'sortType' => false),
            array('name' => 'openedBy', 'title' => $lang->story->openedBy, 'type' => 'user', 'sortType' => false)
        );

        return formGroup
        (
            setClass('w-full'),
            tabs
            (
                setClass('w-full'),
                tabPane
                (
                    to::suffix(label(count($stories))),
                    set::key('affectedStories'),
                    set::title($lang->demand->affectedStories),
                    set::active(true),
                    empty($stories) ? div(setClass('dtable-empty-tip'), div(setClass('text-gray'), $lang->noData)) : dtable
                    (
                        set::cols($cols),
                        set::onRenderCell(jsRaw('renderChildCell')),
                        set::data(array_values($stories))
                    )
                )
            )
        );
    }
}
