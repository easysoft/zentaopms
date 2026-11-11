<?php
declare(strict_types=1);
namespace zin;

require_once dirname(__DIR__) . DS . 'datalist' . DS . 'v1.php';

class bugBasicInfo extends wg
{
    protected static array $defineProps = array
    (
        'bug'        => '?object',   // 当前Bug。
        'product'    => '?object',   // 当前产品。
        'users'      => '?array',    // 用户列表。
        'statusText' => '?string',   // 状态信息。
        'modulePath' => '?string',   // 模块路径。
        'gitfox'     => '?bool'      // 是否GitFox独立版。
    );

    protected function getModuleItems(object $bug, null|bool|object $product, array $branches): array
    {
        global $app;

        $bugModule  = $app->control->loadModel('bug')->fetchByID($bug->module, 'module');
        $modulePath = $this->prop('modulePath', data('modulePath'));
        $items      = array();
        if($modulePath)
        {
            if($bugModule->branch && isset($branches[$bugModule->branch]))
            {
                $items[] = array('text' => $branches[$bugModule->branch]);
            }

            foreach($modulePath as $key => $module)
            {
                $items[] = $product->shadow || !common::hasPriv('bug', 'browse') ? array('text' => $module->name) : array('text' => $module->name, 'url' => createLink('bug', 'browse', "productID={$bug->product}&branch={$bug->branch}&browseType=byModule&param={$module->id}"), 'icon' => '');
            }
        }
        if(!$items) $items = array('/');
        return $items;
    }

