<?php
global $config;

if($config->vision == 'gitfox')
{
    unset($lang->admin->menuList->switch);
    unset($lang->admin->menuList->workflow);
    unset($lang->admin->menuList->approvalFlow);
    unset($lang->admin->menuList->feature);
    unset($lang->admin->menuList->message);
    unset($lang->admin->menuList->extension);
    unset($lang->admin->menuList->dev);
    unset($lang->admin->menuList->convert);
    unset($lang->admin->menuList->adminregister);

    /* GitFox独立版不展示重建索引菜单。*/
    unset($lang->admin->menuList->system['subMenu']['buildindex']);
    unset($lang->admin->menuList->system['subMenu']['mode']);
    unset($lang->admin->menuList->system['subMenu']['xuanxuan']);
    unset($lang->admin->menuList->system['menuOrder']['5']);
    unset($lang->admin->menuList->system['menuOrder']['20']);
    unset($lang->admin->menuList->system['menuOrder']['50']);

    $lang->admin->menuList->branchType['name']  = $lang->devops->branchType;
    $lang->admin->menuList->branchType['desc']  = '维护代码库分支类型及命名规则。';
    $lang->admin->menuList->branchType['link']  = 'repobranchtype|browse|';
    $lang->admin->menuList->branchType['icon']  = 'code-fork';
    $lang->admin->menuList->branchType['bg']    = 'primary';
    $lang->admin->menuList->branchType['order'] = 75;

    $lang->admin->menuList->variable['name']  = $lang->variable->common;
    $lang->admin->menuList->variable['desc']  = '管理流水线变量。';
    $lang->admin->menuList->variable['link']  = 'variable|browse|';
    $lang->admin->menuList->variable['icon']  = 'ver';
    $lang->admin->menuList->variable['bg']    = 'primary';
    $lang->admin->menuList->variable['order'] = 90;

    $lang->admin->zentaoUsed = '您已使用gitfox';
    $lang->admin->zentaoInfo = 'gitfox信息';

    $lang->admin->officialAccount = '官方服务号';
    $lang->admin->followUs        = '扫码关注服务号';
    $lang->admin->followUsContent = '随时查看gitfox动态，也可获取帮助支持';
}
