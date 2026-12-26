/* بازیابی کارت با کد و موبایل */
(function () {
  'use strict';
  const { q, send, reason, normalizePhone, showTicket } = NOISE;
  const form = q('#retrieve');
  const out = q('#lookupStatus');
  const submit = q('#retrieve button[type=submit]');

  const digits = (value) => String(value || '')
    .replace(/[۰-۹٠-٩]/g, (d) => String(d.charCodeAt(0) % 16))
    .replace(/[ ]/g, '')
    .toUpperCase();

  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    if (!window.isSecureContext) {
      out.textContent = 'صفحه را با HTTPS باز کن.';
      return;
    }
    const data = Object.fromEntries(new FormData(form));
    const code = digits(data.code);
    const phone = normalizePhone(data.phone || '');
    if (/^[0-9]{3}$/.test(code)) {
      out.textContent = 'این کد مخصوص کودک است. کد کارت سرپرست (مثل A123) را وارد کن.';
      return;
    }
    if (!/^[A-Z][0-9]{3}$/.test(code)) {
      out.textContent = 'کد کارت باید یک حرف و سه رقم باشد؛ مثل A123.';
      return;
    }
    if (!phone) {
      out.textContent = 'شماره را با ۰۹ و در ۱۱ رقم وارد کن.';
      return;
    }

    submit.disabled = true;
    out.textContent = 'در حال دریافت کارت‌ها…';
    try {
      const ticket = await send('/cards', { code, phone });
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
      out.textContent = err.message === '429'
        ? 'پنج دقیقه بعد دوباره امتحان کن.'
        : ['400', '403'].includes(err.message)
          ? 'کد و شمارهٔ موبایل ثبت‌کننده را بررسی کن.'
          : reason(err);
    } finally {
      submit.disabled = false;
    }
  });
})();
