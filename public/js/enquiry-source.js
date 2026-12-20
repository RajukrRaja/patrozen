// Keep campaign labels and public paths only, never whole URLs or form contents.
(() => {
  const analytics = document.currentScript?.dataset.analytics;
  const query = new URLSearchParams(location.search);
  const source = {};
  for (const key of ['utm_source', 'utm_medium', 'utm_campaign']) {
    const value = query.get(key);
    if (value && /^[a-z0-9 _.-]{1,100}$/i.test(value)) source[key] = value;
  }
  try {
    const ref = new URL(document.referrer);
    if (ref.hostname !== location.hostname && /^[a-z0-9.-]{1,253}$/i.test(ref.hostname)) source.referrer_host = ref.hostname;
  } catch {}
  const path = /^\/[a-z0-9/_-]{0,239}$/i.test(location.pathname) ? location.pathname : '/';
  const storageKey = 'pz:campaign:v1';
  let attribution = { ...source, landing_path: path };
  try {
    const prior = JSON.parse(sessionStorage.getItem(storageKey));
    if (!Object.keys(source).length && prior?.landing_path) attribution = prior;
    sessionStorage.setItem(storageKey, JSON.stringify(attribution));
  } catch {}
  document.querySelectorAll('form[data-pz-enquiry], #leadCaptureForm').forEach(form => {
    form.addEventListener('formdata', ({formData}) => {
      for (const key of ['utm_source', 'utm_medium', 'utm_campaign', 'referrer_host', 'landing_path']) {
        if (attribution[key]) formData.set(key, attribution[key]);
      }
      formData.set('enquiry_path', path);
    });
  });
  function track(name) {
    if (analytics && typeof window.gtag === 'function') window.gtag('event', name, {send_to: analytics});
  }
  document.addEventListener('pz:whatsapp', () => track('whatsapp_click'));
  document.addEventListener('click', event => {
    const link = event.target.closest('a[href]');
    if (!link) return;
    if (link.protocol === 'tel:') track('phone_click');
    if ((link.hostname === 'wa.me' && /^\/\d+/.test(link.pathname)) || (link.hostname === 'api.whatsapp.com' && new URL(link.href).searchParams.has('phone'))) track('whatsapp_click');
  }, true);
})();
