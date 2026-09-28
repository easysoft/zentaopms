window.getLane = function(lane)
{
    /* 看板只有一个泳道时，铺满全屏。 */
    if(laneCount < 2) lane.minHeight = window.innerHeight - 235;
}

$('#kanbanList').on('enterFullscreen', () => {
    $('#kanbanList > div').css('height', '100%');
    $('.card-heading a').each(function()
    {
        const $this  = $(this);
        const newDiv = $('<div></div>').addClass($this.attr('class')).html($this.html());
        $this.data('relatedDiv', newDiv).before(newDiv).hide();
    });
});
$('#kanbanList').on('exitFullscreen', () => {
    $('#kanbanList > div').css('height', 'calc(100vh - 120px)');
    $('.card-heading a').each(function()
    {
        const $this      = $(this);
        const relatedDiv = $this.data('relatedDiv');
        if(relatedDiv)
        {
            relatedDiv.remove();
            $this.show().removeData('relatedDiv');
        }
    });
});

/*
 * 构造看板泳道上的操作按钮。
 * Build action buttons on the kanban lane.
 */
window.getLaneActions = function(lane)
{
    if(typeof lane.actionList == 'undefined') return [];

    let actions = [];
    if(lane.actionList.includes('editLaneName')) actions.push({text: kanbanLang.editLaneName, key: 'editLaneName', icon: 'edit',  url: $.createLink('kanban', 'editLaneName', 'id=' + lane.id), 'data-toggle': 'modal'});
    if(lane.actionList.includes('editLaneColor')) actions.push({text: kanbanLang.editLaneColor, key: 'editLaneColor', icon: 'color',  url: $.createLink('kanban', 'editLaneColor', 'id=' + lane.id), 'data-toggle': 'modal'});
    if(lane.actionList.includes('sortLane')) actions.push({text: kanbanLang.sortLane, key: 'sortLane', icon: 'move',  url: 'javascript:;', 'data-on': 'click', 'data-call': 'sortItems', 'data-params': 'event', 'data-type': 'lane', 'data-id': lane.id, 'data-region': lane.region});
    if(lane.actionList.includes('deleteLane')) actions.push({text: kanbanLang.deleteLane, key: 'deleteLane', icon: 'trash',  url: $.createLink('kanban', 'deleteLane', 'regionID=' + lane.region + '&id=' + lane.id), 'data-confirm': laneLang.confirmDelete, 'innerClass': 'ajax-submit'});
    return [{
        type: 'dropdown',
        icon: 'ellipsis-v',
        caret: false,
        items: actions
    }];
}

/* 已拖拽但服务端尚未处理完成的卡片移动数量，按看板列 ID 记录。 */
window.pendingCardMoves = {};

/*
 * 记录移动卡片造成的看板列卡片数量变化。
 * Record the card count change of the kanban columns caused by moving a card.
 */
window.changePendingCardMoves = function(toColID, fromColID, change)
{
    window.pendingCardMoves[toColID] = (window.pendingCardMoves[toColID] || 0) + change;

    if(fromColID && fromColID != toColID) window.pendingCardMoves[fromColID] = (window.pendingCardMoves[fromColID] || 0) - change;
}

/*
 * 判断看板列的在制品数量是否已达上限。
 * Check whether the WIP count of the kanban column has reached the limit.
 */
window.isWIPLimitReached = function(col)
{
    if(col.limitWIP != '1' || col.limit == -1) return false;

    /* 已拖入但服务端尚未处理完成的卡片也要计入，避免拖动太快时读到旧的数量。 */
    const cards = parseInt(col.cards || 0) + (window.pendingCardMoves[col.id] || 0);

    return cards >= parseInt(col.limit);
}

window.getCol = function(col)
{
    /* 计算WIP。*/
    if(col.showWIP != '1') return col;

    const limit = col.limit == -1 ? "<i class='icon icon-md icon-infinite'></i>" : col.limit;
    const cards = col.cards;

    col.subtitleClass = 'ml-1';

    let wip = `(${cards} / ${limit})`;

    if(col.limitWIP == '1' && cards == col.limit) col.subtitleClass += ' text-danger';
    if(col.limit != -1 && cards > col.limit)
    {
        col.subtitleClass += ' text-danger';
        wip += ' <i class="icon icon-exclamation-sign" data-toggle="tooltip" data-title="' + kanbanLang.limitExceeded + '"></i>';
    }

    col.subtitle = {html: wip};
}

window.getColActions = function(col)
{
    if(!privs['canModify']) return [];
    let actionList = [];

    /* 父列不需要创建卡片相关的操作按钮。 */
    if(col.parent != '-1')
    {
        /* 在制品数量已达上限的列不允许再添加卡片。 */
        const limitReached = isWIPLimitReached(col);
        actionList.push(
            {
                type: 'dropdown',
                icon: 'expand-alt text-primary',
                caret: false,
                items: buildColCardActions(col),
                disabled: limitReached,
                hint: limitReached ? kanbanLang.limitExceededTip.replace('%s', col.limit) : ''
            }
        );
    }

    actionList.push(
        {
            type: 'dropdown',
            icon: 'ellipsis-v',
            caret: false,
            items: buildColActions(col),
        }
    );

    return actionList;
}

