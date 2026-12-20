(() => {
  const panel = document.getElementById('project-estimate');
  const form = document.querySelector('#project-quote form[data-pz-enquiry]');
  if (!panel || !form) return;
  const selections = () => Array.from(panel.querySelectorAll('select')).filter(s => s.value !== '');
  function update() {
    const totals = new Map();
    for (const select of selections()) {
      const {unit, period} = select.selectedOptions[0].dataset;
      const key = period + ' · ' + unit;
      totals.set(key, (totals.get(key) || 0) + Math.round(Number(select.value) * 100));
    }
    panel.querySelector('[data-total]').textContent = Array.from(totals, ([key, cents]) =>
      key + ' ' + (cents / 100).toLocaleString('en-IN')).join('  /  ') || 'Select a plan to see your estimate.';
  }
  panel.addEventListener('change', update);
  let previous = '', previousBrief = '';
  panel.querySelector('[data-transfer]').addEventListener('click', () => {
    const selected = selections();
    const service = form.elements.service;
    const message = form.elements.message;
    const choice = selected[0]?.dataset.service;
    if (choice && (!service.value || service.value === previous) && Array.from(service.options).some(o => o.value === choice)) {
      service.value = choice;
      previous = choice;
    }
    const brief = selected.map(s => s.dataset.service + ' — ' + s.selectedOptions[0].dataset.plan).join(', ');
    if (previousBrief && message.value.endsWith(previousBrief)) {
      message.value = message.value.slice(0, -previousBrief.length).replace(/\n$/, '');
    }
    previousBrief = '';
    if (brief && !message.value.includes(brief)) {
      const value = [message.value, 'Selected plans: ' + brief].filter(Boolean).join('\n');
      if (value.length <= message.maxLength) {
        message.value = value;
        previousBrief = 'Selected plans: ' + brief;
      }
    }
  });
  update();
  panel.hidden = false;
})();
