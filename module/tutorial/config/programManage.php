<?php
global $lang;

$programManage = new stdClass();
$programManage->name    = 'programManage';
$programManage->title   = $lang->tutorial->programManage->title;
$programManage->icon    = 'program text-success text-lg';
$programManage->type    = 'advance';
$programManage->modules = 'program,product,project,personnel';
$programManage->app     = 'program';
$programManage->tasks   = array();

$programManage->tasks['addProgram'] = array();
$programManage->tasks['addProgram']['name']     = 'addProgram';
$programManage->tasks['addProgram']['title']    = $lang->tutorial->programManage->addProgram->title;
$programManage->tasks['addProgram']['startUrl'] = array('program', 'browse');
$programManage->tasks['addProgram']['steps']    = array();

$programManage->tasks['addProgram']['steps'][] = array(
    'type'  => 'openApp',
    'app'   => 'program',
    'title' => $lang->tutorial->programManage->addProgram->step1->name,
    'desc'  => $lang->tutorial->programManage->addProgram->step1->desc
);

$programManage->tasks['addProgram']['steps'][] = array(
    'type'   => 'click',
    'target' => '#actionBar a.create-program-btn',
    'page'   => 'program-browse',
    'title'  => $lang->tutorial->programManage->addProgram->step2->name,
    'desc'   => $lang->tutorial->programManage->addProgram->step2->desc
);

$programManage->tasks['addProgram']['steps'][] = array(
    'type'   => 'form',
    'page'   => 'program-create',
    'title'  => $lang->tutorial->programManage->addProgram->step3->name
);

$programManage->tasks['addProgram']['steps'][] = array(
    'type'   => 'saveForm',
    'page'   => 'program-create',
    'title'  => $lang->tutorial->programManage->addProgram->step4->name,
    'desc'   => $lang->tutorial->programManage->addProgram->step4->desc
);

/*
 * TODO【项目视角新手引导-添加项目收进下拉菜单】
 * 现状：addProgram 任务 step5 直接高亮/点击 #actionBar a.create-project-btn（按钮在工具栏一级位置）。
 * 设计（伪代码）：
 *   // 在原 step5 之前插入一个步骤：点击工具栏下拉箭头，展开「添加项目集」下拉菜单。
 *   $steps[] = array('type' => 'click', 'target' => '#actionBar div.btn-group button[type="button"]', 'page' => 'program-browse',
 *                    'title' => $lang->tutorial->programManage->addProgram->expandDropdown->name,
 *                    'desc'  => $lang->tutorial->programManage->addProgram->expandDropdown->desc);
 *   // 原 step5 保留编号、文案（点击添加项目），仅将 target 由 '#actionBar a.create-project-btn' 改为 'li.create-project-btn a'
 *   // 原 step6 ~ step13 的数组顺序、target、lang key 全部保持现有行为
 * 备注：
 *   - 步骤顺序由数组顺序决定，stepN 只是 lang key，因此新增步骤不需要给后续步骤重新编号。
 *   - 需在 zh-cn/en/de/fr 的 tutorial lang 中新增 expandDropdown（name：点击展开 / Click to expand，desc 可选）；zh-tw 缺省回退 zh-cn。
 *   - 下拉箭头是 dropdown 内的 <button type="button">，沿用本文件第 89 行产品视角教程的同类选择器。
 */
$programManage->tasks['addProgram']['steps'][] = array(
    'type'   => 'click',
    'target' => '#actionBar a.create-project-btn',
    'page'   => 'program-browse',
    'url'    => array('program', 'browse'),
    'title'  => $lang->tutorial->programManage->addProgram->step5->name,
    'desc'   => $lang->tutorial->programManage->addProgram->step5->desc
);

$programManage->tasks['addProgram']['steps'][] = array(
    'type'   => 'click',
    'target' => '#modelList div.scrum div.model-item',
    'page'   => 'program-browse',
    'title'  => $lang->tutorial->programManage->addProgram->step6->name,
    'desc'   => $lang->tutorial->programManage->addProgram->step6->desc
);

$programManage->tasks['addProgram']['steps'][] = array(
    'type'   => 'form',
    'page'   => 'project-create',
    'url'    => array('project', 'create', 'model=scrum&programID=1'),
    'title'  => $lang->tutorial->programManage->addProgram->step7->name
);

$programManage->tasks['addProgram']['steps'][] = array(
    'type'   => 'saveForm',
    'page'   => 'project-create',
    'title'  => $lang->tutorial->programManage->addProgram->step8->name,
    'desc'   => $lang->tutorial->programManage->addProgram->step8->desc
);

$programManage->tasks['addProgram']['steps'][] = array(
    'type'   => 'clickNavbar',
    'target' => 'productView',
    'page'   => 'program-browse',
    'url'    => array('program', 'browse'),
    'title'  => $lang->tutorial->programManage->addProgram->step9->name,
    'desc'   => $lang->tutorial->programManage->addProgram->step9->desc
);