/*
 * 构造看板上的创建卡片相关操作按钮。
 * Build create card related action buttons on the kanban.
 */
window.buildColCardActions = function(col)
{
    let actions = [];

    if(privs['canCreateCard'] && col.actionList.includes('createCard')) actions.push({text: kanbanLang.createCard, url: $.createLink('kanban', 'createCard', `kanbanID=${kanbanID}&reginID=${col.region}&groupID=${col.group}&columnID=${col.id}`), 'data-toggle': 'modal', 'data-size': 'lg'});
    if(privs['canBatchCreateCard'] && col.actionList.includes('batchCreateCard')) actions.push({text: kanbanLang.batchCreateCard, url: $.createLink('kanban', 'batchCreateCard', `kanbanID=${kanbanID}&reginID=${col.region}&groupID=${col.group}&columnID=${col.id}`), 'data-toggle': 'modal', 'data-size': 'lg'});
    if(kanban.object.indexOf('cards') != -1) actions.push({text: kanbanLang.importCard, url: $.createLink('kanban', 'importCard', `kanbanID=${kanbanID}&regionID=${col.region}&groupID=${col.group}&columnID=${col.id}`), 'data-toggle': 'modal', 'data-size': 'lg'});
    if(kanban.object && kanban.object != 'cards' && vision != 'lite')
    {
        actions.push({type: 'divider'});

        let items = [];
        if(kanban.object.indexOf('programs') != -1)   items.push({text: kanbanLang.importProgram,   url: $.createLink('kanban', 'importProgram',   `kanbanID=${kanbanID}&regionID=${col.region}&groupID=${col.group}&columnID=${col.id}`), 'data-toggle': 'modal', 'data-size': 'lg'});
        if(kanban.object.indexOf('projects') != -1)   items.push({text: kanbanLang.importProject,   url: $.createLink('kanban', 'importProject',   `kanbanID=${kanbanID}&regionID=${col.region}&groupID=${col.group}&columnID=${col.id}`), 'data-toggle': 'modal', 'data-size': 'lg'});
        if(kanban.object.indexOf('executions') != -1) items.push({text: kanbanLang.importExecution, url: $.createLink('kanban', 'importExecution', `kanbanID=${kanbanID}&regionID=${col.region}&groupID=${col.group}&columnID=${col.id}`), 'data-toggle': 'modal', 'data-size': 'lg'});
        if(kanban.object.indexOf('tasks') != -1)      items.push({text: kanbanLang.importTask,      url: $.createLink('kanban', 'importTask',      `kanbanID=${kanbanID}&regionID=${col.region}&groupID=${col.group}&columnID=${col.id}`), 'data-toggle': 'modal', 'data-size': 'lg'});
        if(kanban.object.indexOf('stories') != -1)    items.push({text: kanbanLang.importStory,     url: $.createLink('kanban', 'importStory',     `kanbanID=${kanbanID}&regionID=${col.region}&groupID=${col.group}&columnID=${col.id}`), 'data-toggle': 'modal', 'data-size': 'lg'});
        if(kanban.object.indexOf('plans') != -1)      items.push({text: kanbanLang.importPlan,      url: $.createLink('kanban', 'importPlan',      `kanbanID=${kanbanID}&regionID=${col.region}&groupID=${col.group}&columnID=${col.id}`), 'data-toggle': 'modal', 'data-size': 'lg'});
        if(kanban.object.indexOf('releases') != -1)   items.push({text: kanbanLang.importRelease,   url: $.createLink('kanban', 'importRelease',   `kanbanID=${kanbanID}&regionID=${col.region}&groupID=${col.group}&columnID=${col.id}`), 'data-toggle': 'modal', 'data-size': 'lg'});
        if(kanban.object.indexOf('bugs') != -1)       items.push({text: kanbanLang.importBug,       url: $.createLink('kanban', 'importBug',       `kanbanID=${kanbanID}&regionID=${col.region}&groupID=${col.group}&columnID=${col.id}`), 'data-toggle': 'modal', 'data-size': 'lg'});
        if(kanban.object.indexOf('builds') != -1)     items.push({text: kanbanLang.importBuild,     url: $.createLink('kanban', 'importBuild',     `kanbanID=${kanbanID}&regionID=${col.region}&groupID=${col.group}&columnID=${col.id}`), 'data-toggle': 'modal', 'data-size': 'lg'});
        if(kanban.object.indexOf('tickets') != -1)    items.push({text: kanbanLang.importTicket,    url: $.createLink('kanban', 'importTicket',    `kanbanID=${kanbanID}&regionID=${col.region}&groupID=${col.group}&columnID=${col.id}`), 'data-toggle': 'modal', 'data-size': 'lg'});
        actions.push(
            {
                text: kanbanLang.importAB,
                caret: true,
                items: items
            }
        );
    }

    return actions;
}

