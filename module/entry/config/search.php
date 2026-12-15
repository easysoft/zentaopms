<?php
declare(strict_types=1);
/**
 * The search config file of entry module of ZenTaoPMS.
 *
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @package     entry
 * @link        https://www.zentao.net
 */
global $lang;

$config->entry->apiTokenSearch = array();
$config->entry->apiTokenSearch['module'] = 'entryApiToken';

$config->entry->apiTokenSearch['fields'] = array
(
    'account'   => $lang->entry->apiTokenAccount,
    'createdBy' => $lang->entry->createdBy,
);

$config->entry->apiTokenSearch['params'] = array
(
    'account'   => array('operator' => '=', 'control' => 'select', 'values' => 'users'),
    'createdBy' => array('operator' => '=', 'control' => 'select', 'values' => 'users'),
);
