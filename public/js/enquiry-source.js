(() => {
    'use strict';

    const storageKey = 'pz:campaign:v1';
    const path = /^\/[a-z0-9/_-]{0,239}$/i.test(location.pathname) ? location.pathname : '/';
    let attribution = {};

    function refresh() {
        const source = {};
        const query = new URLSearchParams(location.search);

        for (const key of ['utm_source', 'utm_medium', 'utm_campaign']) {
            const value = query.get(key);
            if (value && /^[a-z0-9 _.-]{1,100}$/i.test(value)) source[key] = value;
        }

        try {
            const ref = new URL(document.referrer);
            if (ref.hostname !== location.hostname && /^[a-z0-9.-]{1,100}$/i.test(ref.hostname)) source.referrer_host = ref.hostname;
        } catch {}

        attribution = { ...source, landing_path: path };

        try {
            const prior = JSON.parse(sessionStorage.getItem(storageKey));
            if (!Object.keys(source).length && prior?.landing_path) attribution = prior;
            sessionStorage.setItem(storageKey, JSON.stringify(attribution));
        } catch {}
    }

    function update() {
        if (window.pzAnalyticsConsent === 'granted' || window.pzAnalyticsConsent === 'granted_ads') {
            refresh();
        } else {
            attribution = {};
            try { sessionStorage.removeItem(storageKey); } catch {}
        }
    }

    document.addEventListener('pz:analytics-consent', update);
    update();

    document.querySelectorAll('form[data-pz-enquiry], #leadCaptureForm').forEach(form => {
        form.addEventListener('formdata', ({formData}) => {
            if (!Object.keys(attribution).length) return;
            for (const key of ['utm_source', 'utm_medium', 'utm_campaign', 'referrer_host', 'landing_path']) {
                if (attribution[key]) formData.set(key, attribution[key]);
            }
            formData.set('enquiry_path', path);
        });
    });
})();
