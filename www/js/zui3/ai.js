window.checkZAIPanel = async function(showMessage)
{
    const zaiPanel = zui.AIPanel.shared;
    const store = zaiPanel ? zaiPanel.store : null;
    if(!store || !store.isConfigOK())
    {
        if(showMessage) zui.Modal.alert((store ? store.error : '') || {content: {html: zaiLang.zaiConfigNotValid}});
        return;
    }
    await store.waitInited();
    if(!store.ok)
    {
        if(showMessage) zui.Modal.alert((store ? store.error : '') || {content: {html: zaiLang.unauthorizedError}});
        return;
    }
    return zaiPanel;
};

window.openPageForm = function(url, data, callback)
{
    if(getBatchEditContextID(url) !== null) return dispatchBatchEditResult(url, data, callback);
    if(data && typeof data === 'object' && !Array.isArray(data))
    {
        const keys = Object.keys(data);
        if(keys.length === 1 && Array.isArray(data[keys[0]])) data = data[keys[0]];
    }

    return new Promise((resolve, reject) => {
        localStorage.setItem('aiResult', JSON.stringify(data));
        const openedApp = openUrl(url);
        if(!openedApp) return;
        let updateTimer = 0;
        const tryUpdateForm = () =>
        {
            if(updateTimer) clearTimeout(updateTimer);
            updateTimer = setTimeout(() =>
            {
                try
                {
                    if(data)
                    {
                        const iframe = openedApp.iframe;
                        iframe.contentWindow.applyFormData(data);
                    }
                    callback && callback(openedApp);
                    resolve(openedApp);
                } catch (error) {reject(error)}
            }, 2000);
        };
        openedApp.$app.one('updateapp.apps updatepage.app', tryUpdateForm);
        setTimeout(() => openedApp.$app.off('updateapp.apps', tryUpdateForm), 5000);
    });
}

window.openPageForm.supportsBatchEditContext = true;

/** 读取可持久化的批量结果身份；历史结果失效时不得退回普通表单。 */
function getBatchEditContextID(url)
{
    try {return new URL(url, window.location.href).searchParams.get('__aiBatchEdit');}
    catch(error) {return null;}
}

/** 按结果身份分派回填，避免跨页面或跨次生成复用快照。 */
function dispatchBatchEditResult(url, data, callback, host = window.parent)
{
    const applier = host.aiBatchEditContexts?.get(getBatchEditContextID(url));
    if(applier) return applier(url, data, callback);
    const lang = host.zaiLang || {};
    zui.Messager.fail(lang.batchEditExpired || 'This batch edit result has expired. Generate a new result on the original page.');
    return Promise.resolve({applied: [], skipped: [{reason: 'expired'}], failed: [], status: 'none'});
}

/** 创建逐字段应用报告，过滤与实际写入分别记录。 */
function createBatchEditReport(initial)
{
    return {applied: [], skipped: [...(initial?.skipped || [])], failed: [], status: 'none'};
}

/** 区分未确认选项与已确认但无效的值。 */
function getBatchEditValueError(value, constraint)
{
    return constraint?.optionsComplete === false && normalizeBatchEditValue(value, {...constraint, options: undefined}) !== undefined ? 'unconfirmedOption' : 'invalidValue';
}

window.getPromptFormConfig = function(fields, extraConfig)
{
    if(!Array.isArray(fields) || !fields.length) return;
    const typeMap    = {radio: 'picker', checkbox: 'multiPicker', text: 'input'};
    const properties = fields.reduce((properties, field, index) =>
    {
        field.code = `field-${field.id}`;
        properties[field.code] = {
            type       : 'string',
            widget     : typeMap[field.type] || field.type,
            title      : field.name,
            placeholder: field.placeholder,
            order      : index,
            required   : field.required && field.required !== '0',
            props      : zui.isNotEmptyString(field.options) ? {items: field.options.split(',').map(x => ({text: x, value: x}))}: undefined
        };
        return properties;
    }, {});
    return $.extend(
    {
        schema: {type: 'object', properties: properties},
        prompt: (data) => fields.map(x => `* ${x.name}: ${data[x.code] || ''}`).join('\n')
    }, extraConfig);
}

window.getAgentCreatingOptions = function(info, langData, viewType = 'chat')
{
    langData = langData || zui.AIPanel.shared.options.langData || {};

    const isCoding     = info.targetForm === 'coding';
    const noTargetForm = !info.targetForm || info.targetForm === 'empty.empty' || isCoding;
    const toolName     = `zentao_tool_${info.promptID}`;
    const promptToolName = viewType === 'coding' ? `zui_${toolName}` : toolName;
    const klibs        = (info.knowledgeLib ? info.knowledgeLib.split(',') : []).map(id => id.trim()).filter(Boolean);
    const formConfig   = getPromptFormConfig(info.fields, info.formConfig);
    const agentTool    = noTargetForm ? null : {
        name       : toolName,
        displayName: info.name,
        description: info.name,
        parameters :
        {
            type: 'object',
            properties:
            {
                data:     info.schema,
                title:    {type: 'string', description: langData.promptResultTitle},
                summary:  {type: 'string', description: langData.agentResultSummary},
            },
            required: ['data', 'summary'],
        },
    };
    const agentSchemaProps = info.schema && info.schema.properties ? info.schema.properties : null;
    const agentLabelMap = {};
    if(agentSchemaProps)
    {
        Object.keys(agentSchemaProps).forEach(function(key)
        {
            const desc = agentSchemaProps[key].title || agentSchemaProps[key].description;
            if(desc && desc !== key) agentLabelMap[desc] = key;
        });
    }
    const tools = noTargetForm ? [] : [{
        ...agentTool,
        fn: (response) => {
            const rawData = response.data;
            const result = rawData && typeof rawData === 'object' && !Array.isArray(rawData)
                ? Object.fromEntries(
                    Object.entries(rawData)
                        .map(function(entry)
                        {
                            const key       = entry[0], val = entry[1];
                            const mappedKey = agentLabelMap[key] || key;
                            if(mappedKey !== key && rawData[mappedKey] !== undefined) return null;
                            return [mappedKey, val];
                        })
                        .filter(Boolean)
                )
                : rawData;
            const targetForm = info.targetForm;
            if(!targetForm) return {result: result};

            let normalizedProps = info.dataPropNames;
            const objType = info.objectType;
            if(result && typeof result === 'object' && !Array.isArray(result) && normalizedProps)
            {
                const typeProps = normalizedProps[objType] || normalizedProps;
                const engNames = {};
                Object.keys(result).forEach(function(k)
                {
                    engNames[k] = (typeProps && typeProps[k] !== undefined) ? typeProps[k] : k;
                });
                if(typeof typeProps === 'object')
                {
                    Object.keys(typeProps).forEach(function(k)
                    {
                        if(engNames[k] === undefined) engNames[k] = typeProps[k];
                    });
                }
                if(normalizedProps[objType])
                {
                    normalizedProps = {};
                    normalizedProps[objType] = engNames;
                }
                else normalizedProps = engNames;
            }
            const taskResult =
            {
                agentID       : info.promptID,
                id            : `zentao-agent-result-${info.promptID}`,
                tool          : agentTool,
                title         : response.title,
                result        : response,
                formLocation  : info.formLocation,
                targetFormName: info.targetFormName,
                targetForm    : info.targetForm,
                objectID      : info.objectID,
                objectType    : info.objectType,
                objectData    : info.objectData || info.object,
                objectProps   : normalizedProps,
                actions: info.promptAudit ? [{
                    text         : langData.goTesting,
                    url          : $.createLink('ai', 'promptAudit', `promptId=${info.promptID}&objectId=${info.objectID || 0}`),
                    type         : 'primary-pale',
                    'data-toggle': 'modal',
                }] : [],
            };
            const message =
            {
                role: 'user',
                content: [info.name + zui.formatString(langData.processedDataResult, {data: JSON.stringify(result)}), zui.formatString(langData.promptResultReturn, {formName: info.targetFormName})].join('\n\n'),
                custom_data: {taskResults: [taskResult], asRole: 'assistant'},
            };
            return {message: message, noTools: true};
        },
    }];

    return {
        title    : info.name,
        type     : 'agent',
        model    : info.model,
        agent    : isCoding ? ['aui', 'zentao-api', 'coder'] : ['aui', 'zentao-api'],
        tools    : tools,
        prompt   : [
            info.role,
            zui.formatString(langData.processDataPrefix, {data: info.dataPrompt}),
            noTargetForm ? null : zui.formatString(langData.promptExtraLimit, {toolName: promptToolName}),
        ].filter(Boolean).join('\n\n'),
        form     : formConfig,
        memories : klibs.length ? [{collections: klibs.map(id => `zentao:${id}`)}] : undefined,
        skills   : Array.isArray(info.skills) && info.skills.length ? info.skills : undefined,
    };
};

