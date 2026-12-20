import { readFileSync } from 'node:fs';
import vm from 'node:vm';
import assert from 'node:assert/strict';
import test from 'node:test';

const source = readFileSync(new URL('../../public/js/crm-appearance.js', import.meta.url), 'utf8');
const module = { exports: {} };
vm.runInNewContext(source, { module });
const { palette, defaults, derive, contrast, normalize, advancedGroups, advancedSettings, buildAdvancedCss, normalizeAdvanced, optionDatasetKey } = module.exports;

test('contains 64 distinct named presets grouped into eight color families', () => {
    assert.equal(palette.length, 64);
    assert.equal(new Set(palette.map(item => item.id)).size, 64);
    assert.equal(new Set(palette.map(item => item.color)).size, 64);
    assert.equal(new Set(palette.map(item => item.family)).size, 8);
    for (const color of palette) assert.match(color.color, /^#[\da-f]{6}$/);
});

test('all presets retain readable button text and accessible light and dark links', () => {
    for (const item of palette) {
        const colors = derive(item.color);
        for (const value of Object.values(colors)) assert.match(value, /^#[\da-f]{6}$/);
        assert.ok(contrast(colors.button, '#ffffff') >= 4.5, item.name + ' button');
        assert.ok(contrast(colors['button-hover'], '#ffffff') >= 4.5, item.name + ' hover');
        assert.ok(contrast(colors['light-ink'], '#ffffff') >= 4.5, item.name + ' light');
        assert.ok(contrast(colors['light-ink'], colors['light-soft']) >= 4.5, item.name + ' light tint');
        assert.ok(contrast(colors['dark-ink'], '#202d3d') >= 4.5, item.name + ' dark');
        assert.ok(contrast(colors['dark-ink'], colors['dark-soft']) >= 4.5, item.name + ' dark tint');
        assert.ok(contrast(colors.sidebar, '#dde7ed') >= 4.5, item.name + ' sidebar');
    }
});

test('invalid saved settings are reset without accepting arbitrary colors', () => {
    assert.deepEqual(normalize(null), defaults);
    assert.deepEqual(normalize({ accent: '<script>', density: 'huge', motion: 'unknown', sidebar: 'other' }), defaults);
    const valid = normalize({ accent: 'gold', density: 'comfortable', motion: 'reduced', sidebar: 'neutral' });
    assert.equal(valid.accent, 'gold');
    assert.equal(valid.density, 'comfortable');
    assert.equal(valid.motion, 'reduced');
    assert.equal(valid.sidebar, 'neutral');
});

test('reads a saved preset early and updates all appearance tokens', () => {
    const events = {};
    const properties = new Map();
    const document = {
        documentElement: { dataset: {}, style: { setProperty: (key, value) => properties.set(key, value) } },
        querySelectorAll: () => [],
        addEventListener: (type, callback) => { events[type] = callback; },
    };
    const storage = {
        getItem: () => JSON.stringify({ accent: 'magenta', density: 'comfortable', motion: 'reduced', sidebar: 'neutral' }),
    };
    vm.runInNewContext(source, { document, localStorage: storage, window: { addEventListener: () => {} } });
    assert.equal(document.documentElement.dataset.crmAccent, 'magenta');
    assert.equal(document.documentElement.dataset.crmDensity, 'comfortable');
    assert.equal(document.documentElement.dataset.crmMotion, 'reduced');
    assert.equal(document.documentElement.dataset.crmSidebar, 'neutral');
    assert.equal(properties.get('--crm-preset-swatch'), '#c026d3');
    assert.equal(typeof events.DOMContentLoaded, 'function');
});

test('blocked storage safely falls back to default appearance', () => {
    const document = {
        documentElement: { dataset: {}, style: { setProperty: () => {} } },
        querySelectorAll: () => [],
        addEventListener: () => {},
    };
    vm.runInNewContext(source, {
        document,
        localStorage: { getItem: () => { throw new Error('Storage disabled'); } },
        window: { addEventListener: () => {} },
    });
    assert.equal(document.documentElement.dataset.crmAccent, 'ocean-teal');
    assert.equal(document.documentElement.dataset.crmDensity, 'compact');
});

test('renders the palette controls, applies a selection and resets the workspace', () => {
    function element(tag = 'div') {
        return {
            tag,
            children: [],
            dataset: {},
            style: { setProperty() {} },
            events: {},
            append(...children) { this.children.push(...children); },
            replaceChildren(...children) { this.children = children; },
            setAttribute() {},
            addEventListener(type, callback) { this.events[type] = callback; },
        };
    }

    const grid = element();
    const reset = element('button');
    const density = element('input');
    density.dataset.appearanceChoice = 'density';
    density.value = 'comfortable';
    const panel = element('details');
    panel.hidden = true;
    panel.querySelector = selector => selector === '[data-accent-grid]' ? grid : selector === '[data-appearance-reset]' ? reset : null;
    panel.querySelectorAll = selector => selector === '[data-appearance-choice]' ? [density] : [];
    const events = {};
    const properties = new Map();
    const name = element('span');
    const sample = element('span');
    const saved = new Map();

    function inputs(node) {
        return node.children.flatMap(child => [
            ...(child.tag === 'input' ? [child] : []),
            ...inputs(child),
        ]);
    }

    const doc = {
        documentElement: { dataset: {}, style: { setProperty: (key, value) => properties.set(key, value) } },
        createElement: element,
        createDocumentFragment: () => element('fragment'),
        addEventListener: (type, callback) => { events[type] = callback; },
        querySelectorAll: selector => ({
            '[data-appearance-panel]': [panel],
            '[data-accent-choice]': inputs(grid),
            '[data-appearance-choice]': [density],
            '[data-accent-name]': [name],
            '[data-accent-sample]': [sample],
        })[selector] || [],
    };

    vm.runInNewContext(source, {
        document: doc,
        localStorage: { getItem: key => saved.get(key) ?? null, setItem: (key, value) => saved.set(key, value) },
        window: { addEventListener() {} },
    });

    events.DOMContentLoaded();
    assert.equal(panel.hidden, false);
    assert.equal(inputs(grid).length, 64);
    const selection = inputs(grid).find(input => input.value === 'rose');
    selection.checked = true;
    selection.events.change();
    assert.equal(doc.documentElement.dataset.crmAccent, 'rose');
    assert.equal(properties.get('--crm-preset-swatch'), '#e11d48');
    assert.equal(name.textContent, 'Rose');
    assert.equal(inputs(grid).filter(input => input.checked).length, 1);

    density.checked = true;
    density.events.change();
    assert.equal(doc.documentElement.dataset.crmDensity, 'comfortable');

    reset.events.click();
    assert.equal(doc.documentElement.dataset.crmAccent, defaults.accent);
    assert.equal(doc.documentElement.dataset.crmDensity, 'compact');
    assert.equal(name.textContent, 'Ocean teal');
    assert.equal(JSON.parse(saved.get('patrozen-crm-appearance-v1')).accent, 'ocean-teal');
});

test('advanced settings have unique safe identifiers, mapped options and generated CSS', () => {
    assert.equal(advancedSettings.length, 152);
    assert.equal(advancedGroups.length, 11);
    assert.equal(new Set(advancedSettings.map(setting => setting.id)).size, advancedSettings.length);
    const css = readFileSync(new URL('../../public/css/crm-appearance-options.css', import.meta.url), 'utf8');
    assert.equal(css, buildAdvancedCss());
    const keys = new Set();
    for (const setting of advancedSettings) {
        assert.match(setting.id, /^[a-z][a-z0-9-]+$/);
        assert.ok(setting.label && setting.selector.startsWith('&'));
        assert.ok(setting.options.length >= 1);
        assert.equal(new Set(setting.options.map(option => option.id)).size, setting.options.length);
        assert.ok(!keys.has(optionDatasetKey(setting.id)));
        keys.add(optionDatasetKey(setting.id));
        for (const option of setting.options) {
            assert.match(option.id, /^[a-z][a-z0-9-]*$/);
            assert.notEqual(option.id, 'default');
            assert.ok(css.includes('[data-crm-opt-' + setting.id + '="' + option.id + '"]'));
            assert.equal(normalizeAdvanced({ [setting.id]: option.id })[setting.id], option.id);
        }
    }
});

test('advanced preferences reject unknown keys, CSS injection, invalid options and defaults', () => {
    const clean = normalizeAdvanced(JSON.parse('{"sidebar-width":"wide","nav-radius":"default","heading-size":"<script>","unknown":"x","__proto__":{"polluted":true}}'));
    assert.equal(JSON.stringify(clean), '{"sidebar-width":"wide"}');
    assert.equal(JSON.stringify(normalizeAdvanced([])), '{}');
    assert.equal(JSON.stringify(normalizeAdvanced(null)), '{}');
    assert.equal(JSON.stringify(normalize({ accent: 'gold', advanced: { 'sidebar-width': 'wide' } }).advanced), '{"sidebar-width":"wide"}');
});

test('saved advanced preferences apply before paint and synchronize across tabs', () => {
    let stored = JSON.stringify({ advanced: { 'sidebar-width': 'wide', 'table-text-size': 'large', 'bogus': 'anything' } });
    const listeners = {};
    const document = {
        documentElement: { dataset: {}, style: { setProperty() {} } },
        querySelectorAll: () => [],
        addEventListener() {},
    };
    vm.runInNewContext(source, {
        document,
        localStorage: { getItem: () => stored },
        window: { addEventListener: (event, handler) => { listeners[event] = handler; } },
    });
    assert.equal(document.documentElement.dataset.crmOptSidebarWidth, 'wide');
    assert.equal(document.documentElement.dataset.crmOptTableTextSize, 'large');
    assert.equal(document.documentElement.dataset.crmOptBogus, undefined);
    stored = JSON.stringify({ advanced: { 'nav-radius': 'pill' } });
    listeners.storage({ key: 'patrozen-crm-appearance-v1' });
    assert.equal(document.documentElement.dataset.crmOptSidebarWidth, undefined);
    assert.equal(document.documentElement.dataset.crmOptTableTextSize, undefined);
    assert.equal(document.documentElement.dataset.crmOptNavRadius, 'pill');
});

test('advanced panel renders every setting, searches, persists, resets groups and resets all', () => {
    function element(tag = 'div') {
        return {
            tag, children: [], dataset: {}, style: { setProperty() {} }, events: {},
            hidden: false, open: false, value: '',
            append(...children) { this.children.push(...children); },
            replaceChildren(...children) { this.children = children; },
            setAttribute() {},
            addEventListener(type, callback) { this.events[type] = callback; },
        };
    }
    const grid = element(), container = element(), search = element('input'), status = element('span'), reset = element('button');
    const panel = element('details');
    panel.querySelector = selector => ({
        '[data-accent-grid]': grid, '[data-advanced-options]': container,
        '[data-appearance-search]': search, '[data-appearance-status]': status,
        '[data-appearance-reset]': reset,
    })[selector] || null;
    panel.querySelectorAll = () => [];
    const events = {}, stored = new Map();
    const walk = (node, condition) => node.children.flatMap(child => [
        ...(condition(child) ? [child] : []), ...walk(child, condition),
    ]);
    const document = {
        documentElement: { dataset: {}, style: { setProperty() {} } },
        createElement: element, createDocumentFragment: () => element('fragment'),
        addEventListener: (event, handler) => { events[event] = handler; },
        querySelectorAll: selector => ({
            '[data-appearance-panel]': [panel],
            '[data-advanced-choice]': walk(container, node => node.tag === 'select'),
        })[selector] || [],
    };
    vm.runInNewContext(source, {
        document, localStorage: {
            getItem: key => stored.get(key) ?? null,
            setItem: (key, value) => stored.set(key, value),
        },
        window: { addEventListener() {} },
    });
    events.DOMContentLoaded();
    const controls = walk(container, node => node.tag === 'select');
    assert.equal(controls.length, advancedSettings.length);
    assert.equal(container.children.length, advancedGroups.length);
    assert.equal(status.textContent, '152 advanced settings');
    for (const setting of advancedSettings) {
        const control = controls.find(input => input.dataset.advancedChoice === setting.id);
        assert.ok(control);
        assert.equal(control.children.length, setting.options.length + 1);
        assert.equal(control.children[0].value, 'default');
    }
    const sidebar = controls.find(input => input.dataset.advancedChoice === 'sidebar-width');
    const table = controls.find(input => input.dataset.advancedChoice === 'table-row-height');
    search.value = 'sidebar width';
    search.events.input();
    assert.equal(status.textContent, '2 matching settings');
    assert.equal(container.children.filter(group => !group.hidden).length, 1);
    assert.equal(container.children.filter(group => group.open).length, 1);
    sidebar.value = 'wide';
    sidebar.events.change();
    table.value = 'spacious';
    table.events.change();
    assert.equal(document.documentElement.dataset.crmOptSidebarWidth, 'wide');
    assert.equal(document.documentElement.dataset.crmOptTableRowHeight, 'spacious');
    assert.equal(JSON.parse(stored.get('patrozen-crm-appearance-v1')).advanced['sidebar-width'], 'wide');
    const group = container.children.find(group => group.open);
    walk(group, node => node.tag === 'button')[0].events.click();
    assert.equal(sidebar.value, 'default');
    assert.equal(document.documentElement.dataset.crmOptSidebarWidth, undefined);
    assert.equal(table.value, 'spacious');
    search.value = '';
    search.events.input();
    assert.equal(status.textContent, '152 advanced settings');
    assert.equal(container.children.filter(group => !group.hidden).length, advancedGroups.length);
    reset.events.click();
    assert.equal(table.value, 'default');
    assert.equal(document.documentElement.dataset.crmOptTableRowHeight, undefined);
    assert.equal(JSON.stringify(JSON.parse(stored.get('patrozen-crm-appearance-v1')).advanced), '{}');
});
