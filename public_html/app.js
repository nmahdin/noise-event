/* ابزارهای مشترک صفحه‌های عمومی نویز */
(function (global) {
  'use strict';

  const q = (s, el) => (el || document).querySelector(s);
  const fa = (n) => String(n).replace(/[0-9]/g, (d) => '۰۱۲۳۴۵۶۷۸۹'[d]);
  const all = (s, el) => Array.from((el || document).querySelectorAll(s));

  const MESSAGES = {
    config: 'فایل config.php در پوشهٔ خصوصی خوانده نشد. مسیر یا دسترسی آن را بررسی کنید.',
    syntax: 'ساختار فایل config.php درست نیست.',
    password: 'در config.php یک رمز مدیریت با حداقل ۶ کاراکتر تعیین کنید.',
    sqlite: 'افزونهٔ pdo_sqlite برای نسخهٔ PHP این زیردامنه فعال نیست.',
    write: 'PHP اجازهٔ نوشتن در پوشهٔ خصوصی یا فایل دیتابیس را ندارد.',
    database: 'باز کردن یا نوشتن دیتابیس ناموفق بود. دسترسی پوشه و فضای هاست را بررسی کنید.',
    origin: 'دامنهٔ درخواست با دامنهٔ سرور یکسان نیست.',
    version: 'نسخهٔ PHP زیردامنه را به ۸٫۳ تغییر دهید.',
    404: 'فایل api.php کنار صفحه‌های سایت پیدا نشد.',
    503: 'رمز مدیریت و تنظیمات هاست را بررسی کنید.',
    500: 'خطای داخلی PHP. گزارش خطای هاست را بررسی کنید.'
  };

  function reason(err) {
    const code = err && err.message;
    if (MESSAGES[code]) return MESSAGES[code];
    if (/^HTTP [0-9]+$/.test(code)) return 'پاسخ نامعتبر از api.php با کد ' + code;
    return 'ارتباط با سرور برقرار نشد. اتصال و آدرس سایت را بررسی کنید.';
  }

  async function send(action, data) {
    const res = await fetch('./api.php?action=' + action.replace(/^\//, ''), {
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
    const r = ref();
    if (!r) return;
    all('a[href]').forEach((a) => {
      const href = a.getAttribute('href');
      if (!href || href.startsWith('#') || /^(https?:|mailto:|tel:|sms:)/.test(href)) return;
      const url = new URL(href, location.href);
      if (url.searchParams.has('ref')) return;
      url.searchParams.set('ref', r);
      a.setAttribute('href', url.pathname.split('/').pop() + url.search + url.hash);
    });
  }

  /* ---------- کارت ورود ---------- */
  function cardLabels(ticket, member) {
    if (member.child) return ['غرفه کودک', 'برای تحویل، حضور سرپرست الزامی است'];
    if (member === ticket && ticket.members.some((m) => m.child)) return ['کارت سرپرست', 'به همراه کارت کودکانه'];
    return ticket.lines;
  }

  async function draw(ctx, ticket, member) {
    const canvas = ctx.canvas;
    const x = canvas.getContext('2d');
    canvas.setAttribute('aria-label', 'کارت ورود ' + member.code);
    if (document.fonts) await document.fonts.ready;
    const label = member.child ? 'غرفه کودک' : (member === ticket && ticket.members.some((m) => m.child)) ? 'کارت سرپرست' : 'کارت ورود به نویز';
    x.fillStyle = '#faf3e6'; x.fillRect(0, 0, 1000, 1320);
    x.fillStyle = '#d8fa32'; x.fillRect(0, 0, 1000, 194);
    x.fillStyle = '#171c23'; x.textAlign = 'center'; x.direction = 'rtl';
    const line = (text, y, font) => { x.font = font; x.fillText(text, 500, y, 910); };
    line(label, 127, '84px noise');
    line(member.name, 294, '60px light');
    line('جمعه ۲۵ دی ۱۴۰۵    |    ساعت حضور ۱۸:۰۰', 386, '42px light');
    x.fillStyle = '#fff'; x.fillRect(210, 430, 580, 580);
    x.fillStyle = '#171c23';
    const qr = global.ticketQR ? global.ticketQR(member.code) : [];
    qr.forEach((row, i) => row.forEach((v, j) => { if (v) x.fillRect(290 + j * 20, 510 + i * 20, 20, 20); }));
    x.direction = 'ltr'; line(member.code, 1120, 'bold 116px monospace'); x.direction = 'rtl';
    const lines = cardLabels(ticket, member);
    line(lines[0], 1210, '40px light');
    line(lines[1], 1270, '40px light');
  }

  /* ctx: {canvas, select, save, hint, warning, holder} */
  async function showTicket(ticket, ctx) {
    const kind = ticket.existing ? 'کارت‌های ثبت‌نام' : 'ثبت‌نام انجام شد!';
    const title = ctx.title || q('#ticketTitle');
    if (title) title.textContent = kind;
    const address = q('#address');
    if (address) address.textContent = ticket.address;
    const map = q('#map');
    if (map) map.href = ticket.map;
    const warning = q('#warning');
    if (warning) {
      warning.textContent = (ticket.existing ? 'ثبت قبلی شما نمایش داده شد. برای تغییر با برگزارکننده تماس بگیرید. ' : '')
        + 'کارت هر نفر را جدا انتخاب و ذخیره کن.';
    }
    const list = [ticket, ...ticket.members];
    const select = ctx.select;
    select.replaceChildren();
    list.forEach((v, i) => select.add(new Option((v.child ? 'غرفه — ' : '') + v.name + ' — ' + v.code, i)));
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
      if (ctx.hint) ctx.hint.textContent = 'اگر دانلود شروع نشد، از کارت اسکرین‌شات بگیر.';
    };
    await select.onchange();
  }

  function init() {
    keepRef();
    const banner = q('#inviteBanner');
    if (banner && ref()) banner.hidden = false;
  }

  global.NOISE = { q, all, fa, reason, send, normalizePhone, receipt, ref, showTicket, draw, init };
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})(window);