const zentaoCodingWorkspaceRequests = new WeakMap();

function getZentaoCodingIdentity(store)
{
    const {baseUrl, appID, userID, codingAgent} = store.context;
    return [baseUrl, appID, userID, codingAgent];
}

async function ensureZentaoCodingWorkspace(store, agentID, scope, scopeName, langData, identity)
{
    const types = ['product', 'project', 'execution'];
    const ids = types.map(type =>
    {
        const value = scope && scope[type];
        const id = typeof value === 'number' || (typeof value === 'string' && /^\d+$/.test(value.trim())) ? Number(value) : 0;
        return Number.isSafeInteger(id) && id > 0 ? id : 0;
    });
    const scopeIndex = ids.findIndex(Boolean);
    if(scopeIndex < 0) return;
    if(typeof store.ensureAgentsWorkspace !== 'function') throw new Error(langData.codingUnavailable);

    let pending = zentaoCodingWorkspaceRequests.get(store);
    if(!pending || !identity.every((value, index) => value === pending.identity[index]))
    {
        pending = {identity: identity, requests: new Map()};
        zentaoCodingWorkspaceRequests.set(store, pending);
    }

    const key = JSON.stringify([agentID, ...ids]);
    let request = pending.requests.get(key);
    if(!request)
    {
        const labels = [langData.codingWorkspaceProduct, langData.codingWorkspaceProject, langData.codingWorkspaceExecution];
        const scopeLabel = zui.formatString(labels[scopeIndex], {id: ids[scopeIndex]});
        const ensureCustomData = {zentao_product: ids[0], zentao_project: ids[1], zentao_execution: ids[2], zentao_auto_create: true};
        request = store.ensureAgentsWorkspace({
            name: [scopeLabel, scopeName].filter(Boolean).join(' '),
            agentID: agentID,
            ensureCustomData: ensureCustomData,
        });
        pending.requests.set(key, request);
    }

    try
    {
        const workspace = await request;
        if(!workspace || !workspace.id || workspace.agent_id !== agentID || workspace.status === 'deleted') throw new Error(langData.codingWorkspaceUnavailable);
        return workspace;
    }
    finally
    {
        if(pending.requests.get(key) === request) pending.requests.delete(key);
    }
}

/** Prepare a coding session without opening a view or creating a draft. */
window.prepareZentaoCoding = async function(info, codingOptions = {}, panel = zui.AIPanel.shared)
{
    const store = panel?.store;
    const langData = panel?.options?.langData || {};
    if(!store || typeof store.createCodingDraft !== 'function' || typeof store.getInfo !== 'function') throw new Error(langData.codingUnavailable);

    /* Collect references in ZenTao before passing generic customData to the coding UI. */
    const creating = getAgentCreatingOptions({
        ...info,
        fields: Array.isArray(info.fields) ? info.fields.map(field => ({...field})) : info.fields,
    }, langData, 'coding');
    const memories = [...creating.memories || []];
    const vectorProvider = store.reactions?.getContextProvider('vectorizedData');
    if(store.globalMemory && Array.isArray(vectorProvider?.items))
    {
        const userPrompt = String(info.purpose || '');
        vectorProvider.items.forEach(item =>
        {
            if(item.data?.memory && item.generate?.({userPrompt})) memories.push(item.data.memory);
        });
    }
    const references = collectZentaoKnowledgeReferences(memories, creating.customData?.ztklibs);
    if(references.invalid) throw new Error(langData.knowledgeReferencesInvalid);
    const hasKnowledge = Object.keys(references.knowledgeLibs).length > 0;

    const identity = getZentaoCodingIdentity(store);
    const checkIdentity = () =>
    {
        const current = getZentaoCodingIdentity(store);
        if(zui.AIPanel.shared !== panel || panel.store !== store || !identity.every((value, index) => value === current[index])) throw new Error(langData.codingContextChanged);
    };
    checkIdentity();
    await store.getInfo();
    checkIdentity();
    if(store.apiVersion !== 'v1/zai') throw new Error(langData.codingUnavailable);
    if(hasKnowledge && store.supportsCodingCustomData !== true) throw new Error(langData.codingKnowledgeUnavailable);

    /* Runtime options cannot override the server-provided business context. */
    const coding = {};
    ['codingAgentID', 'model', 'mode', 'planMode', 'primaryRepoKey', 'formData'].forEach(key =>
    {
        if(codingOptions && codingOptions[key] !== undefined) coding[key] = codingOptions[key];
    });
    const agentID = coding.codingAgentID || await store.getCodingAgentID();
    checkIdentity();
    if(!agentID) throw new Error(langData.codingAgentUnavailable);

    if(coding.mode === undefined)
    {
        const catalog = await store.getCodingModes(agentID);
        checkIdentity();
        const autoReview = catalog.modes.find(mode => mode.label === 'Auto-review');
        if(autoReview) coding.mode = autoReview.id;
    }

    const workspace = await ensureZentaoCodingWorkspace(store, agentID, info.scope, info.scopeName, langData, identity);
    checkIdentity();
    coding.codingAgentID = workspace ? workspace.agent_id : agentID;
    if(workspace) coding.workspaceID = workspace.id;
    coding.title  = creating.title;
    coding.prompt = creating.prompt;
    coding.tools  = creating.tools;
    coding.form   = creating.form;
    coding.agents = ['aui', 'zentao-api', 'coder'];
    if(hasKnowledge)
    {
        coding.customData = {...creating.customData, ztklibs: references.knowledgeLibs};
        coding.agents.push('zentao-knowledge');
        coding.prompt = [coding.prompt, getZentaoKnowledgePrompt(references.knowledgeLibs, langData, true)].filter(Boolean).join('\n\n');
    }
    return {coding, store, panel, checkIdentity};
};

/** The agent type selects coding automatically; testing always uses ordinary chat. */
window.executeZentaoPrompt = async function(info, testingMode, options)
{
    testingMode = testingMode && testingMode !== '0';
    const zaiPanel = await checkZAIPanel(true);
    if(!zaiPanel) return;

    options = options || {};
    let popupOptions;
    if(info.type === 'coding' && !testingMode)
    {
        const langData = zaiPanel.options.langData || {};
        try
        {
            const {coding} = await window.prepareZentaoCoding(info, options.coding, zaiPanel);
            popupOptions = {
                viewType       : 'coding',
                width          : info.content ? 800 : 600,
                postMessage    : String(info.purpose || ''),
                coding         : coding,
                onCreateSession: options.onCreateSession,
                onClose        : options.onClose,
            };
            const popup = zaiPanel.openPopup(popupOptions);
            await new Promise(resolve => requestAnimationFrame(resolve));
            return popup;
        }
        catch(error)
        {
            zui.Messager.fail(error && error.message ? error.message : langData.codingStartFailed);
            return;
        }
    }
    else
    {
        const creatingChat = getAgentCreatingOptions(info);
        if(testingMode) delete creatingChat.agent;
        popupOptions = {
            id         : 'zentao-prompt-popoup',
            viewType   : 'chat',
            width      : info.content ? 800 : 600,
            postMessage: {content: [{role: 'user', content: info.purpose, custom_data: {invisible: true}}]},
            creatingChat,
            onClose    : options.onClose,
        };
    }
    const popup = zaiPanel.openPopup(popupOptions);
    await new Promise(resolve => requestAnimationFrame(resolve));
    return popup;
};