    protected function getItems(): array
    {
        global $lang, $config;

        $bug = $this->prop('bug', data('bug'));
        if(!$bug) return array();

        $canViewProduct = common::hasPriv('product', 'view');
        $canBrowseBug   = common::hasPriv('bug', 'browse');
        $canViewPlan    = common::hasPriv('productplan', 'view');
        $canViewCase    = common::hasPriv('testcase', 'view');

        $product      = $this->prop('product',      data('product'));
        $project      = $this->prop('project',      data('project'));
        $users        = $this->prop('users',        data('users'));
        $statusText   = $this->prop('statusText',   data('statusText'));
        $branches     = $this->prop('branches',     data('branches'));
        $branchName   = $this->prop('branchName',   data('branchName'));

        $branchTitle  = sprintf($lang->product->branch, $lang->product->branchName[$product->type]);
        $productLink  = $bug->product && $canViewProduct ? helper::createLink('product',     'view',   "productID={$bug->product}")                           : '';
        $branchLink   = $bug->branch  && $canBrowseBug   ? helper::createLink('bug',         'browse', "productID={$bug->product}&branch={$bug->branch}")     : '';
        $planLink     = $bug->plan    && $canViewPlan    ? helper::createLink('productplan', 'view',   "planID={$bug->plan}&type=bug")                        : '';
        $fromCaseLink = $bug->case    && $canViewCase    ? helper::createLink('testcase',    'view',   "caseID={$bug->case}&caseVersion={$bug->caseVersion}") : '';

        $items = array();
        if(empty($product->shadow))
        {
            $items[$lang->bug->product] = $productLink ? array
            (
                'control'  => 'link',
                'url'      => $productLink,
                'text'     => $product->name,
                'title'    => $product->name,
                'data-app' => 'product'
            ) : $product->name;
        }

        if($product->type != 'normal')
        {
            $items[$branchTitle] = $branchLink ? array
            (
                'control'  => 'link',
                'url'      => $branchLink,
                'text'     => $branchName
            ) : $branchName;
        }

        $items[$lang->task->module] = array
        (
            'control' => 'breadcrumb',
            'items'   => $this->getModuleItems($bug, $product, $branches)
        );

        if(empty($product->shadow) || !empty($project->multiple))
        {
            $items[$lang->bug->plan] = $planLink ? array
            (
                'control'  => 'link',
                'url'      => $planLink,
                'text'     => $bug->planName,
                'data-app' => $product->shadow ? 'project' : null
            ) : $bug->planName;
        }

        $caseText = $bug->case ? "#{$bug->case} {$bug->caseTitle}" : '';
        $items[$lang->bug->fromCase] = $fromCaseLink ? array
        (
            'control'  => 'link',
            'url'      => $fromCaseLink,
            'text'     => $caseText
        ) : $caseText;

        $items[$lang->bug->type] = zget($lang->bug->typeList, $bug->type, $bug->type);

        $items[$lang->bug->severity] = $bug->severity ? array
        (
            'control' => 'severitylabel',
            /* TODO
             *
             * bug#12999 bug 严重程度在列表和详情中展示不一致
             * 修改level的值，不能使用key作为value使用。
             *
             */
            'level'   => $bug->severity
        ) : '';

        $items[$lang->bug->pri] = $bug->pri ? array
        (
            'control' => 'pri',
            'pri'     => $bug->pri,
            'text'    => $lang->bug->priList
        ) : '';

        $items[$lang->bug->status] = array
        (
            'control' => 'status',
            'class'   => 'bug-status',
            'status'  => $bug->status,
            'text'    => $statusText
        );

        $items[$lang->bug->activatedCount] = $bug->activatedCount ? "{$bug->activatedCount}" : '';
        if(!in_array($config->edition, array('open', 'gitfox')))
        {
            $found = '';
            if(!empty($bug->found)) $found .= span(zget($users, $bug->found));
            if(!empty($bug->feedback) && !empty($bug->feedbackTitle)) $found .= a("#{$bug->feedback} {$bug->feedbackTitle}", set::href(helper::createLink('feedback', 'adminView', "feedbackID={$bug->feedback}")));
            $items[$lang->bug->found] = array('content' => html($found));
        }
        $items[$lang->bug->activatedDate]  = formatTime($bug->activatedDate);
        $items[$lang->bug->confirmed]      = $lang->bug->confirmedList[$bug->confirmed];
        $items[$lang->bug->assignedTo]     = $bug->assignedTo ? zget($users, $bug->assignedTo) . $lang->at . formatTime($bug->assignedDate) : '';

        $items[$lang->bug->deadline] = array
        (
            'control' => 'html',
            'content' => html(formatTime($bug->deadline) . (isset($bug->delay) ? sprintf($lang->bug->notice->delayWarning, $bug->delay) : ''))
        );

        $items[$lang->bug->feedbackBy]  = $bug->feedbackBy;
        $items[$lang->bug->notifyEmail] = $bug->notifyEmail;

        $osList = explode(',', $bug->os);
        $osText = '';
        foreach($osList as $os) $osText .= zget($lang->bug->osList, $os) . ' ';
        $items[$lang->bug->os] = array('control' => 'text', 'text' => trim($osText), 'title' => trim($osText));

        $browserList = explode(',', $bug->browser);
        $browserText = '';
        foreach($browserList as $browser) $browserText .= zget($lang->bug->browserList, $browser) . ' ';
        $items[$lang->bug->browser] = array('control' => 'text', 'text' => trim($browserText), 'title' => trim($browserText));

        if(in_array($config->edition, array('max', 'ipd')))
        {
            $items[$lang->bug->injection] = $bug->injectionTitle;
            $items[$lang->bug->identify]  = $bug->identifyTitle;
        }

        $items[$lang->bug->keywords] = $bug->keywords;

        $mailtoList = explode(',', $bug->mailto);
        $mailtoText = '';
        foreach($mailtoList as $account) $mailtoText .= zget($users, $account) . ' ';
        $items[$lang->bug->mailto] = array('control' => 'text', 'text' => trim($mailtoText), 'title' => trim($mailtoText));

        /* 隐藏基本信息中不需要展示的字段。Hide unnecessary fields in basic info. */
        $isGitFox = $this->prop('gitfox', $config->edition == 'gitfox');
        if($isGitFox)
        {
            $hiddenFieldLabels = array
            (
                $lang->task->module,
                $lang->bug->plan,
                $lang->bug->fromCase,
                $lang->bug->type,
                isset($lang->bug->found) ? $lang->bug->found : null,
                $lang->bug->feedbackBy,
                $lang->bug->notifyEmail,
                $lang->bug->os,
                $lang->bug->browser,
                isset($lang->bug->injection) ? $lang->bug->injection : null,
                isset($lang->bug->identify) ? $lang->bug->identify : null,
                $lang->bug->keywords,
                $lang->bug->mailto
            );
            foreach($hiddenFieldLabels as $label)
            {
                if(!is_null($label)) unset($items[$label]);
            }
        }

        return $items;
    }

    protected function build()
    {
        global $app;

        $isEn = $app->getClientLang() == 'en';
        return new datalist
        (
            set::className('bug-basic-info break-all overflow-hidden text-clip'),
            $isEn ? set::labelWidth('105') : null,
            set::items($this->getItems())
        );
    }
}
