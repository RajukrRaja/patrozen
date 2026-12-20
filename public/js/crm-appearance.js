(() => {
    const families = [
        ['Ocean', [
            ['Ocean teal', '#176f86'], ['Deep sea', '#155e75'], ['Turquoise', '#0891b2'], ['Cyan', '#06b6d4'],
            ['Lagoon', '#0e7490'], ['Marine', '#0369a1'], ['Sky', '#0284c7'], ['Arctic', '#38bdf8']
        ]],
        ['Blue', [
            ['Royal blue', '#2563eb'], ['Cobalt', '#1d4ed8'], ['Sapphire', '#1e40af'], ['Azure', '#3b82f6'],
            ['Midnight blue', '#3730a3'], ['Indigo', '#4f46e5'], ['Periwinkle', '#6366f1'], ['Cornflower', '#6593f5']
        ]],
        ['Violet', [
            ['Violet', '#7c3aed'], ['Amethyst', '#8b5cf6'], ['Lavender', '#a78bfa'], ['Grape', '#6d28d9'],
            ['Plum', '#9333ea'], ['Orchid', '#a855f7'], ['Mulberry', '#86198f'], ['Iris', '#5850ec']
        ]],
        ['Rose', [
            ['Magenta', '#c026d3'], ['Fuchsia', '#d946ef'], ['Pink', '#db2777'], ['Rose', '#e11d48'],
            ['Raspberry', '#be185d'], ['Crimson', '#be123c'], ['Blush', '#f472b6'], ['Coral rose', '#fb7185']
        ]],
        ['Ember', [
            ['Crimson red', '#b91c1c'], ['Scarlet', '#dc2626'], ['Tomato', '#ef4444'], ['Burnt orange', '#c2410c'],
            ['Tangerine', '#ea580c'], ['Orange', '#f97316'], ['Terracotta', '#b45336'], ['Copper', '#a16236']
        ]],
        ['Sunlight', [
            ['Amber', '#d97706'], ['Saffron', '#f59e0b'], ['Gold', '#ca8a04'], ['Honey', '#a16207'],
            ['Ochre', '#b45309'], ['Mustard', '#a3a324'], ['Olive', '#727a24'], ['Lime', '#65a30d']
        ]],
        ['Forest', [
            ['Forest', '#166534'], ['Emerald', '#059669'], ['Jade', '#047857'], ['Mint', '#10b981'],
            ['Green', '#16a34a'], ['Fern', '#15803d'], ['Sea green', '#0d9488'], ['Pine', '#0f766e']
        ]],
        ['Studio', [
            ['Slate', '#475569'], ['Graphite', '#374151'], ['Charcoal', '#334155'], ['Steel', '#526b80'],
            ['Stone', '#78716c'], ['Taupe', '#8b6f62'], ['Dusty blue', '#537b9c'], ['Sage', '#5f8b75']
        ]]
    ];

    const palette = families.flatMap(([family, colors]) => colors.map(([name, color]) => ({
        id: name.toLowerCase().replace(/[^a-z0-9]+/g, '-'),
        name, color, family
    })));

    const defaults = Object.freeze({ accent: 'ocean-teal', density: 'compact', motion: 'system', sidebar: 'tinted' });
    const key = 'patrozen-crm-appearance-v1';

    function rgb(hex) {
        return [1, 3, 5].map(index => parseInt(hex.slice(index, index + 2), 16));
    }

    function mix(first, second, amount) {
        const a = rgb(first);
        const b = rgb(second);
        return '#' + a.map((value, index) => Math.round(value * (1 - amount) + b[index] * amount)
            .toString(16).padStart(2, '0')).join('');
    }

    function luminance(hex) {
        const channels = rgb(hex).map(value => {
            const component = value / 255;
            return component <= 0.04045 ? component / 12.92 : ((component + 0.055) / 1.055) ** 2.4;
        });
        return channels[0] * 0.2126 + channels[1] * 0.7152 + channels[2] * 0.0722;
    }

    function contrast(first, second) {
        const values = [luminance(first), luminance(second)].sort((a, b) => b - a);
        return (values[0] + 0.05) / (values[1] + 0.05);
    }

    function ensureContrast(color, background, toward, target = 4.8) {
        if (contrast(color, background) >= target) return color;
        for (let step = 1; step <= 100; step++) {
            const candidate = mix(color, toward, step / 100);
            if (contrast(candidate, background) >= target) return candidate;
        }
        return toward;
    }

    function derive(accent) {
        const button = ensureContrast(accent, '#ffffff', '#000000');
        const lightSoft = mix(accent, '#ffffff', 0.89);
        const darkSoft = mix(accent, '#202d3d', 0.76);
        const sidebar = mix(accent, '#132536', 0.85);

        return {
            'swatch': accent,
            'button': button,
            'button-hover': mix(button, '#000000', 0.12),
            'light-ink': ensureContrast(button, lightSoft, '#000000'),
            'light-soft': lightSoft,
            'dark-ink': ensureContrast(accent, darkSoft, '#ffffff'),
            'dark-soft': darkSoft,
            'sidebar': sidebar,
            'sidebar-hover': mix(sidebar, '#ffffff', 0.10),
            'sidebar-line': mix(sidebar, '#ffffff', 0.21),
            'indicator': mix(accent, '#ffffff', 0.64),
            'chart': accent,
            'chart-dark': ensureContrast(accent, '#202d3d', '#ffffff', 3.2),
            'chart-previous': mix(accent, '#a5b1bd', 0.76),
        };
    }

    function normalize(value) {
        const input = value && typeof value === 'object' ? value : {};
        return {
            accent: palette.some(item => item.id === input.accent) ? input.accent : defaults.accent,
            density: ['compact', 'comfortable'].includes(input.density) ? input.density : defaults.density,
            motion: ['system', 'reduced'].includes(input.motion) ? input.motion : defaults.motion,
            sidebar: ['tinted', 'neutral'].includes(input.sidebar) ? input.sidebar : defaults.sidebar,
        };
    }

    if (typeof module === 'object' && module.exports) {
        module.exports = { palette, defaults, derive, contrast, normalize };
    }

    if (typeof document === 'undefined') return;

    const root = document.documentElement;

    function read() {
        try {
            return normalize(JSON.parse(localStorage.getItem(key)));
        } catch {
            return normalize(null);
        }
    }

    let state = read();

    function apply() {
        const selected = palette.find(item => item.id === state.accent);
        const colors = derive(selected.color);

        Object.entries(colors).forEach(([name, color]) => root.style.setProperty(`--crm-preset-${name}`, color));
        root.dataset.crmAccent = state.accent;
        root.dataset.crmDensity = state.density;
        root.dataset.crmMotion = state.motion;
        root.dataset.crmSidebar = state.sidebar;

        document.querySelectorAll('[data-accent-name]').forEach(label => {
            label.textContent = selected.name;
        });
        document.querySelectorAll('[data-accent-sample]').forEach(sample => {
            sample.style.setProperty('--swatch', selected.color);
        });
        document.querySelectorAll('[data-accent-choice]').forEach(input => {
            input.checked = input.value === selected.id;
        });
        document.querySelectorAll('[data-appearance-choice]').forEach(input => {
            input.checked = input.value === state[input.dataset.appearanceChoice];
        });
    }

    function update(next) {
        state = normalize({ ...state, ...next });
        apply();
        try {
            localStorage.setItem(key, JSON.stringify(state));
        } catch {}
    }

    apply();

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('[data-appearance-panel]').forEach(panel => {
            const grid = panel.querySelector('[data-accent-grid]');
            if (!grid) return;
            const fragment = document.createDocumentFragment();

            families.forEach(([family]) => {
                const group = document.createElement('div');
                group.className = 'crm-accent-family';
                const title = document.createElement('div');
                title.className = 'crm-accent-family-title';
                title.textContent = family;
                group.append(title);

                const row = document.createElement('div');
                row.className = 'crm-accent-swatches';

                palette.filter(item => item.family === family).forEach(item => {
                    const label = document.createElement('label');
                    label.className = 'crm-accent-option';
                    label.style.setProperty('--swatch', item.color);
                    label.title = item.name;
                    const input = document.createElement('input');
                    input.type = 'radio';
                    input.name = 'crm-accent';
                    input.value = item.id;
                    input.dataset.accentChoice = '';
                    input.setAttribute('aria-label', item.name);
                    input.checked = item.id === state.accent;
                    input.addEventListener('change', () => {
                        if (input.checked) update({ accent: input.value });
                    });

                    const swatch = document.createElement('span');
                    swatch.className = 'crm-accent-swatch';
                    swatch.setAttribute('aria-hidden', 'true');
                    label.append(input, swatch);
                    row.append(label);
                });

                group.append(row);
                fragment.append(group);
            });

            grid.replaceChildren(fragment);

            panel.querySelectorAll('[data-appearance-choice]').forEach(input => {
                input.addEventListener('change', () => {
                    if (input.checked) update({ [input.dataset.appearanceChoice]: input.value });
                });
            });

            panel.querySelector('[data-appearance-reset]')?.addEventListener('click', () => update(defaults));
            panel.hidden = false;
        });

        apply();
    });

    window.addEventListener('storage', event => {
        if (event.key === key || event.key === null) {
            state = read();
            apply();
        }
    });
})();
