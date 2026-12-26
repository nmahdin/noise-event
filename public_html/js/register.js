/* پذیرش: خودت، همراهان و کودکان */
(function () {
  'use strict';
  const { q, send, reason, normalizePhone, receipt, ref, showTicket, fa } = NOISE;
  const form = q('#join');
  const count = q('#count');
  const kidsCount = q('#kidsCount');
  const names = q('#names');
  const total = q('#total');
  const breakdown = q('#breakdown');
  const agreeWrap = q('#agreeWrap');
  const agree = q('#agree');
  const out = q('#join output');
  const submit = q('#join button[type=submit]');

  const ERRORS = {
    422: 'این لینک دعوت معتبر نیست. با دعوت‌کننده تماس بگیر.',
    507: 'ظرفیت کدها تکمیل شده است. با برگزارکننده تماس بگیر.',
    409: 'این شماره قبلاً ثبت شده است. برای تغییر یا دریافت کارت با برگزارکننده تماس بگیر.',
    400: 'نام و نام خانوادگی و نام کودکان را کامل وارد کن.',
    429: 'کمی بعد دوباره تلاش کن.',
    ended: reason({ message: 'ended' }),
    full: reason({ message: 'full' })
  };

  const clamp = (value, min, max) => Math.max(min, Math.min(max, Number(value) || 0));

  function nameInputs(n) {
    while (names.children.length > n) names.lastElementChild.remove();
    while (names.children.length < n) {
      const index = names.children.length + 1;
      const label = document.createElement('label');
      label.className = 'field';
      const caption = document.createElement('span');
      caption.textContent = 'نام و نام خانوادگی کودک ' + fa(index);
      const input = document.createElement('input');
      input.type = 'text';
      input.required = true;
      input.maxLength = 65;
      input.dataset.kid = String(index);
      label.append(caption, input);
      names.append(label);
    }
  }

  function sync() {
    const companions = clamp(count.value, 0, 49);
    const kids = clamp(kidsCount.value, 0, 20);
    nameInputs(kids);
    agreeWrap.hidden = kids === 0;
    agree.required = kids > 0;
    if (!kids) agree.checked = false;
    total.textContent = 'تعداد کل: ' + fa(1 + companions + kids) + ' نفر';
    const parts = [];
    if (companions) parts.push(fa(companions) + ' همراه');
    if (kids) parts.push(fa(kids) + ' کودک');
    breakdown.textContent = parts.length ? 'شامل: ' + parts.join(' و ') : 'فقط خودت';
  }
  count.addEventListener('input', sync);
  kidsCount.addEventListener('input', sync);
  sync();

  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    if (!window.isSecureContext) {
      out.textContent = 'برای ثبت‌نام، سایت را با https باز کن.';
      return;
    }
    if (!form.reportValidity()) return;

    const data = Object.fromEntries(new FormData(form));
    const phone = normalizePhone(data.phone || '');
    if (!phone) {
      out.textContent = 'شماره را با ۰۹ و در ۱۱ رقم وارد کن.';
      return;
    }
    const companions = clamp(count.value, 0, 49);
    const kids = Array.from(names.querySelectorAll('input'), (i) => i.value.trim()).filter(Boolean);
    if (Number(kidsCount.value) > 0 && !kids.length) {
      out.textContent = 'نام حداقل یک کودک را وارد کن.';
      return;
    }
    const kind = kids.length ? 'خانوادگی و گروهی' : companions > 0 ? 'گروهی' : 'فردی';
    const payload = {
      first: String(data.first || '').trim(),
      last: String(data.last || '').trim(),
      phone,
      token: receipt(),
      kind,
      count: companions,
      kids,
      ref: ref()
    };

    submit.disabled = true;
    out.textContent = 'در حال ثبت…';
    try {
      const ticket = await send('/rsvp', payload);
      out.textContent = '';
      form.hidden = true;
      const panel = q('#ticket');
      panel.hidden = false;
      await showTicket(ticket, {
        canvas: q('#card'), select: q('#cards'), save: q('#save'),
        hint: q('#hint'), title: q('#ticketTitle')
      });
      panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
    } catch (err) {
      out.textContent = ERRORS[err.message] || reason(err);
    } finally {
      submit.disabled = false;
    }
  });
})();