/** 按单元格的真实类型归一结果；返回 undefined 表示该值不能写入。 */
function normalizeBatchEditValue(value, constraint)
{
    if(!constraint) return undefined;
    const scalar = item => typeof item === 'string' || (typeof item === 'number' && Number.isFinite(item));
    if(Array.isArray(value))
    {
        if(!constraint.multiple || !value.every(scalar)) return undefined;
        value = value.join(constraint.splitter || ',');
    }
    if(!scalar(value)) return undefined;
    value = String(value);
    if(!value && constraint.required) return undefined;
    if(constraint.controlType === 'effortInput' && (value.trim() === '' || !Number.isFinite(Number(value)) || Number(value) < 0)) return undefined;
    if(Array.isArray(constraint.options))
    {
        const values = value === '' ? [] : constraint.multiple ? value.split(constraint.splitter || ',') : [value];
        if(constraint.maxItems && values.length > constraint.maxItems) return undefined;
        if(values.some(item => !constraint.options.some(option => option.value === item && !option.disabled))) return undefined;
    }
    return value;
}

/** 构建批量编辑的字段定义和模型输入。 */
function buildBatchEditPrompt(formSchema, allowedFields, fieldLabels, langData)
{
    const batchEdit = formSchema.batchEdit;
    const skipFields = new Set(['uid', 'token', 'referrer', 'fileList', 'contactList', 'color']);
    const hasWhitelist = Array.isArray(allowedFields) && allowedFields.length > 0;
    const fields = Object.values(formSchema.fields || {}).filter(field => field.name && !skipFields.has(field.name) && (!hasWhitelist || allowedFields.includes(field.name)));
    const editable = new Set(batchEdit.rows.flatMap(row => row.editableFields));
    const labelToName = Object.fromEntries(fields.filter(field => field.label && field.label !== field.name).map(field => [field.label, field.name]));
    const properties = Object.fromEntries(fields.filter(field => editable.has(field.name)).map(field =>
    {
        const property = {type: 'string', description: (fieldLabels && fieldLabels[field.name]) || field.label || field.name};
        const constraints = batchEdit.rows.filter(row => row.editableFields.includes(field.name)).map(row => row.constraints[field.name]);
        if(constraints.every(constraint => constraint && !constraint.multiple && constraint.optionsComplete))
        {
            const values = constraints.flatMap(constraint => constraint.options.filter(option => !option.disabled).map(option => option.value));
            if(constraints.some(constraint => !constraint.required)) values.push('');
            if(values.length) property.enum = [...new Set(values)];
        }
        if(field.controlType === 'zenEditor' || field.controlType === 'editor') property.format = 'html';
        return [field.name, property];
    }));
    if(properties.steps && properties.expects)
    {
        const tip = langData.batchEditStepsTip || 'Keep matching numbered steps and expected results (1., 1.1., 1.2.). Preserve groups and line breaks.';
        properties.steps.description += ' ' + tip;
        properties.expects.description += ' ' + tip;
    }
    properties[batchEdit.idKey] = {type: 'string'};

    const optionSets = Object.create(null);
    const optionKeys = new Map();
    const describeConstraint = constraint =>
    {
        if(!Array.isArray(constraint.options)) return constraint;
        const key = JSON.stringify(constraint.options);
        if(!optionKeys.has(key))
        {
            const name = 'options' + optionKeys.size;
            optionKeys.set(key, name);
            optionSets[name] = constraint.options;
        }
        const {options, ...rest} = constraint;
        return {...rest, optionSet: optionKeys.get(key)};
    };
    const rows = batchEdit.rows.map(row => ({
        ...Object.fromEntries(fields.filter(field => field.name !== batchEdit.idKey && Object.prototype.hasOwnProperty.call(row.values, field.name)).map(field => [field.name, row.values[field.name]])),
        [batchEdit.idKey]: row.id,
        editableFields: row.editableFields.filter(name => Object.prototype.hasOwnProperty.call(properties, name)),
        readOnlyFields: fields.map(field => field.name).filter(name => name !== batchEdit.idKey && Object.prototype.hasOwnProperty.call(row.values, name) && !row.editableFields.includes(name)),
        constraints: Object.fromEntries(fields.filter(field => Object.prototype.hasOwnProperty.call(row.constraints, field.name)).map(field => [field.name, describeConstraint(row.constraints[field.name])])),
    }));
    const fieldDefs = fields.map(field => `- ${field.name}(${field.label || field.name}): ${field.type || field.controlType || 'input'}`).join('\n');
    const dataPrompt = [langData.formCurrentData, JSON.stringify({optionSets, rows}), langData.formFieldDefinition, fieldDefs, langData.formFillableFields, Object.keys(properties).map(name => '- ' + name).join('\n'), langData.formReturnJSONArray].filter(Boolean).join('\n');
    return {batchEdit, properties, labelToName, dataPrompt};
}

/** 按输入行标识和可编辑字段过滤批量编辑结果。 */
function normalizeBatchEditResult(data, batchEdit, properties, labelToName, report = createBatchEditReport())
{
    if(!Array.isArray(data))
    {
        report.skipped.push({reason: 'invalidResult'});
        return [];
    }
    const rowsById = new Map(batchEdit.rows.map(row => [row.id, row]));
    const seen = new Set();
    const result = [];
    for(const raw of data)
    {
        if(!raw || typeof raw !== 'object' || Array.isArray(raw))
        {
            report.skipped.push({reason: 'invalidResult'});
            continue;
        }
        const item = Object.fromEntries(Object.entries(raw).map(([key, value]) =>
        {
            const name = Object.prototype.hasOwnProperty.call(labelToName, key) ? labelToName[key] : key;
            return name !== key && raw[name] !== undefined ? null : [name, value];
        }).filter(Boolean));
        const identity = item[batchEdit.idKey];
        const id = typeof identity === 'string' || (typeof identity === 'number' && Number.isFinite(identity)) ? String(identity) : '';
        const reason = !id ? 'missingID' : !rowsById.has(id) ? 'unknownID' : seen.has(id) ? 'duplicateID' : '';
        if(reason)
        {
            report.skipped.push({id, reason});
            continue;
        }
        seen.add(id);
        const row = rowsById.get(id);
        const entries = [];
        for(const [field, value] of Object.entries(item))
        {
            if(field === batchEdit.idKey) continue;
            const editable = Object.prototype.hasOwnProperty.call(properties, field) && row.editableFields.includes(field);
            const normalized = editable ? normalizeBatchEditValue(value, row.constraints[field]) : undefined;
            if(normalized === undefined) report.skipped.push({id, field, reason: editable ? getBatchEditValueError(value, row.constraints[field]) : 'notEditable'});
            else entries.push([field, normalized]);
        }
        if(entries.length) result.push(Object.fromEntries([[batchEdit.idKey, id], ...entries]));
    }
    return result;
}

