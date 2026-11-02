<?php
declare(strict_types=1);
/**
 * The setDocBasic view file of doc module of ZenTaoPMS.
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Guangming Sun <sunguangming@easycorp.ltd>
 * @package     doc
 * @link        https://www.zentao.net
 */
namespace zin;

if($objectType == 'template')
{
    include 'setdocbasic.template.html.php';
    return;
}

if($modalType == 'chapter') $lang->doc->aclList['private'] = $lang->doclib->aclList['private'];

$docType   = $this->view->docType ?? '';
$submitUrl =  '';
if($docType == 'url' && isset($doc) && $doc->id) $submitUrl = $this->createLink('doc', 'edit', "docID={$doc->id}");
if($from == 'deliverable' && $docType == 'url')  $submitUrl = $this->createLink('doc', 'create', "objectType=$objectType&objectID=$objectID&libID=$libID&moduleID=$moduleID&docType=url&appendID=0&from=deliverable");
$urlValue  = isset($doc) ? $doc->content : '';
$files     = !empty($doc->files) ? array_values($doc->files) : null;

formPanel(
    set::title($title),
    setID('setDocBasicForm'),
    setData('officeTypes', $this->config->doc->officeTypes),
    setData('docType', isset($doc) ? $doc->type : 'undefined'),
    set::url($submitUrl),
    set::submitBtnText($lang->save),
    on::change('[name=space],[name=product],[name=execution]')->call('loadObjectModules', jsRaw('event'), $docID),
    on::change('[name=lib]')->call('loadLibModules', jsRaw('event'), $docID),
    on::change('[name=project]')->call('loadExecutions', jsRaw('event')),
    on::change('[name=lib],[name^=users]', "checkLibPriv('#whiteListBox', 'users')"),
    on::change('[name=lib],[name^=readUsers]', "checkLibPriv('#readListBox', 'readUsers')"),
    set::ajax(array('beforeSubmit' => jsRaw('window.beforeSetDocBasicInfo'))),

    formGroup
    (
       set::width('1/2'),
       set::label($modalType == 'chapter' ? $lang->doc->chapterName : $lang->doc->title),
       set::name('title'),
       set::required(true),
       set::value($docTitle)
    ),
    $docType == 'url' ? formGroup
    (
        set::width('1/2'),
        set::label($lang->doc->docUrl),
        set::name('content'),
        set::required(true),
        set::value($urlValue)
    ) : null,
    input(set::type('hidden'), set::name('docID'), set::value(isset($doc) && $doc->id ? $doc->id : '')),
    input(set::type('hidden'), set::name('type'), set::value($docType ?: 'text')),
    input(set::type('hidden'), set::name('contentType'), set::value($docType == 'url' ? 'url' : 'doc')),
    $objectType == 'project' && $modalType != 'chapter' ? formRow
    (
        /*
          TODO【项目模板-文档基本信息-锁定所属项目】
          现状：文档页签下所属项目可选，仅非 doc 页签禁用。
          设计（伪代码）：
            set::disabled($this->app->tab != 'doc' || 当前项目 isTpl)
          备注：
            - 模板文档在文档页签里也不能改到其他项目。
            - 执行选择器保持可选。
        */
        formGroup
        (
           setClass('w-1/2'),
           set::label($lang->doc->project),
           set::name('project'),
           set::items(createLink('project', 'ajaxGetDropMenu', "objectID=$objectID&module=&method=&extra=selectmode&useLink=0")),
           set::value(isset($execution) ? $execution->project : $objectID),
           set::required(true),
           set::disabled($this->app->tab != 'doc')
        ),
        ($mode == 'create' and $config->vision == 'rnd') ? formGroup
        (
            setClass('w-1/2'),
            set::label($lang->doc->execution),
            set::control(array('control' => 'picker', 'name' => 'execution', 'items' => $executions, 'value' => isset($execution) ? $objectID : ''))
        ) : null
    ) : null,
    $this->app->tab == 'doc' && $objectType == 'execution' && $modalType != 'chapter' ? formGroup
    (
        set::width('1/2'),
        set::label($lang->doc->execution),
        set::required(true),
        set::control(array('control' => 'picker', 'name' => 'execution', 'items' => $objects, 'required' => true, 'value' => $lib->execution))
    ) : null,
    $this->app->tab == 'doc' && $objectType == 'product' && $modalType != 'chapter' ? formGroup
    (
        set::width('1/2'),
        set::label($lang->doc->product),
        set::name('product'),
        set::items(createLink('product', 'ajaxGetDropMenu', "objectID=$objectID&module=&method=&extra=selectmode&useLink=0")),
        set::value($objectID),
        set::required(true)
    ) : null,
    (($objectType == 'custom' || $objectType === 'mine') && $modalType != 'chapter') ? formGroup
    (
        set::width('1/2'),
        set::label($lang->doc->space),
        set::required(true),
        set::control(array('control' => 'picker', 'name' => 'space', 'items' => $spaces, 'required' => true, 'value' => "{$objectType}.{$objectID}"))
    ) : null,
    ($modalType != 'chapter' || !$isCreate) ? formGroup
    (
        setData('libType', $objectType),
        set::width('1/2'),
        set::label($lang->doc->lib),
        set::required(true),
        picker(set::name('lib'), set::items($libs), set::value(isset($libs[$libID]) ? $libID : ''), set::required(true))
    ) : null,
    ($modalType != 'chapter' || !$isCreate) ? formGroup
    (
        set::width('1/2'),
        set::label($lang->doc->module),
        picker
        (
            set::name('parent'),
            set::items($modalType != 'chapter' ? array('m_0' => '/') + $chapterAndDocs : $chapterAndDocs),
            set::value($parentID ? $parentID : "m_$moduleID"),
            set::required(true)
        ),
    ) : null,
    $objectType !== 'mine' && $modalType != 'chapter' ? formGroup
    (
        set::label($lang->doc->mailto),
        mailto(set::items($users), set::value(isset($doc) ? $doc->mailto : null))
    ) : null,
    isset($doc) && $doc->contentType != 'doc' ? formGroup
    (
        setStyle('min-height', 'auto'),
        set::label($lang->doc->files),
        fileSelector(set::defaultFiles($files), set::removeBtn(hasPriv('doc', 'deleteFile')))
    ) : null,
    formGroup
    (
        set::label($lang->doclib->control),
        radioList
        (
            setClass($objectType == 'mine' ? 'pointer-events-none' : ''),
            set::name('acl'),
            set::items($lang->doc->aclList),
            set::value(isset($doc) ? $doc->acl : ($objectType == 'mine' ? 'private' : 'open')),
            $objectType != 'mine' ? on::change('toggleWhiteList') : null
        )
    ),
    formGroup
    (
        setID('whiteListBox'),
        setClass((isset($doc) && $libID == $doc->lib && $objectType != 'mine' && $doc->acl == 'private') ? '' : 'hidden'),
        set::label($lang->doc->whiteList),
        div
        (
            setClass('w-full check-list'),
            inputGroup
            (
                setClass('w-full'),
                $lang->doc->groupLabel,
                picker
                (
                    set::name('groups[]'),
                    set::items($groups),
                    set::value(isset($doc) ? $doc->groups : null),
                    set::multiple(true)
                )
            ),
            div
            (
                setClass('w-full'),
                userPicker
                (
                    set::label($lang->doc->userLabel),
                    set::items($users),
                    set::value(isset($doc) ? $doc->users : null)
                )
            )
        )
    )
);
