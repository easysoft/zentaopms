<?php
declare(strict_types=1);
/**
 * The API token view file of entry module of ZenTaoPMS.
 *
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @package     entry
 * @link        https://www.zentao.net
 */
namespace zin;

$statusClass = array
(
    'active'  => 'success-pale',
    'expired' => 'warning-pale',
    'revoked' => 'gray-pale',
);

$queryMenuLink = createLink('entry', 'apitoken', "browseType=bysearch&orderBy={$orderBy}&queryID={queryID}");
featureBar
(
    set::current($browseType),
    set::method('apiToken'),
    set::param($queryID),
    set::linkParams("browseType={key}&orderBy={$orderBy}&queryID=0&recTotal=0&recPerPage={$pager->recPerPage}&pageID=1"),
    set::queryMenuLinkCallback(array(fn($key) => str_replace('{queryID}', (string)$key, $queryMenuLink))),
    div(setClass('ml-2'), searchToggle(set::module('entryApiToken'), set::open($browseType === 'bysearch')))
);

jsVar('apiTokenCreatedTitle',  $lang->entry->apiTokenCreated);
jsVar('apiTokenCreatedTip',    $lang->entry->apiTokenCreatedTip);
jsVar('apiTokenAccountLabel',  $lang->entry->apiTokenAccount);
jsVar('apiTokenExpiresLabel',  $lang->entry->expiresDate);
jsVar('apiTokenLabel',         $lang->entry->apiToken);
jsVar('apiTokenCopyLabel',     $lang->entry->copy);
jsVar('apiTokenCopySuccess',   $lang->entry->copySuccess);

if(common::hasPriv('entry', 'createApiToken'))
{
    toolbar(item(set(array
    (
        'text'        => $lang->entry->createApiToken,
        'url'         => createLink('entry', 'createApiToken'),
        'icon'        => 'plus',
        'class'       => 'primary',
        'data-toggle' => 'modal',
        'data-size'   => 'md',
    ))));
}

$canRevoke = common::hasPriv('entry', 'revokeApiToken');
$data      = array();
foreach($tokens as $token)
{
    $tokenStatus = (string)$token->status;
    $statusText  = zget($lang->entry->apiTokenStatusList, $tokenStatus, $tokenStatus);
    $expiresDate  = (string)$token->expiresDate;
    $lastUsedDate = (string)$token->lastUsedDate;

    $token->account      = (string)$token->account;
    $token->prefix       = (string)$token->prefix;
    $token->status       = '<span class="label rounded-full size-sm ' . zget($statusClass, $tokenStatus, 'gray-pale') . '">' . htmlspecialchars($statusText) . '</span>';
    $token->expiresDate  = $expiresDate === '' || helper::isZeroDate($expiresDate) ? $lang->entry->neverExpires : $expiresDate;
    $token->lastUsedDate = $lastUsedDate === '' || helper::isZeroDate($lastUsedDate) ? '-' : $lastUsedDate;
    $token->createdBy    = (string)$token->createdBy;
    $token->createdDate  = (string)$token->createdDate;

    $token->actions = '-';
    if($tokenStatus === 'active' && $canRevoke)
    {
        $confirm = htmlspecialchars($lang->entry->confirmRevoke, ENT_QUOTES);
        $token->actions = html::a(createLink('entry', 'revokeapitoken', "tokenID={$token->id}"), $lang->entry->revoke, '', "class='primary-500 ajax-submit text-danger' data-confirm='{$confirm}'");
    }

    $data[] = $token;
}

panel
(
    set::bodyClass('p-0'),
    dtable
    (
        set::userMap($users),
        set::cols($config->entry->apiToken->dtable->fieldList),
        set::data($data),
        set::orderBy($orderBy),
        set::sortLink(createLink('entry', 'apitoken', "browseType={$browseType}&orderBy={name}_{sortType}&queryID={$queryID}&recTotal={$pager->recTotal}&recPerPage={$pager->recPerPage}&pageID={$pager->pageID}")),
        set::footPager(usePager()),
        set::footer(array(array('html' => $lang->entry->apiTokenNotice, 'className' => 'text-dark'), 'flex', 'pager')),
        set::emptyTip($lang->entry->apiTokenEmpty)
    )
);

render();
