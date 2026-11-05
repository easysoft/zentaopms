(function(global, $)
{
    'use strict';

    if(global.biNaturalLanguageQuery)
    {
        $(function() { global.biNaturalLanguageQuery.init(document); });
        return;
    }

    const activeRequests = new WeakMap();
    /* Query rendering replaces the form with an empty server textarea. Keep its draft outside the DOM. */
    const promptDrafts = new Map();
    const generationTimeout = 60000;
    const chatCleanupTimeout = 2000;
    /* Keep this media query synchronized with naturallanguagequery.css. */
    const narrowViewportQuery = '(max-width: 900px)';

    function createSafeError(message)
    {
        const error = new Error(message);
        error.naturalLanguageSafe = true;
        return error;
    }

    function formatPromptTooLongLabel(label, maxLength)
    {
        if(typeof label !== 'string' || !label.trim()) return '';

        const length = String(maxLength);
        const hasLengthPlaceholder = /%[sd]/.test(label);
        const formattedLabel = label.replace(/%%|%[sd]/g, function(token) { return token === '%%' ? '%' : length; });
        return hasLengthPlaceholder ? formattedLabel : formattedLabel + ' (' + length + ')';
    }

    function withTimeout(promise, timeout, message)
    {
        let timer = null;
        const timeoutPromise = new Promise(function(resolve, reject)
        {
            timer = global.setTimeout(function() { reject(createSafeError(message)); }, timeout);
        });

        return Promise.race([Promise.resolve(promise), timeoutPromise]).finally(function()
        {
            if(timer !== null) global.clearTimeout(timer);
        });
    }

    function normalizeGeneratedSQL(value)
    {
        if(typeof value !== 'string') throw createSafeError('The AI did not return a valid SQL statement.');

        let sql = value.trim();
        const fenced = sql.match(/^```(?:sql)?\s*([\s\S]*?)\s*```$/i);
        if(fenced) sql = fenced[1].trim();

        if(!sql || sql.length > 20000) throw createSafeError('The generated SQL is empty or too long.');

        let code = '';
        let quote = '';
        const semicolons = [];
        for(let index = 0; index < sql.length; index++)
        {
            const char = sql[index];
            const next = sql[index + 1] || '';

            if(quote)
            {
                if(quote === '`')
                {
                    if(char === '`' && next === '`')
                    {
                        code += '  ';
                        index++;
                    }
                    else if(char === '`')
                    {
                        quote = '';
                        code += ' ';
                    }
                    else code += char;
                }
                else
                {
                    code += ' ';
                    if(char === '\\')
                    {
                        code += ' ';
                        index++;
                    }
                    else if(char === quote && next === quote)
                    {
                        code += ' ';
                        index++;
                    }
                    else if(char === quote) quote = '';
                }
                continue;
            }

            if(char === '\'' || char === '"' || char === '`')
            {
                quote = char;
                code += ' ';
                continue;
            }
            if((char === '-' && next === '-') || (char === '/' && next === '*') || char === '#')
            {
                throw createSafeError('SQL comments are not allowed in generated queries.');
            }
            if(char === ';') semicolons.push(index);
            code += char;
        }

        if(quote) throw createSafeError('The generated SQL contains an unterminated quoted value.');

        const lastContentIndex = sql.search(/\s*$/) - 1;
        if(semicolons.length > 1 || (semicolons.length === 1 && semicolons[0] !== lastContentIndex))
        {
            throw createSafeError('Only one SQL statement can be generated.');
        }
        if(semicolons.length === 1)
        {
            sql  = sql.slice(0, semicolons[0]).trim();
            code = code.slice(0, semicolons[0]);
        }

        if(!/^\s*select\b/i.test(code)) throw createSafeError('Only one read-only SELECT statement can be generated.');
        if(/\b(?:sleep|benchmark|load_file)\s*\(/i.test(code)) throw createSafeError('Unsafe SQL functions are not allowed.');
        if(/\binto\s+(?:out|dump)file\b/i.test(code)) throw createSafeError('SQL file operations are not allowed.');
        if(/\bfor\s+update\b|\block\s+in\s+share\s+mode\b/i.test(code)) throw createSafeError('Locking reads are not allowed.');
        if(/\b(?:information_schema|performance_schema|mysql|sys)\s*\./i.test(code)) throw createSafeError('System schemas are not allowed.');

        return sql;
    }

    function getHostWindow()
    {
        try { if(global.top) return global.top; } catch(e) {}
        return global;
    }

    function getZentaoClient(host)
    {
        const candidates = host ? [host.$, host.jQuery] : [];
        for(const dollar of candidates)
        {
            if(dollar && dollar.zentao && typeof dollar.zentao.request === 'function') return dollar.zentao;
        }
        return null;
    }

    function createLocalSchemaTools(host, failedMessage)
    {
        const zentao = getZentaoClient(host);
        if(!zentao) throw createSafeError(failedMessage);

        const request = async function(name, params)
        {
            try
            {
                return await zentao.request(name, params || {});
            }
            catch(error)
            {
                return {status: 'failed', message: failedMessage};
            }
        };
        const formatResult = function(response)
        {
            if(!response || response.status !== 'success') return failedMessage;
            return JSON.stringify(response.data !== undefined ? response.data : response);
        };

        return [
            {
                name: 'getZentaoDatabaseTables',
                displayName: 'Get ZenTao database tables',
                description: 'List ZenTao database tables. Use keyword or group to narrow the result before choosing tables for a SQL query.',
                parameters: {
                    type: 'object',
                    properties: {
                        keyword: {type: 'string', description: 'Optional keyword matched against table name, title, description, or group.'},
                        group: {type: 'string', description: 'Optional exact table group.'}
                    },
                    additionalProperties: false
                },
                fn: async function(args)
                {
                    args = args || {};
                    const keyword = typeof args.keyword === 'string' ? args.keyword.trim().toLowerCase() : '';
                    const group = typeof args.group === 'string' ? args.group.trim() : '';
                    const response = await request('db/tables');
                    if(response && response.status === 'success' && Array.isArray(response.data) && (keyword || group))
                    {
                        const tables = response.data.filter(function(table)
                        {
                            if(group && table.group !== group) return false;
                            if(!keyword) return true;
                            return ['name', 'title', 'description', 'group'].some(function(key)
                            {
                                return typeof table[key] === 'string' && table[key].toLowerCase().indexOf(keyword) !== -1;
                            });
                        });
                        return JSON.stringify(tables);
                    }
                    return formatResult(response);
                }
            },
            {
                name: 'getZentaoDatabaseTable',
                displayName: 'Get ZenTao database table metadata',
                description: 'Get metadata or CREATE TABLE SQL for one confirmed ZenTao database table.',
                parameters: {
                    type: 'object',
                    properties: {
                        table: {type: 'string', description: 'Exact table name returned by getZentaoDatabaseTables.'},
                        type: {type: 'string', description: 'Metadata format: meta or sql.'}
                    },
                    required: ['table'],
                    additionalProperties: false
                },
                fn: async function(args)
                {
                    args = args || {};
                    const table = typeof args.table === 'string' ? args.table.trim() : '';
                    const type = args.type === 'sql' ? 'sql' : 'meta';
                    if(!table) return 'Please provide one exact table name.';
                    return formatResult(await request('db/table', {table: table, type: type}));
                }
            }
        ];
    }

    async function getAIPanel(failedMessage, timeout)
    {
        const host = getHostWindow();
        if(typeof host.checkZAIPanel !== 'function') throw createSafeError(failedMessage);

        const waitUntil = global.zui && typeof global.zui.waitUntil === 'function'
            ? global.zui.waitUntil.bind(global.zui)
            : null;
        const panelResult = waitUntil
            ? await withTimeout(waitUntil(function() { return host.checkZAIPanel(true); }), timeout, failedMessage)
            : await withTimeout(host.checkZAIPanel(true), timeout, failedMessage);
        if(panelResult && panelResult.store) return panelResult;

        const sharedPanel = host.zui && host.zui.AIPanel && host.zui.AIPanel.shared;
        if(sharedPanel && sharedPanel.store) return sharedPanel;
        throw createSafeError(failedMessage);
    }

    function waitForPromise(promise, timeout)
    {
        return new Promise(function(resolve)
        {
            let settled = false;
            const finish = function(result)
            {
                if(settled) return;

                settled = true;
                global.clearTimeout(timer);
                resolve(result);
            };
            const timer = global.setTimeout(function() { finish(false); }, timeout);
            Promise.resolve(promise).then(function() { finish(true); }, function() { finish(true); });
        });
    }

    async function cleanupTemporaryChat(store, chatID, messagePromise, shouldAbort)
    {
        if(!chatID) return;

        try
        {
            if(shouldAbort) store.stopGenerating(chatID);
            if(messagePromise && !await waitForPromise(messagePromise, chatCleanupTimeout)) return;
            if(store.getChat(chatID)) await store.deleteChat(chatID);
        }
        catch(error)
        {
            if(global.console && typeof global.console.warn === 'function') global.console.warn('Failed to delete temporary AI chat.');
        }
    }

    async function generateSQL(prompt, options)
    {
        options = options || {};
        const failedMessage = options.failedMessage || 'AI service is temporarily unavailable.';
        const timeout = Number(options.timeout) > 0 ? Number(options.timeout) : generationTimeout;
        const deadline = Date.now() + timeout;
        const remainingTime = function() { return Math.max(1, deadline - Date.now()); };
        const aiPanel = await getAIPanel(failedMessage, remainingTime());
        const store = aiPanel.store;
        const reactions = store && store.reactions;
        const insight = reactions && typeof reactions.getAgent === 'function' ? reactions.getAgent('zentao-insight') : null;
        const hasInsight = insight && typeof insight.getPrompt === 'function' && typeof insight.getTools === 'function';
        const host = getHostWindow();
        const schemaPrompt = hasInsight
            ? insight.getPrompt()
            : 'You are a ZenTao BI SQL expert. Use the schema tools to confirm every table and field before generating exactly one read-only SELECT statement. Never query business data, invent identifiers, or use statements with side effects.';
        const allowedSchemaTools = {
            getZentaoDatabaseTables: true,
            getZentaoDatabaseTable: true
        };
        const schemaTools = hasInsight
            ? insight.getTools().filter(function(tool) { return tool && allowedSchemaTools[tool.name]; })
            : createLocalSchemaTools(host, failedMessage);
        if(schemaTools.length !== 2) throw createSafeError(failedMessage);

        let chatID = '';
        let messagePromise = null;
        let sqlSettled = false;
        let sqlGenerated = false;
        let resolveSQL;
        const sqlPromise = new Promise(function(resolve) { resolveSQL = resolve; });
        const generateSqlTool = {
            name: 'generateSql',
            displayName: 'Generate SQL',
            description: 'Generate one read-only ZenTao query SQL statement based on the user requirement and confirmed table metadata.',
            parameters: {
                type: 'object',
                properties: {
                    sql: {
                        type: 'string',
                        description: 'One read-only SELECT statement based on confirmed table metadata. Prefer SQL aggregation and prohibit statements with side effects.'
                    }
                },
                required: ['sql'],
                additionalProperties: false
            },
            fn: function(args)
            {
                if(sqlSettled) return {noTools: true};
                try
                {
                    const sql = normalizeGeneratedSQL(args && args.sql);
                    sqlSettled = true;
                    resolveSQL(sql);
                    /* The SQL is the terminal result. Returning no content prevents ZUI from starting an unawaited follow-up message. */
                    return {noTools: true};
                }
                catch(error)
                {
                    return error && error.message ? error.message : 'Please provide one valid read-only SELECT statement.';
                }
            }
        };

        try
        {
            const requiredMethods = ['createChat', 'postMessage', 'stopGenerating', 'getChat', 'deleteChat'];
            if(!store || requiredMethods.some(function(method) { return typeof store[method] !== 'function'; })) throw createSafeError(failedMessage);

            const tools = schemaTools.slice();
            tools.push(generateSqlTool);

            chatID = await withTimeout(store.createChat({
                type: 'temp',
                prompt: schemaPrompt,
                agent: ['zentao-api-readonly'],
                tools: tools
            }), remainingTime(), failedMessage);
            if(!chatID || !store.getChat(chatID)) throw createSafeError(failedMessage);

            const message = [
                'Please generate a ZenTao query SQL according to the following requirement:',
                String(prompt),
                'First use the available schema tools to confirm the relevant tables and fields.',
                'Important: call the `generateSql` tool with exactly one read-only SELECT statement. Do not query the database or return Markdown.'
            ].join('\n');
            messagePromise = Promise.resolve(store.postMessage({content: [message], chat: chatID}));
            const result = await withTimeout(Promise.all([sqlPromise, messagePromise]), remainingTime(), failedMessage);
            sqlGenerated = true;
            return result[0];
        }
        catch(error)
        {
            if(error && error.naturalLanguageSafe) throw error;
            throw createSafeError(failedMessage);
        }
        finally
        {
            await cleanupTemporaryChat(store, chatID, messagePromise, !sqlGenerated);
        }
    }

    function getRoot(element)
    {
        return $(element).closest('.natural-language-query-root');
    }

    function getContextKey($root)
    {
        return ['bi-natural-language', $root.data('contextType') || 'unknown', $root.data('contextId') || 'new'].join(':');
    }

    function getPrompt($root)
    {
        const $input = $root.find('.natural-language-input').first();
        if(!$input.length) return '';

        return String($input.val() || '');
    }

    function restorePrompt($root)
    {
        const contextKey = getContextKey($root);
        if(!promptDrafts.has(contextKey)) return;

        const prompt = promptDrafts.get(contextKey);
        const $input = $root.find('.natural-language-input').first();
        if($input.length && getPrompt($root) !== prompt) $input.val(prompt).trigger('input').trigger('change');
    }

    function waitForRequest(request)
    {
        return new Promise(function(resolve)
        {
            if(request && typeof request.always === 'function') request.always(resolve);
            else if(request && typeof request.then === 'function') request.then(resolve, resolve);
            else resolve();
        });
    }

    async function executeQuery(queryCallback)
    {
        try
        {
            await waitForRequest(queryCallback());
        }
        finally
        {
            $('.natural-language-query-root').each(function() { restorePrompt($(this)); });
        }
    }

    function setCollapsed($root, collapsed, persist)
    {
        const $toggle = $root.find('.natural-language-toggle').first();
        const $button = $root.find('.natural-language-query-button').first();
        $root.toggleClass('is-natural-language-collapsed', collapsed);
        $root.find('.natural-language-input').prop('tabIndex', collapsed ? -1 : 0);
        $toggle.attr('aria-expanded', collapsed ? 'false' : 'true');
        $toggle.attr('aria-label', collapsed ? $root.data('expandLabel') : $root.data('collapseLabel'));
        $toggle.find('.icon').toggleClass('icon-angle-left', !collapsed).toggleClass('icon-angle-right', collapsed);
        if(!$root.attr('data-natural-language-phase') || $root.attr('data-natural-language-phase') === 'idle')
        {
            $button.text(collapsed || $root.attr('data-mode') !== 'text' ? $root.data('queryLabel') : $root.data('translateQueryLabel'));
        }

        if(persist)
        {
            try { sessionStorage.setItem(getContextKey($root), collapsed ? '1' : '0'); } catch(e) {}
        }
    }

    function setPhase($root, phase)
    {
        const $button = $root.find('.natural-language-query-button').first();
        const label = phase === 'translating'
            ? $root.data('translatingLabel')
            : (phase === 'querying'
                ? $root.data('queryingLabel')
                : ($root.hasClass('is-natural-language-collapsed') || $root.attr('data-mode') !== 'text' ? $root.data('queryLabel') : $root.data('translateQueryLabel')));

        $root.attr('data-natural-language-phase', phase);
        $button.prop('disabled', phase !== 'idle').toggleClass('disabled', phase !== 'idle').text(label);
    }

    function showMessage($root, message)
    {
        let $outlet = $root.find('.query-error').first();
        if(!$outlet.length) $outlet = $root.find('.error').first();
        if(!$outlet.length) return;

        let $message = $outlet.find('.query-error-message').first();
        if(!$message.length) $message = $outlet.find('.form-tip, td').last();
        $message.text(message || '');
        $outlet.toggleClass('hidden', !message);
    }

    function getCallback($root, key)
    {
        const name = $root.data(key);
        return name && typeof global[name] === 'function' ? global[name] : null;
    }

    function setMode(container, mode)
    {
        const $root = $(container);
        if(!$root.length || !$root.hasClass('natural-language-query-root')) return;

        if($root.attr('data-mode') !== mode)
        {
            /* Invalidate the request even if the user switches back before it completes. */
            const request = activeRequests.get($root[0]);
            if(request) request.cancelled = true;
            activeRequests.delete($root[0]);
            $root.removeAttr('data-natural-language-request');
            $root.attr('data-mode', mode);
            showMessage($root, '');
            setPhase($root, 'idle');
        }
    }

    function init(container)
    {
        const $scope = container ? $(container) : $(document);
        const initRoot = function()
        {
            const $root = $(this);
            const configured = $root.attr('data-apply-callback') || $root.attr('data-query-callback');
            if(!configured) return;

            restorePrompt($root);
            $root.find('.natural-language-input').off('input.naturalLanguageDraft change.naturalLanguageDraft').on('input.naturalLanguageDraft change.naturalLanguageDraft', function()
            {
                promptDrafts.set(getContextKey($root), getPrompt($root));
            });

            const ready = !!getCallback($root, 'applyCallback') && !!getCallback($root, 'queryCallback');
            const wasUnavailable = $root.hasClass('is-natural-language-unavailable');
            $root.toggleClass('is-natural-language-unavailable', !ready);
            $root.find('.natural-language-input, .natural-language-toggle').prop('disabled', !ready);
            if(!ready) showMessage($root, $root.data('failedLabel'));
            else if(wasUnavailable) showMessage($root, '');

            let collapsed = $root.hasClass('is-natural-language-collapsed');
            let hasSavedState = false;
            try
            {
                const saved = sessionStorage.getItem(getContextKey($root));
                if(saved !== null)
                {
                    collapsed = saved === '1';
                    hasSavedState = true;
                }
            }
            catch(e) {}
            if(!hasSavedState && global.matchMedia && global.matchMedia(narrowViewportQuery).matches) collapsed = true;
            setCollapsed($root, collapsed, false);
            setPhase($root, 'idle');
            $root.find('.natural-language-input, [name="sql"]').off('input.naturalLanguageError change.naturalLanguageError').on('input.naturalLanguageError change.naturalLanguageError', function()
            {
                showMessage($root, '');
            });
            $root.find('[name="sql"]').off('focus.naturalLanguageCollapse').on('focus.naturalLanguageCollapse', function()
            {
                if(!$root.hasClass('is-natural-language-collapsed')) setCollapsed($root, true, true);
            });
        };

        $scope.each(function()
        {
            if(this.classList && this.classList.contains('natural-language-query-root')) initRoot.call(this);
        });
        $scope.find('.natural-language-query-root').each(initRoot);
    }

    function toggle(event)
    {
        event.preventDefault();
        const $root = getRoot(event.currentTarget);
        setCollapsed($root, !$root.hasClass('is-natural-language-collapsed'), true);
    }

    function finish(element)
    {
        const $root = getRoot(element);
        if($root.length) setPhase($root, 'idle');
    }

    async function run(event)
    {
        event.preventDefault();
        const button = event.currentTarget;
        const $root  = getRoot(button);
        const applyCallback = getCallback($root, 'applyCallback');
        const queryCallback = getCallback($root, 'queryCallback');

        if(!queryCallback || !applyCallback)
        {
            showMessage($root, $root.data('failedLabel'));
            setPhase($root, 'idle');
            return;
        }

        const promptValue = getPrompt($root);
        promptDrafts.set(getContextKey($root), promptValue);

        if(($root.attr('data-mode') || 'text') !== 'text' || $root.hasClass('is-natural-language-collapsed'))
        {
            const activeRequest = activeRequests.get($root[0]);
            if(activeRequest) activeRequest.cancelled = true;
            setPhase($root, 'idle');
            showMessage($root, '');
            await executeQuery(queryCallback);
            return;
        }

        const prompt = promptValue.trim();

        showMessage($root, '');
        const maxLength = Number($root.data('maxLength')) || 1000;
        if(promptValue.length > maxLength)
        {
            const promptTooLongLabel = formatPromptTooLongLabel($root.data('promptTooLongLabel'), maxLength);
            showMessage($root, promptTooLongLabel || $root.data('failedLabel'));
            setPhase($root, 'idle');
            return;
        }
        if(!prompt)
        {
            await executeQuery(queryCallback);
            return;
        }

        const previousRequest = activeRequests.get($root[0]);
        if(previousRequest) previousRequest.cancelled = true;

        const requestID = 'nlq-' + Date.now().toString(36) + '-' + Math.random().toString(36).slice(2);
        $root.attr('data-natural-language-request', requestID);
        setPhase($root, 'translating');

        const request = {cancelled: false};
        activeRequests.set($root[0], request);

        try
        {
            const sql = await generateSQL(prompt, {
                timeout: generationTimeout,
                failedMessage: $root.data('failedLabel')
            });
            if(request.cancelled) return;
            if(!document.documentElement.contains($root[0])) return;
            if($root.attr('data-natural-language-request') !== requestID) return;
            if(($root.attr('data-mode') || 'text') !== 'text')
            {
                setPhase($root, 'idle');
                return;
            }

            await Promise.resolve(applyCallback(sql));

            setPhase($root, 'querying');
            await executeQuery(queryCallback);
            if(!request.cancelled && $root.attr('data-natural-language-request') === requestID) finish(button);
        }
        catch(error)
        {
            if(request.cancelled) return;
            if(document.documentElement.contains($root[0]) && $root.attr('data-natural-language-request') === requestID)
            {
                const errorMessage = error && error.naturalLanguageSafe && error.message;
                showMessage($root, errorMessage || $root.data('failedLabel'));
                setPhase($root, 'idle');
            }
        }
        finally
        {
            if(activeRequests.get($root[0]) === request) activeRequests.delete($root[0]);
        }
    }

    global.biNaturalLanguageQuery = {
        formatPromptTooLongLabel: formatPromptTooLongLabel,
        generateSQL: generateSQL,
        normalizeGeneratedSQL: normalizeGeneratedSQL,
        init: init,
        setMode: setMode,
        run: run,
        toggle: toggle
    };

    $(document).on('pagerender.app.naturalLanguageQuery', function()
    {
        init(document);
        const contexts = new Set();
        $('.natural-language-query-root').each(function() { contexts.add(getContextKey($(this))); });
        promptDrafts.forEach(function(prompt, key) { if(!contexts.has(key)) promptDrafts.delete(key); });
    });

    $(function() { global.biNaturalLanguageQuery.init(document); });
})(window, typeof window.jQuery === 'function' ? window.jQuery : window.$);
