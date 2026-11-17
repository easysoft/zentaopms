window.renderRowData = function($row, index, story)
{
    let $title  = $row.find('.form-batch-input[data-name="title"]');
    if(story.twins)
    {
        $title.wrap("<div class='input-group'></div>");
        $title.after("<span class='input-group-addon'>" + langTwins + "<span class='text-secondary'>" + twinsCount[story.id] + "</span></span>");
    }

    if(story.status == 'draft')
    {
        $row.find('[data-name="closedReasonBox"]').find('.closedReason-select').on('inited', function(e, info)
        {
            let $closedReason = info[0];
            $closedReason.render({items: reasonList});
        });
    }

    $row.find('[data-name="closedReasonBox"]').find('.duplicate-select').on('inited', function(e, info)
    {
        let $duplicateStory = info[0];
        let link            = $.createLink('story', 'ajaxGetDuplicatedStory', 'storyID=' + story.id);
        $.getJSON(link, function(duplicateStoryList)
        {
            if(duplicateStoryList)
            {
                $duplicateStory.render({items: duplicateStoryList});
            }
        })
    });
};

window.toggleDuplicateBox = function(e)
{
    const $target     = $(e.target);
    const $currentRow = $target.closest('tr');
    $currentRow.find('[data-name="duplicateStory"]').toggleClass('hidden', $target.val() != 'duplicate');
};

/* 选「重复」时关掉下一行同上，且必须早于批量表单 syncDitto，避免把重复原因向下复制。 */
if(!window.batchCloseDuplicateDittoBound)
{
    window.batchCloseDuplicateDittoBound = true;
    document.addEventListener('change', function(event)
    {
        const extra = event.___td;
        if(typeof extra === 'symbol' && extra.description === 'batch-form') return;

        const target = event.target;
        if(!target || !target.classList || !target.classList.contains('pick-value')) return;
        if(!target.closest('[data-name="closedReason"]')) return;
        if(target.value !== 'duplicate') return;

        const row     = target.closest('tr');
        const nextRow = row ? row.nextElementSibling : null;
        const cell    = nextRow ? nextRow.querySelector('td[data-name="closedReasonBox"]') : null;
        if(cell) cell.setAttribute('data-ditto', 'off');
    }, true);
}

window.getDuplicateStories = function(obj)
{
    var $this   = $(obj);
    var options = $this.find('option').length;
    if(options <= 1)
    {
        var storyID = $this.data('id');
        var link    = $.createLink('story', 'ajaxGetDuplicatedStory', 'storyID=' + storyID);

        $this.closest('.duplicateStoryBox').load(link, function()
        {
            $(this).find('select').addClass('form-batch-input').attr('data-name', 'duplicateStory');
        });
    }
};

async function checkUndoneTasks()
{
    if(confirmUndoneTasks == '') return true;

     const confirmed = await zui.Modal.confirm(confirmUndoneTasks);
    return confirmed;
}

window.checkSubmit = function()
{
    return checkUndoneTasks();
};
