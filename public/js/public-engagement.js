/* Public engagement: native dialogs, a client-side project brief. */
(() => {
  'use strict';
  const offer = document.querySelector('[data-pz-offer]');
  const planner = document.querySelector('[data-pz-planner]');
  if (!offer || !planner || typeof offer.showModal !== 'function') return;
  const plan = planner.querySelector('[data-pz-plan-form]');
  const phone = '917903185457';
  const focusBefore = new WeakMap();
  const current = () => [offer, planner].find(dialog => dialog.open);
  const openDialog = dialog => {
    if (dialog.open || current()) return false;
    focusBefore.set(dialog, document.activeElement);
    dialog.showModal();
    dialog.querySelector('[data-pz-eng-close]')?.focus({preventScroll:true});
    return true;
  };
  const closeDialog = dialog => {
    if (!dialog?.open) return;
    dialog.close();
    const previous = focusBefore.get(dialog);
    if (previous?.isConnected && previous !== document.body && previous.getClientRects().length) previous.focus({preventScroll:true});
  };
  document.documentElement.classList.add('pz-eng-ready');

  document.querySelectorAll('[data-pz-eng-open-offer]').forEach(button => button.addEventListener('click', () => {
    if (current()) return;
    openDialog(offer);
  }));
  document.querySelectorAll('[data-pz-eng-open-planner]').forEach(button => button.addEventListener('click', () => {
    if (current()) return;
    openDialog(planner);
    updatePlan();
  }));
  for (const dialog of [offer, planner]) {
    dialog.querySelectorAll('[data-pz-eng-close]').forEach(button => button.addEventListener('click', () => closeDialog(dialog)));
    dialog.addEventListener('cancel', event => {event.preventDefault();closeDialog(dialog);});
    let backdropPress = false;
    const isBackdrop = event => {
      const bounds = dialog.getBoundingClientRect();
      return event.target === dialog && (event.clientX < bounds.left || event.clientX > bounds.right || event.clientY < bounds.top || event.clientY > bounds.bottom);
    };
    dialog.addEventListener('pointerdown', event => { backdropPress = isBackdrop(event); });
    dialog.addEventListener('click', event => { if (backdropPress && isBackdrop(event)) closeDialog(dialog);backdropPress = false; });
  }
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && current()) {
      event.preventDefault();event.stopImmediatePropagation();closeDialog(current());
    }
  }, true);
  document.addEventListener('click', event => {
    const action = event.target.closest('[data-pz-eng-contact], [data-pz-eng-enquiry]');
    if (!action) return;
    if (action.hasAttribute('data-pz-eng-enquiry') && planner.open) {
      action.dataset.leadPurpose = plan.elements.service.value;
    }
    const dialog = current();
    if (dialog) closeDialog(dialog);
  }, true);

  const makeBrief = () => {
    const fields = plan.elements;
    return [
      'Hello Patrozen! I would like to discuss a new project.',
      'Service: ' + (fields.service.value || 'Not selected'),
      'Budget: ' + fields.budget.value,
      'Timeline: ' + fields.timeline.value,
      'Requirements: ' + (fields.goal.value.trim() || 'To be discussed')
    ].join('\n');
  };
  function updatePlan() {
    if (!plan) return;
    planner.querySelector('[data-pz-plan-count]').textContent = String(plan.elements.goal.value.length);
    planner.querySelector('[data-pz-plan-summary]').textContent = makeBrief();
  }
  const status = message => { planner.querySelector('[data-pz-plan-status]').textContent = message; };
  plan.addEventListener('input', () => { updatePlan();status(''); });
  plan.addEventListener('change', updatePlan);
  plan.addEventListener('reset', () => { setTimeout(() => { updatePlan();status('Brief reset.'); }, 0); });
  plan.addEventListener('submit', event => {
    event.preventDefault();
    if (!plan.reportValidity()) return;
    const url = 'https://wa.me/' + phone + '?text=' + encodeURIComponent(makeBrief());
    document.dispatchEvent(new Event('pz:whatsapp'));
    closeDialog(planner);
    window.location.assign(url);
  });
  planner.querySelector('[data-pz-plan-copy]')?.addEventListener('click', async () => {
    if (!plan.reportValidity()) return;
    const brief = makeBrief();
    try {
      if (!navigator.clipboard?.writeText) throw new Error('Clipboard unavailable');
      await navigator.clipboard.writeText(brief);
      status('Project brief copied.');
    } catch (_) {
      const field = document.createElement('textarea');
      field.value = brief;field.setAttribute('readonly','');field.style.position='fixed';field.style.opacity='0';planner.appendChild(field);field.select();
      let copied = false;try { copied = document.execCommand('copy'); } catch (_) {}
      field.remove();
      if (copied) status('Project brief copied.');
      else { const preview=planner.querySelector('.pz-plan-preview');preview.open=true;status('Copy the text from the brief preview.'); }
    }
  });
  updatePlan();
})();
