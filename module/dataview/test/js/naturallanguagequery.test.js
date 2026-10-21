const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const test = require('node:test');
const vm = require('node:vm');

const script = fs.readFileSync(path.resolve(__dirname, '../../js/naturallanguagequery.js'), 'utf8');

function loadAPI(store, zentao)
{
    const dollar = function(callback)
    {
        if(typeof callback === 'function') return;
        throw new Error('DOM access is not available in this contract test.');
    };
    if(zentao) dollar.zentao = zentao;

    const window = {
        $: dollar,
        checkZAIPanel: async function() { return {store}; },
        clearTimeout,
        console,
        setTimeout
    };
    window.top = window;

    const context = vm.createContext({clearTimeout, console, document: {}, Promise, setTimeout, window});
    vm.runInContext(script, context, {filename: 'naturallanguagequery.js'});
    return window.biNaturalLanguageQuery;
}

function createStore(agent, generatedSQL, deleteChat)
{
    let chatOptions;
    const store = {
        reactions: {getAgent: function() { return agent; }},
        createChat: async function(options)
        {
            chatOptions = options;
            return {id: 'temporary-chat'};
        },
        postMessage: async function()
        {
            const tool = chatOptions.tools.find(function(item) { return item.name === 'generateSql'; });
            tool.fn({sql: generatedSQL});
        },
        deleteChat: deleteChat || function() { return Promise.resolve(); }
    };
    return {store, getChatOptions: function() { return chatOptions; }};
}

test('uses only schema metadata tools and the local SQL result tool', async function()
{
    const schemaToolA = {name: 'getZentaoDatabaseTables'};
    const schemaToolB = {name: 'getZentaoDatabaseTable'};
    const agent = {
        getPrompt: function() { return 'schema prompt'; },
        getTools: function()
        {
            return [schemaToolA, schemaToolB, {name: 'queryZentaoDatabase'}, {name: 'anotherReadonlyTool'}];
        }
    };
    let cleanupCalled = false;
    const fixture = createStore(agent, '```sql\nSELECT COUNT(*) FROM zt_bug;\n```', function()
    {
        cleanupCalled = true;
        return new Promise(function() {});
    });
    const api = loadAPI(fixture.store);

    const sql = await Promise.race([
        api.generateSQL('How many bugs are there?', {timeout: 100}),
        new Promise(function(resolve) { setTimeout(function() { resolve('timed-out'); }, 50); })
    ]);

    assert.equal(sql, 'SELECT COUNT(*) FROM zt_bug');
    assert.deepEqual(Array.from(fixture.getChatOptions().tools, function(tool) { return tool.name; }), [
        'getZentaoDatabaseTables',
        'getZentaoDatabaseTable',
        'generateSql'
    ]);
    assert.equal(cleanupCalled, true, 'temporary chat cleanup should start without delaying the SQL result');
});

test('falls back to the two local schema metadata tools when the insight agent is unavailable', async function()
{
    const fixture = createStore(null, 'SELECT id FROM zt_product');
    const zentao = {request: async function() { return {status: 'success', data: []}; }};
    const api = loadAPI(fixture.store, zentao);

    const sql = await api.generateSQL('List products', {timeout: 100});

    assert.equal(sql, 'SELECT id FROM zt_product');
    assert.deepEqual(Array.from(fixture.getChatOptions().tools, function(tool) { return tool.name; }), [
        'getZentaoDatabaseTables',
        'getZentaoDatabaseTable',
        'generateSql'
    ]);
});

test('treats generated SQL checks as format validation rather than a SQL security parser', async function()
{
    const agent = {
        getPrompt: function() { return 'schema prompt'; },
        getTools: function()
        {
            return [{name: 'getZentaoDatabaseTables'}, {name: 'getZentaoDatabaseTable'}];
        }
    };
    const fixture = createStore(agent, "SELECT '--;#' AS punctuation FROM zt_product;");
    const api = loadAPI(fixture.store);

    const sql = await api.generateSQL('Return punctuation', {timeout: 100});

    assert.equal(sql, "SELECT '--;#' AS punctuation FROM zt_product");
});

test('rejects a tool result that is not a SELECT statement', async function()
{
    const agent = {
        getPrompt: function() { return 'schema prompt'; },
        getTools: function()
        {
            return [{name: 'getZentaoDatabaseTables'}, {name: 'getZentaoDatabaseTable'}];
        }
    };
    const fixture = createStore(agent, 'DELETE FROM zt_product');
    const api = loadAPI(fixture.store);

    await assert.rejects(
        api.generateSQL('Delete products', {timeout: 10}),
        function(error)
        {
            assert.equal(error.naturalLanguageSafe, true);
            assert.equal(error.message, 'AI service is temporarily unavailable.');
            return true;
        }
    );
});
