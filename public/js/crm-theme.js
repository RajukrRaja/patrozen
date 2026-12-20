(() => {
    const root = document.documentElement;
    let preferred = null;

    try {
        preferred = localStorage.getItem('patrozen-crm-theme');
    } catch {}

    const systemDark = typeof matchMedia === 'function' && matchMedia('(prefers-color-scheme: dark)').matches;
    const theme = preferred === 'light' || preferred === 'dark' ? preferred : systemDark ? 'dark' : 'light';

    function apply(value) {
        root.dataset.crmTheme = value;
        root.dataset.bsTheme = value;
        document.querySelectorAll('[data-theme-label]').forEach(label => {
            label.textContent = value === 'dark' ? 'Light mode' : 'Dark mode';
        });
        document.querySelectorAll('[data-theme-toggle]').forEach(button => {
            button.setAttribute('aria-pressed', String(value === 'dark'));
            button.setAttribute('aria-label', value === 'dark' ? 'Switch to light mode' : 'Switch to dark mode');
        });
    }

    apply(theme);

    document.addEventListener('DOMContentLoaded', () => {
        apply(root.dataset.crmTheme);
        document.querySelectorAll('[data-theme-toggle]').forEach(button => {
            button.addEventListener('click', () => {
                const next = root.dataset.crmTheme === 'dark' ? 'light' : 'dark';
                preferred = next;
                apply(next);
                try {
                    localStorage.setItem('patrozen-crm-theme', next);
                } catch {}
            });
        });
    });

    if (typeof matchMedia === 'function') {
        const media = matchMedia('(prefers-color-scheme: dark)');
        media.addEventListener('change', event => {
            if (preferred !== 'light' && preferred !== 'dark') apply(event.matches ? 'dark' : 'light');
        });
        window.addEventListener('storage', event => {
            if (event.key !== 'patrozen-crm-theme' && event.key !== null) return;
            preferred = event.key === null ? null : event.newValue;
            apply(preferred === 'light' || preferred === 'dark' ? preferred : media.matches ? 'dark' : 'light');
        });
    }
})();
