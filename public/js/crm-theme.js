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
        });
    }

    apply(theme);

    document.addEventListener('DOMContentLoaded', () => {
        apply(root.dataset.crmTheme);
        document.querySelectorAll('[data-theme-toggle]').forEach(button => {
            button.addEventListener('click', () => {
                const next = root.dataset.crmTheme === 'dark' ? 'light' : 'dark';
                apply(next);
                try {
                    localStorage.setItem('patrozen-crm-theme', next);
                } catch {}
            });
        });
    });
})();
