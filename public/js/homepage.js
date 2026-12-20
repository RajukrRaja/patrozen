(() => {
  'use strict';
  document.documentElement.classList.add('js-enhanced');
  const toggle = document.querySelector('[data-pz-nav-toggle]');
  const fab = document.getElementById('panChatFab');
  const panel = document.getElementById('panChatPanel');
  const close = document.getElementById('panChatClose');
  const form = document.getElementById('panChatForm');
  const input = document.getElementById('panChatInput');
  const button = document.getElementById('panChatSend');
  const messages = document.getElementById('panChatMessages');
  const history = [];
  let pending = false;
  function setChat(open) {
    if (!fab || !panel) return;
    panel.classList.toggle('open', open);
    panel.setAttribute('aria-hidden', String(!open));
    fab.setAttribute('aria-expanded', String(open));
    if (open) input?.focus();
    else if (panel.contains(document.activeElement)) fab.focus();
  }
  fab?.addEventListener('click', () => setChat(!panel.classList.contains('open')));
  close?.addEventListener('click', () => setChat(false));
  document.addEventListener('keydown', event => {
    if (event.key !== 'Escape') return;
    if (document.getElementById('leadModalBackdrop')?.classList.contains('open')) return;
    if (panel?.classList.contains('open')) { setChat(false); return; }
  });
  // If an enquiry was opened from a collapsed mobile navigation, restore
  // keyboard focus to its visible toggle when the shared modal closes.
  const modal = document.getElementById('leadModalBackdrop');
  if (modal) {
    new MutationObserver(() => {
      if (modal.getAttribute('aria-hidden') !== 'true') return;
      if (window.matchMedia('(max-width: 1179px)').matches &&
          (document.activeElement === document.body || modal.contains(document.activeElement))) toggle?.focus();
    }).observe(modal, {attributes:true, attributeFilter:['aria-hidden']});
  }

  function addMessage(role, content) {
    const message = document.createElement('p');
    message.className = 'chat-message ' + role;
    message.textContent = content;
    messages?.append(message);
    if (messages) messages.scrollTop = messages.scrollHeight;
    return message;
  }
  form?.addEventListener('submit', async event => {
    event.preventDefault();
    const content = input.value.trim();
    if (!content || pending) return;
    pending = true;
    input.value = '';
    button.disabled = true;
    input.disabled = true;
    form.setAttribute('aria-busy', 'true');
    addMessage('user', content);
    const loading = addMessage('assistant', 'Thinking…');
    const requestMessages = [...history.slice(-4), {role:'user', content}];
    const controller = new AbortController();
    const timeout = setTimeout(() => controller.abort(), 50000);
    try {
      const response = await fetch(panel.dataset.endpoint, {
        method:'POST',
        credentials:'same-origin',
        headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]')?.content || ''},
        body:JSON.stringify({messages:requestMessages}),
        signal:controller.signal
      });
      const data = await response.json().catch(() => ({}));
      if (!response.ok || typeof data.reply !== 'string' || !data.reply.trim()) throw new Error('Chat unavailable.');
      const reply = data.reply.trim();
      history.splice(0, history.length, ...requestMessages, {role:'assistant', content:reply.slice(0,4000)});
      loading.remove();
      addMessage('assistant', reply);
    } catch (error) {
      loading.remove();
      addMessage('error', error.name === 'AbortError' ? 'The reply took too long. Please try again or visit our contact page.' : 'Chat is temporarily unavailable. Please try again or visit our contact page.');
      input.value = content;
    } finally {
      clearTimeout(timeout);
      pending = false;
      button.disabled = false;
      input.disabled = false;
      form.removeAttribute('aria-busy');
      if (panel.classList.contains('open')) input.focus();
    }
  });
})();
