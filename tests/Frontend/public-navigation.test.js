import test from 'node:test';
import assert from 'node:assert/strict';
import vm from 'node:vm';
import { readFileSync } from 'node:fs';

const source = readFileSync(new URL('../../public/js/public-navigation.js', import.meta.url), 'utf8');

function fixture({ reduced = false, native = true } = {}) {
    let document;
    const element = () => {
        const events = new Map();
        const classes = new Set();
        const attrs = new Map();
        return {
            parentElement: null,
            open: false,
            offsetWidth: 400,
            offsetHeight: 70,
            scrollTop: 100,
            style: { setProperty() {} },
            classList: {
                add: value => classes.add(value),
                remove: value => classes.delete(value),
                contains: value => classes.has(value),
                toggle: (value, on) => on ? classes.add(value) : classes.delete(value),
            },
            addEventListener(name, callback) { events.set(name, callback); },
            fire(name, extra = {}) { events.get(name)?.({ target: this, preventDefault() {}, ...extra }); },
            setAttribute: (name, value) => attrs.set(name, value),
            getAttribute: name => attrs.get(name),
            querySelector: () => null,
            querySelectorAll: () => [],
            contains(node) {
                for (let current = node; current; current = current.parentElement) if (current === this) return true;
                return false;
            },
            append(node) { node.parentElement = this; },
            focus() { document.activeElement = this; },
        };
    };
    const header = element();
    const shell = element();
    const nav = element();
    const toggle = element();
    const drawer = element();
    const content = element();
    const close = element();
    const brand = element();
    const root = element();
    shell.parentElement = header;
    nav.parentElement = shell;
    toggle.parentElement = shell;
    drawer.parentElement = header;
    content.parentElement = drawer;
    close.parentElement = drawer;
    brand.parentElement = shell;
    nav.before = anchor => { anchor.parentElement = shell; };
    toggle.setAttribute('aria-expanded', 'false');
    header.querySelector = selector => ({
        '#primary-navigation': nav,
        '[data-pz-nav-toggle]': toggle,
        '[data-pz-nav-drawer]': drawer,
        '.pz-nav-brand': brand,
    })[selector] || null;
    drawer.querySelector = selector => ({
        '[data-pz-drawer-content]': content,
        '[data-pz-drawer-close]': close,
    })[selector] || null;
    if (native) drawer.showModal = () => { drawer.open = true; };
    drawer.close = () => { drawer.open = false; drawer.fire('close'); };
    document = Object.assign(element(), {
        querySelector: () => header,
        documentElement: root,
        activeElement: toggle,
        getElementById: () => null,
        createTextNode: () => ({ after(node) { node.parentElement = shell; } }),
    });
    const desktop = Object.assign(element(), { matches: false });
    const window = Object.assign(element(), {
        matchMedia: value => value.includes('1280') ? desktop : { matches: value.includes('reduced') && reduced },
    });
    const callbacks = new Map();
    let nextTimer = 0;
    const settle = () => { for (const [id, fn] of callbacks) { callbacks.delete(id); fn(); } };
    vm.runInNewContext(source, {
        document, window,
        setTimeout: fn => { callbacks.set(++nextTimer, fn); return nextTimer; },
        clearTimeout: id => callbacks.delete(id),
    });
    return { document, root, nav, toggle, drawer, content, close, brand, desktop, shell, settle };
}

test('mobile drawer moves the only menu into the modal, locks scroll and focuses close', () => {
    const f = fixture();
    f.toggle.fire('click');
    assert.equal(f.drawer.open, true);
    assert.equal(f.drawer.classList.contains('is-visible'), true);
    assert.equal(f.nav.parentElement, f.content);
    assert.equal(f.content.scrollTop, 0);
    assert.equal(f.root.classList.contains('pz-nav-drawer-open'), true);
    assert.equal(f.document.activeElement, f.close);
    assert.equal(f.toggle.getAttribute('aria-expanded'), 'true');
});

test('close waits for the slide animation then restores menu, scroll and focus', () => {
    const f = fixture();
    f.toggle.fire('click');
    f.close.fire('click');
    assert.equal(f.drawer.open, true);
    assert.equal(f.drawer.classList.contains('is-visible'), false);
    f.settle();
    assert.equal(f.drawer.open, false);
    assert.equal(f.nav.parentElement, f.shell);
    assert.equal(f.root.classList.contains('pz-nav-drawer-open'), false);
    assert.equal(f.document.activeElement, f.toggle);
});

test('escape, backdrop and reduced motion close the drawer', () => {
    const f = fixture({ reduced: true });
    f.toggle.fire('click');
    f.document.fire('keydown', { key: 'Escape' });
    assert.equal(f.drawer.open, false);
    f.toggle.fire('click');
    f.drawer.fire('click', { target: f.content });
    assert.equal(f.drawer.open, true);
    f.drawer.fire('click');
    assert.equal(f.drawer.open, false);
});

test('desktop resize restores the original navigation and a visible focus target', () => {
    const f = fixture();
    f.toggle.fire('click');
    f.desktop.matches = true;
    f.desktop.fire('change');
    assert.equal(f.drawer.open, false);
    assert.equal(f.nav.parentElement, f.shell);
    assert.equal(f.document.activeElement, f.brand);
});

test('non-dialog browsers retain a working navigation fallback', () => {
    const f = fixture({ native: false });
    f.toggle.fire('click');
    assert.equal(f.nav.classList.contains('is-open'), true);
    assert.equal(f.nav.parentElement, f.shell);
    f.toggle.fire('click');
    assert.equal(f.nav.classList.contains('is-open'), false);
});
