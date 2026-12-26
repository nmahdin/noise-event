/* پذیرش: ثبت ورود مهمان‌ها، ورود خانوادگی و مهمان بدون کد */
(function () {
  'use strict';
  const A = ADMIN;
  const notice = A.q('#notice');
  let rows = [];

  const companions = (row) => row.people.filter((p) => !p.child);

  function apply(res) {
    rows = res.rows || [];
    rows.forEach((row) => { row.people = (res.members || []).filter((p) => p.owner === row.id); });
    fillInviters(res.hosts || []);
    countUsers();
    drawRecent();
  }

  /* دعوت‌کننده از فهرست انتخاب می‌شود؛ آخرین گزینه حرف Z برای دعوت عمومی و آزاد است. */
  function fillInviters(hosts) {
    const select = A.q('#ginviter');
    if (!select) return;
    const previous = select.value;
    select.replaceChildren();
    hosts.forEach((host) => select.add(new Option(host.ref + ' — ' + host.label, host.ref)));
    const publicOption = new Option('Z — دعوت عمومی (آزاد)', 'Z');
    publicOption.defaultSelected = true;
    select.add(publicOption);
    select.value = previous && [...select.options].some((option) => option.value === previous) ? previous : 'Z';
    if (window.Picker) {
      window.Picker.enhance(select);
      window.Picker.refresh();
    }
  }

  /* کاشی‌های این صفحه: حاضر، منتظر، نفر با کارت و مهمان بدون کد */
  function countUsers() {
    let people = 0;
    let present = 0;
    let guests = 0;
    rows.forEach((row) => {
      if (row.guest) guests += 1;
      people += 1 + companions(row).length;
      present += Number(!!row.entered) + companions(row).filter((p) => p.entered).length;
    });
    if (A.q('#countIn')) A.q('#countIn').textContent = A.fa(present);
    if (A.q('#countWait')) A.q('#countWait').textContent = A.fa(Math.max(0, people - present));
    if (A.q('#countPeople')) A.q('#countPeople').textContent = A.fa(people);
    if (A.q('#countGuests')) A.q('#countGuests').textContent = A.fa(guests);
  }

  /* آخرین ورودها؛ جای ستون ساعت ورودِ جدول مهمان‌ها را می‌گیرد */
  function drawRecent() {
    const list = A.q('#recent');
    if (!list) return;
    const people = [];
    rows.forEach((row) => {
      if (row.entered) people.push({ name: A.fullname(row), stamp: row.entered });
      companions(row).forEach((person) => {
        if (person.entered) people.push({ name: person.name, stamp: person.entered });
      });
    });
    people.sort((a, b) => b.stamp - a.stamp);
    list.replaceChildren();
    if (!people.length) {
      const item = document.createElement('li');
      item.className = 'muted';
      item.textContent = 'هنوز کسی وارد نشده است.';
      list.append(item);
      return;
    }
    people.slice(0, 6).forEach((person) => {
      const item = document.createElement('li');
      const name = document.createElement('span');
      name.textContent = person.name;
      const time = document.createElement('b');
      time.textContent = A.clock(person.stamp);
      item.append(name, time);
      list.append(item);
    });
  }

  async function load(extra) {
    const res = await A.manage(extra);
    apply(res);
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

  /* ورود همهٔ خانواده با یک کد، بدون اسکن تک‌به‌تک */
  A.q('#familyIn').addEventListener('click', async () => {
    const input = A.q('#check input');
    const code = A.clean(input.value);
    if (!/^[A-Z][0-9]{3}$/.test(code)) {
      notice.textContent = 'کد پذیرش باید یک حرف و سه رقم باشد؛ مثل A123.';
      input.focus();
      return;
    }
    input.value = code;
    const button = A.q('#familyIn');
    button.disabled = true;
    const res = await attempt({ family: code });
    button.disabled = false;
    if (!res) return;
    notice.textContent = res.notice || (res.changed ? 'ورود خانواده ثبت شد ✓' : 'همهٔ اعضای این خانواده قبلاً وارد شده بودند.');
    input.value = '';
    input.focus();
  });

  A.q('#check').addEventListener('submit', async (event) => {
    event.preventDefault();
    const input = event.target.querySelector('input');
    const code = A.clean(input.value);
    input.select();
    if (/^[0-9]{3}$/.test(code)) {
      notice.innerHTML = 'این کد کودک است. ثبت ورود و تحویل کودک فقط در <a href="../kids/">غرفه کودک</a> انجام می‌شود.';
      return;
    }
    if (!/^[A-Z][0-9]{3}$/.test(code)) {
      notice.textContent = 'کد پذیرش باید یک حرف و سه رقم باشد؛ مثل A123.';
      return;
    }
    const res = await attempt({ code });
    if (!res) return;
    const persons = [];
    rows.forEach((row) => {
      persons.push({ name: A.fullname(row), code: row.code, entered: row.entered });
      companions(row).forEach((p) => persons.push({ name: p.name, code: p.code, entered: p.entered }));
    });
    const person = persons.find((p) => p.code === code);
    notice.textContent = !person
      ? 'این کد در فهرست پذیرش نیست.'
      : (res.changed ? 'ورود ثبت شد ✓ ' : 'قبلاً وارد شده بود — ') + person.name + ' — ' + A.clock(person.entered);
  });

  A.initScan({
    accept: (code) => /^[A-Z][0-9]{3}$/.test(code),
    rejectMessage: 'این کد مخصوص کودک است. آن را در بخش غرفه کودک ثبت کنید.',
    onCode: (code) => {
      const input = A.q('#check input');
      input.value = code;
      A.q('#check').requestSubmit();
    }
  });

  /* مهمان بدون کد: نام و نام خانوادگی و دعوت‌کنندهٔ اختیاری */
  A.q('#guestForm').addEventListener('submit', async (event) => {
    event.preventDefault();
    const form = A.q('#guestForm');
    const out = A.q('#guestNotice');
    const first = form.elements.gfirst.value.trim();
    const last = form.elements.glast.value.trim();
    if (!first || !last) {
      out.textContent = 'نام و نام خانوادگی مهمان را بنویس.';
      return;
    }
    const button = form.querySelector('button[type=submit]');
    button.disabled = true;
    const res = await attempt({ guest: { first, last, ref: A.q('#ginviter').value } });
    button.disabled = false;
    if (!res) { out.textContent = 'ثبت مهمان انجام نشد؛ پیام بالا را ببین.'; return; }
    form.reset();
    A.q('#ginviter').value = 'Z';
    out.textContent = 'مهمان بدون کد ثبت شد: ' + first + ' ' + last;
  });

  A.bindGate(load);
})();
