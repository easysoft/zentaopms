;/* 在详情、只读视图和动态插入的预览中绘制 Mermaid，保留普通代码块。
 * Render only fenced Mermaid blocks from Markdown fields, including partial page updates. */
(function()
{
    if(window.ztEditorMarkdownDiagrams) return;
    window.ztEditorMarkdownDiagrams = true;
    const selector = 'code[class~="language-mermaid" i]';
    const rendering = new WeakSet();
    let library;
    let nextID = 0;

    async function renderDiagram(code)
    {
        if(rendering.has(code) || !code.isConnected || code.parentElement.localName !== 'pre') return;
        if(code.closest('zen-editor') || !code.closest('[data-zt-markdown], .editor-preview')) return;
        const source = code.textContent.trim();
        if(!source) return;
        rendering.add(code);
        const block = code.parentElement;
        try
        {
            library ??= $.getLib('mermaid').then(mermaid =>
            {
                mermaid.initialize({startOnLoad: false, securityLevel: 'strict', htmlLabels: false, suppressErrorRendering: true});
                return mermaid;
            }).catch(error =>
            {
                library = null;
                throw error;
            });
            const mermaid = await library;
            if(!code.isConnected) return;
            const {svg} = await mermaid.render('zt-mermaid-' + (++nextID), source);
            if(!code.isConnected || code.textContent.trim() !== source) return;

            /* Display the SVG as an image. Do not insert executable markup or bind diagram actions. */
            const image = document.createElement('img');
            image.className = 'zt-mermaid';
            image.alt = source;
            /* Mermaid often emits width="100%". Use its drawing width, then shrink to fit the field. */
            const viewBox = svg.match(/\bviewBox="([^"]+)"/)?.[1].trim().split(/[\s,]+/);
            if(viewBox?.length === 4 && Number(viewBox[2]) > 0) image.width = Math.ceil(Number(viewBox[2]));
            image.style.cssText = 'display:block;max-width:100%;height:auto;margin:1em auto';
            image.onload = () => {if(code.isConnected && code.textContent.trim() === source) block.replaceWith(image);};
            image.src = 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(svg);
        }
        catch(error)
        {
            /* Keep the original, selectable code if the syntax is invalid or the library fails to load. */
            if(code.isConnected) block.title = error.message;
        }
        finally
        {
            rendering.delete(code);
            if(code.isConnected && code.textContent.trim() !== source) renderDiagram(code);
        }
    }

    function scan(node)
    {
        if(node.nodeType !== Node.ELEMENT_NODE || !node.isConnected) return;
        if(node.localName === 'code' && node.matches(selector)) renderDiagram(node);
        else if(node.childElementCount) node.querySelectorAll(selector).forEach(renderDiagram);
    }

    function init()
    {
        scan(document.body);
        const observer = new MutationObserver(mutations =>
        {
            for(const {target, addedNodes} of mutations)
            {
                if(target.localName === 'code') scan(target);
                else addedNodes.forEach(scan);
            }
        });
        observer.observe(document.body, {childList: true, subtree: true});
    }

    if(document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init, {once: true});
    else init();
})();