/*
 * 构造看板上的创建列、拆分列等操作按钮。
 * Build create column, split column and other action buttons on the kanban.
 */
window.buildColActions = function(col)
{
    if(!col.actionList) return [];

    let actions = [];

    if(col.actionList.includes('setColumn')) actions.push({text: kanbanLang.setColumn, url: $.createLink('kanban', 'setColumn', `columnID=${col.id}`), 'data-toggle': 'modal', 'icon': 'edit'});
    if(col.actionList.includes('setWIP') && col.showWIP) actions.push({text: kanbanLang.setWIP, url: $.createLink('kanban', 'setWIP', `columnID=${col.id}`), 'data-toggle': 'modal', 'icon': 'alert'});
    if(col.actionList.includes('sortColumn')) actions.push({text: kanbanLang.sortColumn, url: 'javascript:;', 'icon': 'move', 'data-on': 'click', 'data-call': 'sortItems', 'data-params': 'event', 'data-type': 'column', 'data-id': col.id, 'data-region': col.region});
    actions.push({type: 'divider'});
    if(col.actionList.includes('splitColumn')) actions.push({text: kanbanLang.splitColumn, url: $.createLink('kanban', 'splitColumn', `columnID=${col.id}`), 'data-toggle': 'modal', 'icon': 'col-split'});
    if(col.actionList.includes('createColumn')) actions.push({text: kanbanLang.createColumnOnLeft, url: $.createLink('kanban', 'createColumn', `columnID=${col.id}&position=left`), 'data-toggle': 'modal', 'icon': 'col-add-left'});
    if(col.actionList.includes('createColumn')) actions.push({text: kanbanLang.createColumnOnRight, url: $.createLink('kanban', 'createColumn', `columnID=${col.id}&position=right`), 'data-toggle': 'modal', 'icon': 'col-add-right'});
    actions.push({type: 'divider'});
    if(col.actionList.includes('archiveColumn')) actions.push({text: kanbanLang.archiveColumn, url: $.createLink('kanban', 'archiveColumn', `columnID=${col.id}`), 'icon': 'card-archive', 'data-confirm': columnLang.confirmArchive, 'innerClass': 'ajax-submit'});
    if(col.actionList.includes('deleteColumn')) actions.push({text: kanbanLang.deleteColumn, url: $.createLink('kanban', 'deleteColumn', `columnID=${col.id}`), 'icon': 'trash', 'innerClass': 'ajax-submit', 'data-confirm': columnLang.confirmDelete});

    return actions;
}

/**
 * 渲染卡片内容。
 * Render card content.
 */
window.getItem = function(info)
{
    info.item.titleAttrs = {};
    if(info.item.fromType == 'execution')
    {
        renderExecutionItem(info);
    }
    else if(info.item.fromType == 'release')
    {
        renderReleaseItem(info);
    }
    else if(info.item.fromType == 'build')
    {
        renderBuildItem(info);
    }
    else if(info.item.fromType == 'productplan')
    {
        renderProductplanItem(info);
    }
    else if(info.item.fromType == 'ticket')
    {
        renderTicketItem(info);
    }
    else if(info.item.fromType == 'program')
    {
        renderProgramItem(info);
    }
    else if(info.item.fromType == 'project')
    {
        renderProjectItem(info);
    }
    else if(info.item.fromType == 'task')
    {
        renderTaskItem(info);
    }
    else if(info.item.fromType == 'story')
    {
        renderStoryItem(info);
    }
    else if(info.item.fromType == 'bug')
    {
        renderBugItem(info);
    }
    else
    {
        renderGeneralItem(info);
    }
    if(info.item.color && info.item.color != '#fff') appendCardClass(info.item, 'color-' + info.item.color.replace('#', ''));
    appendCardClass(info.item, getCardReminderClass(info.item));

    info.item.titleAttrs.class = 'card-title clip';
}

function appendCardClass(item, className)
{
    if(!className) return;
    item.className = item.className ? `${item.className} ${className}` : className;
}

function getCardReminderClass(item)
{
    if(item.progress == 100) return '';
    const deadline   = normalizeCardDeadline(item.deadline || item.end);
    if(!deadline) return '';

    if(deadline < today) return 'card-remind-overdue';

    const diffDays = Math.floor((new Date(`${deadline}T00:00:00`) - new Date(`${today}T00:00:00`)) / 86400000);
    if(expireDays > 0 && diffDays >= 0 && diffDays < expireDays) return 'card-remind-soon';

    return '';
}

function normalizeCardDeadline(date)
{
    if(!date || date === '0000-00-00' || date < '1970-01-01') return '';
    return date.slice(0, 10);
}

