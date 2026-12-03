<?php
namespace zin;

set::zui(true);
set::className('page-app');
/*
 * TODO【新应用来源启动变量】
 * 改动：新增 window.defaultAppSource 变量，初值为空字符串。
 * 逻辑：应用 iframe 模板写入时替换该占位变量，供首次 loadPage 读取来源。
 * 影响：仅新应用 iframe 模板；未传入来源时保持空值。
 */
jsVar('window.defaultAppUrl', $defaultUrl);

if(commonModel::isTutorialMode())
{
    to::head
    (
        h::css(<<<'CSS'
        .tutorial-hl {position: relative; z-index: 1000!important;}
        .tutorial-popover .arrow::before {border: 3px solid var(--color-primary-500); width: 10px; height: 10px; border-radius: 50%}
        .tutorial-popover .arrow-top::before {top: calc(-34px - var(--arrow-size))}
        .tutorial-popover .arrow-left::before {left: calc(-34px - var(--arrow-size))}
        .tutorial-popover .arrow-right::before {right: calc(-34px - var(--arrow-size))}
        .tutorial-popover .arrow-bottom::before {bottom: calc(-34px - var(--arrow-size))}
        .tutorial-popover .arrow::after {content: ' '; position: absolute; background: var(--color-primary-500); display: block; width: 32px; height: 32px; visibility: visible;}
        .tutorial-popover .arrow-top::after {width: 2px; top: calc(var(--arrow-size) - 34px); left: 4px}
        .tutorial-popover .arrow-left::after {height: 2px; left: calc(var(--arrow-size) - 34px); top: 4px}
        .tutorial-popover .arrow-right::after {height: 2px; right: calc(var(--arrow-size) - 34px); top: 4px}
        .tutorial-popover .arrow-bottom::after {width: 2px; bottom: calc(var(--arrow-size) - 34px); left: 4px}
        .pick-container {z-index: 1780;}
        CSS)
    );
}

render('pagebase');
