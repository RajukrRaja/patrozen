(() => {
  'use strict';
  const header = document.querySelector('[data-pz-navigation]');
  if (!header) return;
  const nav = header.querySelector('#primary-navigation');
  const toggle = header.querySelector('[data-pz-nav-toggle]');
  const groups = [...header.querySelectorAll('[data-pz-nav-group]')];
  if (!nav || !toggle) return;
  const drawer = header.querySelector('[data-pz-nav-drawer]');
  const drawerContent = drawer?.querySelector('[data-pz-drawer-content]');
  const drawerClose = drawer?.querySelector('[data-pz-drawer-close]');
  const navAnchor = document.createTextNode('');
  nav.before(navAnchor);
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
  const supportsDrawer = Boolean(drawer && drawerContent && typeof drawer.showModal === 'function');
  let closeTimer = null;
  let wantsOpen = false;
  const desktop = window.matchMedia('(min-width: 1280px)');
  const hover = window.matchMedia('(hover: hover) and (pointer: fine)');
  const search = header.querySelector('[data-pz-nav-search]');
  const query = search?.querySelector('[data-pz-nav-query]');
  const results = [...(search?.querySelectorAll('[data-pz-nav-results] li') || [])];
  const empty = search?.querySelector('[data-pz-nav-empty]');
  const closeSearch = () => { if (search?.open) search.open = false; };
  const filterSearch = () => {
    const words = (query?.value || '').toLowerCase().trim().split(/\s+/).filter(Boolean);
    let matches = 0;
    results.forEach(item => {
      item.hidden = !words.every(word => item.textContent.toLowerCase().includes(word));
      if (!item.hidden) matches++;
    });
    if (empty) empty.hidden = matches !== 0;
  };
  query?.addEventListener('input', filterSearch);
  const timers = new Map();
  const clear = group => { clearTimeout(timers.get(group)); timers.delete(group); };
  const warmImages = group => group.querySelectorAll('img[loading="lazy"]').forEach(img => { img.fetchPriority = 'low'; img.loading = 'eager'; });
  const update = group => { group.querySelector('summary')?.setAttribute('aria-expanded', String(group.open)); if(group.open) warmImages(group); };
  const closeGroups = except => groups.forEach(group => { if (group !== except) { clear(group); if(group.open){group.open = false; update(group);} } });
  const restoreNav = () => {
    if (nav.parentElement === drawerContent) navAnchor.after(nav);
  };
  const setToggle = open => {
    nav.classList.toggle('is-open', open);
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
  };
  const finishClose = (restoreFocus = true) => {
    clearTimeout(closeTimer);
    closeTimer = null;
    if (wantsOpen) return;
    drawer?.classList.remove('is-visible');
    if (drawer?.open) drawer.close();
    document.documentElement.classList.remove('pz-nav-drawer-open');
    closeGroups();
    restoreNav();
    if (restoreFocus && !desktop.matches) toggle.focus({preventScroll:true});
  };
  const setMobile = (open, immediate = false, restoreFocus = true) => {
    if (desktop.matches) open = false;
    if (!supportsDrawer) {
      if (open) closeSearch();
      setToggle(open);
      if (!open) closeGroups();
      return;
    }
    if (open) {
      wantsOpen = true;
      clearTimeout(closeTimer);
      closeTimer = null;
      closeSearch();
      setToggle(true);
      if (nav.parentElement !== drawerContent) drawerContent.append(nav);
      if (!drawer.open) {
        drawer.showModal();
        drawerContent.scrollTop = 0;
        drawerClose?.focus({preventScroll:true});
      }
      document.documentElement.classList.add('pz-nav-drawer-open');
      void drawer.offsetWidth;
      drawer.classList.add('is-visible');
      return;
    }
    wantsOpen = false;
    setToggle(false);
    if (!drawer.open) {
      closeGroups();
      restoreNav();
      return;
    }
    drawer.classList.remove('is-visible');
    clearTimeout(closeTimer);
    if (immediate || reduced.matches) finishClose(restoreFocus);
    else closeTimer = setTimeout(() => finishClose(restoreFocus), 340);
  };
  drawerClose?.addEventListener('click', () => setMobile(false));
  drawer?.addEventListener('click', event => {
    if (event.target === drawer) setMobile(false);
  });
  drawer?.addEventListener('cancel', event => {
    event.preventDefault();
    setMobile(false);
  });
  drawer?.addEventListener('close', () => {
    if (drawer.open) return;
    wantsOpen = false;
    setToggle(false);
    document.documentElement.classList.remove('pz-nav-drawer-open');
    closeGroups();
    restoreNav();
  });
  header.classList.add('pz-nav-enhanced');
  let lastHeight=0;
  const sizeHeader=entries=>{const height=Math.round(entries?.[0]?.borderBoxSize?.[0]?.blockSize||header.offsetHeight);if(height!==lastHeight){lastHeight=height;header.style.setProperty('--pz-header-height',height+'px');}};
  if('ResizeObserver' in window)new ResizeObserver(sizeHeader).observe(header);else {sizeHeader();window.addEventListener('resize',()=>sizeHeader(),{passive:true});}
  search?.addEventListener('toggle', () => {
    search.querySelector('summary')?.setAttribute('aria-expanded', String(search.open));
    if (search.open) {
      setMobile(false, true, false);
      closeGroups();
      filterSearch();
      query?.focus();
    }
  });
  toggle.addEventListener('click', () => setMobile(toggle.getAttribute('aria-expanded') !== 'true'));
  groups.forEach(group => {
    update(group);
    group.addEventListener('toggle', () => {
      update(group);
      if (group.open) { closeSearch(); closeGroups(group); }
    });
    group.addEventListener('pointerenter', event => {
      if (!desktop.matches || !hover.matches || event.pointerType !== 'mouse') return;
      clear(group);
      if (group.open) return;
      timers.set(group, setTimeout(() => {
        if (!desktop.matches || !group.matches(':hover')) return;
        if (groups.some(other => other !== group && other.open && other.querySelector('.pz-mega')?.contains(document.activeElement))) return;
        closeSearch();
        closeGroups(group);
        group.open = true;
        update(group);
      }, 100));
    });
    group.addEventListener('pointerleave', event => {
      clear(group);
      if (!desktop.matches || !hover.matches || event.pointerType !== 'mouse' || !group.open) return;
      timers.set(group, setTimeout(() => {
        if (!group.contains(document.activeElement)) { group.open = false; update(group); }
      }, 220));
    });
    group.addEventListener('focusout', event => {
      if (event.relatedTarget && !group.contains(event.relatedTarget)) {
        clear(group);
        group.open = false;
        update(group);
      }
    });
    group.querySelector('summary')?.addEventListener('click', event => {
      clear(group);
      // On hover-capable desktops the menu is already open from hover; a mouse
      // click should not immediately toggle it closed (the old two-click bug).
      if (desktop.matches && hover.matches && event.detail > 0) {
        event.preventDefault();
        closeSearch();
        closeGroups(group);
        group.open = true;
        update(group);
      }
    });
  });
  nav.addEventListener('click', event => { const link = event.target.closest('a[href]'); if (!link) return; if (link.target === '_blank' || link.hasAttribute('download')) { setMobile(false, true, false); return; } /* Let navigation start before closing the drawer; closing/moving the nav synchronously cancels Explore-link navigation on mobile. */ setTimeout(() => setMobile(false, true, false), 350); });
  document.addEventListener('pointerdown', event => {
    if (!header.contains(event.target) && !drawer?.open) { setMobile(false, true, false); closeSearch(); }
  });
  header.addEventListener('focusout', event => {
    if (event.relatedTarget && !header.contains(event.relatedTarget) && !drawer?.open) { setMobile(false, true, false); closeSearch(); }
  });
  document.addEventListener('keydown', event => {
    if (event.key !== 'Escape' || document.getElementById('leadModalBackdrop')?.classList.contains('open') || document.getElementById('panChatPanel')?.classList.contains('open')) return;
    if (search?.open) {
      closeSearch();
      search.querySelector('summary')?.focus();
      event.preventDefault();
      return;
    }
    const group = groups.find(item => item.open);
    if (group) {
      clear(group);
      const focused = group.contains(document.activeElement);
      group.open = false;
      update(group);
      if (focused) group.querySelector('summary')?.focus();
      event.preventDefault();
    } else if (nav.classList.contains('is-open')) {
      setMobile(false);
      if (!supportsDrawer) toggle.focus();
      event.preventDefault();
    }
  });
  desktop.addEventListener('change', () => {
    const focused = nav.contains(document.activeElement);
    const drawerFocused = drawer?.contains(document.activeElement);
    closeSearch();
    setMobile(false, true, false);
    if (!desktop.matches && focused) toggle.focus();
    else if (desktop.matches && (drawerFocused || document.activeElement === toggle)) header.querySelector('.pz-nav-brand')?.focus();
  });
})();
