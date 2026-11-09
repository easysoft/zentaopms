<?php
/**
 * The zai setting view file of zai module of ZenTaoPMS.
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Hao Sun<sunhao@chandao.com>
 * @package     zai
 * @link        https://www.zentao.net
 */
namespace zin;

$readonly = $mode != 'edit';
$isEmpty  = empty($setting->token) && empty($setting->apiKey);
$isNewKey = $isEmpty || !empty($setting->apiKey);

$fields = array();
$fields[] = field('host')->label($lang->zai->host)->readonly($readonly);
$fields[] = field('appID')->label($lang->zai->appID)->readonly($readonly);

if(!$readonly || !empty($setting->port))
{
    $fields[] = field('port')->label($lang->zai->port)->control('number')->readonly($readonly);
}

if($isNewKey || !$readonly)
{
    // TODO【ZAI-配置页-空配置取值】bug#76953 现状：未配置时 getSetting() 返回 null，直接读 $setting->apiKey 在 PHP8 报 Warning；改为：($setting->apiKey ?? '') 和 ($setting->adminToken ?? '')；理由：?? 对 null/缺字段不告警，空配置仍显示添加配置。
    $fields[] = field('apiKey')->label($lang->zai->apiKey)->control($readonly ? 'password' : 'text')->value($isNewKey ? $setting->apiKey : $setting->adminToken)->readonly($readonly);
}
else
{
    $fields[] = field('token')->label($lang->zai->token)->control($readonly ? 'password' : 'text')->readonly($readonly);
    $fields[] = field('adminToken')->label($lang->zai->adminToken)->control($readonly ? 'password' : 'text')->readonly($readonly);
}

$actions = array();
if($readonly)
{
    if(empty($setting->host))
    {
        $actions[] = setting()->text($lang->zai->addSetting)->type('primary')->url('zai', 'setting', 'mode=edit')->toArray();
        $fields = array();
    }
    else
    {
        $actions[] = setting()->text($lang->edit)->type('primary')->url('zai', 'setting', 'mode=edit')->toArray();
    }
}
else
{
    $actions[] = 'submit';
    $actions[] = setting()->text($lang->cancel)->url('zai', 'setting')->toArray();
    $actions[] = setting()->text($lang->zai->testConnection)->id('testConnectionBtn')->onClick('startTestConnection()')->toArray();
}


include './sidebar.html.php';

formPanel
(
    setID('zaiSettingForm'),
    setCssVar('--zt-panel-form-max-width', '1400px'),
    set::formClass('max-w-lg', $readonly ? 'is-readonly' : ''),
    to::heading
    (
        div
        (
            setClass('panel-title text-lg'),
            span($lang->zai->setting),
            icon(setClass('text-warning'), 'help'),
            span
            (
                setStyle(array('font-weight' => 400)),
                setClass('text-gray-600 text-base'),
                html(sprintf($lang->zai->settingTips, $config->zai->installUrl))
            )
        )
    ),
    set::data($setting),
    set::fields($fields),
    set::actions($actions),
    to::footer(zui::zaiDoctor(set::_id('zaiDoctor'), set::showIcon(), set::_class('ring surface rounded py-3 px-6 w-full mx-6')))
);
