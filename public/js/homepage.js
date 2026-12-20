import { revealReply } from './chat-typewriter.js?v=1';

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
  const suggestions = document.getElementById('panChatSuggestions');
  const status = document.getElementById('panChatStatus');
  const skip = document.getElementById('panChatSkip');
  const history = [];
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  let pending = false;
  let skipAnimation = false;
  const initialSuggestions = ['Build a website', 'Develop an app', 'Launch an online store', 'Help me choose'];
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

  function scrollToLatest() {
    if (messages) messages.scrollTop = messages.scrollHeight;
  }

  function announce(content) {
    if (status) status.textContent = content;
  }

  function addMessage(role, content = '') {
    const message = document.createElement('p');
    message.className = 'chat-message ' + role;
    message.textContent = content;
    messages?.append(message);
    scrollToLatest();
    return message;
  }

  function renderSuggestions(options) {
    if (!suggestions) return;
    suggestions.replaceChildren();

    const choices = Array.isArray(options) ? options.filter(option =>
      typeof option === 'string' && option.trim() && Array.from(option).length <= 65
    ).slice(0, 4) : [];

    for (const option of choices) {
      const choice = document.createElement('button');
      choice.type = 'button';
      choice.className = 'chat-suggestion';
      choice.textContent = option;
      choice.disabled = pending;
      choice.addEventListener('click', () => sendMessage(option));
      suggestions.append(choice);
    }

    suggestions.hidden = choices.length === 0;
  }

  function setPending(value) {
    pending = value;
    button.disabled = value;
    input.disabled = value;
    form.setAttribute('aria-busy', String(value));
    suggestions?.querySelectorAll('button').forEach(choice => choice.disabled = value);
  }

  function motionDisabled() {
    return reducedMotion.matches ||
      document.body.classList.contains('pz-motion-paused') ||
      document.hidden ||
      !panel.classList.contains('open') ||
      skipAnimation;
  }

  async function animateReply(message, reply) {
    skipAnimation = false;
    const animated = !motionDisabled();
    message.classList.toggle('chat-typing', animated);
    if (skip) skip.hidden = !animated;

    try {
      await revealReply(reply, text => {
        message.textContent = text;
        scrollToLatest();
      }, {shouldSkip: motionDisabled});
    } finally {
      message.classList.remove('chat-typing');
      if (skip) skip.hidden = true;
    }
    announce(reply);
  }

  skip?.addEventListener('click', () => {
    skipAnimation = true;
  });

  function addLoading() {
    const loading = addMessage('assistant');
    loading.classList.add('chat-loading');
    loading.setAttribute('aria-label', 'Patrozen AI is thinking');

    for (let index = 0; index < 3; index++) {
      const dot = document.createElement('span');
      dot.setAttribute('aria-hidden', 'true');
      loading.append(dot);
    }

    announce('Patrozen AI is thinking');
    scrollToLatest();
    return loading;
  }

  async function sendMessage(value) {
    const content = value.trim();
    if (!content || pending || !input || !form || !panel) return;
    if (Array.from(content).length > 4000) {
      announce('Please keep your message under 4,000 characters.');
      return;
    }

    setPending(true);
    renderSuggestions([]);
    input.value = '';
    addMessage('user', content);
    const loading = addLoading();
    const requestMessages = [...history.slice(-4), {role:'user', content}];
    const controller = new AbortController();
    const timeout = setTimeout(() => controller.abort(), 50000);
    let nextSuggestions = [];

    try {
      const response = await fetch(panel.dataset.endpoint, {
        method:'POST',
        credentials:'same-origin',
        headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]')?.content || ''},
        body:JSON.stringify({messages:requestMessages}),
        signal:controller.signal
      });
      const data = await response.json().catch(() => ({}));
      clearTimeout(timeout);

      if (!response.ok || typeof data.reply !== 'string' || !data.reply.trim()) {
        const error = new Error('Chat unavailable');
        error.status = response.status;
        throw error;
      }

      const reply = data.reply.trim();
      history.splice(0, history.length, ...requestMessages, {role:'assistant', content:Array.from(reply).slice(0,4000).join('')});
      loading.remove();
      const message = addMessage('assistant');
      await animateReply(message, reply);
      nextSuggestions = Array.isArray(data.suggestions) ? data.suggestions : [];
    } catch (error) {
      loading.remove();
      const feedback = error.name === 'AbortError'
        ? 'That took longer than expected. Please try again.'
        : error.status === 429 || error.status === 503
        ? 'I’m temporarily unavailable or busy. Please try again shortly, or contact our team.'
        : 'I couldn’t complete that reply. Please try again or contact our team.';
      addMessage('error', feedback);
      announce(feedback);
      input.value = content;
      nextSuggestions = ['Try again'];
    } finally {
      clearTimeout(timeout);
      setPending(false);
      if (nextSuggestions.length === 1 && nextSuggestions[0] === 'Try again') {
        renderSuggestions([]);
        const retry = document.createElement('button');
        retry.type = 'button';
        retry.className = 'chat-suggestion';
        retry.textContent = 'Retry message';
        retry.addEventListener('click', () => sendMessage(input.value));
        suggestions?.append(retry);
        if (suggestions) suggestions.hidden = false;
      } else {
        renderSuggestions(nextSuggestions);
      }
      if (panel.classList.contains('open')) input.focus({preventScroll:true});
    }
  }

  form?.addEventListener('submit', event => {
    event.preventDefault();
    sendMessage(input.value);
  });

  input?.addEventListener('keydown', event => {
    if (event.key === 'Enter' && !event.shiftKey && !event.isComposing) {
      event.preventDefault();
      if (!pending) form.requestSubmit();
    }
  });

  if (form && input && button && panel) renderSuggestions(initialSuggestions);
})();
