(() => {
    'use strict';

    const root = document.querySelector('.va-workspace');
    if (!root) return;

    let report = JSON.parse(root.dataset.report);
    let metric = 'sessions';
    let refreshing = false;
    let liveBusy = false;
    const number = value => new Intl.NumberFormat(undefined, {maximumFractionDigits: 2}).format(Number(value) || 0);
    const display = (value, format) => {
        if (format === 'percent') return (Number(value) || 0).toFixed(1) + '%';
        if (format === 'duration') return Math.floor(value / 60) + 'm ' + (value % 60) + 's';
        return number(value);
    };
    const percent = (value, total) => total > 0 ? Math.min(100, 100 * value / total) : 0;
    const ns = 'http://www.w3.org/2000/svg';

    function node(tag, text, className) {
        const element = document.createElement(tag);
        if (text !== undefined) element.textContent = text;
        if (className) element.className = className;
        return element;
    }

    function svg(tag, attrs, text) {
        const element = document.createElementNS(ns, tag);
        Object.entries(attrs).forEach(([key, value]) => element.setAttribute(key, String(value)));
        if (text !== undefined) element.textContent = text;
        return element;
    }

    function empty(message) {
        return node('p', message, 'va-empty');
    }

    function chart() {
        const target = root.querySelector('[data-va-chart-area]');
        const rows = report.trend || [];
        const width = 720;
        const height = 260;
        const padding = {left: 55, top: 20, right: 20, bottom: 36};
        const innerWidth = width - padding.left - padding.right;
        const innerHeight = height - padding.top - padding.bottom;
        const max = Math.max(1, ...rows.map(row => Number(row[metric]) || 0));
        const step = Math.max(1, Math.ceil(max / 4));
        const ceiling = step * 4;
        const graphic = svg('svg', {viewBox: '0 0 720 260', 'aria-hidden': 'true'});
        target.replaceChildren();
        target.setAttribute('aria-label', 'Daily ' + metric + '. See Daily values for exact counts.');

        for (let i = 0; i <= 4; i++) {
            const y = padding.top + innerHeight - i * innerHeight / 4;
            graphic.append(svg('line', {x1: padding.left, x2: width - padding.right, y1: y, y2: y, class: 'va-gridline'}));
            graphic.append(svg('text', {x: padding.left - 8, y: y + 4, 'text-anchor': 'end'}, number(i * step)));
        }

        const points = rows.map((row, index) => {
            const x = rows.length === 1 ? padding.left + innerWidth / 2 : padding.left + index * innerWidth / Math.max(1, rows.length - 1);
            const y = padding.top + innerHeight - (Number(row[metric]) || 0) / ceiling * innerHeight;
            return {x, y, row};
        });

        if (points.length > 1) {
            const line = points.map((point, index) => (index ? 'L' : 'M') + point.x.toFixed(2) + ' ' + point.y.toFixed(2)).join(' ');
            const baseline = padding.top + innerHeight;
            const area = line + ' L' + points[points.length - 1].x + ' ' + baseline + ' L' + points[0].x + ' ' + baseline + ' Z';
            graphic.append(svg('path', {d: area, class: 'va-area'}));
            graphic.append(svg('path', {d: line, class: 'va-line'}));
        }

        const spacing = Math.max(1, Math.ceil(points.length / 6));
        points.forEach((point, index) => {
            const circle = svg('circle', {cx: point.x, cy: point.y, r: points.length > 30 ? 2.5 : 3.7, class: 'va-point'});
            circle.append(svg('title', {}, point.row.day + ': ' + number(point.row[metric])));
            graphic.append(circle);
            if (index % spacing === 0 || index === points.length - 1) {
                if (index !== points.length - 1 && points.length - 1 - index < spacing / 2) return;
                const label = point.row.day.slice(5);
                graphic.append(svg('text', {x: point.x, y: height - 9, 'text-anchor': 'middle'}, label));
            }
        });

        target.append(graphic);
    }

    function rowsForTable(tbody, rows, columns) {
        const fragment = document.createDocumentFragment();

        if (!rows.length) {
            const row = node('tr');
            const cell = node('td', 'No data in this period.', 'va-empty');
            cell.colSpan = columns;
            row.append(cell);
            fragment.append(row);
        }

        for (const row of rows) {
            const tr = node('tr');
            const label = node('td', row.label);
            label.title = row.label;
            tr.append(label);
            const keys = columns === 2 ? ['total'] : ['sessions', 'pageviews', 'leads'];
            keys.forEach(key => tr.append(node('td', number(row[key]))));
            fragment.append(tr);
        }

        tbody.replaceChildren(fragment);
    }

    function bars(target, rows, total, className) {
        const fragment = document.createDocumentFragment();

        if (!rows.length) fragment.append(empty('No traffic in this period.'));

        rows.forEach(row => {
            const share = percent(row.value, total);
            const element = node('div', undefined, className);
            const header = node('div');
            const value = node('strong', number(row.value) + ' ');
            value.append(node('small', share.toFixed(1) + '%'));
            header.append(node('span', row.label), value);
            const track = node('div', undefined, 'va-progress');
            const fill = node('span');
            fill.style.width = share + '%';
            track.append(fill);
            element.append(header, track);
            fragment.append(element);
        });

        target.replaceChildren(fragment);
    }

    function liveRows(target, rows, key, message) {
        const fragment = document.createDocumentFragment();
        if (!rows.length) fragment.append(empty(message));

        rows.forEach(row => {
            const element = node('div', undefined, 'va-live-row');
            const label = node('span', row.label);
            label.title = row.label;
            element.append(label, node('strong', number(row[key])));
            fragment.append(element);
        });

        target.replaceChildren(fragment);
    }

    function renderReport() {
        const current = report.summary;
        const previous = report.previous;

        root.querySelectorAll('[data-va-metric]').forEach(element => {
            const key = element.dataset.vaMetric;
            const format = element.dataset.format;
            element.textContent = display(current[key], format);
            const delta = root.querySelector('[data-va-delta="' + key + '"]');
            const change = format === 'percent' ? current[key] - previous[key] : previous[key] ? 100 * (current[key] - previous[key]) / previous[key] : null;
            const rounded = change === null ? null : Math.round(change * 10) / 10;
            delta.textContent = rounded === null ? '—' : (rounded > 0 ? '+' : '') + rounded + (format === 'percent' ? ' pp' : '%');
            delta.classList.toggle('va-positive', rounded > 0);
            delta.classList.toggle('va-negative', rounded < 0);
        });

        root.querySelectorAll('[data-va-table]').forEach(tbody => {
            rowsForTable(tbody, report[tbody.dataset.vaTable] || [], Number(tbody.dataset.columns));
        });

        const trend = root.querySelector('[data-va-trend-rows]');
        trend.replaceChildren(...report.trend.map(row => {
            const tr = node('tr');
            tr.append(node('td', row.day));
            ['sessions', 'pageviews', 'leads'].forEach(key => tr.append(node('td', number(row[key]))));
            return tr;
        }));

        bars(root.querySelector('[data-va-channels]'), report.channels.map(row => ({label: row.label, value: row.sessions})), current.sessions, 'va-channel-row');
        bars(root.querySelector('[data-va-funnel]'), [
            {label: 'Sessions', value: current.sessions},
            {label: 'Engaged sessions', value: current.engaged_sessions},
            {label: 'Contact intent', value: current.intent_sessions},
            {label: 'Confirmed enquiries', value: current.converted_sessions}
        ], current.sessions, 'va-funnel-row');

        const mix = root.querySelector('[data-va-mix]');
        const fresh = node('div');
        fresh.append(node('span', 'New sessions'), node('strong', number(current.sessions - current.returning_sessions)));
        const returning = node('div');
        returning.append(node('span', 'Returning sessions'), node('strong', number(current.returning_sessions)));
        mix.replaceChildren(fresh, returning);

        liveRows(root.querySelector('[data-va-devices]'), report.devices, 'sessions', 'No device data yet.');
        chart();
    }

    function renderLive(data) {
        root.querySelectorAll('[data-va-active]').forEach(element => element.textContent = number(data.active));
        liveRows(root.querySelector('[data-va-live-pages]'), data.pages, 'total', 'No active visitors right now.');
        const status = root.querySelector('[data-va-live-status]');
        status.textContent = 'Updated ' + new Date(data.updated_at).toLocaleTimeString([], {hour: '2-digit', minute: '2-digit', second: '2-digit'});
    }

    async function get(url) {
        const response = await fetch(url, {
            credentials: 'same-origin',
            cache: 'no-store',
            headers: {'Accept': 'application/json'},
            signal: AbortSignal.timeout(25000)
        });

        if (!response.ok) throw new Error('Analytics unavailable.');
        return response.json();
    }

    async function refreshLive() {
        if (liveBusy || document.visibilityState !== 'visible') return;
        liveBusy = true;

        try {
            renderLive(await get(root.dataset.liveUrl));
        } catch {
            root.querySelector('[data-va-live-status]').textContent = 'Live update unavailable. Retrying…';
        } finally {
            liveBusy = false;
        }
    }

    async function refreshReport() {
        if (refreshing) return;
        refreshing = true;
        const button = root.querySelector('[data-va-refresh]');
        const status = root.querySelector('[data-va-refresh-status]');
        button.disabled = true;

        try {
            report = await get(root.dataset.summaryUrl);
            renderReport();
            status.textContent = 'Updated ' + new Date().toLocaleTimeString([], {hour: '2-digit', minute: '2-digit'});
            await refreshLive();
        } catch {
            status.textContent = 'Refresh failed. Showing previous data.';
        } finally {
            button.disabled = false;
            refreshing = false;
        }
    }

    root.querySelectorAll('[data-va-chart]').forEach(button => {
        button.addEventListener('click', () => {
            metric = button.dataset.vaChart;
            root.querySelectorAll('[data-va-chart]').forEach(item => item.setAttribute('aria-pressed', String(item === button)));
            chart();
        });
    });

    root.querySelector('[data-va-refresh]').addEventListener('click', refreshReport);
    root.querySelector('[data-va-google]').addEventListener('click', async event => {
        const button = event.currentTarget;
        const status = root.querySelector('[data-va-google-status]');
        button.disabled = true;
        status.textContent = 'Loading Google Analytics…';

        try {
            const data = await get(root.dataset.googleUrl);
            if (data.status !== 'connected') throw new Error('GA4 report unavailable. Check configuration and property access.');
            root.querySelectorAll('[data-va-ga]').forEach(element => element.textContent = number(data[element.dataset.vaGa]));
            status.textContent = 'Google Analytics connected. Metrics follow the Google property timezone and counting rules.';
        } catch (error) {
            status.textContent = error.message;
        } finally {
            button.disabled = false;
        }
    });

    chart();
    renderLive(JSON.parse(root.dataset.live));
    setInterval(refreshLive, 15000);
    document.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'visible') refreshLive();
    });
})();
