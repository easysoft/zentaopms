window.renderRowData = function($row, index, row)
{
    index += 1;

    /*
      TODO【需求-批量转任务-预计回填】
      现状：batchForm 只给 estimate 隐藏输入赋值，不触发 effortInput 同步，可见人天输入框仍为 0。
      设计（伪代码）：
        $estimate = 当前行 input.effort-input-value;
        if($estimate 存在 && row.estimate !== undefined) setEffortInputValue($estimate, row.estimate);
        // 小时模式继续由 batchForm 原逻辑写入可见 input。
      备注：
        - 在 onRenderRow 中回填，此时 batchForm 已完成隐藏值赋值。
        - row.estimate 已是小时值，不得再次乘每日工时。
    */

    $row.find('[data-name="story"]').find('.picker-box').on('inited', function(e, info)
    {
        let $story = $(info[0].element);
        if($story.closest('.input-group').length == 0)
        {
            $story.closest('.form-batch-ditto-wrapper').length == 0 ? $story.css('width', 'calc(100% - 60px)').wrap("<div class='input-group'></div>") : $story.closest('.form-batch-ditto-wrapper').css('width', 'calc(100% - 60px)').wrap("<div class='input-group'></div>");
        }

        let $inputControl = $story.closest('.input-group');
        let viewLink      = typeof row != 'undefined' && row.story != 0 ? "href='" + $.createLink('story', 'view', "storyID=" + row.story) + "' data-toggle='modal' data-size='lg'" : "href='###' disabled=disabled";
        let $inputGroup   = $("<span class='flex items-center' style='padding:0px;'></span>");
        $inputGroup.append("<a id='preview_" + index + "' " + viewLink + " class='btn ghost size-sm' title='" + langPreview + "'><i class='icon icon-eye'></i></a>");
        $inputGroup.append("<a class='copy-title-btn btn ghost size-sm' title='" + copyStoryTitleTip + "'><i class='icon-arrow-right'></i></a>");
        if($inputControl.find('.copy-title-btn').length == 0) $inputControl.append($inputGroup[0]);
    });
};

function setStories(event)
{
    const $target  = $(event.target);
    const moduleID = $target.val();
    const $row     = $target.closest('tr');
    const link = $.createLink('story', 'ajaxGetExecutionStories', 'executionID=' + executionID + '&productID=0&branch=all&moduleID=' + moduleID + '&storyID=0&pageType=&type=short');
    $.getJSON(link, function(stories)
    {
        let $story      = $row.find('[name^=story]');
        let storyID     = $story.val();
        let $storyPicker = $story.zui('picker');
        $storyPicker.render({items: stories});
        $storyPicker.$.setValue(storyID);
    });
};

function setStoryRelated(event)
{
    const $target     = $(event.target);
    const storyID     = $target.val();
    const $tr         = $target.closest('tr');
    const $previewBtn = $tr.find('[id^=preview_]');

    let storyLink = '';
    if(storyID != 0)
    {
        storyLink = $.createLink('story', 'view', "storyID=" + storyID);
        $previewBtn.removeAttr('disabled');
        $previewBtn.attr('data-toggle', 'modal');
        $previewBtn.attr('data-size', 'lg');
        $previewBtn.css('pointer-events', 'auto');
        $previewBtn.attr('href', storyLink);
    }
    else
    {
        storyLink = '###';
        $previewBtn.attr('disabled', 'disabled');
        $previewBtn.css('pointer-events', 'none');
        $previewBtn.removeAttr('data-toggle');
        $previewBtn.removeAttr('data-size');
        $previewBtn.attr('href', storyLink);
    }
};

function copyStoryTitle(event)
{
    var $target       = $(event.target);
    var $story        = $target.closest('.form-batch-control');
    var storyTitle    = $story.find('.picker span.picker-single-selection').text();
    var startPosition = storyTitle.indexOf(':') + 1;
    var endPosition   = storyTitle.lastIndexOf('[');
    if(endPosition > 0 && startPosition > 0) storyTitle = storyTitle.substr(startPosition, endPosition - startPosition);

    $($story.closest('tr').find('[name^=name]')).val(storyTitle);
}

if(hasERUR)
{
    zui.Modal.alert(errorERURSplitTask);
}
else if(hasParent)
{
    zui.Modal.alert(errorParentSplitTask);
}
