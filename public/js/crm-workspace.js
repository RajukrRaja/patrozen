(() => {
    const sidebar = document.querySelector('#workspace-sidebar');
    const toggle = document.querySelector('[data-nav-toggle]');
    const filter = document.querySelector('[data-nav-filter]');
    const backdrop = document.querySelector('[data-nav-backdrop]');
    const searchTrigger = document.querySelector('[data-nav-search]');
    const mobile = matchMedia('(max-width: 960px)');
    const root = document.body;
    const role = root.dataset.workspaceRole || 'guest';
    const user = root.dataset.workspaceUser || 'guest';
    const storageKey = `patrozen-workspace-${role}-${user}`;

    function read(key, fallback) {
        try {
            return JSON.parse(localStorage.getItem(`${storageKey}-${key}`)) ?? fallback;
        } catch {
            return fallback;
        }
    }

    function write(key, value) {
        try {
            localStorage.setItem(`${storageKey}-${key}`, JSON.stringify(value));
        } catch {}
    }

    function setNavigation(open, remember = false) {
        if (!sidebar || !toggle) return;
        root.classList.toggle('crm-sidebar-closed', !mobile.matches && !open);
        root.classList.toggle('crm-sidebar-visible', mobile.matches && open);
        toggle.setAttribute('aria-expanded', String(open));
        if (backdrop) backdrop.hidden = !(mobile.matches && open);
        sidebar.inert = mobile.matches && !open;
        if (remember && !mobile.matches) write('sidebar', open);
    }

    if (sidebar && toggle) {
        setNavigation(!mobile.matches && read('sidebar', true));
        toggle.addEventListener('click', () => {
            setNavigation(toggle.getAttribute('aria-expanded') !== 'true', true);
        });
        function dismissNavigation() {
            setNavigation(false);
            toggle.focus();
        }
        backdrop?.addEventListener('click', dismissNavigation);
        sidebar.querySelector('[data-nav-dismiss]')?.addEventListener('click', dismissNavigation);
        mobile.addEventListener('change', () => setNavigation(!mobile.matches && read('sidebar', true)));
    }

    if (filter && searchTrigger) {
        searchTrigger.addEventListener('click', () => {
            setNavigation(true, true);
            sidebar.scrollTop = 0;
            filter.focus({ preventScroll: true });
            filter.select();
        });

        document.addEventListener('keydown', event => {
            if ((event.ctrlKey || event.metaKey) && !event.altKey && event.key.toLowerCase() === 'k') {
                event.preventDefault();
                searchTrigger.click();
            }
        });

        filter.addEventListener('keydown', event => {
            if (event.key === 'Escape' && filter.value) {
                event.stopPropagation();
                filter.value = '';
                filter.dispatchEvent(new Event('input'));
            } else if (event.key === 'ArrowDown') {
                const first = Array.from(sidebar.querySelectorAll('[data-nav-link]')).find(link => !link.hidden && link.getClientRects().length);
                if (first) {
                    event.preventDefault();
                    first.focus();
                }
            }
        });
    }

    const groups = Array.from(document.querySelectorAll('details[data-nav-group]'));
    const savedGroups = read('groups', {});
    const openState = savedGroups && typeof savedGroups === 'object' && !Array.isArray(savedGroups) ? savedGroups : {};
    groups.forEach(group => {
        if (group.hasAttribute('data-nav-active') || openState[group.dataset.navKey]) group.open = true;
        group.querySelector('summary')?.addEventListener('click', event => {
            if (!mobile.matches && root.classList.contains('crm-sidebar-closed')) {
                event.preventDefault();
                setNavigation(true, true);
                group.open = true;
                group.querySelector('summary')?.focus();
            }
        });
        group.addEventListener('toggle', () => {
            if (filter?.value.trim()) return;
            openState[group.dataset.navKey] = group.open;
            write('groups', openState);
        });
    });

    if (filter) {
        let snapshot = null;
        filter.addEventListener('input', () => {
            const query = filter.value.trim().toLocaleLowerCase();
            if (query && snapshot === null) snapshot = new Map(groups.map(group => [group, group.open]));
            let visible = 0;

            document.querySelectorAll('[data-nav-section]').forEach(section => {
                section.hidden = Boolean(query);
            });

            document.querySelectorAll('[data-nav-group]').forEach(group => {
                let matches = 0;
                const groupName = group.querySelector('summary')?.textContent.toLocaleLowerCase() || '';
                group.querySelectorAll('[data-nav-link]').forEach(link => {
                    const found = !query || groupName.includes(query) || link.textContent.toLocaleLowerCase().includes(query);
                    link.hidden = !found;
                    if (found) matches++;
                });
                group.hidden = matches === 0;
                if (group.tagName === 'DETAILS') {
                    if (query) group.open = matches > 0;
                    else if (snapshot) group.open = snapshot.get(group) ?? false;
                }
                visible += matches;
            });

            if (!query) snapshot = null;
            const empty = document.querySelector('[data-nav-empty]');
            if (empty) empty.hidden = visible !== 0;
        });
    }

    const topMenus = Array.from(document.querySelectorAll('[data-top-menu]'));
    topMenus.forEach(menu => {
        menu.addEventListener('toggle', () => {
            if (menu.open) topMenus.forEach(other => {
                if (other !== menu) other.open = false;
            });
        });
    });

    document.addEventListener('click', event => {
        topMenus.forEach(menu => {
            if (menu.open && !menu.contains(event.target)) menu.open = false;
        });
    });

    document.addEventListener('keydown', event => {
        if (event.key !== 'Escape') return;
        const activeMenu = topMenus.find(menu => menu.open);
        if (activeMenu) {
            activeMenu.open = false;
            activeMenu.querySelector('summary')?.focus();
        } else if (mobile.matches && toggle?.getAttribute('aria-expanded') === 'true') {
            setNavigation(false);
            toggle.focus();
        }
    });

    const settings = document.querySelector('[data-widget-settings]');
    if (settings) {
        const choices = Array.from(settings.querySelectorAll('[data-widget-choice]'));
        const widgets = Array.from(document.querySelectorAll('[data-widget]'));
        const savedWidgets = read('widgets', {});
        let state = savedWidgets && typeof savedWidgets === 'object' && !Array.isArray(savedWidgets) ? savedWidgets : {};

        function updateWidgets() {
            widgets.forEach(widget => {
                widget.hidden = state[widget.dataset.widget] === false;
            });
            choices.forEach(choice => {
                choice.checked = state[choice.dataset.widgetChoice] !== false;
            });
            document.querySelectorAll('.crm-widget-row').forEach(row => {
                row.hidden = Array.from(row.children).every(child => child.hidden);
            });
        }

        choices.forEach(choice => {
            choice.addEventListener('change', () => {
                state[choice.dataset.widgetChoice] = choice.checked;
                write('widgets', state);
                updateWidgets();
            });
        });

        settings.querySelector('[data-widget-reset]')?.addEventListener('click', () => {
            state = {};
            write('widgets', state);
            updateWidgets();
        });

        updateWidgets();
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