/** 使用当前批量编辑表单执行智能体。 */
async function executeBatchEditPrompt(formSchema, promptFields, allowedFields, agentRole, agentPurpose, skills, fieldLabels, execution = {})
{
    const zaiPanel = await window.parent.checkZAIPanel(true);
    if(!zaiPanel) return;

    const langData = zaiPanel.options.langData || {};
    const {batchEdit, properties, labelToName, dataPrompt} = buildBatchEditPrompt(formSchema, allowedFields, fieldLabels, langData);
    const agentToolDef = {
        name: 'submitFormData',
        displayName: langData.submitFormDisplayName,
        description: langData.submitFormDescription,
        parameters: {
            type: 'object',
            properties: {
                data: {type: 'array', items: {type: 'object', properties, required: [batchEdit.idKey]}},
                title: {type: 'string', description: langData.promptResultTitle},
                summary: {type: 'string', description: langData.agentResultSummary},
            },
            required: ['data', 'summary'],
        },
    };
    const tools = [{
        ...agentToolDef,
        fn: response =>
        {
            const report = createBatchEditReport();
            const result = normalizeBatchEditResult(response.data, batchEdit, properties, labelToName, report);
            const receivedCount = Array.isArray(response.data) ? response.data.length : 0;
            console.debug('[AI batch edit] Result rows:', receivedCount, 'valid rows:', result.length, 'filtered rows:', receivedCount - result.length);
            const formPropNames = Object.fromEntries(result.flatMap(item => Object.keys(item).map(name => [name, name])));
            const binding = execution?.createResultBinding?.(report);
            const taskResult = {
                agentID: 'zentao-api-readonly',
                id: 'zentao-agent-result-' + Date.now(),
                tool: agentToolDef,
                title: response.title,
                result: {...response, data: result},
                formLocation: window.top ? window.top.location.href : window.location.href,
                targetFormName: langData.formCurrentTarget,
                targetForm: 'current',
                objectID: 0,
                objectType: 'form',
                objectData: result,
                objectProps: {form: formPropNames},
                actions: binding ? [] : false,
                ...binding,
            };
            return {
                message: {
                    role: 'user',
                    content: [langData.formResultGenerated, JSON.stringify(result), zui.formatString(langData.promptResultReturn, {formName: langData.formCurrentTarget})].join('\n\n'),
                    custom_data: {taskResults: [taskResult], asRole: 'assistant'},
                },
                noTools: true,
            };
        },
    }];
    const popupOptions = {
        id: 'zentao-prompt-popup',
        viewType: 'chat',
        width: 600,
        postMessage: {content: [{role: 'user', content: agentPurpose || langData.formFillUserMessage, custom_data: {invisible: true}}]},
        creatingChat: {
            agent: 'zentao-api-readonly',
            title: langData.formFillTitle,
            type: 'agent',
            prompt: [agentRole || langData.formFillTitle, zui.formatString(langData.processDataPrefix, {data: dataPrompt})].filter(Boolean).join('\n\n'),
            tools,
            form: getPromptFormConfig(promptFields, {title: langData.formFillTitle, submitBtnText: langData.submitFormDisplayName}),
            skills: Array.isArray(skills) && skills.length ? skills : undefined,
        },
    };
    const popup = zaiPanel.openPopup(popupOptions);
    await new Promise(resolve => requestAnimationFrame(resolve));
    return popup;
}

/**
 * 执行通用表单智能体（同步流程）。
 * 收集当前表单结构和值，构建 schema 和 prompt，打开 AI Panel 供 LLM 填充。
 * 支持单个表单（type: object）和批量表单（type: array）。
 *
 * @param {Object}  formSchema     - 表单结构和当前值
 * @param {Object}  contextIDs     - 上下文字段 ID 映射
 * @param {number}  promptID       - 智能体 ID
 * @param {Array}   promptFields   - 自定义输入字段列表
 * @param {Array}   allowedFields  - 可操作字段白名单
 * @param {string}  agentRole      - 智能体角色描述
 * @param {string}  agentPurpose   - 智能体目的描述
 * @param {boolean} isBatch        - 是否为批量表单
 * @param {Array}   skills         - ZAI skillID UUID 列表
 * @param {Object}  fieldLabels    - 模块标准字段标签映射
 * @param {Object}  execution      - 批量编辑结果绑定配置（可选）
 */
