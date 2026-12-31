/* بازیابی کارت‌ها فقط با شمارهٔ موبایل */
(function () {
  'use strict';
  const { q, send, reason, normalizePhone, showTicket } = NOISE;
  const form = q('#retrieve');
  const out = q('#lookupStatus');
  const submit = q('#retrieve button[type=submit]');

  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    if (!window.isSecureContext) {
      out.textContent = 'صفحه را با HTTPS باز کنید.';
      return;
    }
    const data = Object.fromEntries(new FormData(form));
    const phone = normalizePhone(data.phone || '');
    if (!phone) {
      out.textContent = 'شماره را با ۰۹ و در ۱۱ رقم وارد کنید.';
      return;
    }

    submit.disabled = true;
    out.textContent = 'در حال دریافت کارت‌ها…';
    try {
      const ticket = await send('/cards', { phone });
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
        ? 'پنج دقیقهٔ دیگر دوباره تلاش کنید.'
        : ['400', '403'].includes(err.message)
          ? 'با این شماره ثبت‌نامی پیدا نشد؛ همان شمارهٔ ثبت‌نام را وارد کنید.'
          : reason(err);
    } finally {
      submit.disabled = false;
    }
  });
})();
