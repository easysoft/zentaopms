;/* 每个富文本字段共用原来的表单项，Markdown 源码和可直接显示的 HTML 一同保存。
 * Keep the original form control. Store the source on its HTML snapshot for lossless edits. */
(function()
{
    if(window.initEditorMarkdown) return;
    const labels = editorMarkdownLabels;

    /* Keep the stock editor, its form association, template menu and initial content. */
    function prepare(editor, container)
    {
        const source = container.querySelector(':scope > textarea:not([name])');
        if(!source || !editor.shadowRoot || typeof editor.getHTML !== 'function' || typeof editor.setHTML !== 'function') return false;
        source.classList.add('editor-source');
        source.setAttribute('aria-label', 'Markdown');
        source.readOnly = editor.readonly;
        container.dataset.editorMode = 'rich';
        if(editor.getAttribute('size') === 'full') container.classList.add('editor-full');

        if(!editor.readonly)
        {
            const toolbar = document.createElement('div');
            toolbar.className = 'editor-formats flex items-center flex-wrap gap-1';
            toolbar.dataset.loadError = labels.error;
            const buttons = {rich: labels.rich, markdown: 'Markdown', preview: labels.preview, diagram: '+ Mermaid'};
            for(const [mode, text] of Object.entries(buttons))
            {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'btn ghost size-sm';
                button.dataset.format = mode;
                button.textContent = text;
                if(mode === 'diagram') button.title = labels.diagram;
                toolbar.append(button);
            }
            const templates = container.querySelector(':scope > .btn-group.absolute.right-0');
            if(templates)
            {
                templates.classList.remove('absolute', 'right-0');
                templates.classList.add('ml-auto');
                toolbar.append(templates);
            }
            container.insertBefore(toolbar, editor);
        }

        const preview = document.createElement('div');
        preview.className = 'editor-preview article';
        source.after(preview);
        return true;
    }

    /* Use the same UMD loading convention as ZenEditor when Monaco is installed. */
    async function loadMarked()
    {
        const amd = window.define && window.define.amd;
        if(amd) window.define.amd = false;
        try {return await $.getLib('marked');}
        finally {if(amd) window.define.amd = amd;}
    }

    const encoder = new TextEncoder();
    const decoder = new TextDecoder('utf-8', {fatal: true, ignoreBOM: true});
    let parser;
    let converter;

    /* Decode only a whole field. Embedded quotations can contain other Markdown fields. */
    function readSource(html)
    {
        if(typeof html !== 'string' || !html.includes('data-zt-markdown')) return;
        const template = document.createElement('template');
        template.innerHTML = html.trim();
        const root = template.content.firstChild;
        if(root?.nextSibling || !root?.matches?.('div[data-zt-markdown]')) return;

        try
        {
            return decoder.decode(Uint8Array.from(atob(root.dataset.ztMarkdown), char => char.charCodeAt(0)));
        }
        catch
        {
            /* An incomplete or legacy value is still editable as rich text. */
        }
    }

    function snapshot(source, html)
    {
        if(!source.trim()) return '';
        const bytes = encoder.encode(source);
        let binary = '';
        for(let offset = 0; offset < bytes.length; offset += 8192)
        {
            binary += String.fromCharCode(...bytes.subarray(offset, offset + 8192));
        }
        return `<div data-zt-markdown="${btoa(binary)}">${html}</div>`;
    }

    async function loadParser()
    {
        if(parser) return;
        const marked = await loadMarked();
        if(parser) return;
        const renderer = new marked.Renderer();
        /* Treat inline HTML as text, including in previews before server-side purification. */
        renderer.html = ({text}) => text.replaceAll('&', '&amp;').replaceAll('<', '&lt;').replaceAll('>', '&gt;');
        renderer.checkbox = ({checked}) => checked ? '☑ ' : '☐ ';
        parser = new marked.Marked({renderer, gfm: true, breaks: true});
    }

    function render(source)
    {
        const template = document.createElement('template');
        template.innerHTML = parser.parse(source);
        /* Only allow Markdown formatting in the live preview, before the server filters it. */
        for(const node of template.content.querySelectorAll('*'))
        {
            if(!node.matches('p, br, hr, blockquote, pre, code, strong, em, del, ul, ol, li, h1, h2, h3, h4, h5, h6, table, thead, tbody, tr, td, th, a, img'))
            {
                node.remove();
                continue;
            }
            for(const attr of Array.from(node.attributes))
            {
                if(['class', 'align', 'start', 'alt', 'title'].includes(attr.name)) continue;
                if(attr.name === 'href' || attr.name === 'src')
                {
                    /* Check the decoded URL, including entity-encoded schemes. */
                    try
                    {
                        const protocol = new URL(attr.value, document.baseURI).protocol;
                        if(['http:', 'https:'].includes(protocol) || (attr.name === 'href' && ['mailto:', 'tel:'].includes(protocol))) continue;
                    }
                    catch { /* Remove malformed URLs. */ }
                }
                node.removeAttribute(attr.name);
            }
        }
        return template.innerHTML;
    }

    async function toMarkdown(html)
    {
        if(!html || html === '<p></p>') return '';
        if(!converter)
        {
            const Turndown = await $.getLib('turndown');
            converter = new Turndown({headingStyle: 'atx', codeBlockStyle: 'fenced', bulletListMarker: '-'});
            if(window.turndownPluginGfm) converter.use(window.turndownPluginGfm.gfm);
        }
        return converter.turndown(html);
    }

    function init(editor)
    {
        const container = editor.parentElement;
        if(!container?.matches('.editor-container') || container.dataset.formatsReady) return;
        if(!editor.internals?.setFormValue || !editor.updateInputValue) return;
        if(!prepare(editor, container)) return;
        container.dataset.formatsReady = 'true';

        const toolbar = container.querySelector('.editor-formats');
        const source  = container.querySelector('.editor-source');
        const preview = container.querySelector('.editor-preview');
        const getHTML = editor.getHTML.bind(editor);
        const setHTML = editor.setHTML.bind(editor);
        const slot    = editor.querySelector('[slot="content"]');
        let lastRich;
        let lastSource;
        let html = '';
        let revision = 0;

        function setMode(mode)
        {
            container.dataset.editorMode = mode;
            for(const button of toolbar?.querySelectorAll('[data-format]:not([data-format="diagram"])') || [])
            {
                button.setAttribute('aria-pressed', button.dataset.format === mode);
            }
            if(mode === 'preview') preview.innerHTML = html;
            else preview.replaceChildren();
        }

        /* ZenEditor also flushes its content after initialization and on the animation frame
         * following blur. Ignore these writes while the Markdown field owns the form value. */
        const updateRichText = editor.updateInputValue;
        const core = editor.shadowRoot.querySelector('zen-editor-core');
        editor.updateInputValue = () => {if(container.dataset.editorMode === 'rich') updateRichText();};
        if(core) core.updateInputValue = editor.updateInputValue;

        /* ZUI reads .value, while native FormData reads the form-associated element. */
        function sync(value)
        {
            editor.value = value;
            editor.internals.setFormValue(value);
        }

        function update()
        {
            html = render(source.value);
            sync(editor.markdown ? source.value : snapshot(source.value, html));
        }

        function changed()
        {
            editor.dispatchEvent(new Event('change', {bubbles: true}));
        }

        function fail(error)
        {
            console.error('[ZenEditor] Markdown', error);
            if(toolbar) zui.Messager.show({type: 'danger', message: toolbar.dataset.loadError});
        }

        async function showMarkdown(text, saved)
        {
            const current = ++revision;
            /* Preserve the exact value even if the user submits before Marked finishes loading. */
            if(saved !== undefined)
            {
                source.value = text;
                source.readOnly = true;
                sync(saved);
                setMode('markdown');
            }
            await loadParser();
            if(current !== revision || !editor.isConnected) return;
            source.value = text;
            source.readOnly = editor.readonly;
            html = render(text);
            if(saved === undefined) sync(editor.markdown ? text : snapshot(text, html));
            setMode(editor.readonly ? 'preview' : 'markdown');
        }

        async function switchFormat(mode)
        {
            const active = container.dataset.editorMode;
            if(active !== 'rich' && source.readOnly) await showMarkdown(source.value, editor.value);
            if(mode === active) return;
            if(mode === 'diagram')
            {
                const example = (source.selectionStart ? '\n\n' : '') + '```mermaid\nflowchart LR\n    A --> B\n```\n';
                source.setRangeText(example, source.selectionStart, source.selectionEnd, 'end');
                source.dispatchEvent(new Event('input', {bubbles: true}));
                changed();
                source.focus();
                return;
            }

            if(mode === 'rich')
            {
                ++revision;
                /* Preserve formatting that cannot be represented in Markdown on a round trip without edits. */
                if(source.value !== lastSource) await setHTML(editor.markdown ? source.value : html, false);
                updateRichText();
                lastRich   = await getHTML();
                lastSource = source.value;
                setMode(mode);
            }
            else if(active === 'rich')
            {
                const current = ++revision;
                const rich = await getHTML();
                const text = rich === lastRich ? lastSource : await toMarkdown(rich);
                if(current !== revision) return;
                await showMarkdown(text);
                lastRich   = rich;
                lastSource = text;
            }
            else setMode(mode);

            if(mode === 'markdown') source.focus();
            if(active === 'rich' || mode === 'rich') changed();
        }

        /* Templates, form restoration and parent-story synchronization use these public methods. */
        editor.getHTML = () => container.dataset.editorMode === 'rich' ? getHTML() : Promise.resolve(editor.value);
        editor.setHTML = (value, ...args) =>
        {
            ++revision;
            lastRich = lastSource = undefined;
            const text = editor.markdown ? value : readSource(value);
            if(text !== undefined) return showMarkdown(text, value).catch(fail);
            setMode('rich');
            return setHTML(value, ...args);
        };

        toolbar?.addEventListener('click', async event =>
        {
            const button = event.target.closest('[data-format]');
            if(!button || toolbar.getAttribute('aria-busy') === 'true') return;
            toolbar.setAttribute('aria-busy', 'true');
            try {await switchFormat(button.dataset.format);}
            catch(error) {fail(error);}
            finally {toolbar.removeAttribute('aria-busy');}
        });
        source.addEventListener('input', update);
        source.addEventListener('change', changed);

        setMode('rich');
        const initial = (editor.markdown ? slot?.textContent : slot?.innerHTML) ?? editor.initialContent;
        const text = editor.markdown ? initial : readSource(initial);
        if(text !== undefined) showMarkdown(text, initial).catch(fail);
    }

    window.initEditorMarkdown = init;
    document.addEventListener('coreLoaded', event => init(event.target));
    document.querySelectorAll('zen-editor').forEach(editor => {if(editor.editor) init(editor);});
})();
