/* غرفه کودک: سرپرست + کودکان ۴ سال به بالا + همراهان بزرگسال اختیاری */
(function () {
  'use strict';
  const { q, send, reason, normalizePhone, receipt, ref, showTicket, fa } = NOISE;
  const form = q('#kids');
  const kidsCount = q('#kidsCount');
  const adults = q('#adults');
  const names = q('#names');
  const total = q('#total');
  const out = q('#kids output');
  const submit = q('#kids button[type=submit]');

  const ERRORS = {
    422: 'این لینک دعوت معتبر نیست. با دعوت‌کننده تماس بگیر.',
    507: 'ظرفیت کدها تکمیل شده است. با برگزارکننده تماس بگیر.',
    409: 'این شماره قبلاً ثبت شده است. برای تغییر یا دریافت کارت با برگزارکننده تماس بگیر.',
    400: 'نام‌ها را کامل و با حروف وارد کن.',
    429: 'کمی بعد دوباره تلاش کن.'
  };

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
      input.minLength = 2;
      input.maxLength = 65;
      input.dataset.kid = String(index);
      label.append(caption, input);
      names.append(label);
    }
  }

  function sync() {
    const k = Math.max(1, Math.min(20, Number(kidsCount.value) || 1));
    const a = Math.max(0, Math.min(49, Number(adults.value) || 0));
    nameInputs(k);
    total.textContent = 'تعداد کل: ۱ سرپرست + ' + fa(k) + ' کودک' + (a ? ' + ' + fa(a) + ' همراه بزرگسال' : '');
  }
  kidsCount.addEventListener('input', sync);
  adults.addEventListener('input', sync);
  sync();

  const banner = q('#inviteBanner');
  if (banner && ref()) {
    banner.hidden = false;
    banner.innerHTML = '<b>ثبت‌نام با لینک اختصاصی دعوت.</b> ثبت‌نامت به همین دعوت‌کننده وصل می‌شود.';
  }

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
    const kids = Array.from(names.querySelectorAll('input'), (i) => i.value.trim()).filter(Boolean);
    if (!kids.length) {
      out.textContent = 'نام حداقل یک کودک را وارد کن.';
      return;
    }
    const payload = {
      first: String(data.first || '').trim(),
      last: String(data.last || '').trim(),
      phone,
      token: receipt(),
      kind: 'خانوادگی و گروهی',
      count: Number(data.count) || 0,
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
