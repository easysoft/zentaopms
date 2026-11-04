window.initZinEditor = async function(component, attrs)
{
    await window.loadZenEditor('zeneditor');
    if(component.destroyed) return;

    await component.$.init();
    if(component.destroyed) return;

    /* Keep the form name and legacy options on the underlying custom element. */
    const $editor = component.$.$editor;
    Object.entries(attrs).forEach(([name, value]) => {
        if(value === undefined || value === null) return;
        $editor.attr(name.replace(/([a-z])([A-Z])/g, '$1-$2').toLowerCase(), typeof value === 'boolean' ? String(value) : value);
    });
};

function showTemplateSaveModal(editor, type, templateEmptyHint)
{
    $('zen-editor[name="' + editor + '"]')[0].getHTML().then((content) => {
        content = content.replace(/<p><\/p>$/, '');
        if(!content)
        {
            zui.Modal.alert(templateEmptyHint);
            return false;
        }
        else
        {
            zui.Modal.open({url: $.createLink('user', 'ajaxSaveTemplate', 'editor=' + editor + '&type=' + type), size: 'sm', key: 'template', id: 'template'});
        }
    });
}

window.applyTemplate = function(editor, content)
{
    $('zen-editor[name="' + editor + '"]')[0].setHTML(content);
}

window.deleteTemplate = function(templateID)
{
    const {confirmDeleteTemplate} = $('[z-use-zeneditor]').zui('zeneditor').options.langData;
    zui.Modal.confirm(confirmDeleteTemplate).then((result) => {
        if(result) $.ajaxSubmit({url: $.createLink('user', 'ajaxDeleteTemplate', 'id=' + templateID)});
    });
}

function getZenEditorExtensions(mentionsSetting)
{
    if(mentionsSetting === true) mentionsSetting = {};
    if(typeof mentionsSetting === 'string') mentionsSetting = zui.evalValue(mentionsSetting);
    if(Array.isArray(mentionsSetting)) mentionsSetting = {mentions: mentionsSetting};
    if(!mentionsSetting.mentions)
    {
        mentionsSetting.mentions = async (props) =>
        {
            const mentions = await zui.fetchData($.createLink('user', 'ajaxGetItems', `params=noclosed,nodeleted`), [], {method: 'POST', data: {search: props.query, maxCount: 10}});
            return mentions;
        };
    }
    return [zui.ZenEditor.Component.createMentionExtension('suggestions', {'@': mentionsSetting.mentions}, mentionsSetting.mentionOptions, mentionsSetting.suggestionsOptions, mentionsSetting.onSelect || ((item) => {
        const lastMentions = zui.store.get('recentUserMentions', []);
        const oldIndex = lastMentions.findIndex(mention => mention.value === item.value);
        if(oldIndex === 0) return;

        if(oldIndex !== -1) lastMentions.splice(oldIndex, 1);
        lastMentions.unshift({...item, _date: Date.now()});
        while(lastMentions.length > 10) lastMentions.pop();
        zui.store.set('recentUserMentions', lastMentions);
    }))];
}

window.loadZenEditor = function(src)
{
    /* Monaco exposes an AMD loader globally; keep ZenEditor on its UMD/global path while loading. */
    const amd = window.define && window.define.amd;
    if(amd) window.define.amd = false;
    const restoreAmd = () => {if(amd) window.define.amd = amd;};

    return $.getLib(src, {type: 'module'}).then(
        () =>
        {
            restoreAmd();
            document.body.dataset.loadedEditor = true;
            return true;
        },
        error =>
        {
            restoreAmd();
            throw error;
        }
    );
};

async function handleAICommandInZenEditor(ele, command)
{
    const editor = $(ele).zui('zeneditor').$;
    if(!editor) return;

    let content = editor.getSelectedContent('markdown');
    const selected = content !== undefined && content.trim()?.length;
    if(!selected) content = editor.getContent('markdown');
    if(!content?.trim().length) return;
    const result = await window.top.processTextWithAI(content, command.key);
    if(typeof result !== 'string' || !result.trim()) return;
    if(command.edit === 'replace')
    {
        if(selected) editor.replaceSelection(result, 'markdown');
        else         editor.replaceAll(result, 'markdown');
    }
    else if(command.edit === 'insertAfter')
    {
        editor.insertContent(result, selected ? 'cursorAfter' : 'after', 'markdown');
    }
}

function getAICommandItems(ele)
{
    const items = window.top.zaiLang.processTextCommands.map(command => ({text: command.text, onClick: handleAICommandInZenEditor.bind(null, ele, command)}));
    return items;
}

window.setZenEditorOptions = function(ele, options)
{
    const {mentions, name, aiCommands, extraToolbar, extensions, templateType, langData} = options;
    const aiEnable = aiCommands && window.top.zai && window.top.processTextWithAI && window.top.zaiLang.processTextCommands?.length;
    return $.extend({}, options, {
        extraToolbar: [
            ...(aiEnable ? [
                {icon: 'sparkles', hint: 'AI', items: getAICommandItems(ele)},
            ] : []),
            ...(Array.isArray(extraToolbar) ? Array.from(extraToolbar) : []),
            ...(templateType ? [
                {type: 'space'},
                {text: langData.saveTemplate, onClick: showTemplateSaveModal.bind(null, name, templateType, langData.templateEmpty)},
                {type: 'dropdown', text: langData.applyTemplate, items: {url: $.createLink('user', 'ajaxGetTemplates', `editor=${name}&type=${templateType}`)}},
            ] : []),
        ],
        extensions: [
            ...(Array.isArray(extensions) ? extensions : []),
            ...(mentions ? getZenEditorExtensions(mentions) : []),
        ]
    });
};