window.executeUniversalPromptWithZentaoAPI = async function(formSchema, contextIDs, promptID, promptFields, allowedFields, agentRole, agentPurpose, isBatch, skills, fieldLabels, execution)
{
    if(isBatch && formSchema?.batchEdit) return executeBatchEditPrompt(formSchema, promptFields, allowedFields, agentRole, agentPurpose, skills, fieldLabels, execution);

    const zaiPanel = await checkZAIPanel(true);
    if(!zaiPanel) return;

    const langData = zaiPanel.options.langData || {};
    const rawFields = (formSchema && formSchema.fields) ? formSchema.fields : {};
    const hasWhitelist = Array.isArray(allowedFields) && allowedFields.length > 0;
    const skipFields = new Set(['uid', 'token', 'referrer', 'fileList', 'contactList', 'color']);

    const fields = Object.values(rawFields).filter(f =>
    {
        if(!f.name || skipFields.has(f.name)) return false;
        if(typeof f.currentValue === 'string' && f.currentValue.startsWith('[')) return false;
        if(hasWhitelist && !allowedFields.includes(f.name)) return false;
        return true;
    });

    const properties = {};
    const required = [];
    const labelToName = {};
    const seenNames = new Set();
    fields.forEach(field =>
    {
        const name = field.name;
        if(seenNames.has(name)) return;
        seenNames.add(name);
        const isStepsEditor = field.controlType === 'stepsEditor';
        const prop = isStepsEditor
            ? {
                type: 'array',
                description: (fieldLabels && fieldLabels[name]) || field.label || name,
                    items: {
                        type: 'object',
                        properties: {
                            step: {
                                type: 'string',
                                description: langData.stepDescription || '',
                            },
                            expect: {
                                type: 'string',
                                description: langData.expectDescription || '',
                            },
                        },
                    },
            }
            : {
                type: 'string',
                description: (fieldLabels && fieldLabels[name]) || field.label || name,
            };
        if(!isStepsEditor && Array.isArray(field.options) && field.options.length)
        {
            prop.enum = field.options.map(o =>
            {
                if(typeof o === 'string') return o;
                return o.value !== undefined ? String(o.value) : String(o);
            });
        }
        if(field.controlType === 'zenEditor' || field.controlType === 'editor') prop.format = 'html';
        properties[name] = prop;
        if(field.required) required.push(name);
        if(field.label && field.label !== name) labelToName[field.label] = name;
    });

    const objectSchema = {
        type: 'object',
        properties,
        required,
    };
    const schema = isBatch
        ? {
            type: 'array',
            items: objectSchema,
        }
        : objectSchema;

    const formConfig = getPromptFormConfig(promptFields, {
        title: langData.formFillTitle,
        submitBtnText: langData.submitFormDisplayName,
    });

    const toolName = 'submitFormData';
    const agentToolDef = {
        name: toolName,
        displayName: langData.submitFormDisplayName,
        description: langData.submitFormDescription,
        parameters: {
            type: 'object',
            properties: {
                data: schema,
                title: {
                    type: 'string',
                    description: langData.promptResultTitle,
                },
                summary: {
                    type: 'string',
                    description: langData.agentResultSummary,
                },
            },
            required: ['data', 'summary'],
        },
    };

    const contextLines = [];
    if(contextIDs && typeof contextIDs === 'object')
    {
        Object.keys(contextIDs).forEach(type =>
        {
            const id = contextIDs[type];
            if(id > 0) contextLines.push(`  ${type}：#${id}`);
        });
    }
    const contextStr = contextLines.length ? `${langData.formPageContext}：\n${contextLines.join('\n')}\n` : '';

    let dataPrompt;
    if(isBatch)
    {
        const headers = fields.map(f => f.label || f.name);
        const values  = fields.map(f => f.currentValue ?? '');
        const sepLine = '| ' + headers.map(() => '---').join(' | ') + ' |';

        const fieldDefs = fields.map(f =>
        {
            let def = `- ${f.name}(${f.label || f.name}): ${f.type || f.controlType || 'input'}`;
            if(f.required) def += ' ' + langData.formRequiredField;
            if(Array.isArray(f.options) && f.options.length)
            {
                const opts = f.options.map(o =>
                {
                    const val = (typeof o === 'string') ? o : (o.value !== undefined ? o.value : '');
                    const txt = (typeof o === 'string') ? o : (o.text || o.value || '');
                    return `${val}(${txt})`;
                });
                def += `\n  options: ${opts.join(', ')}`;
            }
            return def;
        }).join('\n');

        dataPrompt = [
            contextStr,
            langData.formCurrentData,
            '',
            '| ' + headers.join(' | ') + ' |',
            sepLine,
            '| ' + values.join(' | ') + ' |',
            '',
            langData.formFieldDefinition,
            fieldDefs,
            '',
            langData.formFillableFields,
            Object.keys(properties).map(n => '- ' + n).join('\n'),
            '',
            langData.formReturnJSONArray,
        ].filter(Boolean).join('\n');
    }
    else
    {
        const fieldsList = fields.map(f =>
        {
            let optionsStr = '';
            if(Array.isArray(f.options) && f.options.length)
            {
                const opts = f.options.map(o =>
                {
                    const val = (typeof o === 'string') ? o : (o.value !== undefined ? o.value : '');
                    const txt = (typeof o === 'string') ? o : (o.text || o.value || '');
                    return `${val}(${txt})`;
                });
                optionsStr = `\n  options: ${opts.join(', ')}`;
            }
            const isSteps = f.controlType === 'stepsEditor';
            const valueType = f.valueType || 'string';
            const currentVal = isSteps && Array.isArray(f.currentValue)
                ? `[${f.currentValue.length} steps]`
                : (typeof f.currentValue === 'object' ? JSON.stringify(f.currentValue) : f.currentValue ?? '');
            return [
                `- ${f.label || f.name}`,
                `  name: ${f.name}`,
                `  input: ${f.type || f.controlType || 'input'}`,
                `  type: ${valueType}`,
                `  required: ${!!f.required}`,
                `  value: ${currentVal}`,
                optionsStr,
            ].filter(Boolean).join('\n');
        }).join('\n');

        const fillableFields = Object.keys(properties).map(n => `- ${n}`).join('\n');

        dataPrompt = [
            contextStr,
            langData.formCurrentData,
            fieldsList,
            '',
            langData.formFillableFields,
            fillableFields,
            '',
            langData.formZentaoAPITip,
        ].filter(Boolean).join('\n');
    }
    const rolePrompt = agentRole || langData.formFillTitle;
    const prompt = [rolePrompt, zui.formatString(langData.processDataPrefix, {data: dataPrompt})].filter(Boolean).join('\n\n');

    const tools = [
        {
            ...agentToolDef,
            fn: (response) =>
            {
                const rawData = response.data;
                const isArrayResult = Array.isArray(rawData);
                let result;
                if(isArrayResult)
                {
                    result = rawData.map(item =>
                        item && typeof item === 'object'
                            ? Object.fromEntries(
                                Object.entries(item)
                                    .map(([key, val]) =>
                                    {
                                        const mappedKey = labelToName[key] || key;
                                        if(mappedKey !== key && item[mappedKey] !== undefined) return null;
                                        return [mappedKey, val];
                                    })
                                    .filter(Boolean)
                            )
                            : item
                    );
                }
                else
                {
                    result = rawData && typeof rawData === 'object'
                        ? Object.fromEntries(
                            Object.entries(rawData)
                                .map(([key, val]) =>
                                {
                                    const mappedKey = labelToName[key] || key;
                                    if(mappedKey !== key && rawData[mappedKey] !== undefined) return null;
                                    return [mappedKey, val];
                                })
                                .filter(Boolean)
                        )
                        : rawData;
                }
                const formPropNames = {};
                if(result && typeof result === 'object')
                {
                    if(isArrayResult)
                    {
                        result.forEach(function(item) {
                            if(item && typeof item === 'object') Object.keys(item).forEach(function(k) { formPropNames[k] = k; });
                        });
                    }
                    else
                    {
                        Object.keys(result).forEach(function(k) { formPropNames[k] = k; });
                    }
                }
                const taskResult = {
                    agentID: 'zentao-api-readonly',
                    id: 'zentao-agent-result-' + Date.now(),
                    tool: agentToolDef,
                    title: response.title,
                    result: response,
                    formLocation: window.top ? window.top.location.href : window.location.href,
                    targetFormName: langData.formCurrentTarget,
                    targetForm: 'current',
                    objectID: 0,
                    objectType: 'form',
                    objectData: result,
                    objectProps: {form: formPropNames},
                    actions: [],
                };
                const message = {
                    role: 'user',
                    content: [
                        langData.formResultGenerated,
                        JSON.stringify(result),
                        zui.formatString(langData.promptResultReturn, {formName: langData.formCurrentTarget})
                    ].join('\n\n'),
                    custom_data: {
                        taskResults: [taskResult],
                        asRole: 'assistant',
                    },
                };
                return {
                    message,
                    noTools: true,
                };
            },
        },
    ];

    const popupOptions = {
        id: 'zentao-prompt-popup',
        viewType: 'chat',
        width: 600,
        postMessage: {
            content: [
                {
                    role: 'user',
                    content: agentPurpose || langData.formFillUserMessage,
                    custom_data: {
                        invisible: true,
                    },
                },
            ],
        },
        creatingChat: {
            agent: 'zentao-api-readonly',
            title: langData.formFillTitle,
            type:  'agent',
            prompt: prompt,
            tools:  tools,
            form:   formConfig,
            skills: Array.isArray(skills) && skills.length ? skills : undefined,
        },
    };

    const popup = zaiPanel.openPopup(popupOptions);
    await new Promise(resolve => requestAnimationFrame(resolve));
    return popup;
};

window.openAITaskPopup = async function(taskID)
{
    const zaiPanel = await checkZAIPanel(true);
    if(!zaiPanel) return;

    const popupOptions = {
        id         : 'zentao-task-popoup',
        viewType   : 'task',
        width      : 600,
        chatID     : `task-${taskID}`,
    };
    zaiPanel.openPopup(popupOptions);
};

/** Agent type selects the view; options.coding configures runtime settings, not workspace routing. */
window.callZentaoAgent = async function(agentID, objectID, options)
{
    const res = await $.ajax({url: $.createLink('ai', 'promptExecute', `promptId=${agentID}&objectId=${objectID}`), 'dataType': 'json'});
    if(!res) return;

    if(res.result !== 'success')
    {
        if(res.message) zui.Messager.show({content: res.message, type: 'danger', className: 'bg-danger text-canvas gap-2 messager-fail'});
        return;
    }

    if(!res.callback) return;
    return executeZentaoPrompt(res.callback.params[0], res.callback.params[1], options);
};

/* 加载数字员工列表，并注册菜单 */
function loadAndRegisterAiTeammates(lang, plugin)
{
    plugin.defineContextProvider({
        code: 'ai-teammate',
        title: lang.teammate,
        icon: 'hand-right',
        items: async function()
        {
            const res = await zui.fetchData($.createLink('ai', 'ajaxGetTeammates'));
            if(!res || res.result !== 'success' || !res.data) return [];

            const teammates = res.data;
            if(!teammates.length) return;

            const items = teammates.map((item) => {
                const collections = [];
                if(item.klibs && item.klibs.length)
                {
                    item.klibs.forEach(klibID => collections.push(`zentao:${klibID}`));
                }

                const promptParts = [];
                if(item.roleName)
                {
                    const prefix = lang.teammatePromptPrefix;
                    promptParts.push(`${prefix}${item.roleName}`);
                }
                if(item.desc) promptParts.push(item.desc);
                if(item.klibNames && item.klibNames.length)
                {
                    const klibNamesStr = item.klibNames.join(', ');
                    const knowledgePrefix = lang.teammateKnowledgePrefix;
                    const knowledgeSuffix = lang.teammateKnowledgeSuffix;
                    promptParts.push(`${knowledgePrefix}${klibNamesStr}${knowledgeSuffix}`);
                }

                const data = {
                    prompt: promptParts.join(', '),
                };
                if(collections.length) data.memory = {collections};

                return {
                    code: `zentao-aiteammate-${item.id}`,
                    title: item.name,
                    hint: item.desc || item.name,
                    data,
                    llm: item.llm || undefined
                };
            });

            return items;
        },
    });
}

/**
 * Keep type filters only. Legacy object keys can supply a type, but unknown
 * restrictions must not silently become an unrestricted search.
 */
