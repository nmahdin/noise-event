/* ابزارهای مشترک صفحه‌های عمومی نویز */
(function (global) {
  'use strict';

  const q = (selector, root) => (root || document).querySelector(selector);
  const all = (selector, root) => Array.from((root || document).querySelectorAll(selector));
  const fa = (n) => String(n).replace(/[0-9]/g, (d) => '۰۱۲۳۴۵۶۷۸۹'[d]);
  const base = () => (document.body && document.body.dataset.base) || './';
  const url = (path) => base() + path;

  const MESSAGES = {
    config: 'فایل config.php در پوشهٔ خصوصی خوانده نشد. مسیر یا دسترسی آن را بررسی کنید.',
    syntax: 'ساختار فایل config.php درست نیست.',
    password: 'در config.php یک رمز مدیریت با حداقل ۶ کاراکتر تعیین کنید.',
    sqlite: 'افزونهٔ pdo_sqlite برای نسخهٔ PHP این زیردامنه فعال نیست.',
    write: 'PHP اجازهٔ نوشتن در پوشهٔ خصوصی یا فایل دیتابیس را ندارد.',
    database: 'خطای شناسایی‌نشدهٔ دیتابیس رخ داد. متن اصلی در noise-private/db-error.log است؛ دسترسی پوشه و فضای هاست را بررسی کنید.',
    schema: 'ساختار دیتابیس کامل نیست یا اجرای کوئری خطا داد؛ متن خطا در noise-private/db-error.log است.',
    conflict: 'همین شماره یا کد در همان لحظه ثبت شد؛ یک‌بار دیگر تلاش کنید.',
    readonly: 'فایل دیتابیس فقط‌خواندنی است؛ دسترسی نوشتن noise.sqlite و پوشهٔ خصوصی را به کاربر PHP بدهید.',
    cantopen: 'فایل دیتابیس باز نشد؛ وجود noise-private/noise.sqlite و نام پوشه را بررسی کنید.',
    diskfull: 'فضای دیسک هاست پر شده است؛ فضا یا سهمیهٔ اکانت را آزاد کنید.',
    io: 'خواندن یا نوشتن روی دیسک هاست خطا داد؛ سلامت دیسک و فایل دیتابیس را بررسی کنید.',
    busy: 'دیتابیس این لحظه مشغول است؛ چند ثانیه بعد دوباره اقدام کنید.',
    corrupt: 'فایل دیتابیس آسیب دیده است؛ آخرین بکاپ را برگردانید.',
    internal: 'خطای داخلی در پردازش درخواست؛ گزارش خطای هاست و فایل db-error.log را ببینید.',
    origin: 'دامنهٔ درخواست با دامنهٔ سرور یکسان نیست.',
    version: 'نسخهٔ PHP زیردامنه را به ۸٫۳ تغییر دهید.',
    404: 'فایل api پیدا نشد. ساختار پوشه‌ها را بررسی کنید.',
    423: 'ثبت‌نام بسته است.',
    429: 'تعداد درخواست‌ها زیاد است؛ چند دقیقهٔ دیگر دوباره تلاش کنید.',
    500: 'خطای داخلی PHP. گزارش خطای هاست را بررسی کنید.',
    503: 'رمز مدیریت و تنظیمات هاست را بررسی کنید.',
    ended: 'برنامه به پایان رسیده است و ثبت‌نام تازه انجام نمی‌شود.',
    full: 'ظرفیت ثبت‌نام تکمیل شده است و ثبت‌نام تازه انجام نمی‌شود.'
  };

  function reason(err) {
    const code = err && err.message;
    if (MESSAGES[code]) return MESSAGES[code];
    if (/^HTTP [0-9]+$/.test(code)) return 'پاسخ نامعتبر از api با کد ' + code;
    return 'ارتباط با سرور برقرار نشد. اتصال و آدرس سایت را بررسی کنید.';
  }

  async function send(action, data) {
    const res = await fetch(url('api/?action=' + action.replace(/^\//, '')), {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(data || {})
    });
    let body;
    try { body = await res.json(); } catch { throw new Error('HTTP ' + res.status); }
    if (!res.ok) throw new Error((body && body.error) || res.status);
    return body;
  }

  function normalizePhone(value) {
    if (typeof value !== 'string') return '';
    const n = value
      .replace(/[۰-۹٠-٩]/g, (d) => String(d.charCodeAt(0) % 16))
      .replace(/[ -]/g, '')
      .replace(/^(?:[+]98|0098)/, '0');
    return /^09[0-9]{9}$/.test(n) ? n : '';
  }

  function latinDigits(value) {
    return String(value == null ? '' : value).replace(/[۰-۹٠-٩]/g, (d) => String(d.charCodeAt(0) % 16));
  }

  function receipt() {
    let token = '';
    try { token = localStorage.getItem('noise-receipt') || ''; } catch (e) { /* حالت ناشناس */ }
    if (!token) {
      const bytes = crypto.getRandomValues(new Uint8Array(18));
      token = Array.from(bytes, (x) => x.toString(16).padStart(2, '0')).join('');
      try { localStorage.setItem('noise-receipt', token); } catch (e) { /* بی‌اهمیت */ }
    }
    return token;
  }

  /* ---------- انتساب دعوت ---------- */
  function ref() {
    const fromUrl = (new URLSearchParams(location.search).get('ref') || '').trim().toUpperCase();
    if (/^[A-Z]$/.test(fromUrl)) {
      try { sessionStorage.setItem('noise-ref', fromUrl); } catch (e) { /* بی‌اهمیت */ }
      return fromUrl;
    }
    try { return sessionStorage.getItem('noise-ref') || ''; } catch (e) { return ''; }
  }

  function keepRef() {
    const current = ref();
    if (!current) return;
    all('a[href]').forEach((a) => {
      const href = a.getAttribute('href');
      if (!href || href.startsWith('#') || /^(https?:|mailto:|tel:|sms:)/.test(href)) return;
      const target = new URL(href, location.href);
      if (target.searchParams.has('ref')) return;
      target.searchParams.set('ref', current);
      a.setAttribute('href', target.pathname + target.search + target.hash);
    });
  }

  /* ---------- وضعیت ثبت‌نام ---------- */
  function showClosed(mode) {
    const banner = q('#rsvpBanner');
    if (banner) {
      banner.hidden = false;
      banner.innerHTML = '<b>ثبت‌نام بسته است.</b> ' + MESSAGES[mode];
    }
    all('form[data-rsvp] button[type=submit]').forEach((button) => {
      button.disabled = true;
      button.textContent = 'ثبت‌نام بسته است';
    });
    all('form[data-rsvp] output').forEach((output) => {
      output.textContent = MESSAGES[mode];
    });
    all('.card[data-rsvp-link]').forEach((card) => {
      card.setAttribute('aria-disabled', 'true');
    });
  }

  async function checkStatus() {
    try {
      const status = await send('status', {});
      if (!status.open) showClosed(status.mode);
    } catch (e) { /* اگر وضعیت خوانده نشد، صفحه باز می‌ماند */ }
  }

  /* ---------- کارت ورود ---------- */
  function cardLabels(ticket, member) {
    if (member.child) return ['غرفه کودک', 'برای تحویل، حضور سرپرست الزامی است'];
    if (member === ticket && ticket.members.some((m) => m.child)) return ['کارت سرپرست', 'به همراه کارت کودکان'];
    return ticket.lines;
  }

  async function draw(ctx, ticket, member) {
    const canvas = ctx.canvas;
    const x = canvas.getContext('2d');
    canvas.setAttribute('aria-label', 'کارت ورود ' + member.code);
    if (document.fonts) await document.fonts.ready;
    const headline = member.child
      ? 'غرفه کودک'
      : (member === ticket && ticket.members.some((m) => m.child)) ? 'کارت سرپرست' : 'کارت ورود به نویز';
    x.fillStyle = '#faf3e6'; x.fillRect(0, 0, 1000, 1320);
    x.fillStyle = '#d8fa32'; x.fillRect(0, 0, 1000, 194);
    x.fillStyle = '#171c23'; x.textAlign = 'center'; x.direction = 'rtl';
    const line = (text, y, font) => { x.font = font; x.fillText(text, 500, y, 910); };
    line(headline, 127, '84px noise');
    line(member.name, 294, '60px light');
    line('جمعه ۲۵ دی ۱۴۰۵    |    ساعت حضور ۱۸:۰۰', 386, '42px light');
    x.fillStyle = '#fff'; x.fillRect(210, 430, 580, 580);
    x.fillStyle = '#171c23';
    const qr = global.ticketQR ? global.ticketQR(member.code) : [];
    qr.forEach((row, i) => row.forEach((v, j) => { if (v) x.fillRect(290 + j * 20, 510 + i * 20, 20, 20); }));
    x.direction = 'ltr';
    if ('letterSpacing' in x) x.letterSpacing = '14px';
    line(member.code, 1122, 'bold 140px monospace');
    if ('letterSpacing' in x) x.letterSpacing = '0px';
    x.direction = 'rtl';
    const lines = cardLabels(ticket, member);
    line(lines[0], 1210, '40px light');
    line(lines[1], 1270, '40px light');
  }

  async function showTicket(ticket, ctx) {
    const title = ctx.title || q('#ticketTitle');
    if (title) title.textContent = ticket.existing ? 'کارت‌های ثبت‌نام' : 'ثبت‌نام انجام شد!';
    const address = q('#address');
    if (address) address.textContent = ticket.address;
    const map = q('#map');
    if (map) map.href = ticket.map;
    const warning = q('#warning');
    if (warning) {
      warning.textContent = (ticket.existing ? 'ثبت قبلی شما نمایش داده شد. برای تغییر با برگزارکننده تماس بگیرید. ' : '')
        + 'کارت هر نفر را جدا انتخاب و ذخیره کنید.';
    }
    const list = [ticket, ...ticket.members];
    const select = ctx.select;
    select.replaceChildren();
    list.forEach((v, i) => {
      const label = (v.child ? 'غرفه کودک — ' : '') + v.name;
      const option = new Option(label + ' — ' + v.code, i);
      if (option.dataset) { option.dataset.label = label; option.dataset.code = v.code; }
      select.add(option);
    });
    const pickWrap = select.closest ? select.closest('.picker') : null;
    if (pickWrap) pickWrap.classList.add('picker-lg');
    if (global.Picker) global.Picker.refresh();
    select.onchange = () => {
      const member = list[Number(select.value)] || list[0];
      return draw(ctx, ticket, member);
    };
    ctx.save.onclick = () => {
      const member = list[Number(select.value)] || list[0];
      const a = document.createElement('a');
      a.download = 'Noise-' + member.code + '.png';
      a.href = ctx.canvas.toDataURL();
      a.click();
      if (ctx.hint) ctx.hint.textContent = 'اگر دانلود آغاز نشد، از کارت تصویر صفحه بگیرید.';
    };
    await select.onchange();
  }

  function init() {
    keepRef();
    if (global.Picker) global.Picker.enhanceAll();
    const banner = q('#inviteBanner');
    if (banner && ref()) {
      banner.hidden = false;
      banner.innerHTML = '<b>شما با لینک اختصاصی دعوت وارد شده‌اید.</b> ثبت‌نام شما به همین دعوت‌کننده متصل می‌شود.';
    }
    checkStatus();
  }

  global.NOISE = {
    q, all, fa, base, url, reason, send, normalizePhone, latinDigits, receipt, ref,
    showTicket, draw, showClosed, checkStatus, init
  };
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})(window);
