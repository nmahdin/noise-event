/* پذیرش عمومی: خودت و همراهان بزرگسال */
(function () {
  'use strict';
  const { q, send, reason, normalizePhone, receipt, ref, showTicket, fa } = NOISE;
  const form = q('#join');
  const count = q('#count');
  const total = q('#total');
  const out = q('#join output');
  const submit = q('#join button[type=submit]');

  const ERRORS = {
    422: 'این لینک دعوت معتبر نیست. با دعوت‌کننده تماس بگیر.',
    507: 'ظرفیت کدها تکمیل شده است. با برگزارکننده تماس بگیر.',
    409: 'این شماره قبلاً ثبت شده است. برای تغییر یا دریافت کارت با برگزارکننده تماس بگیر.',
    400: 'نام و نام خانوادگی را کامل و با حروف وارد کن.',
    429: 'کمی بعد دوباره تلاش کن.'
  };

  function syncTotal() {
    const n = Math.max(0, Math.min(49, Number(count.value) || 0));
    total.textContent = 'تعداد کل: ' + fa(1 + n) + ' نفر' + (n ? ' (هر نفر یک کارت)' : '');
  }
  count.addEventListener('input', syncTotal);
  syncTotal();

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
    const adults = Number(data.count) || 0;
    const payload = {
      first: String(data.first || '').trim(),
      last: String(data.last || '').trim(),
      phone,
      token: receipt(),
      kind: adults > 0 ? 'گروهی' : 'فردی',
      count: adults,
      kids: [],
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