function normalizeZentaoKnowledgeFilter(filter = {})
{
    if(!filter || typeof filter !== 'object' || Array.isArray(filter)) return;
    if(Object.keys(filter).some(key => key !== 'attrs')) return;
    if(!Object.keys(filter).length) return {};
    const attrs = filter.attrs;
    if(!attrs || typeof attrs !== 'object' || Array.isArray(attrs)) return;
    if(Object.keys(attrs).some(key => !['objectType', 'objectKey'].includes(key))) return;
    if(!Object.keys(attrs).length) return {};

    const types = [];
    for(const key of Object.keys(attrs))
    {
        const value = attrs[key];
        const values = typeof value === 'string' ? [value]
            : value && Object.keys(value).length === 1 && Array.isArray(value.$in) ? value.$in : [];
        if(!values.length) return;
        for(const item of values)
        {
            if(typeof item !== 'string') return;
            const match = key === 'objectKey' ? item.match(/^([a-z][a-z0-9_]*)-\d+$/i) : item.match(/^([a-z][a-z0-9_]*)$/i);
            if(!match) return;
            types.push(match[1]);
        }
    }
    const uniqueTypes = [...new Set(types)].sort();
    return {attrs: {objectType: uniqueTypes.length === 1 ? uniqueTypes[0] : {$in: uniqueTypes}}};
}

/** Split mixed memories without changing non-ZenTao collections or their settings. */
function collectZentaoKnowledgeReferences(memories = [], savedFilters = {})
{
    const knowledgeLibs = {};
    const otherMemories = [];
    let invalid = !savedFilters || typeof savedFilters !== 'object' || Array.isArray(savedFilters);
    const addFilter = (lib, filter) =>
    {
        lib = lib.trim();
        const normalized = normalizeZentaoKnowledgeFilter(filter);
        if(!/^(global|[1-9]\d*)$/.test(lib) || !normalized)
        {
            invalid = true;
            return;
        }
        const previous = knowledgeLibs[lib];
        if(!previous) knowledgeLibs[lib] = normalized;
        else if(!previous.attrs || !normalized.attrs) knowledgeLibs[lib] = {};
        else
        {
            const previousTypes = previous.attrs.objectType;
            const newTypes = normalized.attrs.objectType;
            const types = [...new Set([
                ...(typeof previousTypes === 'string' ? [previousTypes] : previousTypes.$in),
                ...(typeof newTypes === 'string' ? [newTypes] : newTypes.$in),
            ])].sort();
            knowledgeLibs[lib] = {attrs: {objectType: types.length === 1 ? types[0] : {$in: types}}};
        }
    };
    if(!invalid) Object.entries(savedFilters).forEach(([lib, filter]) => addFilter(lib, filter));
    memories.forEach(memory =>
    {
        const collections = typeof memory === 'string' ? [memory] : memory?.collections;
        if(!Array.isArray(collections))
        {
            otherMemories.push(memory);
            return;
        }
        const others = collections.filter(collection =>
        {
            if(typeof collection !== 'string' || !collection.startsWith('zentao:')) return true;
            addFilter(collection.slice(7), typeof memory === 'string' ? {} : memory.content_filter);
            return false;
        });
        if(others.length === collections.length) otherMemories.push(memory);
        else if(others.length) otherMemories.push({...memory, collections: others});
    });
    return {knowledgeLibs, memories: otherMemories, invalid};
}

function getZentaoKnowledgePrompt(knowledgeLibs, lang, coding = false)
{
    return [
        zui.formatString(lang.knowledgeLibsPrompt, {
            knowledgeLibs: Object.keys(knowledgeLibs).join(),
            toolName: coding ? 'zui_search_zentao_knowledges' : 'searchZentaoKnowledges',
        }),
        lang.knowledgeSearchStrategy,
        Object.hasOwn(knowledgeLibs, 'global') ? lang.knowledgeSearchVectorOnly : '',
    ].filter(Boolean).join('\n\n');
}

function getZentaoKnowledgeTools(context, lang)
{
    /* A coding session must never fall back to the ordinary chat in its context. */
    const getReferences = () => collectZentaoKnowledgeReferences([], (context.sessionID || context.session ? context.session : context.chat)?.custom_data?.ztklibs);
    const references = getReferences();
    if(references.invalid || !Object.keys(references.knowledgeLibs).length) return [];
    const keywordEnabled = !Object.hasOwn(references.knowledgeLibs, 'global');

    return [{
        name: 'searchZentaoKnowledges',
        displayName: lang.searchZentaoKnowledges,
        description: [lang.searchZentaoKnowledgesDesc, lang.knowledgeSearchStrategy, keywordEnabled ? '' : lang.knowledgeSearchVectorOnly].filter(Boolean).join('\n\n'),
        shortcuts: false,
        parameters: {
            type: 'object',
            properties: {
                prompt: {type: 'string', minLength: 1, pattern: '\\S', description: lang.knowledgeSearchPrompt},
                keywords: {type: 'string', minLength: 1, pattern: '\\S', description: lang.knowledgeSearchKeywords},
                type: {type: 'string', enum: keywordEnabled ? ['chunk', 'content', 'keyword'] : ['chunk', 'content'], default: 'chunk', description: lang.knowledgeSearchType},
                matchMode: {type: 'string', enum: ['any', 'all'], default: 'any', description: lang.knowledgeSearchMatchMode},
                limit: {type: 'integer', minimum: 1, maximum: 100, default: 5, description: lang.knowledgeSearchLimit},
            },
            anyOf: [
                {properties: {type: {enum: ['chunk', 'content']}}, required: ['prompt']},
                ...(keywordEnabled ? [{properties: {type: {enum: ['keyword']}}, required: ['type', 'keywords']}] : []),
            ],
            additionalProperties: false,
        },
        fn: async (args = {}) =>
        {
            const fail = message => ({result: {status: 'error', message}, title: lang.searchZentaoKnowledges});
            if(!args || typeof args !== 'object' || Array.isArray(args)) return fail(lang.knowledgeSearchInvalidArgs);
            const {prompt, keywords, type = 'chunk', matchMode = 'any', limit = 5} = args;
            const isKeyword = type === 'keyword';
            const query = isKeyword ? keywords : prompt;
            if(typeof query !== 'string' || !query.trim() || !['chunk', 'content', 'keyword'].includes(type) || !Number.isInteger(limit) || limit < 1 || limit > 100
                || (isKeyword && !['any', 'all'].includes(matchMode)))
            {
                return fail(lang.knowledgeSearchInvalidArgs);
            }
            const keywordList = isKeyword ? [...new Set(query.trim().split(/\s+/u))] : [];
            if(keywordList.length > 20 || keywordList.some(keyword => [...keyword].length > 200)) return fail(lang.knowledgeSearchInvalidArgs);
            const current = getReferences();
            if(current.invalid) return fail(lang.knowledgeReferencesInvalid);
            if(!Object.keys(current.knowledgeLibs).length) return fail(lang.knowledgeSearchNoReferences);
            if(isKeyword && Object.hasOwn(current.knowledgeLibs, 'global')) return fail(lang.knowledgeSearchVectorOnly);
            try
            {
                const [response] = await $.ajaxSubmit({
                    url: $.createLink('zai', 'ajaxSearchKnowledges', `type=${type}&limit=${limit}`),
                    method: 'POST',
                    data: {
                        ...(isKeyword ? {keywords: keywordList.join(' '), matchMode} : {userPrompt: query.trim()}),
                        filters: JSON.stringify(current.knowledgeLibs),
                    },
                    onMessage: () => {},
                });
                if(!response || response.result !== 'success' || !Array.isArray(response.data)) return fail(lang.knowledgeSearchFailed);
                return {
                    result: {
                        status: response.data.length ? 'success' : 'empty',
                        data: response.data,
                        ...(response.data.length ? {} : {message: lang.knowledgeSearchEmpty}),
                    },
                    title: lang.searchZentaoKnowledges,
                };
            }
            catch(error)
            {
                return fail(lang.knowledgeSearchFailed);
            }
        },
    }];
}

