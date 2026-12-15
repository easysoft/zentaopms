<?php
declare(strict_types=1);
/**
 * The create API token view file of entry module of ZenTaoPMS.
 *
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @package     entry
 * @link        https://www.zentao.net
 */
namespace zin;

modalHeader(set::title($lang->entry->createApiToken), set::titleClass('text-lg font-bold'));

$toggleNeverExpires = jsCallback()->do(<<<'JS'
    const neverExpires = $element.find('#apiTokenNeverExpires').prop('checked');
    const $expiresDate = $element.find('[name=expiresDate]');
    const expiresPicker = $element.find('#apiTokenExpiresPicker').zui('dateTimePicker');
    if(expiresPicker) expiresPicker.render({disabled: neverExpires});
    if(neverExpires)
    {
        $expiresDate.val('');
        if(expiresPicker) expiresPicker.$.setValue('');
    }
    $expiresDate.prop('disabled', neverExpires).prop('required', !neverExpires);
    $element.find('#apiTokenExpiresGroup').toggleClass('required', !neverExpires);
JS);

formPanel
(
    setStyle(array('--form-horz-label-width' => common::checkNotCN() ? '140px' : '100px')),
    on::change('#apiTokenNeverExpires', $toggleNeverExpires),
    formRow
    (
        formGroup
        (
            set::label($lang->entry->apiTokenAccount),
            set::required(true),
            picker
            (
                set::name('account'),
                set::items($users),
                set::search(true),
                set::required(true)
            )
        )
    ),
    formRow
    (
        formGroup
        (
            setID('apiTokenExpiresGroup'),
            set::label($lang->entry->expiresDate),
            set::required(true),
            div
            (
                setClass('flex items-center gap-4'),
                div
                (
                    setClass('flex-1'),
                    datetimePicker
                    (
                        setID('apiTokenExpiresPicker'),
                        set::name('expiresDate'),
                        set::required(true),
                        set::minDate(helper::now())
                    )
                ),
                checkbox
                (
                    setID('apiTokenNeverExpires'),
                    set::name('neverExpires'),
                    set::value(1),
                    set::text($lang->entry->neverExpires)
                )
            )
        )
    )
);

render();
