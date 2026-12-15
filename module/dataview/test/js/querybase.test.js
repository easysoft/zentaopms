const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const test = require('node:test');
const vm = require('node:vm');

const script = fs.readFileSync(path.resolve(__dirname, '../../js/querybase.js'), 'utf8');

function loadQueryBase()
{
    const state = {
        classes: new Map(),
        props: new Map(),
        texts: new Map(),
        timers: [],
        triggers: new Map(),
        values: new Map([['#sql', 'SELECT 1']])
    };
    const callbacks = {done: [], fail: [], always: []};
    const request = {
        done: function(callback) { callbacks.done.push(callback); return request; },
        fail: function(callback) { callbacks.fail.push(callback); return request; },
        always: function(callback) { callbacks.always.push(callback); return request; }
    };

    class Collection
    {
        constructor(selector)
        {
            this.selector = selector;
            this.length = 1;
        }

        addClass(name) { getClasses(this.selector).add(name); return this; }
        removeClass(name) { getClasses(this.selector).delete(name); return this; }
        prop(name, value) { state.props.set(this.selector + ':' + name, value); return this; }
        empty() { state.texts.set(this.selector, ''); return this; }
        text(value) { state.texts.set(this.selector, value); return this; }
        last() { return this; }
        find(selector) { return new Collection(this.selector + ' ' + selector); }
        ready() { return this; }
        data(name)
        {
            if(this.selector === '#queryPanel' && name === 'queryFailedLabel') return 'Localized query failure';
            return undefined;
        }
        val(value)
        {
            if(arguments.length)
            {
                state.values.set(this.selector, value);
                return this;
            }
            return state.values.get(this.selector);
        }
        trigger(name)
        {
            const events = state.triggers.get(this.selector) || [];
            events.push(name);
            state.triggers.set(this.selector, events);
            return this;
        }
    }

    function getClasses(selector)
    {
        if(!state.classes.has(selector)) state.classes.set(selector, new Set());
        return state.classes.get(selector);
    }

    const document = {};
    const dollar = function(selector) { return new Collection(selector === document ? 'document' : selector); };
    dollar.ajax = function(options)
    {
        state.ajaxOptions = options;
        return request;
    };

    const DataStorage = {driver: 'mysql', pageID: 1, pivot: null, recPerPage: 20};
    const context = vm.createContext({
        $: dollar,
        Array,
        DataStorage,
        Object,
        console,
        createLink: function() { return '/dataview/ajaxQuery'; },
        document,
        drawTable: function(fields, rows) { state.drawn = {fields, rows}; },
        latin1ToBase64: function(sql) { return 'encoded:' + sql; },
        lang: {queryFailed: 'Language query failure'},
        setTimeout: function(callback, delay) { state.timers.push({callback, delay}); },
        clearTimeout: function() {},
        window: {}
    });
    context.window = context;
    vm.runInContext(script, context, {filename: 'querybase.js'});
    context.drawTable = function(fields, rows) { state.drawn = {fields, rows}; };

    return {callbacks, context, DataStorage, request, state};
}

test('returns the real JSON request and reports transport failures', function()
{
    const fixture = loadQueryBase();

    const result = fixture.context.query();
    assert.equal(result, fixture.request);
    assert.equal(fixture.state.ajaxOptions.dataType, 'json');
    assert.equal(fixture.state.ajaxOptions.data.sql, 'encoded:SELECT 1');
    assert.equal(fixture.state.props.get('.query:disabled'), true);

    fixture.callbacks.fail[0]();
    fixture.callbacks.always[0]();

    assert.equal(fixture.state.texts.get('#queryPanel .error .query-error-message, td'), 'Localized query failure');
    assert.equal(fixture.state.classes.get('#queryPanel .error').has('hidden'), false);
    assert.equal(fixture.state.props.get('.query:disabled'), false);
    assert.equal(fixture.state.drawn.fields.length, 0);
    assert.equal(fixture.state.drawn.rows.length, 0);
});

test('renders server errors as text instead of HTML', function()
{
    const fixture = loadQueryBase();
    fixture.context.query();

    fixture.callbacks.done[0]({result: 'fail', message: '<strong>unsafe</strong>'});

    assert.equal(fixture.state.texts.get('#queryPanel .error .query-error-message, td'), '<strong>unsafe</strong>');
});

test('retries an on-demand synchronization response', function()
{
    const fixture = loadQueryBase();
    fixture.context.query();

    fixture.callbacks.done[0]({
        result: 'fail',
        code: 'olap_table_syncing',
        runID: 'olap-run-test',
        retryAfter: 3,
        message: 'Synchronizing'
    });

    assert.equal(fixture.state.texts.get('#queryPanel .error .query-error-message, td'), 'Synchronizing');
    assert.equal(fixture.state.timers.length, 1);
    assert.equal(fixture.state.timers[0].delay, 3000);

    fixture.state.timers[0].callback();
    assert.equal(fixture.state.ajaxOptions.data.sql, 'encoded:SELECT 1');
});

test('applies generated SQL through the same input and change events as user input', function()
{
    const fixture = loadQueryBase();

    fixture.context.applyLegacyNaturalLanguageSQL('SELECT id FROM zt_product');

    assert.equal(fixture.state.values.get('#sql'), 'SELECT id FROM zt_product');
    assert.deepEqual(fixture.state.triggers.get('#sql'), ['input', 'change']);
    assert.equal(Object.hasOwn(fixture.DataStorage, 'mode'), false);
    assert.equal(Object.hasOwn(fixture.DataStorage, 'sql'), false);
});
