/* پذیرش: خودت، همراهان و کودکان */
(function () {
  'use strict';
  const { q, send, reason, normalizePhone, receipt, ref, showTicket, fa } = NOISE;
  const form = q('#join');
  const women = q('#women');
  const men = q('#men');
  const girls = q('#girls');
  const boys = q('#boys');
  const names = q('#names');
  const total = q('#total');
  const breakdown = q('#breakdown');
  const agreeWrap = q('#agreeWrap');
  const agree = q('#agree');
  const out = q('#join output');
  const submit = q('#join button[type=submit]');

  const ERRORS = {
    422: 'این لینک دعوت معتبر نیست. با دعوت‌کننده تماس بگیرید.',
    507: 'ظرفیت کدها تکمیل شده است. با برگزارکننده تماس بگیرید.',
    409: 'این شماره پیش‌تر ثبت شده است. برای تغییر یا دریافت کارت با برگزارکننده تماس بگیرید.',
    400: 'نام و نام خانوادگی و نام کودکان را کامل وارد کنید.',
    429: 'تعداد درخواست‌ها زیاد است؛ چند دقیقهٔ دیگر دوباره تلاش کنید.',
    ended: reason({ message: 'ended' }),
    full: reason({ message: 'full' })
  };

  const clamp = (value, min, max) => Math.max(min, Math.min(max, Number(value) || 0));

  /* هر کودک جدا: دخترها و پسرها با نام خودشان */
  function kidGroups() {
    return [
      { gender: 'f', label: 'دختر', count: clamp(girls.value, 0, 20) },
      { gender: 'm', label: 'پسر', count: clamp(boys.value, 0, 20) }
    ];
  }

  function nameInputs() {
    const groups = kidGroups();
    const wanted = [];
    groups.forEach((group) => {
      for (let i = 1; i <= group.count; i += 1) {
        wanted.push({ gender: group.gender, label: group.label + ' ' + fa(i) });
      }
    });
    while (names.children.length > wanted.length) names.lastElementChild.remove();
    wanted.forEach((item, index) => {
      if (names.children[index]) {
        const label = names.children[index];
        label.querySelector('span').textContent = 'نام و نام خانوادگی ' + item.label;
        label.querySelector('input').dataset.gender = item.gender;
        return;
      }
      const label = document.createElement('label');
      label.className = 'field';
      const caption = document.createElement('span');
      caption.textContent = 'نام و نام خانوادگی ' + item.label;
      const input = document.createElement('input');
      input.type = 'text';
      input.required = true;
      input.maxLength = 65;
      input.dataset.kid = String(index + 1);
      input.dataset.gender = item.gender;
      label.append(caption, input);
      names.append(label);
    });
  }

  function companionsTotal() {
    return clamp(women.value, 0, 49) + clamp(men.value, 0, 49);
  }

  function kidsTotal() {
    return kidGroups().reduce((sum, group) => sum + group.count, 0);
  }

  function sync() {
    const companions = companionsTotal();
    const kids = kidsTotal();
    nameInputs();
    agreeWrap.hidden = kids === 0;
    agree.required = kids > 0;
    if (!kids) agree.checked = false;
    total.textContent = 'تعداد کل: ' + fa(1 + companions + kids) + ' نفر';
    /* تفکیک جنسیتی در خلاصه: «۲ همراه (۱ خانم و ۱ آقا)» */
    const split = (f, m, word, fLabel, mLabel) => {
      const bits = [];
      if (f) bits.push(fa(f) + ' ' + fLabel);
      if (m) bits.push(fa(m) + ' ' + mLabel);
      return fa(f + m) + ' ' + word + (f && m ? ' (' + bits.join(' و ') + ')' : '');
    };
    const womenCount = clamp(women.value, 0, 49);
    const menCount = clamp(men.value, 0, 49);
    const girlsCount = clamp(girls.value, 0, 20);
    const boysCount = clamp(boys.value, 0, 20);
    const parts = [];
    if (companions) parts.push(split(womenCount, menCount, 'همراه', 'خانم', 'آقا'));
    if (kids) parts.push(split(girlsCount, boysCount, 'کودک', 'دختر', 'پسر'));
    breakdown.textContent = parts.length ? 'شامل: ' + parts.join(' و ') : 'فقط خودتان';
  }
  [women, men, girls, boys].forEach((input) => input.addEventListener('input', sync));
  sync();

  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    if (!window.isSecureContext) {
      out.textContent = 'برای ثبت‌نام، سایت را با HTTPS باز کنید.';
      return;
    }
    if (!form.reportValidity()) return;

    const data = Object.fromEntries(new FormData(form));
    const phone = normalizePhone(data.phone || '');
    if (!phone) {
      out.textContent = 'شماره را با ۰۹ و در ۱۱ رقم وارد کنید.';
      return;
    }
    const companions = companionsTotal();
    if (companions > 49) {
      out.textContent = 'جمع همراهان خانم و آقا بیشتر از ۴۹ نفر نمی‌شود.';
      return;
    }
    if (kidsTotal() > 20) {
      out.textContent = 'جمع کودکان دختر و پسر بیشتر از ۲۰ نفر نمی‌شود.';
      return;
    }
    const gender = data.gender === 'm' ? 'm' : 'f';
    const kidRows = Array.from(names.querySelectorAll('input'))
      .map((input) => ({ name: input.value.trim(), gender: input.dataset.gender === 'm' ? 'm' : 'f' }))
      .filter((kid) => kid.name);
    if (kidsTotal() > 0 && kidRows.length !== kidsTotal()) {
      out.textContent = 'نام همهٔ کودکان (دخترها و پسرها) را وارد کنید.';
      return;
    }
    const kind = kidRows.length ? 'خانوادگی و گروهی' : companions > 0 ? 'گروهی' : 'فردی';
    const payload = {
      first: String(data.first || '').trim(),
      last: String(data.last || '').trim(),
      phone,
      token: receipt(),
      gender,
      kind,
      count: companions,
      guests: { f: clamp(women.value, 0, 49), m: clamp(men.value, 0, 49) },
      kids: kidRows,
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