$programManage->tasks['addProgram']['steps'][] = array(
    'type'   => 'click',
    'target' => '#actionBar div.btn-group button[type="button"]',
    'page'   => 'program-productview',
    'title'  => $lang->tutorial->programManage->addProgram->step10->name
);

$programManage->tasks['addProgram']['steps'][] = array(
    'type'   => 'click',
    'target' => 'li.product-create-btn a',
    'page'   => 'program-productview',
    'title'  => $lang->tutorial->programManage->addProgram->step11->name,
    'desc'   => $lang->tutorial->programManage->addProgram->step11->desc
);

$programManage->tasks['addProgram']['steps'][] = array(
    'type'   => 'form',
    'page'   => 'product-create',
    'url'    => array('product', 'create', 'programID=1'),
    'title'  => $lang->tutorial->programManage->addProgram->step12->name
);

$programManage->tasks['addProgram']['steps'][] = array(
    'type'   => 'saveForm',
    'page'   => 'product-create',
    'title'  => $lang->tutorial->programManage->addProgram->step13->name,
    'desc'   => $lang->tutorial->programManage->addProgram->step13->desc
);

$programManage->tasks['whitelistManage'] = array();
$programManage->tasks['whitelistManage']['name']     = 'whitelistManage';
$programManage->tasks['whitelistManage']['title']    = $lang->tutorial->programManage->whitelistManage->title;
$programManage->tasks['whitelistManage']['startUrl'] = array('program', 'browse');
$programManage->tasks['whitelistManage']['steps']    = array();

$programManage->tasks['whitelistManage']['steps'][] = array(
    'type'   => 'click',
    'target' => 'div.dtable div[data-col="name"][data-row="1"] a',
    'page'   => 'program-browse',
    'title'  => $lang->tutorial->programManage->whitelistManage->step1->name,
    'desc'   => $lang->tutorial->programManage->whitelistManage->step1->desc
);

$programManage->tasks['whitelistManage']['steps'][] = array(
    'type'   => 'clickNavbar',
    'target' => 'personnel',
    'page'   => 'program-project',
    'title'  => $lang->tutorial->programManage->whitelistManage->step2->name,
    'desc'   => $lang->tutorial->programManage->whitelistManage->step2->desc
);

$programManage->tasks['whitelistManage']['steps'][] = array(
    'type'   => 'clickMainNavbar',
    'target' => 'whitelist',
    'page'   => 'personnel-invest',
    'title'  => $lang->tutorial->programManage->whitelistManage->step3->name,
    'desc'   => $lang->tutorial->programManage->whitelistManage->step3->desc
);

$programManage->tasks['whitelistManage']['steps'][] = array(
    'type'   => 'click',
    'target' => '#actionBar a',
    'page'   => 'personnel-whitelist',
    'url'    => array('personnel', 'whitelist', 'programID=1'),
    'title'  => $lang->tutorial->programManage->whitelistManage->step4->name,
    'desc'   => $lang->tutorial->programManage->whitelistManage->step4->desc
);

$programManage->tasks['whitelistManage']['steps'][] = array(
    'type'   => 'form',
    'page'   => 'personnel-addWhitelist',
    'title'  => $lang->tutorial->programManage->whitelistManage->step5->name
);

$programManage->tasks['whitelistManage']['steps'][] = array(
    'type'   => 'saveForm',
    'page'   => 'personnel-addWhitelist',
    'title'  => $lang->tutorial->programManage->whitelistManage->step6->name,
    'desc'   => $lang->tutorial->programManage->whitelistManage->step6->desc
);

$programManage->tasks['addStakeholder'] = array();
$programManage->tasks['addStakeholder']['name']     = 'addStakeholder';
$programManage->tasks['addStakeholder']['title']    = $lang->tutorial->programManage->addStakeholder->title;
$programManage->tasks['addStakeholder']['startUrl'] = array('program', 'product', 'programID=1');
$programManage->tasks['addStakeholder']['steps']    = array();

$programManage->tasks['addStakeholder']['steps'][] = array(
    'type'   => 'clickNavbar',
    'target' => 'stakeholder',
    'page'   => 'program-product',
    'title'  => $lang->tutorial->programManage->addStakeholder->step1->name,
    'desc'   => $lang->tutorial->programManage->addStakeholder->step1->desc
);

$programManage->tasks['addStakeholder']['steps'][] = array(
    'type'   => 'click',
    'target' => '#actionBar a',
    'page'   => 'program-stakeholder',
    'title'  => $lang->tutorial->programManage->addStakeholder->step2->name,
    'desc'   => $lang->tutorial->programManage->addStakeholder->step2->desc
);

$programManage->tasks['addStakeholder']['steps'][] = array(
    'type'   => 'form',
    'page'   => 'program-createstakeholder',
    'title'  => $lang->tutorial->programManage->addStakeholder->step3->name
);

$programManage->tasks['addStakeholder']['steps'][] = array(
    'type'   => 'saveForm',
    'page'   => 'program-createstakeholder',
    'title'  => $lang->tutorial->programManage->addStakeholder->step4->name,
    'desc'   => $lang->tutorial->programManage->addStakeholder->step4->desc
);
