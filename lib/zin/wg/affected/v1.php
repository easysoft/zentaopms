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
        'storyGroups?: array', // 需求池需求变更：按类型分组的分发需求 array('epic'=>..., 'requirement'=>..., 'story'=>...)
        'module?: string'      // 场景：demand（需求池需求变更，按类型分 tab）
    );

    protected function build()
    {
        global $lang, $config;
        list($tasks, $executions, $teams, $bugs, $cases, $twins, $stories, $storyGroups, $module) = $this->prop(array('tasks', 'executions', 'teams', 'bugs', 'cases', 'twins', 'stories', 'storyGroups', 'module'));

        # 需求池需求变更：module=demand 时走按类型分 tab 分支。
        if($module == 'demand') return $this->buildStoryGroups($storyGroups ?: array());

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
    # 需求池需求变更影响范围：按类型分 tab（epic/requirement/story），带 grade 层级标签
    # 需求池需求变更时，影响范围 = 已分发的业务需求(epic)、用户需求(requirement)、研发需求(story) 及其细分后代。
    # storyGroups 由 demand model 的 getAffectedStories() 提供，形如 array('epic'=>..., 'requirement'=>..., 'story'=>...)。
    #
    # 设计：
    # 1. 依次渲染 epic/requirement/story 三个 tab（标题用 $lang->ERCommon/URCommon/SRCommon），
    #    第一个非空类型作为默认激活 tab，每个 tab 用 to::suffix(label(count(...))) 显示数量。
    # 2. 每个 tab 内用 dtable 列出该类型需求，列：id / title(带链接 createLink($type,'view','id={id}')) / pri / status / openedBy。
    # 3. 层级标签：dtable 用 set::onRenderCell(jsRaw('renderChildCell'))，由调用方（demand change）提供
    #    renderChildCell 与 jsVar('gradeGroup', $gradeGroup)，参照 module/story/js/change.ui.js。
    # 4. 无数据时显示 div.dtable-empty-tip + $lang->noData。
    # 5. 返回的 formGroup 不设 set::label，标签由 checkAffection 字段提供（避免与字段标签重复）。

    /**
     * 渲染需求池需求变更的影响范围（按类型分 tab）。
     * Build affected story tabs grouped by type.
     *
     * @param  array $storyGroups
     * @access protected
     * @return node
     */
    protected function buildStoryGroups(array $storyGroups)
    {
    }
}
