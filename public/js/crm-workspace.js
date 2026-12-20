(() => {
    const sidebar = document.querySelector('#workspace-sidebar');
    const toggle = document.querySelector('[data-nav-toggle]');
    const filter = document.querySelector('[data-nav-filter]');
    const mobile = matchMedia('(max-width: 960px)');

    function setNavigation(open) {
        if (!sidebar || !toggle) return;
        sidebar.classList.toggle('crm-nav-open', open);
        toggle.setAttribute('aria-expanded', String(open));
    }

    if (toggle) {
        toggle.addEventListener('click', () => {
            setNavigation(toggle.getAttribute('aria-expanded') !== 'true');
        });
    }

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && mobile.matches && toggle?.getAttribute('aria-expanded') === 'true') {
            setNavigation(false);
            toggle.focus();
        }
    });

    mobile.addEventListener('change', () => setNavigation(false));

    if (filter) {
        filter.addEventListener('input', () => {
            const query = filter.value.trim().toLocaleLowerCase();
            let visible = 0;

            document.querySelectorAll('[data-nav-group]').forEach(group => {
                let matches = 0;
                group.querySelectorAll('[data-nav-link]').forEach(link => {
                    const found = link.textContent.toLocaleLowerCase().includes(query);
                    link.hidden = !found;
                    if (found) matches++;
                });
                group.hidden = matches === 0;
                visible += matches;
            });

            const empty = document.querySelector('[data-nav-empty]');
            if (empty) empty.hidden = visible !== 0;
        });
    }

    document.querySelectorAll('[data-password-toggle]').forEach(button => {
        const input = document.getElementById(button.dataset.passwordToggle);
        if (!input) return;

        button.addEventListener('click', () => {
            const visible = input.type === 'password';
            input.type = visible ? 'text' : 'password';
            button.textContent = visible ? 'Hide' : 'Show';
            button.setAttribute('aria-pressed', String(visible));
        });
    });

    const password = document.querySelector('[data-password-strength]');
    const strength = document.querySelector('[data-strength-output]');

    if (password && strength) {
        password.addEventListener('input', () => {
            const length = password.value.length;
            const rules = [length >= 12, /[A-Z]/.test(password.value), /[0-9]/.test(password.value), /[^A-Za-z0-9]/.test(password.value)];
            const score = length >= 12 ? rules.filter(Boolean).length : 0;
            strength.dataset.strength = String(score);
            strength.textContent = length === 0 ? 'Use at least 12 characters.' : length < 12 ? 'Add more characters.' : score >= 3 ? 'Good length and variety.' : 'Consider adding numbers or symbols.';
        });
    }
})();