window.renderGeneralItem = function(info)
{
    let begin = info.item.begin;
    let end   = info.item.end;
    let beginAndEnd = '';

    if(begin < '1970-01-01' && end > '1970-01-01')
    {
        beginAndEnd = end + ' ' + cardLang.deadlineAB;
    }
    else if(end < '1970-01-01' && begin > '1970-01-01')
    {
        beginAndEnd = begin + ' ' + cardLang.beginAB;
    }
    else if(begin > '1970-01-01' && end > '1970-01-01')
    {
        beginAndEnd = formatDate(begin) + ' ~ ' + formatDate(end);
    }

    const avatar = renderAvatar(info.item.avatarList);
    const delay  = info.item.delay > 0 ? `<span class='label danger-pale rounded-full ml-1 flex-none nowrap'>${cardLang.delayWarning.replace('%s', info.item.delay)}</span>` : '';

    const content = `
      <div class='flex items-center'>
        <span class='pri-${info.item.pri}'>${info.item.pri}</span>
        <span class='date ml-1'>${beginAndEnd}</span>
        ${delay}
        <div class='flex-1 flex justify-end' title='${info.item.realnames}'>${avatar}</div>
      </div>
    `;

    info.item.titleUrl   = $.createLink('kanban', 'viewCard', `id=${info.item.id}`);
    info.item.titleAttrs = {'data-toggle': 'modal', 'data-size' : 'lg', 'title' : info.item.title};

    info.item.content  = {html: content};
    if(kanban.performable == 1)
    {
        info.item.footer = {html: "<div class='flex'><div class='circle progress mt-3 flex-1' style='width:80%'><div class='progress-bar' style='width: " + info.item.progress + '%\'></div></div><div class="mt-2 ml-2">' + info.item.progress + '%' + '</div></div>'};
    }
}

window.renderExecutionItem = function(info)
{
    info.item.icon       = 'run';
    info.item.titleUrl   = privs.canViewExecution ? $.createLink('execution', 'task', `id=${info.item.fromID}`) : null;
    info.item.titleAttrs = {'class': 'card-title clip', 'title' : info.item.title};
    if(info.item.delay)
    {
        info.item.suffix      = executionLang.delayed;
        info.item.suffixClass = 'label danger rounded-xl';
    }

    let statusBox = '<span class="label label-deleted">' + executionLang.deleted + '</span>';
    if(info.item.deleted == '0') statusBox = '<span class="label label-' + info.item.objectStatus + '">' + executionLang.statusList[info.item.objectStatus] + '</span>';

    const date = '<span class="ml-2 label ' + (info.item.delay ? 'danger' : 'ghost') + '">' + info.item.end.slice(5) + ' ' + cardLang.deadlineAB + '</span>';
    info.item.content = {html: statusBox + date}
    if(kanban.performable == 1)
    {
        info.item.footer = {html: "<div class='flex'><div class='circle progress mt-3 flex-1' style='width:80%'><div class='progress-bar' style='width: " + info.item.progress + '%\'></div></div><div class="mt-2 ml-2">' + info.item.progress + '%' + '</div></div>'};
    }
}

window.renderReleaseItem = function(info)
{
    info.item.icon       = 'publish';
    info.item.titleUrl   = privs['canViewRelease'] ? $.createLink('release', 'view', `id=${info.item.fromID}`) : '';
    info.item.titleAttrs = {'class': 'card-title clip', 'title' : info.item.title};

    let statusBox = '<span class="label label-deleted">' + releaseLang.deleted + '</span>';
    if(info.item.deleted == '0') statusBox = '<span class="label label-' + info.item.objectStatus + '">' + releaseLang.statusList[info.item.objectStatus] + '</span>';

    const date = '<span class="ml-2 label gray-pale">' + info.item.date + '</span>';
    info.item.content = {html: statusBox + date}
}

window.renderBuildItem = function(info)
{
    info.item.icon       = 'ver';
    info.item.titleUrl   = privs.canViewBuild ? $.createLink('build', 'view', `id=${info.item.fromID}`) : '';
    info.item.titleAttrs = {'class': 'card-title clip', 'title': info.item.title, 'data-app': 'project'};

    const date = '<span class="label gray-pale">' + info.item.date + '</span>';
    info.item.content = {html: date}
}

window.renderProductplanItem = function(info)
{
    info.item.icon       = 'delay';
    info.item.titleUrl   = privs['canViewPlan'] ? $.createLink('productplan', 'view', `id=${info.item.fromID}`) : '';
    info.item.titleAttrs = {'class': 'card-title clip', 'title': info.item.title};

    let statusBox = '<span class="label label-deleted">' + productplanLang.deleted + '</span>';
    if(info.item.deleted == '0') statusBox = '<span class="label label-' + info.item.objectStatus + '">' + productplanLang.statusList[info.item.objectStatus] + '</span>';

    const today     = zui.formatDate(new Date(), 'yyyy-MM-dd');
    const labelType = (info.item.begin <= today && info.item.end >= today) ? 'danger' : 'ghost';

    let dateText = '';
    if(info.item.begin == futureDate)
    {
        /* 日期待定时只显示一个待定。 */
        dateText = productplanLang.future;
    }
    else
    {
        dateText = info.item.begin.slice(5) + ' ' + productplanLang.to + ' ' + info.item.end.slice(5);
    }

    const date = '<span class="ml-2 label ' + labelType + '">' + dateText + '</span>';
    info.item.content      = {html: `<div title='${info.item.originDesc}'>${info.item.desc}</div>`};
    info.item.contentClass = 'text-gray clip mr-2';
    info.item.footer       = {html: statusBox + date}
}

