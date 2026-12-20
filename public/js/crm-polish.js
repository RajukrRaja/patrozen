(() => {
    const regions = Array.from(document.querySelectorAll('.ws-table,.pm-table-wrap,.table-responsive,.overflow-x-auto,.resilience-table'))
        .filter(region => region.querySelector('table'));

    const pending = new Set();
    let scheduled = false;

    function measure(region) {
        const max = Math.max(0, region.scrollWidth - region.clientWidth);
        const overflow = max > 2;
        region.dataset.scrollRegion = '';
        region.dataset.overflow = String(overflow);
        region.dataset.scrollStart = String(region.scrollLeft <= 2);
        region.dataset.scrollEnd = String(region.scrollLeft >= max - 2);

        if (!region.hasAttribute('data-original-tabindex')) {
            region.dataset.originalTabindex = region.getAttribute('tabindex') ?? '';
        }

        if (overflow) {
            if (!region.hasAttribute('tabindex')) region.tabIndex = 0;
            if (!region.hasAttribute('role')) region.setAttribute('role', 'region');
            if (!region.hasAttribute('aria-label')) region.setAttribute('aria-label', 'Scrollable table');
        } else if (region.dataset.originalTabindex === '') {
            region.removeAttribute('tabindex');
        }
    }

    function schedule(region) {
        pending.add(region);
        if (scheduled) return;
        scheduled = true;

        requestAnimationFrame(() => {
            pending.forEach(measure);
            pending.clear();
            scheduled = false;
        });
    }

    const observer = typeof ResizeObserver !== 'undefined'
        ? new ResizeObserver(entries => {
            entries.forEach(entry => {
                const region = entry.target.matches('[data-scroll-region]')
                    ? entry.target
                    : entry.target.closest('[data-scroll-region]');
                if (region) schedule(region);
            });
        })
        : null;

    regions.forEach(region => {
        measure(region);
        region.addEventListener('scroll', () => schedule(region), { passive: true });
        observer?.observe(region);
        const table = region.querySelector('table');
        if (table) observer?.observe(table);

        region.addEventListener('keydown', event => {
            if (event.target !== region || region.dataset.overflow !== 'true') return;
            if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;

            event.preventDefault();
            const reduced = document.documentElement.dataset.crmMotion === 'reduced' || matchMedia('(prefers-reduced-motion: reduce)').matches;
            const target = event.key === 'Home' ? 0
                : event.key === 'End' ? region.scrollWidth
                : region.scrollLeft + (event.key === 'ArrowRight' ? 150 : -150);
            region.scrollTo({ left: target, behavior: reduced ? 'auto' : 'smooth' });
        });
    });

    if (!observer) window.addEventListener('resize', () => regions.forEach(schedule), { passive: true });

    const bars = document.querySelectorAll('[data-chart-value]');
    if (!bars.length) return;

    const tooltip = document.createElement('div');
    tooltip.className = 'crm-chart-tooltip';
    tooltip.id = 'crm-chart-tooltip';
    tooltip.setAttribute('role', 'tooltip');
    tooltip.hidden = true;
    document.body.append(tooltip);
    let active = null;

    function hide() {
        if (active) active.removeAttribute('aria-describedby');
        tooltip.hidden = true;
        active = null;
    }

    function show(bar) {
        if (!bar.dataset.chartValue) return;
        if (active && active !== bar) active.removeAttribute('aria-describedby');

        active = bar;
        tooltip.textContent = bar.dataset.chartValue;
        tooltip.hidden = false;
        bar.setAttribute('aria-describedby', tooltip.id);

        const rect = bar.getBoundingClientRect();
        const width = tooltip.offsetWidth;
        const height = tooltip.offsetHeight;
        const left = Math.max(8, Math.min(window.innerWidth - width - 8, rect.left + (rect.width - width) / 2));
        const top = rect.top - height - 7 > 4 ? rect.top - height - 7 : rect.bottom + 7;
        tooltip.style.left = `${left}px`;
        tooltip.style.top = `${Math.max(4, Math.min(window.innerHeight - height - 4, top))}px`;
    }

    bars.forEach(bar => {
        bar.addEventListener('pointerenter', () => show(bar));
        bar.addEventListener('pointerleave', () => {
            if (document.activeElement !== bar && active === bar) hide();
        });
        bar.addEventListener('focus', () => show(bar));
        bar.addEventListener('blur', () => {
            if (active === bar) hide();
        });
    });

    window.addEventListener('scroll', hide, { passive: true, capture: true });
    window.addEventListener('resize', hide, { passive: true });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') hide();
    });
})();
