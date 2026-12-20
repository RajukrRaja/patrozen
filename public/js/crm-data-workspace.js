(function (root) {
    'use strict';

    function csvCell(value) {
        let text = String(value ?? '').trim();
        if (/^[=+\-@\t\r\n]/.test(text)) text = "'" + text;
        return '"' + text.replace(/"/g, '""') + '"';
    }

    function csvDocument(headers, rows) {
        return [headers, ...rows].map(row => row.map(csvCell).join(',')).join('\r\n');
    }

    function readPreferences(storage, key) {
        try {
            const value = JSON.parse(storage.getItem(key) || '[]');
            return Array.isArray(value) ? value.filter(item => typeof item === 'string') : [];
        } catch {
            return [];
        }
    }

    function writePreferences(storage, key, value) {
        try {
            storage.setItem(key, JSON.stringify(value));
        } catch {}
    }

    function checkState(total, selected) {
        return {
            checked: total > 0 && selected === total,
            indeterminate: selected > 0 && selected < total,
            disabled: total === 0
        };
    }

    function initializeActionMenus(dataset) {
        let active = null;
        const menus = dataset.querySelectorAll('[data-grid-action-menu]');
        if (!menus.length) return;

        function close(restoreFocus = false) {
            if (!active) return;
            const { details, summary } = active;
            active = null;
            details.open = false;
            if (restoreFocus) summary.focus();
        }

        menus.forEach(actions => {
            const details = document.createElement('details');
            details.className = 'crm-row-menu';
            const summary = document.createElement('summary');
            summary.className = 'crm-data-icon';
            summary.setAttribute('aria-label', 'Row actions');
            summary.title = 'Row actions';
            const icon = document.createElement('i');
            icon.className = 'bi bi-three-dots';
            icon.setAttribute('aria-hidden', 'true');
            summary.append(icon);
            const panel = document.createElement('div');
            panel.className = 'crm-row-menu-panel';
            actions.before(details);
            panel.append(actions);
            details.append(summary, panel);
            details.addEventListener('toggle', () => {
                if (!details.open) {
                    if (active?.details === details) active = null;
                    return;
                }
                if (active?.details !== details) close();
                active = { details, summary };
                const rect = summary.getBoundingClientRect();
                const width = panel.offsetWidth;
                const height = panel.offsetHeight;
                const x = Math.max(8, Math.min(rect.right - width, root.innerWidth - width - 8));
                const y = rect.bottom + height + 8 <= root.innerHeight ? rect.bottom + 3 : Math.max(8, rect.top - height - 3);
                panel.style.left = x + 'px';
                panel.style.top = y + 'px';
            });
        });
        document.addEventListener('click', event => {
            if (active && !active.details.contains(event.target)) close();
        });
        document.addEventListener('keydown', event => {
            if (event.key === 'Escape' && active) {
                event.preventDefault();
                close(true);
            }
        });
        root.addEventListener('resize', () => close(), { passive: true });
        document.addEventListener('scroll', event => {
            if (active && !active.details.contains(event.target)) close();
        }, { capture: true, passive: true });
    }

    function initialize(dataset) {
        const table = dataset.querySelector('[data-grid-table]');
        const headerRow = table?.tHead?.rows[0];
        if (!table || !headerRow || table.dataset.gridReady) return;
        const headings = Array.from(headerRow.cells);
        if (headings.length < 2 || headings.some(cell => cell.colSpan !== 1)) return;
        const bodyRows = Array.from(table.tBodies).flatMap(body => Array.from(body.rows));
        const rows = bodyRows.filter(row => row.cells.length === headings.length && Array.from(row.cells).every(cell => cell.colSpan === 1));
        const emptyRows = bodyRows.filter(row => row.cells.length === 1 && row.cells[0].colSpan > 1);
        if (bodyRows.length !== rows.length + emptyRows.length) return;
        const nativeSelection = dataset.hasAttribute('data-grid-native-selection');
        const user = document.body.dataset.workspaceUser || 'guest';
        const key = 'patrozen.crm.columns.' + user + '.' + dataset.dataset.crmDataset;
        let storage;
        try { storage = root.localStorage; } catch { storage = null; }
        const columns = headings.map((cell, index) => ({
            id: cell.dataset.gridKey || cell.textContent.trim().toLowerCase().replace(/[^a-z0-9]+/g, '-') + '-' + index,
            label: cell.textContent.trim(),
            cell,
            cells: rows.map(row => row.cells[index]),
            locked: index === 0 || cell.hasAttribute('data-grid-fixed') || cell.hasAttribute('data-grid-action') || cell.hasAttribute('data-grid-selection-column'),
            exportable: !cell.hasAttribute('data-grid-action') && !cell.hasAttribute('data-grid-selection-column')
        }));
        const selectionArea = dataset.querySelector('[data-grid-selection]');
        const exportButton = dataset.querySelector('[data-grid-export]');
        const controls = dataset.querySelector('[data-grid-tools]');
        const options = dataset.querySelector('[data-grid-column-options]');
        const hiddenColumns = new Set(readPreferences(storage, key).filter(id => columns.some(column => column.id === id && !column.locked)));
        const rowChecks = [];
        let selectAll;

        function newCheckbox(label) {
            const input = document.createElement('input');
            input.type = 'checkbox';
            input.setAttribute('aria-label', label);
            return input;
        }

        if (nativeSelection) {
            selectAll = headerRow.querySelector('input[type="checkbox"]');
            rows.forEach(row => {
                const input = row.querySelector('.lead-row-checkbox');
                if (input) rowChecks.push({ row, input });
            });
        } else if (selectionArea && rows.length) {
            const heading = document.createElement('th');
            heading.className = 'crm-data-check';
            heading.scope = 'col';
            heading.setAttribute('data-grid-selection-column', '');
            selectAll = newCheckbox('Select all rows on this page');
            heading.append(selectAll);
            headerRow.prepend(heading);
            rows.forEach((row, index) => {
                const cell = document.createElement('td');
                cell.className = 'crm-data-check';
                const input = newCheckbox('Select row ' + (index + 1));
                cell.append(input);
                row.prepend(cell);
                rowChecks.push({ row, input });
            });
        }

        function selectedRows() {
            return rowChecks.filter(entry => entry.input.checked).map(entry => entry.row);
        }

        function syncSelection() {
            const count = selectedRows().length;
            rowChecks.forEach(({ row, input }) => {
                row.dataset.selected = String(input.checked);
            });
            if (selectAll) Object.assign(selectAll, checkState(rowChecks.length, count));
            if (selectionArea) {
                selectionArea.hidden = !rowChecks.length;
                selectionArea.textContent = count + ' selected';
            }
            if (exportButton) exportButton.hidden = !count || nativeSelection;
            const bulkCount = dataset.querySelector('[data-lead-count]');
            if (bulkCount) bulkCount.textContent = count ? '(' + count + ')' : '';
        }

        if (selectAll) {
            selectAll.addEventListener('change', () => {
                rowChecks.forEach(({ input }) => { input.checked = selectAll.checked; });
                syncSelection();
            });
        }
        rowChecks.forEach(({ input }) => input.addEventListener('change', syncSelection));
        syncSelection();

        function syncColumns() {
            columns.forEach(column => {
                const hidden = !column.locked && hiddenColumns.has(column.id);
                column.cell.hidden = hidden;
                column.cells.forEach(cell => { cell.hidden = hidden; });
            });
            const visibleCount = columns.filter(column => !column.cell.hidden).length + (!nativeSelection && selectAll ? 1 : 0);
            emptyRows.forEach(row => { row.cells[0].colSpan = visibleCount; });
            writePreferences(storage, key, [...hiddenColumns]);
            table.dispatchEvent(new Event('crm:columns-changed', { bubbles: true }));
        }

        if (controls && options && columns.some(column => !column.locked)) {
            controls.hidden = false;
            columns.filter(column => !column.locked).forEach(column => {
                const label = document.createElement('label');
                const input = newCheckbox('Show ' + column.label);
                input.checked = !hiddenColumns.has(column.id);
                input.addEventListener('change', () => {
                    if (input.checked) hiddenColumns.delete(column.id);
                    else hiddenColumns.add(column.id);
                    syncColumns();
                });
                label.append(input, document.createTextNode(column.label));
                options.append(label);
            });
            const reset = document.createElement('button');
            reset.type = 'button';
            reset.className = 'crm-data-button';
            reset.textContent = 'Show all columns';
            reset.addEventListener('click', () => {
                hiddenColumns.clear();
                options.querySelectorAll('input').forEach(input => { input.checked = true; });
                syncColumns();
            });
            options.append(reset);
            syncColumns();
            const details = options.closest('details');
            document.addEventListener('click', event => {
                if (details.open && !details.contains(event.target)) details.open = false;
            });
            details.addEventListener('keydown', event => {
                if (event.key === 'Escape' && details.open) {
                    details.open = false;
                    details.querySelector('summary')?.focus();
                }
            });
        }

        if (exportButton && !nativeSelection) {
            exportButton.addEventListener('click', () => {
                const indices = selectedRows().map(row => rows.indexOf(row));
                if (!indices.length) return;
                const visible = columns.filter(column => column.exportable && !column.cell.hidden);
                if (!visible.length) return;
                const data = indices.map(index => visible.map(column => {
                    const cell = column.cells[index];
                    return (cell.dataset.gridExportValue ?? (cell.innerText || cell.textContent || '')).trim().replace(/\s+/g, ' ');
                }));
                const csv = csvDocument(visible.map(column => column.label), data);
                const url = URL.createObjectURL(new Blob(['\ufeff', csv], { type: 'text/csv;charset=utf-8' }));
                const link = document.createElement('a');
                link.href = url;
                link.download = 'patrozen-' + dataset.dataset.crmDataset + '-selected.csv';
                document.body.append(link);
                link.click();
                link.remove();
                root.setTimeout(() => URL.revokeObjectURL(url), 1000);
            });
        }

        initializeActionMenus(dataset);
        table.dataset.gridReady = 'true';
    }

    if (typeof module !== 'undefined' && module.exports) {
        module.exports = { csvCell, csvDocument, readPreferences, writePreferences, checkState };
    }
    if (typeof document !== 'undefined') {
        const start = () => document.querySelectorAll('[data-crm-dataset]').forEach(initialize);
        if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, { once: true });
        else start();
    }
})(typeof window !== 'undefined' ? window : globalThis);