window.renderProgramItem = function(info)
{
    info.item.icon       = 'program';
    info.item.titleUrl   = privs.canViewProgram ? $.createLink('program', 'project', `programID=${info.item.fromID}`) : '';
    info.item.titleAttrs = {'class': 'card-title clip', 'title': info.item.title};

    let statusBox = '<span class="label label-deleted">' + programLang.deleted + '</span>';
    if(info.item.deleted == '0') statusBox = '<span class="label label-' + info.item.objectStatus + '">' + programLang.statusList[info.item.objectStatus] + '</span>';

    let beginAndEnd = '';
    if(info.item.end == LONG_TIME)
    {
        beginAndEnd = info.item.begin > '1970-01-01' ? info.item.begin.slice(5) + ' ' + productplanLang.to + ' ' + programLang.longTime : programLang.longTime;
    }
    else if(info.item.begin > '1970-01-01' && info.item.end > '1970-01-01')
    {
        beginAndEnd = info.item.begin.slice(5) + ' ' + productplanLang.to + ' ' + info.item.end.slice(5);
    }
    else if(info.item.end > '1970-01-01')
    {
        beginAndEnd = info.item.end.slice(5) + ' ' + cardLang.deadlineAB;
    }
    else if(info.item.begin > '1970-01-01')
    {
        beginAndEnd = info.item.begin.slice(5) + ' ' + cardLang.beginAB;
    }
    const date = beginAndEnd ? '<span class="ml-2 label ghost">' + beginAndEnd + '</span>' : '';

    let avatar    = buildAvatar(info.item.PM);
    const content = `
      <div class='flex items-center'>
        ${statusBox}
        ${date}
        <div class='flex-1 flex justify-end'>${avatar}</div>
      </div>
    `;
    info.item.content = {html: content};
}

window.renderProjectItem = function(info)
{
    info.item.icon       = 'project';
    info.item.titleUrl   = privs.canViewProject ? $.createLink('project', 'view', `projectID=${info.item.fromID}`) : '';
    info.item.titleAttrs = {'class': 'card-title clip', 'title': info.item.title};

    let statusBox = '<span class="label label-deleted">' + projectLang.deleted + '</span>';
    if(info.item.deleted == '0') statusBox = '<span class="label label-' + info.item.objectStatus + '">' + projectLang.statusList[info.item.objectStatus] + '</span>';

    let beginAndEnd = '';
    if(info.item.end == LONG_TIME)
    {
        beginAndEnd = info.item.begin > '1970-01-01' ? info.item.begin.slice(5) + ' ' + productplanLang.to + ' ' + projectLang.longTime : projectLang.longTime;
    }
    else if(info.item.begin > '1970-01-01' && info.item.end > '1970-01-01')
    {
        beginAndEnd = info.item.begin.slice(5) + ' ' + productplanLang.to + ' ' + info.item.end.slice(5);
    }
    else if(info.item.end > '1970-01-01')
    {
        beginAndEnd = info.item.end.slice(5) + ' ' + cardLang.deadlineAB;
    }
    else if(info.item.begin > '1970-01-01')
    {
        beginAndEnd = info.item.begin.slice(5) + ' ' + cardLang.beginAB;
    }
    const date = beginAndEnd ? '<span class="ml-2 label ghost">' + beginAndEnd + '</span>' : '';

    let avatar = buildAvatar(info.item.PM);

    const content = `
      <div class='flex items-center'>
        ${statusBox}
        ${date}
        <div class='flex-1 flex justify-end'>${avatar}</div>
      </div>
    `;
    info.item.content = {html: content};
}

