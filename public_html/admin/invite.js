/* لینک‌های اختصاصی دعوت */
(function () {
  'use strict';
  const A = ADMIN;
  const notice = A.q('#notice');
  const list = A.q('#list');
  let rows = [];
  let hosts = [];

  function fa(n) {
    return String(n).replace(/[0-9]/g, (d) => '۰۱۲۳۴۵۶۷۸۹'[d]);
  }

  function apply(res) {
    rows = res.rows;
    hosts = res.hosts;
    rows.forEach((row) => { row.people = res.members.filter((p) => p.owner === row.id); });
    const letters = Array.from('ABCDEFGHIJKLMNOPQRSTUVWXY').filter((letter) => !hosts.some((h) => h.ref === letter));
    const select = A.q('#letter');
    select.replaceChildren(...letters.map((letter) => new Option(letter, letter)));
    A.q('#make button').disabled = !letters.length;
    A.q('#lettersNote').textContent = letters.length
      ? 'حروف آزاد: ' + fa(letters.length) + ' حرف از ۲۵ حرف.'
      : 'همهٔ حروف استفاده شده‌اند. برای حرف تازه، حرف را از فهرست فعلی آزاد کنید (از طریق دیتابیس).';
    render();
  }

  async function load(extra) {
    apply(await A.manage(extra));
    return true;
  }

  async function attempt(extra) {
    try {
      const res = await A.manage(extra);
      apply(res);
      return res;
    } catch (err) {
      notice.textContent = A.reason(err);
      return null;
    }
  }

  function publicUrl(ref) {
    const url = new URL(A.url('invite/'), location.href);
    url.searchParams.set('ref', ref);
    return url.href;
  }

  function surveyUrl(ref) {
    const url = new URL(A.url('survey/'), location.href);
    url.searchParams.set('ref', ref);
    return url.href;
  }

  async function copy(input, button) {
    try {
      await navigator.clipboard.writeText(input.value);
      button.textContent = 'کپی شد ✓';
      setTimeout(() => { button.textContent = 'کپی لینک'; }, 2000);
    } catch (e) {
      input.select();
      button.textContent = 'دستی کپی کنید';
    }
  }

  function render() {
    list.replaceChildren();
    if (!hosts.length) {
      const empty = document.createElement('p');
      empty.className = 'muted';
      empty.textContent = 'هنوز لینکی ساخته نشده است.';
      list.append(empty);
      return;
    }
    hosts.forEach((host) => {
      const related = rows.filter((row) => row.ref === host.ref);
      const people = related.reduce((sum, row) => sum + 1 + row.people.filter((p) => !p.child).length, 0);
      const kids = related.reduce((sum, row) => sum + row.people.filter((p) => p.child).length, 0);

      const item = document.createElement('div');
      item.className = 'item';

      const letter = document.createElement('b');
      letter.textContent = 'حرف ' + host.ref;

      const meta = document.createElement('div');
      const name = document.createElement('b');
      name.textContent = host.label;
      const count = document.createElement('span');
      count.className = 'count';
      count.textContent = fa(related.length) + ' ثبت‌نام · ' + fa(people) + ' نفر · ' + fa(kids) + ' کودک';
      meta.append(name, document.createElement('br'), count);

      const input = document.createElement('input');
      input.readOnly = true;
      input.value = publicUrl(host.ref);
      input.addEventListener('focus', () => input.select());

      const copyButton = A.button('کپی لینک', () => copy(input, copyButton), 'small');
      const open = document.createElement('a');
      open.className = 'btn small ghost';
      open.textContent = 'باز کردن';
      open.href = publicUrl(host.ref);
      open.target = '_blank';
      open.rel = 'noopener';

      const survey = document.createElement('a');
      survey.className = 'btn small ghost';
      survey.textContent = 'نظرسنجی این دعوت';
      survey.href = surveyUrl(host.ref);
      survey.target = '_blank';
      survey.rel = 'noopener';
      survey.title = 'لینک نظرسنجی مخصوص همین دعوت‌کننده';

      item.append(letter, meta, input, copyButton, open, survey);
      list.append(item);
    });
  }

  A.q('#make').addEventListener('submit', async (event) => {
    event.preventDefault();
    const nameInput = A.q('#label');
    if (!nameInput.reportValidity()) return;
    const res = await attempt({ host: A.q('#letter').value, label: nameInput.value.trim() });
    if (res) {
      nameInput.value = '';
      notice.textContent = res.notice || 'لینک ساخته شد.';
    }
  });

  A.bindGate(load);
})();
