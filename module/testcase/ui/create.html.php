<?php
declare(strict_types=1);
/**
 * The create file of bug module of ZenTaoPMS.
 *
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Yuting Wang<wangyuting@easycorp.ltd>
 * @package     bug
 * @link        https://www.zentao.net
 */
namespace zin;

data('testcase', $case);

$params = $app->getParams();
array_shift($params);
jsVar('createParams', http_build_query($params));
jsVar('tab', $this->app->tab);
jsVar('methodName', $app->rawMethod);
if($app->tab == 'execution') jsVar('objectID', $executionID);
if($app->tab == 'project')   jsVar('objectID', $projectID);
if($app->tab == 'qa')        jsVar('objectID', 0);

unset($lang->testcase->typeList['unit']);

$fields = useFields('testcase.create');
$fields->autoLoad('product', 'product,branch,module,story,scene')
    ->autoLoad('branch', 'module,story,scene')
    ->autoLoad('module', 'story,scene');

formGridPanel
(
    set::modeSwitcher(false),
    set::title($lang->testcase->create),
    set::fields($fields),
    set::data($case),
    /*
     * TODO【创建表单缓存来源-用例创建页声明与参数保留】
     * 改动：非复制创建时给 autoSave 增加 sourceBinding=true；loadUrl 追加 extras。
     * 逻辑：切换产品触发局部刷新时必须保留 from=global，否则全局入口来源丢失。
     * 影响：仅用例创建页缓存键；复制页仍使用 objectID。
     */
    set::autoSave($copyTestcaseID ? array('objectID' => $copyTestcaseID) : null),
    set::loadUrl(helper::createLink('testcase', $app->rawMethod, "productID={product}&branch={branch}&moduleID={module}&from=$from&param=$param")),
    !empty($gobackLink) ? set::backUrl($gobackLink) : null,
    on::change('#story', 'changeStory'),
    on::change('[name=product]', 'loadProduct'),
    on::click('#auto', 'checkScript'),
);
