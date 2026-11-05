<?php
declare(strict_types=1);
/**
* The verify UI file of story module of ZenTaoPMS.
*
* @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
* @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
* @author      Wang Yidong <yidong@easycorp.ltd>
* @package     story
* @link        https://www.zentao.net
*/

namespace zin;

modalHeader
(
    set::title(''),
    set::entityText($story->title),
    set::entityID($story->id)
);

formPanel
(
    formGroup
    (
        set::label($lang->comment),
        editor(set::name('comment'))
    )
);
