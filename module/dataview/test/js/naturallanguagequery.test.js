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

test('formats prompt length labels without executing translation text as a format string', function()
{
    const api = loadAPI(createStore(null, '').store);

    assert.equal(api.formatPromptTooLongLabel('Maximum %s characters.', 1000), 'Maximum 1000 characters.');
    assert.equal(api.formatPromptTooLongLabel('Maximum %d characters.', 750), 'Maximum 750 characters.');
    assert.equal(api.formatPromptTooLongLabel('Progress 100%; maximum %s.', 500), 'Progress 100%; maximum 500.');
    assert.equal(api.formatPromptTooLongLabel('Description is too long.', 500), 'Description is too long. (500)');
    assert.equal(api.formatPromptTooLongLabel('Progress 100%%; maximum %s.', 250), 'Progress 100%; maximum 250.');
});

test('allows SQL punctuation inside quoted values', async function()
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

test('rejects multiple statements, comments, side effects, locks, and system schemas', function()
{
    const api = loadAPI(createStore(null, '').store);
    const rejectedSQL = [
        'SELECT 1; SELECT 2',
        'SELECT * FROM zt_product -- hidden clause',
        'SELECT * FROM zt_product # hidden clause',
        'SELECT /* hidden */ * FROM zt_product',
        'SELECT SLEEP(10)',
        'SELECT BENCHMARK(1000, SHA1(1))',
        "SELECT LOAD_FILE('/etc/passwd')",
        "SELECT 1 INTO OUTFILE '/tmp/result'",
        'SELECT * FROM zt_product FOR UPDATE',
        'SELECT * FROM information_schema.tables',
        'SELECT * FROM `mysql`.user'
    ];

    rejectedSQL.forEach(function(sql)
    {
        assert.throws(function() { api.normalizeGeneratedSQL(sql); }, function(error)
        {
            assert.equal(error.naturalLanguageSafe, true, sql);
            return true;
        });
    });
});

test('accepts one read-only SELECT with an optional trailing semicolon', function()
{
    const api = loadAPI(createStore(null, '').store);

    assert.equal(api.normalizeGeneratedSQL('SELECT id FROM zt_product;'), 'SELECT id FROM zt_product');
    assert.equal(api.normalizeGeneratedSQL("SELECT '--;#' AS punctuation"), "SELECT '--;#' AS punctuation");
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
