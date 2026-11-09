<?php
declare(strict_types=1);
/*
  TODO【功能配置-产品-需求单位页面】bug#76925
  现状：规模估算单位单选和换算弹窗在 custom/ui/flow.html.php（项目-流程设置）。
  设计（伪代码）：
    include 'sidebar.html.php';                         // module=product，侧栏在需求概念下出现需求单位
    formPanel#storyUnitForm
      标题 $lang->custom->storyUnit
      radioList name=hourPoint，on::change('changeHourPoint')，items 与取值沿用 flow 页
      formHidden('scaleFactor', '')
      actions submit
    modal#convertRelations 从 flow.html.php 原样搬来，确认按钮 call('setScaleFactor')
    jsVar 从 flow.html.php 原样搬来
  备注：
    - 布局对齐 product.html.php 的侧栏加表单，不带流程设置第 1 题。
    - 换算文案继续用 convertRelationTitle / convertRelationTips。
*/