window.renderTaskItem = function(info)
{
    info.item.icon       = 'task-box';
    info.item.titleUrl   = privs.canViewTask ? $.createLink('task', 'view', `taskID=${info.item.fromID}`) : null;
    info.item.titleAttrs = {'class': 'card-title clip', 'title': info.item.title, 'data-toggle': 'modal', 'data-size': 'lg'};
    if(info.item.delay)
    {
        info.item.suffix      = taskLang.delayed;
        info.item.suffixClass = 'label danger rounded-xl';
    }

    let statusBox = '<span class="label label-deleted">' + taskLang.deleted + '</span>';
    if(info.item.deleted == '0') statusBox = '<span class="label label-' + info.item.objectStatus + '">' + taskLang.statusList[info.item.objectStatus] + '</span>';

    let beginAndEnd = '';
    if(info.item.begin > '1970-01-01' && info.item.end > '1970-01-01')
    {
        beginAndEnd = info.item.begin.slice(5) + ' ' + taskLang.to + ' ' + info.item.end.slice(5);
    }
    else if(info.item.end > '1970-01-01')
    {
        beginAndEnd = info.item.end.slice(5) + ' ' + cardLang.deadlineAB;
    }
    else if(info.item.begin > '1970-01-01')
    {
        beginAndEnd = info.item.begin.slice(5) + ' ' + cardLang.beginAB;
    }
    const date = beginAndEnd ? '<span class="ml-2 label ghost">' + beginAndEnd + '</span>' : '';

    const pri = '<span class="mr-2 pri-' + info.item.pri + '">' + info.item.pri + '</span>';

    let avatar = buildAvatar(info.item.assignedTo);

    const content = `
      <div class='flex items-center'>
        ${pri}
        ${statusBox}
        ${date}
        <div class='flex-1 flex justify-end'>${avatar}</div>
      </div>
    `;
    info.item.content = {html: content};
    if(kanban.performable == 1)
    {
        info.item.footer = {html: "<div class='flex'><div class='circle progress mt-3 flex-1' style='width:80%'><div class='progress-bar' style='width: " + info.item.progress + '%\'></div></div><div class="mt-2 ml-2">' + info.item.progress + '%' + '</div></div>'};
    }
}

window.renderStoryItem = function(info)
{
    let canView = false;
    if(info.item.storyType == 'epic') canView = privs.canViewEpic;
    if(info.item.storyType == 'requirement') canView = privs.canViewRequirement;
    if(info.item.storyType == 'story') canView = privs.canViewStory;

    info.item.icon       = 'product';
    info.item.titleUrl   = canView ? $.createLink(info.item.storyType ? info.item.storyType : 'story', 'view', `storyID=${info.item.fromID}`) : null;
    info.item.titleAttrs = {'class': 'card-title clip', 'title': info.item.title, 'data-toggle': 'modal', 'data-size': 'lg'};

    let statusBox = '<span class="label label-deleted">' + storyLang.deleted + '</span>';
    if(info.item.deleted == '0')
    {
        const statusText = storyLang.statusList[info.item.objectStatus] ? storyLang.statusList[info.item.objectStatus] : info.item.objectStatus;
        statusBox = '<span class="label label-' + info.item.objectStatus + '">' + statusText + '</span>';
    }

    let stageBox = '';
    if(info.item.stage)
    {
        const stageText = storyLang.stageList[info.item.stage] ? storyLang.stageList[info.item.stage] : info.item.stage;
        stageBox = '<span class="label ghost ml-1">' + stageText + '</span>';
    }

    const pri = '<span class="mr-2 pri-' + info.item.pri + '">' + info.item.pri + '</span>';

    let avatar = buildAvatar(info.item.assignedTo);

    const content = `
      <div class='flex items-center'>
        ${pri}
        ${statusBox}
        <div class='flex-1 flex justify-end'>
          ${stageBox}
          ${avatar}
        </div>
      </div>
    `;
    info.item.content = {html: content};
}

window.renderBugItem = function(info)
{
    info.item.icon       = 'bug';
    info.item.titleUrl   = privs.canViewBug ? $.createLink('bug', 'view', `bugID=${info.item.fromID}`) : null;
    info.item.titleAttrs = {'class': 'card-title clip', 'title': info.item.title, 'data-toggle': 'modal', 'data-size': 'lg'};

    let statusBox = '<span class="label label-deleted">' + bugLang.deleted + '</span>';
    if(info.item.deleted == '0')
    {
        const statusText = bugLang.statusList[info.item.objectStatus] ? bugLang.statusList[info.item.objectStatus] : info.item.objectStatus;
        statusBox = '<span class="label label-' + info.item.objectStatus + '">' + statusText + '</span>';
    }

    const pri = '<span class="mr-2 pri-' + info.item.pri + '">' + info.item.pri + '</span>';

    let avatar = buildAvatar(info.item.assignedTo);

    const content = `
      <div class='flex items-center'>
        ${pri}
        ${statusBox}
        <div class='flex-1 flex justify-end'>${avatar}</div>
      </div>
    `;
    info.item.content = {html: content};
}

window.renderTicketItem = function(info)
{
    info.item.icon       = 'ticket';
    info.item.titleUrl   = privs.canViewTicket ? $.createLink('ticket', 'view', `id=${info.item.fromID}`) : '';
    info.item.titleAttrs = {'class': 'card-title clip', 'title': info.item.title};

    let statusBox = '<span class="label label-deleted">' + ticketLang.deleted + '</span>';
    if(info.item.deleted == '0') statusBox = '<span class="label label-' + info.item.objectStatus + '">' + ticketLang.statusList[info.item.objectStatus] + '</span>';

    const date = info.item.deadline && info.item.deadline != '0000-00-00' ? '<span class="ml-2 label gray-pale">' + info.item.deadline.slice(5) + ' ' + cardLang.deadlineAB + '</span>' : '';

    let avatar = buildAvatar(info.item.assignedTo);
    const content = `
      <div class='flex items-center'>
        ${statusBox}
        ${date}
        <div class='flex-1 flex justify-end'>${avatar}</div>
      </div>
    `;
    info.item.content = {html: content};
}

