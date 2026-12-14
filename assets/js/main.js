// Mobile menu
const btn = document.querySelector('.menu-btn');
const nav = document.getElementById('nav');
if (btn && nav) {
  btn.addEventListener('click', () => {
    const open = nav.classList.toggle('open');
    btn.setAttribute('aria-expanded', String(open));
  });
}

// Viewing request form: instant feedback in the browser.
// PHP re-checks everything on the server, so this is only a convenience.
const form = document.querySelector('form[data-validate]');
if (form) {
  const dateInput = form.querySelector('#date');
  const dateField = form.querySelector('#date-field');
  const pad = n => String(n).padStart(2, '0');
  const fmt = d => `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
  const today = new Date(), last = new Date(); last.setDate(today.getDate() + 60);
  dateInput.min = fmt(today); dateInput.max = fmt(last);

  const rules = {
    name:     v => !v ? 'Enter your full name.' : (!/^[\p{L}\s.'-]{2,80}$/u.test(v) ? 'Use letters only, between 2 and 80 characters.' : ''),
    email:    v => !v ? 'Enter your email address.' : (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) ? 'Enter a valid email address, like name@example.com.' : ''),
    phone:    v => !v ? 'Enter a phone number we can call.' : (!/^\+?[0-9][0-9\s-]{7,16}$/.test(v) ? 'Use digits only, for example 0803 000 0000.' : ''),
    property: v => !v ? 'Choose the property you want to see.' : '',
    date:     v => {
      if (form.querySelector('[name=type]:checked').value !== 'viewing') return '';
      if (!v) return 'Pick the date you would like to view it.';
      const d = new Date(v + 'T00:00:00'), t = new Date(fmt(today) + 'T00:00:00');
      if (d < t) return 'Pick today or a later date.';
      if (d > last) return 'Pick a date within the next 60 days.';
      if (d.getDay() === 0) return 'We do not do viewings on Sundays. Pick another day.';
      return '';
    }
  };
  const show = (id, msg) => {
    const el = form.querySelector('#' + id), out = form.querySelector('#' + id + '-err');
    if (!el || !out) return;
    out.textContent = msg; out.hidden = !msg;
    msg ? el.setAttribute('aria-invalid', 'true') : el.removeAttribute('aria-invalid');
  };
  const check = id => { const m = rules[id](form.querySelector('#' + id).value.trim()); show(id, m); return !m; };

  Object.keys(rules).forEach(id => form.querySelector('#' + id).addEventListener('blur', () => check(id)));

  const toggleDate = () => {
    const viewing = form.querySelector('[name=type]:checked').value === 'viewing';
    dateField.hidden = !viewing;
    if (!viewing) show('date', '');
  };
  form.querySelectorAll('[name=type]').forEach(r => r.addEventListener('change', toggleDate));
  toggleDate();

  form.addEventListener('submit', e => {
    const bad = Object.keys(rules).filter(id => !check(id));
    if (bad.length) { e.preventDefault(); form.querySelector('#' + bad[0]).focus(); }
  });
}