function registerZentaoAIPlugin(lang)
{
    const plugin = zui.AIPlugin.define('zentao', {name: lang.name, icon: 'zentao'});
    plugin.defineAgent('zentao-knowledge', {
        name: lang.searchZentaoKnowledges,
        tools: context => getZentaoKnowledgeTools(context, lang),
    });
    plugin.defineContextProvider(
    {
        code: 'currentPage',
        title: lang.currentPage,
        icon: 'globe',
        recommend: true,
        when: () => $.apps,
        data: () => {
            const pageWindow     = $.apps.getLastApp().iframe.contentWindow;
            const page$          = pageWindow.$;
            const $mainContainer = page$('#mainContainer');
            const pageContent    = $mainContainer.length ? $mainContainer.text() : page$('body').text();
            return {
                prompt: [
                    `当前页面标题：${document.title}`,
                    "当前页面内容：",
                    pageContent
                ].join('\n\n')
            };
        },
        generate: ({userPrompt}) => {
            if(new RegExp(`@(${lang.currentPage})`, 'i').test(userPrompt)) return {};
        }
    });

    const objectIcons = {
        story   : 'file-text',
        demand  : 'file-text',
        bug     : 'bug',
        doc     : 'doc',
        design  : 'design',
        feedback: 'feedback',
    };
    const zentaoVersion = window.config?.version || '';
    const [_, zentaoEdition] = zentaoVersion.match(/^([a-zA-Z]+)?(\d+\.\d+(\.\d+)?)$/) || [];

    plugin.defineContextProvider({
        code: 'vectorizedData',
        icon: 'db',
        title: lang.vectorizedData,
        when:  ({store}) => !!store.globalMemory,
        items: ['story', 'demand', 'bug', 'doc', 'design', 'feedback', 'all'].map(objectType => {
            if(objectType === 'all') return {
                code : 'globalMemory',
                title: lang.globalMemoryTitle,
                icon : 'book',
                when : context => !!context.store.globalMemory,
                data : {memory: {collections: ['zentao:global']}},
            };
            if(objectType === 'feedback' && !zentaoEdition) return;
            if(objectType === 'demand' && zentaoEdition !== 'ipd') return;
            return {
                code: `${objectType}Lib`,
                title: lang[objectType],
                icon:  objectIcons[objectType],
                when:  ({store}) => !!store.globalMemory,
                data:
                {
                    memory: {collections: ['zentao:global'], content_filter: {attrs: {objectType}}},
                },
                generate: ({userPrompt}) => {
                    const objectName = lang[objectType] || objectType;
                    if(new RegExp(`@(${objectName}${objectType !== objectName ? `|${objectType}` : ''})`, 'i').test(userPrompt)) return {};
                }
            };
        }).filter(Boolean)
    });

    plugin.defineContextProvider(
    {
        code     : 'currentDocContent',
        title    : lang.currentDocContent,
        icon     : 'doc',
        recommend: true,
        hidden   : true,
        when: () => {
            if(!window.config) return;

            const pageWindow = $.apps.getLastApp().iframe.contentWindow;
            const page$      = pageWindow.$;
            const editor     = page$("[z-use-editor]").zui();
            return !!editor;
        },
        data: async () => {
            const pageWindow = $.apps.getLastApp().iframe.contentWindow;
            const page$      = pageWindow.$;
            const editor     = page$("[z-use-editor]").zui();
            const html       = await editor.getHtml();
            const text       = $(html).text();
            return {prompt: ["当前文档内容：", text].join('\n\n')};
        },
        generate: ({userPrompt}) => {
            if (new RegExp(`@(${lang.currentDocContent})`, 'i').test(userPrompt)) return {};
        }
    });

    if(lang.knowledgeLib)
    {
        plugin.defineContextProvider({
            code : 'knowledgeLibs',
            title: lang.knowledgeLib,
            icon : 'book',
            contexts : function()
            {
                return new Promise((resolve) => {
                    zui.Modal.open({url: $.createLink('ai', 'selectknowledgelib', `selectedID=&callback=getKnowledgeLibsByForm`), size: 'sm'});
                    window.getKnowledgeLibsByForm = function(libs)
                    {
                        if(!libs.length) return resolve();

                        const res = [];
                        libs.forEach(item => {
                            res.push({
                                title: item.name,
                                hint: item.name,
                                code: `zentao-knowledgeLib-${item.id}`,
                                data: {
                                    memory: {collections: [`zentao:${item.id}`]}
                                }
                            })
                        });
                        resolve(res);
                    }
                });
            },
        });
    }

    window.enableAITeammate && loadAndRegisterAiTeammates(lang, plugin);

    plugin.defineSuggestion(
    {
        when: ({state}) =>
        {
            const page = state ? state.zentaoPage : null;
            if(!page) return;
            const openedApp = $.apps.openedApps[page.app];
            if(!openedApp) return;
            const aiSuggestions = openedApp.iframe.contentWindow ? openedApp.iframe.contentWindow.aiSuggestions : null;
            return Array.isArray(aiSuggestions) && aiSuggestions.length;
        },
        items: function({state})
        {
            const zentaoPage = state ? state.zentaoPage : null;
            if(!zentaoPage) return;
            const openedApp = $.apps.openedApps[zentaoPage.app];
            if(!openedApp) return;
            const aiSuggestions = openedApp.iframe.contentWindow ? openedApp.iframe.contentWindow.aiSuggestions : null;
            return aiSuggestions.map(suggestion => {
                const {page = '', zentaoAgent, ...others} = suggestion;
                const pageList = page.split(',').filter(Boolean);
                if(pageList && !pageList.some(x => x === zentaoPage.path || x === zentaoPage.currentModule)) return;
                return {
                    ...others,
                    ...(zentaoAgent ? {action: () => callZentaoAgent(zentaoAgent.agentID, zentaoAgent.objectID)} : {}),
                };
            }).filter(Boolean);
        }
    });

    plugin.defineCallback('onCreateChat', async function(info)
    {
        if(info.isLocal) return;

        const customData = info.options.customData || {};
        const {knowledgeLibs, memories, invalid} = collectZentaoKnowledgeReferences(info.options.memories, customData.ztklibs);
        /* Plugin callback errors are caught by ZUI; keep invalid references disabled. */
        if(invalid) return {
            memories,
            customData: {...customData, ztklibs: null},
            prompt: [info.options.prompt, lang.knowledgeReferencesInvalid].filter(Boolean).join('\n\n'),
        };
        if(!Object.keys(knowledgeLibs).length) return;

        return {
            memories,
            customData: {...customData, ztklibs: knowledgeLibs, agents: [...new Set([...customData.agents || [], 'zentao-knowledge'])]},
            prompt: [info.options.prompt, getZentaoKnowledgePrompt(knowledgeLibs, lang)].filter(Boolean).join('\n\n'),
        };
    });
}

/**
 * Process text with AI.
 * @param {string} text
 * @param {string} type - The processing type, include "translate", "summarize", "polish", "continue", "expand", "extend", "generateTitle".
 * @param {object} options - The options for the processing.
 * @returns {Promise<string | null>} The processed text.
 */
window.processTextWithAI = async function(text, type, options)
{
    try
    {
        const aiPanel = await checkZAIPanel(true);
        if(!aiPanel) return null;

        const store = aiPanel.store;
        const agentMap = {continue: 'continue-write', expand: 'expand-write', extend: 'expand-write'};
        const result = await store.postTempMessage({...options, content: text, chat: {agent: agentMap[type] || type}});
        if(result.message.$state === 'error') throw new Error(result.message.$error);

        const content = result.message.content;
        if(typeof content !== 'string' && (!Array.isArray(content) || content.some(part => typeof part !== 'string'))) throw new Error('Invalid AI text result');
        return Array.isArray(content) ? content.join('') : content;
    }
    catch(error)
    {
        console.error('[ZAI] Failed to process text:', error);
        zui.Messager.fail(zaiLang.processTextFailed);
        return null;
    }
};