function buildAvatar(account)
{
    let avatar = '';
    if(typeof account != 'undefined' && typeof userList[account] != 'undefined')
    {
        const user       = userList[account];
        const assignedTo = user.realname;
        const userAvatar = user.avatar ? "<img src='" + user.avatar + "' />" : assignedTo.substr(0, 1).toUpperCase();

        avatar = "<span class='avatar rounded-full size-xs ml-1 primary' title=" + assignedTo + '>' + userAvatar + '</span>';
    }
    return avatar;
}

function renderAvatar(avatarList)
{
    if(avatarList.length == 0)
    {
        return '<div class="avatar rounded-full size-xs ml-1 primary" title="' + cardLang.noAssigned + '" style="background: #ccc"><i class="icon icon-person"></i></div>';
    }

    let assignees = '<div class="avatar-group size-sm">';
    let count     = 0;
    for(let avatar of avatarList)
    {
        if(count > 2) break;
        assignees += `<div class="avatar rounded-full size-xs ml-1 primary" style="font-size: .5rem">${avatar}</div>`;
        count ++;
    }

    if(count > 2) assignees += '<div class="avatar circle size-xs gray-pale">...</div>';
    assignees += '</div>';

    return assignees;
}

window.getItemActions = function(item)
{
    if(!privs['canModify']) return [];
    return [{
        type: 'dropdown',
        icon: 'ellipsis-v',
        caret: false,
        items: buildCardActions(item),
    }];
}

window.buildCardActions = function(item)
{
    let actions = [];

    if(item.actionList.includes('editCard') && item.fromType == '')   actions.push({text: kanbanLang.editCard, url: $.createLink('kanban', 'editCard', `id=${item.id}`), 'data-toggle': 'modal', 'icon': 'edit'});
    if(item.actionList.includes('deleteCard')) actions.push({text:  item.fromType == '' ? kanbanLang.deleteCard : kanbanLang.removeCard, url: $.createLink('kanban', 'deleteCard', `id=${item.id}`), 'data-confirm': item.fromType == '' ? cardLang.confirmDelete : cardLang.confirmRemove, 'innerClass': 'ajax-submit', 'icon': 'trash'});

    if(kanban.performable == 1 && item.fromType == '')
    {
        if(item.status == 'done')
        {
            if(item.actionList.includes('activateCard')) actions.push({text: kanbanLang.activateCard, url: $.createLink('kanban', 'activateCard', `id=${item.id}`), 'icon': 'magic', 'data-toggle': 'modal'});
        }
        else
        {
            if(item.actionList.includes('finishCard')) actions.push({text: kanbanLang.finishCard, url: $.createLink('kanban', 'finishCard', `id=${item.id}`), 'icon': 'checked', 'innerClass': 'ajax-submit'});
        }
    }

    if(kanban.archived == '1' && item.actionList.includes('archiveCard')) actions.push({text: kanbanLang.archiveCard, url: $.createLink('kanban', 'archiveCard', `id=${item.id}`), 'icon': 'card-archive', 'data-confirm': cardLang.confirmArchive, 'innerClass': 'ajax-submit'});

    /* Append divider. */
    const editCardAction    = (item.actionList.includes('editCard') && item.fromType == '') ? true : false;
    const deleteCardAction  = item.actionList.includes('deleteCard');
    const archiveCardAction = (item.actionList.includes('archiveCard') && kanban.archived == '1') ? true : false;

    const performable  = kanban.performable == 1 ? true : false;

    const moveCardAction     = item.actionList.includes('moveCard');
    const setCardColorAction = item.actionList.includes('setCardColor');

    const basicActions = (editCardAction || deleteCardAction || archiveCardAction) ? true : false;
    const otherActions = (moveCardAction || setCardColorAction) ? true : false;

    if((performable || basicActions) && otherActions) actions.push({type: 'divider'});

    if(item.actionList.includes('moveCard')) actions.push({text: kanbanLang.moveCard, url: $.createLink('kanban', 'moveCard', `cardID=${item.id}&fromColID=0&toColID=0&fromLaneID=0&toLaneID=0&kanbanID=${kanbanID}&showModal=true`), 'data-toggle': 'modal', 'icon': 'move', 'data-size': 'sm'});

    if(item.actionList.includes('setCardColor'))
    {
        actions.push({text: kanbanLang.cardColor, 'icon': 'color', items: buildColorItems(item)});
    }

    return actions;
}

