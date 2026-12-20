(function (root) {
    'use strict';

    function chooseTab(available, preferred) {
        return available.includes(preferred) ? preferred : available[0] || null;
    }

    function nextTab(available, active, key) {
        if (!available.length) return null;
        if (key === 'Home') return available[0];
        if (key === 'End') return available[available.length - 1];
        const index = Math.max(0, available.indexOf(active));
        const offset = key === 'ArrowLeft' ? -1 : 1;
        return available[(index + offset + available.length) % available.length];
    }

    function normalizeText(value) {
        return String(value ?? '').replace(/\s+/g, ' ').trim();
    }

    function initials(value) {
        const words = normalizeText(value).split(' ').filter(Boolean).slice(0, 2);
        return words.map(word => Array.from(word)[0] || '').join('').toLocaleUpperCase() || '—';
    }

    function safeRecordUrl(value, origin) {
        try {
            const url = new URL(value, origin);
            return url.origin === origin && ['https:', 'http:'].includes(url.protocol) ? url.href : null;
        } catch {
            return null;
        }
    }

    function load(key) {
        try {
            return root.sessionStorage.getItem(key);
        } catch {
            return null;
        }
    }

    function save(key, value) {
        try {
            root.sessionStorage.setItem(key, value);
        } catch {}
    }

    function initTabs(board) {
        const tablist = board.querySelector('[data-studio-tablist]');
        if (!tablist) return;
        const buttons = Array.from(tablist.querySelectorAll('[data-studio-tab]'));
        const panels = new Map(Array.from(board.querySelectorAll('[data-studio-panel]')).map(panel => [panel.dataset.studioPanel, panel]));
        const tabs = buttons.filter(button => panels.has(button.dataset.studioTab));
        const key = 'patrozen.studio.tabs.' + (document.body.dataset.workspaceUser || 'guest') + '.' + board.dataset.studioTabs;
        const idPrefix = 'studio-' + board.dataset.studioTabs;
        const empty = board.querySelector('[data-studio-empty]');
        let active = load(key);

        function isAvailable(id) {
            const panel = panels.get(id);
            if (!panel) return false;
            const widgets = Array.from(panel.querySelectorAll('[data-widget]'));
            return !widgets.length || widgets.some(widget => !widget.hidden);
        }

        function available() {
            return tabs.map(button => button.dataset.studioTab).filter(isAvailable);
        }

        function select(preferred, remember = false, focus = false) {
            const choices = available();
            active = chooseTab(choices, preferred);

            tabs.forEach(button => {
                const id = button.dataset.studioTab;
                const selected = active === id;
                button.hidden = !choices.includes(id);
                button.setAttribute('aria-selected', String(selected));
                button.tabIndex = selected ? 0 : -1;
                panels.get(id).hidden = !selected;
                if (selected && focus) {
                    button.focus({ preventScroll: true });
                    button.scrollIntoView({ block: 'nearest', inline: 'nearest' });
                }
            });

            if (empty) empty.hidden = active !== null;
            if (remember && active) save(key, active);
        }

        tablist.setAttribute('role', 'tablist');
        tabs.forEach(button => {
            const id = button.dataset.studioTab;
            const panel = panels.get(id);
            button.id = idPrefix + '-tab-' + id;
            panel.id = idPrefix + '-panel-' + id;
            button.setAttribute('role', 'tab');
            button.setAttribute('aria-controls', panel.id);
            panel.setAttribute('role', 'tabpanel');
            panel.setAttribute('aria-labelledby', button.id);
            button.addEventListener('click', () => select(id, true));
            button.addEventListener('keydown', event => {
                if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;
                event.preventDefault();
                select(nextTab(available(), active, event.key), true, true);
            });
        });
        board.dataset.studioReady = 'true';
        select(active);
        if (typeof MutationObserver !== 'undefined') {
            const observer = new MutationObserver(records => {
                if (records.some(record => record.target.hasAttribute('data-widget'))) select(active);
            });
            observer.observe(board, { subtree: true, attributes: true, attributeFilter: ['hidden'] });
        }
    }

    function makeElement(tag, className, value) {
        const element = document.createElement(tag);
        if (className) element.className = className;
        if (value !== undefined) element.textContent = value;
        return element;
    }

    function icon(name) {
        const element = makeElement('i', 'bi bi-' + name);
        element.setAttribute('aria-hidden', 'true');
        return element;
    }

    function control(label, name) {
        const button = makeElement('button', 'crm-studio-preview-control');
        button.type = 'button';
        button.title = label;
        button.setAttribute('aria-label', label);
        button.append(icon(name));
        return button;
    }

    function createPreview() {
        const dialog = makeElement('dialog', 'crm-studio-preview');
        dialog.setAttribute('aria-labelledby', 'studio-preview-title');
        const top = makeElement('header', 'crm-studio-preview-top');
        const position = makeElement('span', 'crm-studio-preview-position');
        position.setAttribute('aria-live', 'polite');
        const previous = control('Previous record', 'chevron-up');
        const next = control('Next record', 'chevron-down');
        const close = control('Close preview', 'x-lg');
        top.append(position, previous, next, close);

        const body = makeElement('div', 'crm-studio-preview-body');
        const label = makeElement('p', 'crm-studio-preview-label');
        const title = makeElement('h2', 'crm-studio-preview-title');
        title.id = 'studio-preview-title';
        const fields = makeElement('dl', 'crm-studio-preview-details');
        body.append(label, title, fields);

        const footer = makeElement('footer', 'crm-studio-preview-footer');
        const open = makeElement('a', 'ws-btn', 'Open record');
        open.append(icon('arrow-up-right'));
        footer.append(open);
        dialog.append(top, body, footer);
        document.body.append(dialog);
        let current = null;
        let trigger = null;

        function clearActiveRow() {
            current?.records[current.index]?.row.removeAttribute('data-studio-preview-active');
        }

        function render() {
            const record = current.records[current.index];
            position.textContent = (current.index + 1) + ' of ' + current.records.length + ' on this page';
            previous.disabled = current.index === 0;
            next.disabled = current.index === current.records.length - 1;
            label.textContent = record.label;
            title.textContent = record.title;
            fields.replaceChildren();
            record.fields.forEach(field => {
                const item = makeElement('div', 'crm-studio-preview-field');
                item.append(makeElement('dt', '', field.label), makeElement('dd', '', field.value || '—'));
                fields.append(item);
            });
            open.href = record.url;
            record.row.setAttribute('data-studio-preview-active', '');
            body.scrollTop = 0;
        }

        function move(delta) {
            if (!current) return;
            const index = current.index + delta;
            if (index < 0 || index >= current.records.length) return;
            clearActiveRow();
            current.index = index;
            render();
        }

        previous.addEventListener('click', () => move(-1));
        next.addEventListener('click', () => move(1));
        close.addEventListener('click', () => dialog.close());
        dialog.addEventListener('click', event => {
            if (event.target !== dialog) return;
            const bounds = dialog.getBoundingClientRect();
            if (event.clientX < bounds.left || event.clientX > bounds.right) dialog.close();
        });
        dialog.addEventListener('close', () => {
            clearActiveRow();
            current = null;
            if (trigger?.isConnected) trigger.focus({ preventScroll: true });
            trigger = null;
        });

        return {
            show(records, index, source) {
                if (!records[index]) return;
                if (typeof dialog.showModal !== 'function') {
                    root.location.assign(records[index].url);
                    return;
                }
                if (dialog.open) clearActiveRow();
                current = { records, index };
                trigger = source;
                render();
                if (!dialog.open) dialog.showModal();
                close.focus();
            }
        };
    }

    let preview;

    function initGrid(dataset) {
        const table = dataset.querySelector('[data-grid-table]');
        const heading = table?.tHead?.rows[0];
        if (!heading || !table.dataset.gridReady || table.dataset.studioGrid) return;
        const headers = Array.from(heading.cells);
        const anchor = headers.find(cell => cell.hasAttribute('data-grid-fixed')) || headers.find(cell => !cell.hasAttribute('data-grid-selection-column') && !cell.classList.contains('crm-data-check'));
        if (!anchor) return;
        const anchorIndex = headers.indexOf(anchor);
        const check = headers.find(cell => cell.hasAttribute('data-grid-selection-column') || cell.classList.contains('crm-data-check'));
        const numberLabels = /^(total|paid|balance|value|amount|arr|due amount|price)$/i;
        const rows = Array.from(table.tBodies).flatMap(body => Array.from(body.rows)).filter(row => row.cells.length === headers.length && Array.from(row.cells).every(cell => cell.colSpan === 1));
        const checkedWidth = check ? check.getBoundingClientRect().width : 0;
        table.style.setProperty('--studio-anchor-left', checkedWidth + 'px');
        anchor.setAttribute('data-studio-anchor', '');
        headers.forEach((header, index) => {
            if (numberLabels.test(normalizeText(header.textContent))) {
                header.setAttribute('data-studio-number', '');
                rows.forEach(row => row.cells[index].setAttribute('data-studio-number', ''));
            }
        });
        if (typeof ResizeObserver !== 'undefined' && check) {
            const observer = new ResizeObserver(() => table.style.setProperty('--studio-anchor-left', check.getBoundingClientRect().width + 'px'));
            observer.observe(check);
        }

        const records = [];
        const type = dataset.dataset.crmDataset || '';
        const names = { users: 'User', leads: 'Lead', projects: 'Project', invoices: 'Invoice', tasks: 'Task', 'portal-projects': 'Project', 'portal-invoices': 'Invoice' };
        const glyphs = { projects: 'folder2', 'portal-projects': 'folder2', invoices: 'receipt', 'portal-invoices': 'receipt', tasks: 'check2-square' };

        rows.forEach(row => {
            const primary = row.cells[anchorIndex];
            primary.setAttribute('data-studio-anchor', '');
            const link = primary.querySelector('a[href]');
            const url = link && safeRecordUrl(link.getAttribute('href'), root.location.origin);
            if (!url) return;
            const title = normalizeText(link.textContent);
            if (!title) return;
            const fields = headers.flatMap((header, index) => {
                const label = normalizeText(header.textContent);
                if (!label || header.hasAttribute('data-grid-action') || header.hasAttribute('data-grid-selection-column') || header.classList.contains('crm-data-check')) return [];
                const cell = row.cells[index];
                const value = normalizeText(cell.textContent);
                return [{ label, value }];
            });
            primary.dataset.gridExportValue = normalizeText(primary.innerText || primary.textContent);
            let recordView = primary.querySelector('.crm-data-person');
            if (!recordView) {
                recordView = makeElement('div', 'crm-studio-record');
                const picture = makeElement('span', 'crm-studio-record-icon');
                picture.setAttribute('aria-hidden', 'true');
                if (glyphs[type]) picture.append(icon(glyphs[type]));
                else picture.textContent = initials(title);
                const copy = makeElement('div', 'crm-studio-record-copy');
                while (primary.firstChild) copy.append(primary.firstChild);
                recordView.append(picture, copy);
                primary.append(recordView);
            }
            const button = makeElement('button', 'crm-studio-preview-button');
            button.type = 'button';
            button.title = 'Quick view';
            button.setAttribute('aria-label', 'Quick view ' + title);
            button.append(icon('layout-sidebar-inset-reverse'));
            recordView.append(button);
            const record = { row, label: names[type] || normalizeText(anchor.textContent), title, url, fields };
            const index = records.length;
            records.push(record);
            button.addEventListener('click', event => {
                event.stopPropagation();
                preview ||= createPreview();
                preview.show(records, index, button);
            });
        });
        table.dataset.studioGrid = 'true';
    }

    function start() {
        document.querySelectorAll('[data-studio-tabs]').forEach(initTabs);
        document.querySelectorAll('[data-crm-dataset]').forEach(initGrid);
    }

    if (typeof module !== 'undefined' && module.exports) {
        module.exports = { chooseTab, nextTab, normalizeText, initials, safeRecordUrl };
    }
    if (typeof document !== 'undefined') {
        if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, { once: true });
        else start();
    }
})(typeof window !== 'undefined' ? window : globalThis);