/* Bind AI commands in app when app is loaded, example:
$(document).on('loadapp.apps updateapp.apps', (e, args) =>
{
    const win = (e.type === 'updateapp' ? $.apps.openedApps[args[0]] : args).iframe.contentWindow;
    bindAICommandsInApp(win, 1000);
});*/
function bindAICommandsInApp(win, delay)
{
    if(!win || !win.zui || win._bindedAICommands !== undefined) return;
    const panel = win.zui.AIPanel.shared;
    if(!panel) return;
    if(win._bindedAICommands) clearTimeout(win._bindedAICommands);
    win._bindedAICommands = setTimeout(() =>
    {
        win.zui.bindCommands(win.document.body,
        {
            commands: {},
            scope: panel.commandScope,
            onCommand: panel.executeCommand.bind(panel)
        });
        win._bindedAICommands = 0;
    }, delay || 0);
}

$(() =>
{
    if(getZentaoPageType() !== 'home') return bindAICommandsInApp(window);

    const zentaoConfig = window.config
    if(!zentaoConfig || zentaoConfig.currentModule !== 'index' || zentaoConfig.currentMethod !== 'index') return;

    const zaiConfig = window.zai || window.top.zai;
    if(zaiConfig)
    {
        registerZentaoAIPlugin(zaiLang);

        let userAvatarProps;
        const getAvatar = (type, info) =>
        {
            if(type === 'role' && info.role === 'user')
            {
                if(userAvatarProps) return userAvatarProps;
                let appWindow$ = $.apps.getLastApp().iframe?.contentWindow.$;
                if(!appWindow$) appWindow$ = $('#apps>.app-container').first().find('iframe')[0].contentWindow.$;
                const $avatar = appWindow$ ? appWindow$('#userMenu-toggle>.avatar') : null;
                if($avatar?.length)
                {
                    userAvatarProps =
                    {
                        text      : $avatar.find('.avatar-text').text(),
                        code      : window.config.account,
                        src       : $avatar.find('img').attr('src'),
                        icon      : undefined,
                        background: $avatar.css('backgroundColor'),
                        foreColor : $avatar.css('color'),
                    };
                }
                return userAvatarProps;
            }
            if(type === 'chat' && info.chat.teammate)
            {
                const teammate = zaiConfig.teammateMap[info.chat.teammate] || {id: info.chat.teammate, name: info.chat.teammate};
                return {src: teammate.avatar, size: 24, code: teammate.id};
            }
        };
        const aiStore = zui.ZAIStore.createFromZentao($.extend({
            getAvatar: getAvatar,
            onSelectExternalSkill: zaiConfig.canAddSkill ? ((chat, selectSkill) => {
                const callbackID = `skillOnSelect${zui.nextGid()}`;
                window[callbackID] = (skill) => {
                    selectSkill({id: skill.skillID, name: skill.name});
                    if(!aiStore.externalSkillsMap) aiStore.externalSkillsMap = {};
                    aiStore.externalSkillsMap[skill.skillID] = skill;
                    delete window[callbackID];
                };
                zui.Modal.open({
                    id: 'selectSkillModal',
                    url: $.createLink('ai', 'selectSkill', `callback=${callbackID}`),
                    size: 'sm',
                    onHidden: () => {
                        delete window[callbackID];
                    }
                });
            }) : undefined,
            onMountExternalSkill: zaiConfig.canAddSkill ? (async (chat, skill) => {
                const externalSkill = aiStore.externalSkillsMap ? aiStore.externalSkillsMap[skill.id] : null;
                const result = await $.post($.createLink('ai', 'addSkill', `skillID=${zui.encodeBase64(externalSkill ? externalSkill.id : skill.id)}`), undefined, 'json');
                return typeof result === 'object' && result.result !== 'fail';
            }) : undefined,
            fetchMySkills: async () => {
                const result = await zui.fetchData($.createLink('ai', 'ajaxGetMySkills'));
                const skills = (result.skills || []).map(skill => ({id: skill.skillID, description: skill.desc, name: skill.name}));
                return skills;
            }
        }, zaiConfig, {
            codingPluginAgents: [...new Set([...(zaiConfig.codingPluginAgents ?? ['zentao-coding']), 'zentao-knowledge'])],
            codingPlugins: zaiConfig.codingPlugins === undefined || zaiConfig.codingPlugins === 'ALL' ? zaiConfig.codingPlugins
                : [...new Set([...[zaiConfig.codingPlugins].flat(), 'zentao'])],
            chatAgent: zaiConfig.userAgent || (async () => {
                if(zaiConfig.userAgent) return zaiConfig.userAgent;

                const result = await zui.fetchData($.createLink('zai', 'ajaxGetUserAgent'));
                return result.data;
            }),
            codingAgent: zaiConfig.codingAgent || (async () => {
                if(zaiConfig.codingAgent) return zaiConfig.codingAgent;

                const result = await zui.fetchData($.createLink('zai', 'ajaxGetUserAgent', 'type=runner'));
                return result.data;
            }),
        }));
        if(!aiStore) return

        zui.AIPanel.init(
        {
            store            : aiStore,
            position         : {bottom: +window.config.debug > 4 ? 56 : 40, right: 16},
            maximizedPosition: {left: 'calc(var(--zt-menu-width) + 4px)', top: 4, bottom: 'calc(var(--zt-apps-bar-height) + 4px)', right: 16},
            langData         : zaiLang,
            getErrorContent: (error) =>
            {
                let html = '';
                if(error.type === 'unauthorized' && zaiLang.unauthorizedError) html = zui.formatString(zaiLang.unauthorizedError, {zaiConfigUrl: $.createLink('zai', 'setting')})
                else if(error.type === 'configNotValid' && zaiLang.zaiConfigNotValid) html = zui.formatString(zaiLang.zaiConfigNotValid, {zaiConfigUrl: $.createLink('zai', 'setting')})

                if(html.length) return {html: `<div class="row gap-3"><i class="mt-1 icon icon-exclamation text-warning"></i><div class="text-left pr-8">${html}</div></div>`};
                return error.message;
            },
            tabs: [
                {tabKey: 'RECENTS', title: zaiLang.recentChats, chatTypes: ['chat']},
                {tabKey: 'CODING', title: zaiLang.coding, icon: 'code-block', alive: true, when: (store) => store.codingAgentID},
                !window.enableAITeammate ? undefined : {tabKey: 'TASKS', title: zaiLang.aiTeammateTasks, chatsFetcher: (store) => store.getTasks(), onCreate: false, searchBox: {placeholder: zaiLang.searchTasks}, noChatsTip: zaiLang.noTasksTip, noSelectChatTip: zaiLang.noSelectChatTip},
            ].filter(Boolean),
        });

        $(document).on('updatepage.app openapp.apps openOldPage.apps', (e, args) =>
        {
                const panel = zui.AIPanel.shared;
                if(!panel) return;

                const pageInfo = e.type === 'openapp' ? args[0]?.getPageInfo?.() : args[0];
                if(!pageInfo || !pageInfo.id) return

                panel.reactions.trigger(
                    e.type === 'openapp' ? 'openPage' : 'updatepage',
                    {page: pageInfo},
                    {zentaoPage: pageInfo, event: e}
                );

                const lastPageID = panel.reactions.state.lastPageID;
                if(lastPageID !== pageInfo.id)
                {
                    panel.reactions.trigger(
                        'openNewPage',
                        {page: pageInfo},
                        {zentaoLastPageID: pageInfo.id, event: e},
                        {lifeTime: 5000}
                    );
                }
            }
        );

        aiStore.waitInited().then(() => {window.isZaiOK = aiStore.ok;});
    }

    /* Bind AI commands in app when app is loaded. */
    $(document).on('loadapp.apps', (_, args) =>
    {
        setTimeout(() => bindAICommandsInApp(args[0].iframe.contentWindow), 1000);
    });
});