window.buildColorItems = function(card)
{
    let items = [];

    for (let index in colorList)
    {
        let color = colorList[index];
        let icon  = (card.color == color) || (!card.color && color == '#fff') ? "<i class='icon icon-check ml-1' style='position: relative; right: 3px'></i>" : '';
        items.push({text: {html: `<div class="colorbox" onclick="changCardColor('${card.id}', '${color}');"><div class='cardcolor' style='background:${color}'></div>` + cardLang.colorList[color] + ' ' + icon + '</div>'}});
    }

    return items;
}

window.changCardColor = function(cardID, color)
{
    color = color.replace('#', '');
    $.ajaxSubmit({url: $.createLink('kanban', 'setCardColor', 'cardID=' + cardID + '&color=' + color + '&kanbanID=' + kanbanID)});
}

window.canDrop = function(dragInfo, dropInfo)
{
    if(!dragInfo || $.getFullscreenElement()) return false;

    const column = this.getCol(dropInfo.col);
    const lane   = this.getLane(dropInfo.lane);
    if(!column || !lane) return false;

    return true;
}

window.onDrop = function(changes, dropInfo)
{
    if(!dropInfo || !privs['canMoveCard']) return false;

    const item     = dropInfo['drag']['item'];
    const toColID  = dropInfo['drop']['col']
    const toLaneID = dropInfo['drop']['lane']

    /* 卡片仍在同一列内移动时，该列的在制品数量不变，无需校核在制品数量。 */
    const sameCol = item.col == toColID;

    let url     = '';
    let options = {};
    if(sameCol && item.lane == toLaneID)
    {
        let sortList = '';
        for(let i = 0; i < dropInfo['data']['list'].length; i++) sortList += dropInfo['data']['list'][i] + ',';
        url = $.createLink('kanban', 'sortCard', `kanbanID=${kanbanID}&laneID=${toLaneID}&columnID=${toColID}&cards=${sortList}`);
    }
    else
    {
        if(!sameCol)
        {
            /* 在制品数量已达上限的看板列不允许拖入卡片。 */
            const toCol = this.getCol(toColID);
            if(toCol && isWIPLimitReached(toCol))
            {
                zui.Messager.show({type: 'danger', message: kanbanLang.limitExceededTip.replace('%s', toCol.limit), timeout: 1000});
                return false;
            }

            /* 先在前端记录本次移动造成的卡片数量变化，服务端返回前按最新数量校验后续拖动，避免拖动太快时卡片放超在制品数量。 */
            changePendingCardMoves(toColID, item.column, 1);

            /* 无论成功失败，请求结束后看板数据都会重新加载，届时去掉本次记录的数量变化。 */
            const clearPendingMoves = () => changePendingCardMoves(toColID, item.column, -1);
            options = {onSuccess: clearPendingMoves, onFail: clearPendingMoves};
        }

        url = $.createLink('kanban', 'moveCard', `cardID=${item.id}&fromColID=${item.column}&toColID=${toColID}&fromLaneID=${item.lane}&toLaneID=${toLaneID}&kanbanID=${kanbanID}`);
    }

    $.ajaxSubmit(Object.assign({url}, options));
}

window.clickRegionMenu = function(event)
{
    $('.regionMenu li').removeClass('active');
    $(event.target).closest('li').addClass('active');

    const regionID = $(event.target).closest('li').data('region');
    const url      = $.createLink('kanban', 'view', 'kanbanID=' + kanbanID + '&regionID=' + regionID);
    loadPartial(url, '#kanbanList');
}

function formatDate(inputDate)
{
    const date = new Date(inputDate);
    const formattedDate = `${(date.getMonth() + 1).toString().padStart(2, '0')}/${date.getDate().toString().padStart(2, '0')}`;

    return formattedDate;
}

window.loadMore = function(type, regionID)
{
    const method   = 'viewArchived' + type;
    const selector = '#archived' + type + 's';
    const link     = $.createLink('kanban', method, 'regionID=' + regionID);
    $(selector).load(link, function()
    {
        const height  = $(window).height() - $('#header').height();
        $(selector + ' .panel').css('height', height);
    });
}

window.sortItems = function(event)
{
    const title      = $(event.target).closest('a').text();
    const objectType = $(event.target).closest('a').data('type');
    const objectID   = $(event.target).closest('a').data('id');
    const regionID   = $(event.target).closest('a').data('region');
    const url = $.createLink('kanban', 'ajaxGetSortItems', 'objectType=' + objectType + '&objectID=' + objectID);

    $.getJSON(url, function(items)
    {
        zui.Modal.sortView({
            title,
            items,
        }).then(orders => {
            if(orders)
            {
                if(objectType == 'region') link = $.createLink('kanban', 'sortRegion', 'regions=' + orders);
                if(objectType == 'column') link = $.createLink('kanban', 'sortColumn', 'regionID=' + regionID + '&columns=' + orders);
                if(objectType == 'lane')   link = $.createLink('kanban', 'sortLane',   'regionID=' + regionID + '&lanes=' + orders);
                $.getJSON(link, function()
                {
                    loadCurrentPage();
                });
            }
        });
    });
}
