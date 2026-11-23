/** 获取当前页面中用于 AI 表单处理的目标表单。 */
function getPageForm()
{
    const $batchForm = $('form[z-use*="BatchForm"]').first();
    if($batchForm.length) return $batchForm;

    const $batchTableForm = $('form').has('.form-batch-table').first();
    if($batchTableForm.length) return $batchTableForm;

    return $('form').first();
}

/** 从表单字段中提取上下文 ID 映射。 */
function extractContextIDs(formSchema)
{
    if(!formSchema || !formSchema.fields) return {};

    const objectTypes = [
        'execution', 'project', 'product', 'story',
        'task', 'bug', 'case', 'testtask',
        'build', 'release', 'doc', 'requirement', 'demand'
    ];
    const contextIDs = {};

    Object.values(formSchema.fields).forEach(field =>
    {
        const value = field.currentValue;
        if(value === undefined || value === null || value === '') return;

        const numVal = parseInt(value);
        if(isNaN(numVal) || numVal <= 0) return;

        const fieldName = field.name.toLowerCase().replace(/id$/, '').replace(/_id$/, '');
        if(objectTypes.includes(fieldName)) contextIDs[fieldName] = numVal;
    });

    return contextIDs;
}

/** 判断字段名或行标识能否安全用于批量表单助手的属性选择器。 */
function isBatchEditKey(value)
{
    return typeof value === 'string' && value !== '' && !/["\\\r\n\f]/.test(value);
}

/** 读取批量编辑单元格的值和可编辑状态。 */
function getBatchEditCell($cell, id, idKey, allowedFields, name = $cell.attr('data-name'))
{
    const hasWhitelist = Array.isArray(allowedFields) && allowedFields.length > 0;
    if(!isBatchEditKey(name) || name === idKey || $cell.closest('.hidden,[hidden]').length || (hasWhitelist && !allowedFields.includes(name))) return null;

    const controls = $cell.find('[name]').get().filter(control =>
        (control.name === name + '[' + id + ']' || control.name === name + '[' + id + '][]') &&
        !$(control).closest('.hidden,[hidden]').length &&
        (control.type !== 'hidden' || $(control).hasClass('pick-value') || ($(control).hasClass('effort-input-value') && $(control).closest('.effort-input').length))
    );
    if(!controls.length) return null;

    const control = controls[0];
    const $widget = $(control).closest('[z-use]');
    const instance = $widget.length ? $widget.zui() : null;
    const widget = instance && instance.$ && typeof instance.$.setValue === 'function' ? instance : null;
    const options = widget ? widget.options : {};
    const widgetType = widget ? widget.constructor.NAME : '';
    const isPicker = ['Picker', 'PriPicker', 'SeverityPicker'].includes(widgetType);
    const $effort = $(control).hasClass('effort-input-value') ? $(control).closest('.effort-input') : $();
    const stateControls = [...controls, ...$effort.find('.effort-input-days,.effort-input-hours').get()];
    const editable = !options.disabled && !options.readonly && stateControls.every(input => !input.disabled && !input.readOnly && !input.matches(':disabled'));
    const multiple = !!(options.multiple || control.name.endsWith('[]') || control.multiple || (control.type === 'checkbox' && controls.length > 1));
    const splitter = options.valueSplitter || ',';
    const value = controls.filter(input => !['checkbox', 'radio'].includes(input.type) || input.checked)
        .flatMap(input => {const current = $(input).val(); return current == null ? [] : [].concat(current);}).join(splitter);
    const $head = $cell.closest('table').find('th.form-batch-head').filter(function() {return $(this).attr('data-name') === $cell.attr('data-name');}).first();
    const controlType = isPicker ? 'picker' : $effort.length ? 'effortInput' : widgetType ? widgetType[0].toLowerCase() + widgetType.slice(1) : control.type || control.nodeName.toLowerCase();
    const constraint = {controlType, multiple, splitter, required: !!(options.required || control.required || $head.attr('data-required') === 'true')};
    if(typeof options.multiple === 'number') constraint.maxItems = options.multiple;
    if(isPicker || control.nodeName === 'SELECT' || ['checkbox', 'radio'].includes(control.type))
    {
        const choices = [];
        const append = (items, disabled = false) =>
        {
            const list = Array.isArray(items) ? items : Object.entries(items || {}).map(([value, text]) => ({value, text}));
            list.forEach(item =>
            {
                if(typeof item === 'string' || typeof item === 'number') item = {value: item, text: item};
                if(!item || typeof item !== 'object') return;
                if(Array.isArray(item.items)) return append(item.items, disabled || !!item.disabled);
                if(item.value !== undefined && item.value !== null) choices.push({value: String(item.value), text: String(item.text ?? item.value), disabled: disabled || !!item.disabled});
            });
        };
        if(isPicker)
        {
            const items = options.items;
            constraint.optionsComplete = Array.isArray(items) || !!(items && typeof items === 'object' && !items.url);
            if(constraint.optionsComplete) append(items);
            else append(value ? value.split(splitter) : []);
        }
        else if(control.nodeName === 'SELECT')
        {
            Array.from(control.options).forEach(option => choices.push({value: option.value, text: option.text, disabled: option.disabled || !!option.closest('optgroup[disabled]')}));
            constraint.optionsComplete = true;
        }
        else
        {
            controls.forEach(input => choices.push({value: input.value, text: input.labels?.[0]?.textContent.trim() || input.value, disabled: input.disabled}));
            constraint.optionsComplete = true;
        }
        constraint.options = choices;
    }
    return {name, value, editable, multiple, widget, controls, $cell, constraint};
}

/** 采集通用批量编辑表单的当前行。 */
function collectBatchEditRows($form, formSchema, batchForm, allowedFields)
{
    const idKey = batchForm.options.idKey || 'id';
    const reserved = ['editableFields', 'readOnlyFields', 'constraints', '__proto__', 'prototype', 'constructor'];
    if(!isBatchEditKey(idKey) || reserved.includes(idKey)) return null;

    const $table = $form.find('.form-batch-table').first();
    if($table.find('[zui-create]').get().some(element => !$(element).closest('.hidden,[hidden]').length && !$(element).zui())) return null;
    const elements = $table.children('tbody').children('tr').filter(function() {return $(this).children('td.form-batch-control').length > 0;}).get();
    const rows = elements.map(element =>
    {
        const $cells = $(element).children('td.form-batch-control');
        const $idInput = $cells.filter(function() {return $(this).attr('data-name') === idKey;}).first().find('[name]').first();
        const value = $idInput.val();
        const id = value == null ? '' : String(value);
        if(!isBatchEditKey(id) || $idInput.attr('name') !== idKey + '[' + id + ']') return null;

        const suffix = '[' + id + ']';
        const cells = $cells.get().flatMap(cell =>
        {
            const names = new Set($(cell).find('[name]').get().map(input => input.name.endsWith('[]') ? input.name.slice(0, -2) : input.name)
                .filter(name => name.endsWith(suffix)).map(name => name.slice(0, -suffix.length)));
            return [...names].map(name => getBatchEditCell($(cell), id, idKey, allowedFields, name)).filter(Boolean);
        });
        if(cells.some(cell => reserved.includes(cell.name)) || new Set(cells.map(cell => cell.name)).size !== cells.length) return null;
        return {
            id,
            cells,
            values: Object.fromEntries(cells.map(cell => [cell.name, cell.value])),
            editableFields: cells.filter(cell => cell.editable).map(cell => cell.name),
            constraints: Object.fromEntries(cells.map(cell => [cell.name, cell.constraint])),
        };
    });
    if(!rows.length || rows.some(row => !row) || new Set(rows.map(row => row.id)).size !== rows.length) return null;

    const fields = Object.assign(Object.create(null), Object.fromEntries(Object.entries(formSchema.fields || {}).map(([name, field]) => [name, {...field}])));
    rows.flatMap(row => row.cells).forEach(cell =>
    {
        if(!Object.prototype.hasOwnProperty.call(fields, cell.name))
        {
            const $head = $form.find('th.form-batch-head').filter(function() {return $(this).attr('data-name') === cell.$cell.attr('data-name');}).first();
            fields[cell.name] = {name: cell.name, label: $head.find('.form-batch-label').text().replace(/[*\s]+$/, '').trim() || cell.name, controlType: cell.constraint.controlType, required: cell.constraint.required, currentValue: cell.value};
        }
        if(cell.multiple) fields[cell.name].multiple = true;
    });
    const data = rows.map(({id, values, editableFields, constraints}) => ({id, values, editableFields, constraints}));
    const cellsById = new Map(rows.map(row => [row.id, new Map(row.cells.map(cell => [cell.name, cell]))]));
    return {idKey, rows: data, byId: new Map(data.map(row => [row.id, row])), cellsById, fields, form: $form[0], table: $table[0], batchForm};
}

/** 校验批量编辑结果，避免错误行或不可编辑字段被写入。 */
function filterBatchEditResult(data, snapshot, $form, allowedFields, report = createBatchEditReport())
{
    const formHelper = $form[0] === snapshot.form && zui.zentaoFormHelper($form);
    const current = formHelper?.batchForm === snapshot.batchForm && collectBatchEditRows($form, {fields: snapshot.fields}, formHelper.batchForm, allowedFields);
    if(!current || current.idKey !== snapshot.idKey || current.table !== snapshot.table)
    {
        report.skipped.push({reason: 'expired'});
        return [];
    }
    const properties = Object.fromEntries(Object.keys(snapshot.fields).map(name => [name, {}]));
    const candidates = normalizeBatchEditResult(data, {idKey: snapshot.idKey, rows: snapshot.rows}, properties, {}, report);
    return candidates.flatMap(item =>
    {
        const id = item[snapshot.idKey];
        const row = current.byId.get(id);
        if(!row)
        {
            report.skipped.push({id, reason: 'unknownID'});
            return [];
        }
        const entries = Object.entries(item).filter(([name]) => name !== snapshot.idKey).filter(([field, value]) =>
        {
            const editable = row.editableFields.includes(field);
            const valid = editable && normalizeBatchEditValue(value, row.constraints[field]) !== undefined;
            if(!valid) report.skipped.push({id, field, reason: editable ? getBatchEditValueError(value, row.constraints[field]) : 'notEditable'});
            return valid;
        });
        return entries.length ? [Object.fromEntries([[snapshot.idKey, id], ...entries])] : [];
    });
}

/** 写入真实控件并等待异步状态；返回未应用的原因。 */
async function writeBatchEditCell(cell, value)
{
    const control = cell.controls[0];
    if(cell.constraint.controlType === 'effortInput')
    {
        if(typeof window.setEffortInputValue !== 'function') return 'unsupportedControl';
        window.setEffortInputValue(control, value);
    }
    else if(cell.widget)
    {
        await cell.widget.$.setValue(value);
        const comparable = text => cell.multiple ? JSON.stringify([...new Set(String(text ?? '').split(cell.constraint.splitter))].sort()) : String(text ?? '');
        if(comparable(cell.widget.$.value) !== comparable(value)) return 'rejected';
    }
    else if(['checkbox', 'radio'].includes(control.type))
    {
        const values = value === '' ? [] : cell.multiple ? value.split(cell.constraint.splitter) : [value];
        cell.controls.forEach(input =>
        {
            const checked = values.includes(input.value);
            if(input.checked === checked) return;
            input.checked = checked;
            input.dispatchEvent(new Event('change', {bubbles: true}));
        });
    }
    else if(control.nodeName === 'ZEN-EDITOR' && typeof control.setHTML === 'function') await control.setHTML(value);
    else
    {
        const $controls = $(cell.controls);
        $controls.val(control.multiple ? (value ? value.split(cell.constraint.splitter) : []) : value);
        $controls.trigger('input').trigger('change');
    }
    return '';
}

/** 跟踪控件联动触发的 ZUI 请求，等待选项加载及级联回调完成。 */
function createBatchEditRequestTracker()
{
    const hooks = zui.Ajax.globalBeforeSends;
    const tasks = [];
    let offset = 0;
    const track = function()
    {
        tasks.push(new Promise(resolve => this.complete(() => resolve(!this.error))));
    };
    hooks.push(track);
    return {
        async settle()
        {
            if(offset === tasks.length) return '';
            let timer;
            try
            {
                return await Promise.race([
                    (async () =>
                    {
                        let failed = false;
                        while(offset < tasks.length)
                        {
                            const batch = tasks.slice(offset);
                            offset = tasks.length;
                            if((await Promise.all(batch)).some(ok => !ok)) failed = true;
                        }
                        return failed ? 'dependencyError' : '';
                    })(),
                    new Promise(resolve => {timer = setTimeout(() => resolve('pendingOptions'), 5000);}),
                ]);
            }
            finally {clearTimeout(timer);}
        },
        stop() {const index = hooks.indexOf(track); if(index >= 0) hooks.splice(index, 1);},
    };
}

/** 按稳定 ID 回填批量编辑结果，并在每次写入前复核当前单元格。 */
async function applyBatchEditResult(data, snapshot, $form, allowedFields, initialReport)
{
    const report = createBatchEditReport(initialReport);
    const result = filterBatchEditResult(data, snapshot, $form, allowedFields, report);
    if(!result.length) return report;
    const current = collectBatchEditRows($form, {fields: snapshot.fields}, snapshot.batchForm, allowedFields);
    const dittoCells = $(snapshot.table).find('td[data-ditto="on"]').get();
    const editedCells = new Set();
    const requests = createBatchEditRequestTracker();
    try
    {
        dittoCells.forEach(cell => snapshot.batchForm.toggleDitto($(cell).find('.form-batch-ditto-btn'), false));
        for(const item of result)
        {
            const id = item[snapshot.idKey];
            const cells = current.cellsById.get(id);
            let blocked = '';
            const entries = [...cells.keys()].filter(name => Object.prototype.hasOwnProperty.call(item, name)).map(name => [name, item[name]]);
            // 状态决定后续控件能否编辑，不能依赖模型返回对象的键顺序。
            entries.sort(([left], [right]) => Number(right === 'status') - Number(left === 'status'));
            for(const [name, value] of entries)
            {
                const reference = cells.get(name);
                const skip = reason => report.skipped.push({id, field: name, reason});
                try
                {
                    if(blocked) {skip(blocked); continue;}
                    const $identity = reference.$cell.closest('tr').children('td.form-batch-control').filter(function() {return $(this).attr('data-name') === snapshot.idKey;}).find('[name]').first();
                    if(!reference.$cell[0].isConnected || $form.find('.form-batch-table').first()[0] !== snapshot.table || zui.zentaoFormHelper($form)?.batchForm !== snapshot.batchForm) {skip('expired'); continue;}
                    if($identity.attr('name') !== snapshot.idKey + '[' + id + ']' || String($identity.val()) !== id) {skip('unknownID'); continue;}
                    const cell = getBatchEditCell(reference.$cell, id, snapshot.idKey, allowedFields, name);
                    if(!cell || !cell.editable) {skip('notEditable'); continue;}
                    if(normalizeBatchEditValue(value, cell.constraint) === undefined) {skip(getBatchEditValueError(value, cell.constraint)); continue;}
                    const reason = await writeBatchEditCell(cell, value);
                    blocked = await requests.settle();
                    if(reason) skip(reason);
                    else
                    {
                        editedCells.add(cell.$cell[0]);
                        report.applied.push({id, field: name});
                    }
                    if(blocked) report.failed.push({id, field: name, reason: blocked});
                }
                catch(error)
                {
                    report.failed.push({id, field: name, reason: 'controlError'});
                    blocked = await requests.settle();
                    console.error('[AI batch edit] Unable to apply field:', id, name, error);
                }
            }
        }
    }
    catch(error)
    {
        report.failed.push({reason: 'controlError'});
        console.error('[AI batch edit] Unable to apply result:', error);
    }
    finally
    {
        requests.stop();
        dittoCells.filter(cell => !editedCells.has(cell) && cell.isConnected).forEach(cell => $(cell).attr('data-ditto', 'on'));
    }
    report.status = report.applied.length ? (report.skipped.length || report.failed.length ? 'partial' : 'complete') : 'none';
    return report;
}

/** 从智能体入口读取配置。 */
function getFormAgentOptions($button, promptID)
{
    const $entry = $button.attr('data-prompt-fields') ? $button : $(document).find('[data-call*="executeWithFormContext(' + promptID + ')"]').first();
    const readJSON = name =>
    {
        const value = $entry.attr('data-' + name);
        if(!value) return null;
        try {return JSON.parse(value);}
        catch(error) {return null;}
    };
    return {
        promptFields: readJSON('prompt-fields'),
        allowedFields: readJSON('allowed-fields'),
        fieldLabels: readJSON('field-labels'),
        agentRole: readJSON('agent-role'),
        agentPurpose: readJSON('agent-purpose'),
        agentSkills: readJSON('agent-skills'),
    };
}

/** 创建智能体使用的表单上下文。 */
function getAgentFormContext($form, formHelper, allowedFields)
{
    const formSchema = formHelper.getFormSchema() || {};
    const batchForm = formHelper.batchForm;
    if(batchForm?.options?.mode !== 'edit')
    {
        return {formSchema, contextIDs: extractContextIDs(formSchema), isBatch: $form.is('[z-use*="BatchForm"]')};
    }

    const snapshot = collectBatchEditRows($form, formSchema, batchForm, allowedFields);
    if(!snapshot) return null;
    return {
        snapshot,
        formSchema: {...formSchema, fields: snapshot.fields, batchEdit: {idKey: snapshot.idKey, rows: snapshot.rows}},
        contextIDs: {},
        isBatch: true,
    };
}

/** 将结果身份保存在消息中；页面卸载后历史结果明确失效。 */
function createBatchEditResultBinding(context, allowedFields, initialReport)
{
    const host = window.parent;
    if(!host.aiBatchEditContexts) host.aiBatchEditContexts = new Map();
    if(!host.openPageForm?.supportsBatchEditContext)
    {
        const fallback = host.openPageForm;
        host.openPageForm = function(url, data, callback)
        {
            return getBatchEditContextID(url) !== null ? dispatchBatchEditResult(url, data, callback, host) : fallback?.(url, data, callback);
        };
        host.openPageForm.supportsBatchEditContext = true;
    }
    const id = Array.from(crypto.getRandomValues(new Uint32Array(4)), value => value.toString(16).padStart(8, '0')).join('');
    host.aiBatchEditContexts.set(id, createFormResultApplier(context, allowedFields, null, initialReport));
    window.addEventListener('pagehide', () => host.aiBatchEditContexts.delete(id), {once: true});
    const location = new URL(host.location.href);
    location.searchParams.set('__aiBatchEdit', id);
    return {formLocation: location.href, onOpenTargetForm: dispatchBatchEditResult};
}

/** 展示实际回填结果，部分成功不触发结果组件的成功提示。 */
function showBatchEditReport(report)
{
    const lang = window.parent.zaiLang || {};
    const summary = zui.formatString(lang.batchEditReport || 'Applied {applied} fields; skipped {skipped} items; failed {failed} items.', {
        applied: report.applied.length, skipped: report.skipped.length, failed: report.failed.length,
    });
    const reasons = [...new Set([...report.skipped, ...report.failed].map(item => item.reason))];
    const labels = lang.batchEditReasons || {};
    const details = reasons.map(reason => labels[reason] || lang.batchEditSkipped || 'Some changes could not be applied.');
    zui.Messager.show({type: report.applied.length ? 'warning' : 'danger', content: [summary, ...new Set(details)].join(' ')});
}

/** 保留原有字段名归一逻辑，创建表单结果应用器。 */
function createFormResultApplier(context, allowedFields, fallback, initialReport)
{
    if(!window.aiBatchEditApplyingForms) window.aiBatchEditApplyingForms = new WeakSet();
    const labelToName = Object.fromEntries(Object.values(context.formSchema.fields || {})
        .filter(field => field.label && field.label !== field.name)
        .map(field => [field.label, field.name]));

    return async function(url, data, callback)
    {
        if(!context.snapshot && getBatchEditContextID(url) !== null) return dispatchBatchEditResult(url, data, callback);
        if(context.snapshot)
        {
            if(window.aiBatchEditApplyingForms.has(context.snapshot.form)) return {applied: [], skipped: [{reason: 'busy'}], failed: [], status: 'none'};
            window.aiBatchEditApplyingForms.add(context.snapshot.form);
            try
            {
                const report = await applyBatchEditResult(data, context.snapshot, getPageForm(), allowedFields, initialReport);
                if(report.status === 'complete') callback?.();
                else showBatchEditReport(report);
                return report;
            }
            finally {window.aiBatchEditApplyingForms.delete(context.snapshot.form);}
        }
        const $form = getPageForm();
        const helper = $form.length && zui.zentaoFormHelper ? zui.zentaoFormHelper($form) : null;
        if(!helper) return fallback && fallback(url, data, callback);

        const normalized = data && typeof data === 'object' && !Array.isArray(data)
            ? Object.fromEntries(Object.entries(data).map(([key, value]) =>
            {
                const name = Object.prototype.hasOwnProperty.call(labelToName, key) ? labelToName[key] : key;
                return name !== key && data[name] !== undefined ? null : [name, value];
            }).filter(Boolean))
            : data;
        helper.setFormData(normalized);
        if(callback) callback();
    };
}

// #region collectBatchEditRows 待实现设计（task#170134）
// 入参：$form（当前表单）、formSchema（字段定义）、batchForm（批量组件）、allowedFields（允许字段）
// 权限：非空 allowedFields 启用白名单；空数组沿用现有不限字段语义，仍检查控件状态
// 参照：getPageForm、extractContextIDs、story/batchedit 的 data-name 和 BatchForm 的 idKey
// 处理流程（伪代码）：
//   const idKey = batchForm.options.idKey || 'id';
//   const snapshot = {idKey, rows: [], byId: new Map()};
//   for (const row of $form 中的批量表格行)
//   {
//       const id = 从该行取得并验证 idKey 对应的稳定标识;
//       if (id 缺失、重复或不能对应当前行) return 无效快照;
//       根据带行 ID 的控件名读取允许字段，排除普通隐藏备份并保留 Picker、工时控件的实际值;
//       按隐藏、disabled、readonly 和组件状态计算 editableFields;
//       采集每行控件类型、必填、多选、选项及选项是否完整等 constraints;
//       将 {id, values, editableFields, constraints} 加入 snapshot.rows 和 snapshot.byId;
//   }
//   return snapshot;
// 边界：拒绝重复或无效 ID、重复字段和尚未初始化的可见组件；不依赖 storyIdList 或行序号
// 前端：只读取表单，不修改控件；保存 form、table、batchForm 和逐行控件引用供回填核验
// #endregion

// #region filterBatchEditResult 待实现设计（task#170134）
// 入参：data（模型结果）、snapshot（输入快照）、$form（当前表单）、allowedFields（允许字段）
// 权限：沿用输入快照与当前页面允许编辑的字段；不修改业务权限
// 参照：zentaoFormHelper.setFormData、getPageForm
// 处理流程（伪代码）：
//   重新采集当前表单，核对 form、table、batchForm 和 idKey 是否仍与快照一致;
//   按稳定 ID 过滤缺失、未知、重复行，取输入与当前均可编辑的字段;
//   按当前必填、多选、选项及控件约束验证值，记录跳过原因并返回有效项;
// 边界：不按行序号匹配；远程选项不完整时，不接受未确认的选项
// 前端：逐控件应用前再次核验当前身份、可编辑状态与约束；不自动保存
// #endregion

/** 使用当前表单上下文执行通用智能体。 */
window.executeWithFormContext = async function(promptID)
{
    const $form = getPageForm();
    if(!$form.length) return;

    const $btn = $form.closest('.panel').find('.prompts.dropdown .btn');
    $btn && $btn.prop('disabled', true).append(' <i class="icon icon-spin icon-spinner"></i>');

    try
    {
        const formHelper = zui.zentaoFormHelper ? zui.zentaoFormHelper($form) : null;
        if(!formHelper || typeof formHelper.getFormSchema !== 'function') return;

        /*
          TODO【智能体-通用批量编辑-识别表单】
          现状：现有批量标志只检查表单的 z-use 属性。
          设计（伪代码）：
            const batchForm = formHelper.batchForm;
            const isBatchEdit = !!batchForm && batchForm.options.mode === 'edit';
            const isBatch = $form.is('[z-use*="BatchForm"]') || isBatchEdit;
          备注：批量编辑使用当前 iframe 的执行函数，单条及批量创建沿用父窗口原路径。
        */
        const isBatch    = $form.is('[z-use*="BatchForm"]');
        const formSchema = formHelper.getFormSchema() || {};
        const contextIDs = extractContextIDs(formSchema);

        let promptFields  = null;
        let allowedFields = null;
        let fieldLabels   = null;
        let agentRole     = null;
        let agentPurpose  = null;
        let agentSkills   = null;
        let $targetEl = $btn;
        if($targetEl && !$targetEl.attr('data-prompt-fields'))
        {
            $targetEl = $(document).find('[data-call*="executeWithFormContext(' + promptID + ')"]').first();
        }
        if($targetEl)
        {
            const fieldsAttr = $targetEl.attr('data-prompt-fields');
            if(fieldsAttr)
            {
                try
                {
                    promptFields = JSON.parse(fieldsAttr);
                }
                catch(e) {}
            }

            const allowedAttr = $targetEl.attr('data-allowed-fields');
            if(allowedAttr)
            {
                try
                {
                    allowedFields = JSON.parse(allowedAttr);
                }
                catch(e) {}
            }

            const labelsAttr = $targetEl.attr('data-field-labels');
            if(labelsAttr)
            {
                try
                {
                    fieldLabels = JSON.parse(labelsAttr);
                }
                catch(e) {}
            }

            const roleAttr = $targetEl.attr('data-agent-role');
            if(roleAttr)
            {
                try
                {
                    agentRole = JSON.parse(roleAttr);
                }
                catch(e) {}
            }

            const purposeAttr = $targetEl.attr('data-agent-purpose');
            if(purposeAttr)
            {
                try
                {
                    agentPurpose = JSON.parse(purposeAttr);
                }
                catch(e) {}
            }

            const skillsAttr = $targetEl.attr('data-agent-skills');
            if(skillsAttr)
            {
                try
                {
                    agentSkills = JSON.parse(skillsAttr);
                }
                catch(e) {}
            }
        }

        /*
          TODO【智能体-通用批量编辑-采集表单行】
          现状：getFormSchema() 按字段名去重，批量表单仅传入一组值；
                允许字段需先从当前入口的 data-allowed-fields 解析。
          设计（伪代码）：
            const snapshot = isBatchEdit ? collectBatchEditRows($form, formSchema, batchForm, allowedFields) : null;
            if(isBatchEdit && (!snapshot || !snapshot.rows.length)) return;  // 失败提示沿用已有能力，待确认
            const currentFormSchema = snapshot
                ? {...formSchema, batchEdit: {idKey: snapshot.idKey, rows: snapshot.rows}}
                : formSchema;
            // 后续执行调用使用 currentFormSchema；回填回调使用同一 snapshot。
          备注：
            - snapshot 和 currentFormSchema 均只赋值一次；不修改原 formSchema。
            - 参考 formBatch 的 idKey 和 task/batchedit 的按行取值；不依赖 storyIdList。
            - 仅扩展可核验标识的批量编辑；单条及批量创建保留原路径。
            - 空 allowedFields 沿用非空才启用白名单的旧语义；控件状态仍需校验，日志只记录行数。
            - 快照失败时提示并停止；表单定义包含逐行约束，供工具输出和回填校验。
        */
        if(window.parent && window.parent.executeUniversalPromptWithZentaoAPI)
        {
            const savedOpenPageForm = window.parent.openPageForm;
            const iframeGetPageForm = getPageForm;
            const iframeZUI         = zui;
            const labelToName       = {};
            if(formSchema && formSchema.fields)
            {
                Object.values(formSchema.fields).forEach(function(f)
                {
                    if(f.label && f.label !== f.name) labelToName[f.label] = f.name;
                });
            }
            window.parent.openPageForm = function(url, data, callback)
            {
                const $applyForm = iframeGetPageForm();
                if($applyForm && $applyForm.length)
                {
                    const normalizedData = data && typeof data === 'object' && !Array.isArray(data)
                        ? Object.fromEntries(
                            Object.entries(data)
                                .map(function(entry)
                                {
                                    const key       = entry[0], val = entry[1];
                                    const mappedKey = labelToName[key] || key;
                                    if(mappedKey !== key && data[mappedKey] !== undefined) return null;
                                    return [mappedKey, val];
                                })
                                .filter(Boolean)
                        )
                        : data;
                    const applyHelper = iframeZUI.zentaoFormHelper ? iframeZUI.zentaoFormHelper($applyForm) : null;
                    if(applyHelper)
                    {
                        /*
                          TODO【智能体-通用批量编辑-应用结果】
                          现状：通用助手缺少标识时可能按位置匹配，也可能写入禁用控件。
                          设计（伪代码）：
                            将结果与当前表单快照绑定，每条结果使用独立应用器和上下文标识;
                            按稳定 ID 校验结果，逐控件重新检查并写入有效字段;
                            等待写入触发的 ZUI Ajax 联动，失败或超时阻止后续依赖字段;
                            汇总 applied、skipped、failed；仅全部待应用项成功时调用成功回调;
                          备注：
                            - 表单加锁防止并发回填；状态字段先于依赖字段，未返回的同上行不得被改写。
                            - 页面卸载后绑定失效，不回退到普通表单；单条及批量创建保留原路径。
                            - 等待期间不比较用户手动修改的旧值；等待范围不含先前请求或直接 fetch。
                        */
                        applyHelper.setFormData(normalizedData);
                        callback && callback();
                        return;
                    }
                }
                if(savedOpenPageForm) savedOpenPageForm(url, data, callback);
            };

            window.parent.executeUniversalPromptWithZentaoAPI(formSchema, contextIDs, promptID, promptFields, allowedFields, agentRole, agentPurpose, isBatch, agentSkills, fieldLabels);
        }
    }
    catch(error)
    {
        console.error('executeWithFormContext failed:', error);
    }
    finally
    {
        $btn && $btn.prop('disabled', false).find('.icon-spinner').remove();
    }
};

/** 使用当前表单上下文发起数字员工委派。 */
window.executeWithFormContextForTeammate = function(source)
{
    let $btn = null;
    if(source)
    {
        if(source.currentTarget) $btn = $(source.currentTarget).closest('[data-teammate-id]');
        if(!$btn.length && source.target) $btn = $(source.target).closest('[data-teammate-id]');
        if(!$btn.length && source.nodeType) $btn = $(source).closest('[data-teammate-id]');
    }
    if(!$btn.length && window.event)
    {
        const eventTarget = window.event.currentTarget || window.event.target;
        if(eventTarget) $btn = $(eventTarget).closest('[data-teammate-id]');
    }
    if(!$btn.length) return;

    const teammateID = $btn.attr('data-teammate-id');
    const module = $btn.attr('data-module') || (window.config ? window.config.currentModule : '');
    const method = $btn.attr('data-method') || (window.config ? window.config.currentMethod : '');
    if(!teammateID || !module || !method) return;

    const $form = getPageForm();
    if(!$form.length) return;

    const formHelper = zui.zentaoFormHelper ? zui.zentaoFormHelper($form) : null;
    if(!formHelper || typeof formHelper.getFormSchema !== 'function') return;

    const formSchema = formHelper.getFormSchema();
    if(!formSchema) return;

    sessionStorage.setItem('aiFormSchema', JSON.stringify(formSchema));
    sessionStorage.setItem('aiFormPageUrl', window.top.location.href);

    const url = $.createLink('aiteammate', 'assignagent', `teammateID=${teammateID}&objectType=${module}&objectID=0&pageInfo=${module},${method}&from=_&fromForm=1`);
    zui.Modal.open({url, size: 'sm'});

    const checkInterval = setInterval(() =>
    {
        const formSchemaInput = $('input[name="formSchema"]');
        if(!formSchemaInput.length) return;

        clearInterval(checkInterval);

        const savedFormSchema = sessionStorage.getItem('aiFormSchema');
        if(savedFormSchema) formSchemaInput.val(savedFormSchema);

        const formPageUrl = sessionStorage.getItem('aiFormPageUrl');
        if(formPageUrl)
        {
            const formPageUrlInput = $('input[name="formPageUrl"]');
            if(formPageUrlInput.length) formPageUrlInput.val(formPageUrl);
        }
    }, 100);
};
