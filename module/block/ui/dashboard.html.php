<?php
declare(strict_types=1);
/**
* The dashboard view file of block module of ZenTaoPMS.
* @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
* @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
* @author      Yuting Wang <wangyuting@easycorp.ltd>
* @package     block
* @link        https://www.zentao.net
*/

namespace zin;

foreach($blocks as $block)
{
    $block->color = isset($block->params->color) ? $block->params->color : null;
    $block->fetch = isset($block->blockLink) ? $block->blockLink : null;
}

$blocks = json_decode(json_encode($blocks), true);

/* GitFox独立版本不支持永久关闭区块。 */
/* The GitFox edition does not support closing blocks permanently. */
$isGitfox = $config->edition == 'gitfox' || $config->vision == 'gitfox';

$blockMenuItems = array();
$blockMenuItems[] = array('text' => $lang->block->refresh, 'className' => 'not-open-url', 'data' => array('type' => 'refresh'));
if($this->app->user->account != 'guest')
{
    $blockMenuItems[] = array('text' => $lang->edit, 'className' => 'not-open-url', 'data' => array('type' => 'edit', 'url' => createLink('block', 'edit', "blockID={id}"), 'size' => 'sm'));
    if(count($blocks) > 1) $blockMenuItems[] = array('text' => $lang->block->hidden, 'className' => 'not-open-url', 'data' => array('type' => 'delete', 'url' => createLink('block', 'delete', "blockID={id}"), 'confirm' => $lang->block->confirmRemoveBlock));
    if($this->app->user->admin && count($blocks) > 1 && !$isGitfox) $blockMenuItems[] = array('text' => $lang->block->closeForever, 'className' => 'not-open-url', 'data' => array('type' => 'delete', 'url' => createLink('block', 'close', "blockID={id}"), 'confirm' => $lang->block->confirmClose));
}
$blockMenuItems[] = array('text' => $lang->block->createBlock, 'className' => 'not-open-url', 'data' => array('type' => 'create', 'url' => createLink('block', 'create', "dashboard=$dashboard"), 'toggle' => 'modal', 'size' => 'sm'));
$blockMenuItems[] = array('text' => $lang->block->reset, 'className' => 'not-open-url', 'data' => array('type' => 'reset', 'url' => createLink('block', 'reset', "dashboard=$dashboard"), 'confirm' => $lang->block->confirmReset));

dashboard
(
    set::key("dashboard-{$dashboard}" . (!empty($objectID) ? "-$objectID" : '')),
    set::onlyLoadVisible(false),
    set::forceUpdateID(time()),
    set::blocks(array_values($blocks)),
    set::blockMenu(array('items' => $blockMenuItems)),
    set::emptyBlockContent(array('html' => '<div class="panel rounded bg-canvas panel-block shadow"><div class="panel-heading border-b h-12"></div></div>')),
    set::onClickMenu(jsRaw('handleClickBlockMenu')),
    set::onLayoutChange(jsRaw('handleLayoutChange'))
);

$featurePages = $this->loadModel('misc')->getFeatureNotices();
if($featurePages)
{
    $pageCount            = count($featurePages);
    $pageBlocks           = array();
    $hasFeatureNoticeCopy = false;
    foreach($featurePages as $index => $page)
    {
        $isFirst    = $index === 0;
        $isLast     = $index === $pageCount - 1;
        $pageNumber = str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT);
        $pageTotal  = str_pad((string)$pageCount, 2, '0', STR_PAD_LEFT);
        $hasCopy    = !empty($page['title']) || !empty($page['desc']);
        $pageTitle  = !empty($page['title']) ? $page['title'] : '';
        $pageStep   = sprintf($lang->block->featureNoticeStep, $pageNumber, $pageTotal);

        $prevButton = $isFirst
            ? btn(setClass('feature-notice-nav-button'), set::icon('angle-left'), set::disabled(true), $lang->block->prevPage)
            : btn(setClass('feature-notice-nav-button'), set::icon('angle-left'), on::click('togglePage("page-' . ($index - 1) . '")'), $lang->block->prevPage);
        $nextButton = $isLast
            ? btn(setClass('feature-notice-nav-button primary'), setData('dismiss', 'modal'), $lang->block->experience, set::trailingIcon('check'))
            : btn(setClass('feature-notice-nav-button primary'), on::click('togglePage("page-' . ($index + 1) . '")'), $lang->block->nextPage, set::trailingIcon('angle-right'));

        $paginationDots = array();
        foreach($featurePages as $dotIndex => $dotPage)
        {
            $paginationDots[] = button
            (
                setClass('feature-notice-dot', $dotIndex === $index ? 'active' : ''),
                set('aria-current', $dotIndex === $index ? 'true' : 'false'),
                on::click('togglePage("page-' . $dotIndex . '")')
            );
        }

        $learnMore   = !empty($page['moreLink']) ? div(setClass('feature-notice-learn-more'), a(set::href($page['moreLink']), set::target('_blank'), $lang->block->learnMore . ' >')) : null;
        $pageImage   = div(setClass('feature-notice-image'), img(set::src($page['src']), set('alt', $pageTitle)));
        $pageTopbar  = div
        (
            setClass('feature-notice-topbar'),
            div(setClass('feature-notice-brand'), span(setClass('feature-notice-brand-mark'), 'AI'), span($lang->block->featureNoticeBrand)),
            span(setClass('feature-notice-step'), $pageStep)
        );
        $pageFooter  = div
        (
            setClass('feature-notice-footer'),
            div
            (
                setClass('feature-notice-pagination'),
                span(setClass('feature-notice-counter'), strong($pageNumber), ' / ' . $pageTotal),
                $pageCount > 1 ? div(setClass('feature-notice-dots'), $paginationDots) : null
            ),
            div(setClass('feature-notice-actions'), $prevButton, $nextButton)
        );

        $pageContent = array
        (
            $pageTopbar,
            div
            (
                setClass('feature-notice-content', $hasCopy ? '' : 'feature-notice-content-single'),
                $hasCopy ? div
                (
                    setClass('feature-notice-copy'),
                    !empty($page['title']) ? h2(setClass('feature-notice-title'), $page['title']) : null,
                    !empty($page['desc'])  ? div(setClass('feature-notice-desc'), html($page['desc'])) : null
                ) : null,
                div
                (
                    setClass('feature-notice-media'),
                    $pageImage,
                    $learnMore
                )
            ),
            $pageFooter
        );

        if($hasCopy)
        {
            $hasFeatureNoticeCopy = true;
        }

        $pageBlocks[] = div
        (
            setClass('page-block page-' . $index . ($isFirst ? '' : ' hidden')),
            set('aria-hidden', $isFirst ? 'false' : 'true'),
            $pageContent
        );
    }

    modal
    (
        setID('featureNoticeModal'),
        set::size('lg'),
        set::bodyClass('feature-notice-modal-body'),
        $pageBlocks
    );
}
else
{
    $pluginRemind = $this->misc->getPluginRemind();
    if($pluginRemind)
    {
        modal
        (
            setID('expiredModal'),
            set::title($lang->misc->expiredTipsTitle),
            html($pluginRemind)
        );
    }
    else
    {
        $metriclibRemind = $this->misc->getMetriclibRemind();
        if($metriclibRemind)
        {
            modal
            (
                setID('metriclibModal'),
                html($metriclibRemind)
            );
        }
    }
}

render();
