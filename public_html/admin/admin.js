/* ابزارهای مشترک صفحه‌های مدیریت نویز */
(function (global) {
  'use strict';

  const q = (s) => document.querySelector(s);
  const all = (s) => Array.from(document.querySelectorAll(s));
  const base = () => (document.body && document.body.dataset.base) || '../';
  const url = (path) => base() + path;
  const fa = (n) => String(n).replace(/[0-9]/g, (d) => '۰۱۲۳۴۵۶۷۸۹'[d]);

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
    busy: 'دیتابیس در این لحظه مشغول است؛ چند ثانیه بعد دوباره تلاش کنید.',
    corrupt: 'فایل دیتابیس آسیب دیده است؛ آخرین بکاپ را برگردانید.',
    internal: 'خطای داخلی در پردازش درخواست؛ گزارش خطای هاست و فایل db-error.log را ببینید.',
    origin: 'دامنهٔ درخواست با دامنهٔ سرور یکسان نیست.',
    version: 'نسخهٔ PHP زیردامنه را به ۸٫۳ تغییر دهید.',
    400: 'اطلاعات فرستاده‌شده کامل یا معتبر نیست.',
    403: 'رمز درست نیست.',
    422: 'این کد در فهرست نیست. کد پذیرش یک حرف و سه رقم است.',
    404: 'فایل api پیدا نشد. ساختار پوشه‌ها را بررسی کنید.',
    429: 'تعداد تلاش‌ها زیاد است. چند دقیقه بعد امتحان کنید.',
    500: 'خطای داخلی PHP. گزارش خطای هاست را بررسی کنید.',
    503: 'رمز مدیریت و تنظیمات هاست را بررسی کنید.'
  };
  const reason = (err) => MESSAGES[err && err.message]
    || (/^HTTP [0-9]+$/.test(err && err.message) ? 'پاسخ نامعتبر از api با کد ' + err.message : 'ارتباط با سرور برقرار نشد. اتصال و آدرس سایت را بررسی کنید.');

  let password = '';
  try { password = sessionStorage.getItem('noise-admin') || ''; } catch (e) { /* بی‌اهمیت */ }

  function setPassword(value) {
    password = value;
    try { sessionStorage.setItem('noise-admin', value); } catch (e) { /* بی‌اهمیت */ }
  }
  function clearPassword() {
    password = '';
    try { sessionStorage.removeItem('noise-admin'); } catch (e) { /* بی‌اهمیت */ }
  }

  async function manage(extra) {
    const res = await fetch(url('api/?action=manage'), {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(Object.assign({ password }, extra || {}))
    });
    let body;
    try { body = await res.json(); } catch { throw new Error('HTTP ' + res.status); }
    if (!res.ok) throw new Error((body && body.error) || res.status);
    return body;
  }

  /* ---------- ورود ---------- */
  function bindGate(load) {
    const form = q('#gate');
    const out = q('#gateOutput');
    const desk = q('#desk');
    if (!form || !desk) return;

    const unlock = () => { form.hidden = true; desk.hidden = false; };

    form.addEventListener('submit', async (event) => {
      event.preventDefault();
      if (!window.isSecureContext) {
        out.textContent = 'برای ورود، سایت را با https باز کنید.';
        return;
      }
      const input = form.querySelector('input[type=password]');
      const button = form.querySelector('button');
      setPassword(input.value);
      button.disabled = true;
      out.textContent = '';
      try {
        if (await load()) { input.value = ''; unlock(); }
        else { clearPassword(); out.textContent = 'ورود انجام نشد.'; }
      } catch (err) {
        if (err && err.message === '403') {
          clearPassword();
          out.textContent = 'رمز درست نیست.';
        } else {
          out.textContent = reason(err);
        }
      } finally {
        button.disabled = false;
      }
    });

    if (password) {
      load().then((ok) => { if (ok) unlock(); }).catch(() => { /* رمز ذخیره‌شده معتبر نیست */ });
    }
  }

  /* ---------- داده و قالب ---------- */
  const states = ['در انتظار پیگیری', 'پیگیری قبلی، تعیین وضعیت', 'پیگیری انجام شد و می‌آید', 'نمی‌آید', 'کنسل کرده است'];
  const clock = (t) => new Date(t * 1000).toLocaleTimeString('fa-IR', { timeZone: 'Asia/Tehran', hour: '2-digit', minute: '2-digit', second: '2-digit', hourCycle: 'h23' });
  const day = (t) => new Intl.DateTimeFormat('fa-IR-u-ca-persian', { year: 'numeric', month: '2-digit', day: '2-digit', timeZone: 'Asia/Tehran' }).format(t * 1000);
  const latin = (s) => String(s).replace(/[۰-۹٠-٩]/g, (d) => String(d.charCodeAt(0) % 16));

  /* کتابخانهٔ اکسل سنگین است؛ فقط وقتی فایل اکسل خواسته شد بار می‌شود. */
  let excelLoading = null;
  function loadExcel() {
    if (window.ExcelJS) return Promise.resolve(window.ExcelJS);
    if (excelLoading) return excelLoading;
    const src = document.body.dataset.excel || 'exceljs.min.js';
    excelLoading = new Promise((resolve, reject) => {
      const script = document.createElement('script');
      script.src = src;
      script.onload = () => (window.ExcelJS ? resolve(window.ExcelJS) : reject(new Error('excel')));
      script.onerror = () => reject(new Error('excel'));
      document.head.append(script);
    });
    return excelLoading;
  }
  const clean = (s) => String(s).replace(/[۰-۹٠-٩]/g, (d) => String(d.charCodeAt(0) % 16)).replace(/ي/g, 'ی').replace(/ك/g, 'ک').replace(/[ ‌-]/g, '').toUpperCase();
  const fullname = (row) => row.first_name + ' ' + row.last_name;
  const kidsOf = (row) => row.people.filter((p) => p.child);
  const companionsOf = (row) => row.people.filter((p) => !p.child);
  /* غرفه: حضور در غرفه از ورود به برنامه جداست. */
  const place = (person) => !person.booth ? 'به غرفه نیامده' : person.departed ? 'تحویل از غرفه' : 'داخل غرفه';
  const eventState = (person) => person.entered ? 'وارد برنامه' : 'وارد برنامه نشده';
  /* خانم/آقا برای بزرگ‌سال‌ها، دختر/پسر برای کودکان */
  const genderLabel = (person, kid) => person && person.gender === 'f'
    ? (kid ? 'دختر' : 'خانم')
    : person && person.gender === 'm' ? (kid ? 'پسر' : 'آقا') : '';
  const hostLabel = (row, hosts) => {
    const host = hosts.find((h) => h.ref === row.ref) || {};
    return host.label || (row.ref === 'Z' ? 'دعوت عمومی' : '');
  };
  const who = (row, hosts) => row.inviter
    ? row.inviter + ' (دعوت مستقیم)'
    : row.ref ? row.ref + ' — ' + hostLabel(row, hosts) : 'عمومی';
  const stateClass = (person) => person.departed ? 'out' : person.booth ? 'in' : 'none';
  // رنگ هر وضعیت پیگیری: در انتظار، در حال بررسی، می‌آید، نمی‌آید، کنسل
  const tones = ['wait', 'review', 'yes', 'no', 'cancel'];
  const tone = (value) => tones[Number(value)] || 'wait';
  const toneOption = (option, value) => {
    option.dataset.tone = tone(value);
    return option;
  };
  const modeText = (mode) => mode === 'ended' ? 'برنامه تمام شده؛ ثبت‌نام بسته است' : mode === 'full' ? 'تکمیل ظرفیت؛ ثبت‌نام بسته است' : 'ثبت‌نام باز است';

  function button(label, handler, cls) {
    const b = document.createElement('button');
    b.type = 'button';
    b.className = cls || 'small ghost';
    b.textContent = label;
    b.addEventListener('click', handler);
    return b;
  }

  function contact(row) {
    const box = document.createElement('details');
    const summary = document.createElement('summary');
    summary.textContent = row.phone;
    box.append(summary);
    [['tel:', 'تماس'], ['sms:', 'پیامک']].forEach(([scheme, label]) => {
      const a = document.createElement('a');
      a.textContent = label;
      a.href = scheme + row.phone;
      a.style.cssText = 'margin-inline-end:10px;display:inline-block;padding:2px 0';
      box.append(a);
    });
    return box;
  }

  function fillSelect(select, first, values) {
    if (!select) return;
    const previous = select.value;
    select.replaceChildren(new Option(first, ''));
    values.forEach((value) => select.add(new Option(value, value)));
    select.value = previous;
    if (select.selectedIndex < 0) select.selectedIndex = 0;
    if (global.Picker) global.Picker.refresh();
  }

  /* ---------- اسکن ---------- */
  function initScan(options) {
    const video = q('#preview');
    const toggle = q('#scan');
    if (!video || !toggle) return;
    const message = q('#notice');
    const canvas = document.createElement('canvas');
    const ctx = canvas.getContext('2d', { willReadFrequently: true });
    let stream = null;
    let poll = 0;

    function stop() {
      clearTimeout(poll);
      if (stream) stream.getTracks().forEach((t) => t.stop());
      stream = null;
      video.srcObject = null;
      video.hidden = true;
      toggle.textContent = 'اسکن با دوربین';
    }

    function decode(image, width, height) {
      const scale = Math.min(1, 1100 / Math.max(width, height));
      canvas.width = Math.round(width * scale);
      canvas.height = Math.round(height * scale);
      ctx.drawImage(image, 0, 0, canvas.width, canvas.height);
      const result = jsQR(ctx.getImageData(0, 0, canvas.width, canvas.height).data, canvas.width, canvas.height, { inversionAttempts: 'dontInvert' });
      if (!result) return false;
      const code = result.data.trim().toUpperCase();
      if (!options.accept(code)) {
        if (message) message.textContent = options.rejectMessage || 'این کد به این صفحه مربوط نیست.';
        return false;
      }
      stop();
      options.onCode(code);
      return true;
    }

    function frame() {
      if (!stream) return;
      try {
        if (video.readyState >= 2 && decode(video, video.videoWidth, video.videoHeight)) return;
        poll = setTimeout(frame, 220);
      } catch (e) {
        stop();
        if (message) message.textContent = 'خواندن تصویر ممکن نشد. کد را دستی وارد کنید.';
      }
    }

    toggle.addEventListener('click', async () => {
      if (stream) { stop(); return; }
      toggle.disabled = true;
      try {
        stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: { ideal: 'environment' } }, audio: false });
        video.hidden = false;
        video.srcObject = stream;
        await video.play();
        toggle.textContent = 'توقف دوربین';
        if (message) message.textContent = 'کد کارت را روبه‌روی دوربین بگیرید.';
        frame();
      } catch (e) {
        stop();
        if (message) message.textContent = 'دوربین در دسترس نیست. اجازهٔ دسترسی را بررسی کنید یا عکس کارت را انتخاب کنید.';
      } finally {
        toggle.disabled = false;
      }
    });

    const file = q('#file');
    if (file) {
      file.addEventListener('change', async (event) => {
        const chosen = event.target.files[0];
        if (!chosen) return;
        stop();
        const objectUrl = URL.createObjectURL(chosen);
        try {
          const image = new Image();
          image.src = objectUrl;
          await image.decode();
          if (!decode(image, image.width, image.height) && message) message.textContent = 'کد کارت خوانده نشد. عکس واضح‌تر یا کد را دستی وارد کنید.';
        } catch (e) {
          if (message) message.textContent = 'تصویر قابل خواندن نیست.';
        } finally {
          URL.revokeObjectURL(objectUrl);
          event.target.value = '';
        }
      });
    }

    window.addEventListener('pagehide', stop);
    document.addEventListener('visibilitychange', () => { if (document.hidden) stop(); });
  }

  global.ADMIN = {
    q, all, fa, base, url, reason, manage, bindGate, clearPassword,
    states, clock, day, clean, latin, loadExcel, fullname, kidsOf, companionsOf, place, eventState, genderLabel, who, stateClass, modeText,
    tones, tone, toneOption, hostLabel,
    button, contact, fillSelect, initScan
  };
})(window);
