(() => {
    'use strict';

    const images = [...document.querySelectorAll('img[data-pz-motion-gif][data-pz-motion-poster]')];
    const controls = [...document.querySelectorAll('[data-pz-illustration-toggle]')];

    if (!images.length) return;

    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
    const connection = navigator.connection;
    const state = new Map(images.map(image => [image, {ratio: 0, hovered: false, focused: false, failed: false}]));
    const limit = 2;
    const key = 'patrozen-illustrations-preference';
    let userChoice = null;
    let scheduled = false;

    try {
        const value = sessionStorage.getItem(key);
        if (value === 'play' || value === 'pause') userChoice = value;
    } catch {}

    function enabled() {
        return userChoice === 'play' || (userChoice !== 'pause' && !reduced.matches && !connection?.saveData);
    }

    function setPlaying(image, playing) {
        if (playing && state.get(image).failed) return;

        if (playing) {
            if (image.dataset.pzMotionPlaying === 'true') return;
            image.dataset.pzMotionPlaying = 'true';
            image.src = image.dataset.pzMotionGif;
        } else {
            if (image.dataset.pzMotionPlaying !== 'true') return;
            image.dataset.pzMotionPlaying = 'false';
            image.src = image.dataset.pzMotionPoster;
        }
    }

    function updateControls() {
        const playing = enabled();
        document.body.classList.toggle('pz-scenes-paused', !playing);

        for (const button of controls) {
            button.hidden = false;
            button.setAttribute('aria-pressed', String(!playing));

            const label = button.querySelector('[data-pz-illustration-label]');
            const icon = button.querySelector('[data-pz-illustration-icon]');

            if (label) label.textContent = playing ? 'Pause illustrations' : 'Play illustrations';
            if (icon) icon.textContent = playing ? 'Ⅱ' : '▶';
        }
    }

    function refresh() {
        scheduled = false;

        const canPlay = enabled() && document.visibilityState !== 'hidden';
        const candidates = canPlay ? images
            .filter(image => {
                const item = state.get(image);
                return !item.failed && item.ratio >= 0.12 && image.getClientRects().length > 0;
            })
            .sort((a, b) => {
                const score = image => {
                    const item = state.get(image);
                    return item.ratio + (item.hovered || item.focused ? 4 : 0) + (image.dataset.pzMotionPriority === 'true' ? 1.5 : 0);
                };
                return score(b) - score(a);
            })
            .slice(0, limit) : [];

        const active = new Set(candidates);
        for (const image of images) setPlaying(image, active.has(image));
        updateControls();
    }

    function schedule() {
        if (scheduled) return;
        scheduled = true;
        requestAnimationFrame(refresh);
    }

    function updateFallbackVisibility() {
        for (const image of images) {
            const rect = image.getBoundingClientRect();
            const overlap = Math.max(0, Math.min(rect.bottom, innerHeight) - Math.max(rect.top, 0));
            state.get(image).ratio = rect.height ? Math.min(1, overlap / rect.height) : 0;
        }
        schedule();
    }

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(entries => {
            for (const entry of entries) state.get(entry.target).ratio = entry.intersectionRatio;
            schedule();
        }, {threshold: [0, 0.12, 0.3, 0.6, 0.9, 1]});

        images.forEach(image => observer.observe(image));
    } else {
        addEventListener('scroll', updateFallbackVisibility, {passive: true});
        addEventListener('resize', updateFallbackVisibility, {passive: true});
        updateFallbackVisibility();
    }

    for (const image of images) {
        const item = state.get(image);
        const target = image.closest('a, figure') || image;

        target.addEventListener('pointerenter', () => {
            item.hovered = true;
            schedule();
        });

        target.addEventListener('pointerleave', () => {
            item.hovered = false;
            schedule();
        });

        target.addEventListener('focusin', () => {
            item.focused = true;
            schedule();
        });

        target.addEventListener('focusout', () => {
            item.focused = false;
            schedule();
        });

        image.addEventListener('error', () => {
            if (image.dataset.pzMotionPlaying !== 'true') return;
            item.failed = true;
            setPlaying(image, false);
            schedule();
        });
    }

    for (const button of controls) {
        button.addEventListener('click', () => {
            userChoice = enabled() ? 'pause' : 'play';
            try { sessionStorage.setItem(key, userChoice); } catch {}
            refresh();
        });
    }

    const sceneTimers = new WeakMap();
    function respondToScene(event) {
        if (!enabled()) return;
        const region = event.target.closest('[data-pz-scene-region]');
        const scene = region?.querySelector('[data-pz-work-scene]');
        if (!scene || scene.hasAttribute('data-pz-scene-react')) return;
        if (event.type === 'click' && !event.target.closest('button, a, label')) return;
        if (event.type === 'input' && !event.target.matches('input, textarea, select')) return;
        clearTimeout(sceneTimers.get(scene));
        scene.removeAttribute('data-pz-scene-react');
        requestAnimationFrame(() => {
            if (!enabled()) return;
            scene.setAttribute('data-pz-scene-react', '');
            sceneTimers.set(scene, setTimeout(() => scene.removeAttribute('data-pz-scene-react'), 650));
        });
    }

    document.addEventListener('click', respondToScene);
    document.addEventListener('change', respondToScene);
    document.addEventListener('input', respondToScene);

    const rotationSource = document.querySelector('[data-pz-hero-rotation]');
    const hero = rotationSource?.parentElement.querySelector('img[data-pz-motion-gif]');
    if (hero) {
        let slides = [];
        try {
            slides = JSON.parse(rotationSource.textContent).filter(slide => slide.key && slide.poster && slide.gif && slide.alt);
        } catch {}
        if (slides.length > 1) {
            const heroKey = 'patrozen-hero-last-illustration';
            let current = 0;
            let previous = null;
            let loading = false;

            try { previous = sessionStorage.getItem(heroKey); } catch {}
            const previousIndex = slides.findIndex(slide => slide.key === previous);
            const initial = previousIndex >= 0 ? (previousIndex + 1) % slides.length : Math.floor(Math.random() * slides.length);

            function showSlide(index) {
                if (loading) return;
                loading = true;
                const next = slides[index];
                const preload = new Image();
                preload.decoding = 'async';
                preload.onload = () => {
                    current = index;
                    loading = false;
                    try { sessionStorage.setItem(heroKey, next.key); } catch {}
                    const item = state.get(hero);
                    item.failed = false;
                    hero.dataset.pzMotionPoster = next.poster;
                    hero.dataset.pzMotionGif = next.gif;
                    hero.dataset.pzMotionPlaying = 'false';
                    hero.alt = next.alt;
                    hero.src = next.poster;
                    if (enabled() && !reduced.matches && typeof hero.animate === 'function') {
                        hero.animate([{opacity:.25, transform:'translateY(5px)'},{opacity:1, transform:'translateY(0)'}], {duration:360,easing:'ease-out'});
                    }
                    schedule();
                };
                preload.onerror = () => { loading = false; };
                preload.src = next.poster;
            }

            showSlide(initial);
            window.setInterval(() => {
                if (enabled() && document.visibilityState !== 'hidden' && (state.get(hero)?.ratio ?? 0) >= 0.12) {
                    showSlide((current + 1) % slides.length);
                }
            }, 10000);
        }
    }

    document.addEventListener('visibilitychange', refresh);
    reduced.addEventListener?.('change', schedule);
    connection?.addEventListener?.('change', schedule);
    updateControls();
    schedule();
})();
