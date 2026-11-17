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
    /*
      TODO【区块-功能提示弹窗-页面结构】
      现状：每页仅输出图片、可选文案和底部按钮，没有统一顶栏/底栏、页码或圆点；弹窗只有存在文案时才使用大尺寸。
      设计（伪代码）：
        pageNumber/pageTotal = 当前页和总页数补齐两位
        $pageTopbar = AI 标记 + featureNoticeBrand + featureNoticeStep
        $pageFooter = 页码 + 可选分页圆点 + 上一页/下一页按钮
        首页上一页 disabled；末页下一页改为 dismiss=modal 的“开始体验”
        $pageContent = $pageTopbar + content(有文案时文案列, 截图 + learnMore) + $pageFooter
        page-block 根据 hidden 状态同步 aria-hidden
        modal 固定 lg，并设置 feature-notice-modal-body
      备注：
        - hasCopy 只控制文案列；无文案时内容区使用 feature-notice-content-single。
        - 截图 alt 使用当前页 title，title 为空时传空字符串。
    */
    foreach($featurePages as $index => $page)
    {
        $isFirst = $index === 0;
        $isLast  = $index === $pageCount - 1;
        $buttons = array();

        if(!$isFirst)
        {
            $buttons[] = btn
            (
                setClass('mr-4'),
                on::click('togglePage("page-' . ($index - 1) . '")'),
                $lang->block->prevPage
            );
        }

        if($isLast)
        {
            $buttons[] = btn
            (
                setClass('primary'),
                setData('dismiss', 'modal'),
                $lang->block->experience
            );
        }
        else
        {
            $buttons[] = btn
            (
                setClass('primary'),
                on::click('togglePage("page-' . ($index + 1) . '")'),
                $lang->block->nextPage
            );
        }

        $hasCopy      = !empty($page['title']) || !empty($page['desc']);
        $learnMore    = !empty($page['moreLink']) ? div(setClass('learn-more-link flex justify-end text-root text-primary-600'), a(set::href($page['moreLink']), set::target('_blank'), $lang->block->learnMore . ' >')) : null;
        $pageActions  = div(setClass('my-6 text-center'), $buttons);
        $pageImage    = img(set::src($page['src']));
        $pageContent  = array($pageImage, $learnMore, $pageActions);
        if($hasCopy)
        {
            $hasFeatureNoticeCopy = true;
            $pageContent = array
            (
                div
                (
                    setClass('feature-notice-split'),
                    div
                    (
                        setClass('feature-notice-copy'),
                        !empty($page['title']) ? div(setClass('feature-notice-title'), $page['title']) : null,
                        !empty($page['desc'])  ? div(setClass('feature-notice-desc'), html($page['desc'])) : null
                    ),
                    div
                    (
                        setClass('feature-notice-media'),
                        $pageImage,
                        $learnMore
                    )
                ),
                $pageActions
            );
        }

        $pageBlocks[] = div
        (
            setClass('page-block page-' . $index . ($isFirst ? '' : ' hidden')),
            $pageContent
        );
    }

    modal
    (
        setID('featureNoticeModal'),
        $hasFeatureNoticeCopy ? set::size('lg') : null,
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
