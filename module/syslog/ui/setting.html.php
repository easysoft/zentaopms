<?php
declare(strict_types=1);
/**
 * The setting view file of syslog module of ZenTaoPMS.
 *
 * @copyright   Copyright 2009-2026 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @package     syslog
 * @link        https://www.zentao.net
 */

namespace zin;

modalHeader(set::title($lang->syslog->setting));

formPanel
(
    set::formClass('border-0'),
    set::submitBtnText($lang->save),
    formGroup
    (
        set::label($lang->syslog->saveDays),
        input
        (
            setClass('w-1/3'),
            set::name('days'),
            set::type('number'),
            set::min(1),
            set::value($saveDays),
            set::required(true)
        )
    ),
    formGroup
    (
        set::label(''),
        $lang->syslog->saveDaysInfo
    )
);

render();
