(() => {
    'use strict';

    const config = document.currentScript.dataset;
    const analytics = /^G-[A-Z0-9]+$/i.test(config.analytics) ? config.analytics : '';
    const ads = /^AW-\d+$/.test(config.ads) ? config.ads : '';
    const blocked = navigator.globalPrivacyControl === true || navigator.doNotTrack === '1' || navigator.webdriver === true;
    const pathname = location.pathname.replace(/\/$/, '') || '/';
    const safePath = /^\/[a-z0-9/_-]{0,239}$/i.test(pathname) ? pathname : '/';
    let csrf = '';
    let consent = 'unknown';
    let panel;
    let preference;
    let status;
    let busy = false;
    let heartbeat;
    let googleLoaded = false;
    let started = false;
    let lastActivity = Date.now();
    let channel;
    try { channel = new BroadcastChannel('pz-analytics-choice'); } catch {}
    const allowed = () => consent === 'granted' || consent === 'granted_ads';

    function make(tag, className, content) {
        const node = document.createElement(tag);
        if (className) node.className = className;
        if (content) node.textContent = content;
        return node;
    }

    function attribution() {
        const data = {};
        const params = new URLSearchParams(location.search);

        for (const key of ['utm_source', 'utm_medium', 'utm_campaign']) {
            const value = params.get(key);
            if (value && /^[a-z0-9 _.-]{1,80}$/i.test(value)) data[key] = value;
        }

        try {
            const ref = new URL(document.referrer);
            if (ref.hostname !== location.hostname && /^[a-z0-9.-]{1,100}$/i.test(ref.hostname)) data.referrer_host = ref.hostname;
        } catch {}

        return data;
    }

    function uuid() {
        if (crypto.randomUUID) return crypto.randomUUID();
        const bytes = crypto.getRandomValues(new Uint8Array(16));
        bytes[6] = (bytes[6] & 15) | 64;
        bytes[8] = (bytes[8] & 63) | 128;
        const hex = Array.from(bytes, n => n.toString(16).padStart(2, '0')).join('');
        return [hex.slice(0, 8), hex.slice(8, 12), hex.slice(12, 16), hex.slice(16, 20), hex.slice(20)].join('-');
    }

    async function post(url, payload) {
        return fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf},
            body: JSON.stringify(payload),
            keepalive: true,
            cache: 'no-store'
        });
    }

    function send(type) {
        if (!allowed() || blocked || !csrf) return;
        const data = {type, path: safePath, event_key: uuid()};
        if (type === 'page_view') Object.assign(data, attribution());
        return post(config.event, data).catch(() => {});
    }

    function announce() {
        window.pzAnalyticsConsent = consent;
        document.dispatchEvent(new Event('pz:analytics-consent'));
    }

    function loadGoogle() {
        const useAds = consent === 'granted_ads' && ads;
        if ((!analytics && !useAds) || googleLoaded) return;
        googleLoaded = true;

        window.dataLayer = window.dataLayer || [];
        function raw() { window.dataLayer.push(arguments); }

        raw('consent', 'default', {
            analytics_storage: 'denied',
            ad_storage: 'denied',
            ad_user_data: 'denied',
            ad_personalization: 'denied'
        });

        raw('consent', 'update', {
            analytics_storage: 'granted',
            ad_storage: useAds ? 'granted' : 'denied',
            ad_user_data: useAds ? 'granted' : 'denied',
            ad_personalization: 'denied'
        });

        raw('js', new Date());
        const campaign = attribution();
        const settings = {
            send_page_view: false,
            page_location: location.origin + safePath,
            page_referrer: campaign.referrer_host ? 'https://' + campaign.referrer_host + '/' : '',
            allow_google_signals: false,
            allow_ad_personalization_signals: false,
            campaign_source: campaign.utm_source,
            campaign_medium: campaign.utm_medium,
            campaign_name: campaign.utm_campaign
        };

        if (analytics) {
            window['ga-disable-' + analytics] = false;
            raw('config', analytics, settings);
            raw('event', 'page_view', {send_to: analytics, page_location: settings.page_location, page_referrer: settings.page_referrer});
        }

        if (useAds) raw('config', ads, settings);

        window.gtag = function (command, name, params) {
            if (!allowed()) return;
            if (command !== 'event') return;
            const destination = String(params?.send_to || '');
            if (destination.startsWith('AW-') && consent !== 'granted_ads') return;
            raw(command, name, params);
        };

        const script = document.createElement('script');
        script.async = true;
        script.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(analytics || ads);
        document.head.appendChild(script);
    }

    function stopGoogle() {
        if (analytics) window['ga-disable-' + analytics] = true;
        window.gtag = undefined;

        for (const entry of document.cookie.split(';')) {
            const name = entry.trim().split('=')[0];
            if (!/^(_ga(?:_|$)|_gcl_|_gid$)/.test(name)) continue;
            document.cookie = name + '=; Max-Age=0; Path=/; SameSite=Lax';
            document.cookie = name + '=; Max-Age=0; Path=/; Domain=' + location.hostname + '; SameSite=Lax';
            const domain = location.hostname.replace(/^www\./, '');
            document.cookie = name + '=; Max-Age=0; Path=/; Domain=' + domain + '; SameSite=Lax';
        }
    }

    async function start() {
        if (started || !allowed() || blocked) return;
        started = true;
        lastActivity = Date.now();
        await send('page_view');
        if (!allowed()) return;

        loadGoogle();
        clearInterval(heartbeat);
        heartbeat = setInterval(() => {
            if (document.visibilityState === 'visible' && Date.now() - lastActivity < 90000) send('heartbeat');
        }, 25000);
    }

    function activity() {
        if (!allowed()) return;
        if (Date.now() - lastActivity > 30 * 60 * 1000) send('page_view');
        lastActivity = Date.now();
    }

    function clickEvent(type) {
        if (!allowed()) return;
        activity();
        send(type);
        if (analytics) window.gtag?.('event', type, {send_to: analytics});
    }

    function mount() {
        if (panel) return;

        preference = make('button', 'pz-analytics-preferences', 'Privacy choices');
        preference.type = 'button';
        preference.addEventListener('click', () => {
            panel.hidden = !panel.hidden;
            if (!panel.hidden) panel.querySelector('button')?.focus();
        });

        panel = make('section', 'pz-analytics-consent');
        panel.setAttribute('aria-label', 'Optional analytics consent');
        panel.hidden = consent !== 'unknown';

        const heading = make('h2', '', 'Your privacy choices');
        const description = make('p', '', 'Allow optional analytics to help us understand site visits. We do not store your IP address in visitor analytics. You can change your choice anytime.');
        const link = make('a', '', 'Cookie policy');
        link.href = config.privacy;
        const controls = make('div', 'pz-analytics-actions');
        const options = [['denied', 'Reject optional'], ['granted', 'Allow analytics']];
        if (ads) options.push(['granted_ads', 'Allow analytics & ads']);

        for (const [value, label] of options) {
            const button = make('button', value === 'granted' ? 'pz-analytics-primary' : '', label);
            button.type = 'button';
            button.addEventListener('click', () => choose(value));
            controls.appendChild(button);
        }

        status = make('p', 'pz-analytics-status');
        status.setAttribute('role', 'status');

        panel.append(heading, description, link, controls, status);
        const footer = document.querySelector('footer');
        if (footer) footer.appendChild(preference);
        else document.body.appendChild(preference);
        document.body.appendChild(panel);
    }

    async function choose(choice) {
        if (busy) return;
        busy = true;
        panel.querySelectorAll('button').forEach(button => button.disabled = true);
        const previous = consent;
        const hadGoogle = googleLoaded;

        if (choice === 'denied') {
            consent = 'denied';
            clearInterval(heartbeat);
            stopGoogle();
            announce();
        }

        try {
            const response = await post(config.consent, {choice});
            if (!response.ok) throw new Error('Unable to save preference.');
            consent = (await response.json()).consent;
            announce();
            try { channel?.postMessage(consent); } catch {}
            panel.hidden = true;
            if (hadGoogle && previous !== consent) {
                stopGoogle();
                location.reload();
                return;
            }
            if (allowed()) await start();
        } catch {
            status.textContent = 'Could not save your choice. Please try again.';
        } finally {
            busy = false;
            panel.querySelectorAll('button').forEach(button => button.disabled = false);
        }
    }

    async function init() {
        if (blocked) return;

        try {
            const response = await fetch(config.bootstrap, {credentials: 'same-origin', cache: 'no-store', headers: {'Accept': 'application/json'}});
            if (!response.ok) return;
            const data = await response.json();
            csrf = data.csrf;
            document.querySelectorAll('meta[name="csrf-token"]').forEach(meta => meta.content = csrf);
            document.querySelectorAll('form input[name="_token"]').forEach(input => { input.value = csrf; });
            if (!data.allowed) return;
            consent = data.consent;
            announce();
            mount();
            if (allowed()) await start();
        } catch {}
    }

    for (const event of ['pointerdown', 'keydown', 'scroll']) {
        document.addEventListener(event, activity, {passive: true});
    }

    document.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'visible') activity();
    });

    document.addEventListener('pz:whatsapp', () => clickEvent('whatsapp_click'));
    document.addEventListener('click', event => {
        const link = event.target.closest?.('a[href]');
        if (!link) return;
        if (link.protocol === 'tel:') clickEvent('phone_click');
        if (['wa.me', 'api.whatsapp.com'].includes(link.hostname)) clickEvent('whatsapp_click');
    }, true);

    channel?.addEventListener('message', event => {
        if (event.data === consent) return;
        consent = 'denied';
        clearInterval(heartbeat);
        stopGoogle();
        announce();
        location.reload();
    });

    init();
})();
