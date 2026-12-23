#!/usr/bin/env php
<?php
declare(strict_types=1);

/**

title=研发需求编辑与变更表单的图片上传标识
timeout=0
cid=0

- 编辑草稿时，需求描述、验收标准和备注共用表单提交的上传标识
 - 最终测试状态 @SUCCESS
- 变更已激活的需求时，需求描述、验收标准和备注共用表单提交的上传标识
 - 最终测试状态 @SUCCESS

*/
chdir(__DIR__);
include dirname(__DIR__, 4) . '/test/lib/ui.php';

$product = zenData('product');
$product->id->range('1');
$product->program->range('0');
$product->name->range('产品1');
$product->createdBy->range('admin');
$product->shadow->range('0');
$product->acl->range('open');
$product->vision->range('rnd');
$product->gen(1);

$story = zenData('story');
$story->id->range('1-2');
$story->root->range('1-2');
$story->path->range('`,1,`, `,2,`');
$story->product->range('1');
$story->module->range('0');
$story->plan->range('0');
$story->grade->range('1');
$story->sourceNote->range('[]');
$story->keywords->range('[]');
$story->title->range('草稿需求,激活需求');
$story->type->range('story');
$story->stage->range('wait');
$story->status->range('draft,active');
$story->openedBy->range('admin');
$story->assignedTo->range('[]');
$story->reviewedBy->range('[]');
$story->closedBy->range('[]');
$story->closedReason->range('[]');
$story->version->range('1');
$story->gen(2);

$storyspec = zenData('storyspec');
$storyspec->story->range('1-2');
$storyspec->version->range('1');
$storyspec->title->range('草稿需求,激活需求');
$storyspec->spec->range('[]');
$storyspec->verify->range('[]');
$storyspec->gen(2);

$tester = new class extends tester
{
    public function checkEditorUploadUID(string $method, int $storyID): array
    {
        $form = $this->initForm('story', $method, array('storyID' => $storyID), 'appIframe-product');
        $uids = $form->dom->driver->wait(10, 100)->until(static function($driver)
        {
            return $driver->executeScript(<<<'JS'
                const editors = ['spec', 'verify', 'comment'].map(name =>
                    document.querySelector('zen-editor[name="' + name + '"]'));
                if (editors.some(editor => !editor)) return null;

                const form = editors[0].closest('form');
                if (!form || editors.some(editor => editor.closest('form') !== form)) return null;

                const submitted = new FormData(form).getAll('uid');
                if (submitted.length !== editors.length || submitted.some(uid => !uid)) return null;

                const uploads = editors.map(editor => editor.getAttribute('upload-url'));
                if (uploads.some(url => !url)) return null;

                return {submitted, uploads};
                JS
            );
        });

        if(count(array_unique($uids['submitted'])) !== 1) return $this->failed('同一表单提交了不同的图片上传标识');

        $uid = preg_quote($uids['submitted'][0], '~');
        foreach($uids['uploads'] as $upload)
        {
            if(!preg_match('~(?:[?&]uid=|ajaxupload-)' . $uid . '(?:[&.]|$)~i', $upload))
                return $this->failed('编辑器的图片上传地址与表单提交的标识不一致');
        }

        return $this->success();
    }
};

$tester->login();

try
{
    r($tester->checkEditorUploadUID('edit', 1))   && p('status') && e('SUCCESS');
    r($tester->checkEditorUploadUID('change', 2)) && p('status') && e('SUCCESS');
}
finally
{
    $tester->closeBrowser();
}
