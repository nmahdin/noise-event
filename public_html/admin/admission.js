/* پذیرش: ثبت‌کننده و همراهان */
(function () {
  'use strict';
  const A = ADMIN;
  const notice = A.q('#notice');
  let rows = [];
  let hosts = [];
  let visible = [];

  function apply(res) {
    rows = res.rows;
    hosts = res.hosts;
    if (res.settings) A.q('#rsvpMode').textContent = 'وضعیت ثبت‌نام: ' + A.modeText(res.settings.mode);
    rows.forEach((row) => { row.people = res.members.filter((p) => p.owner === row.id); });
    A.fillSelect(A.q('#date'), 'همهٔ تاریخ‌ها', [...new Set(rows.map((r) => A.day(r.created)))]);
    A.fillSelect(A.q('#ref'), 'همهٔ دعوت‌کنندگان', ['عمومی', ...hosts.map((h) => h.ref + ' — ' + h.label)]);
    A.fillSelect(A.q('#status'), 'همهٔ پیگیری‌ها', [2, 4, 0].map((value) => A.states[value]));
    [...A.q('#status').options].forEach((option) => {
      const index = A.states.indexOf(option.value);
      if (index >= 0) A.toneOption(option, index);
    });
    if (window.Picker) window.Picker.refresh();
    draw();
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

  function companionsOf(row) {
    return row.people.filter((p) => !p.child);
  }

  /* آخرین ورودها در بخش ورود، جدا از فهرست مهمان‌ها */
  function drawRecent() {
    const list = A.q('#recent');
    if (!list) return;
    const people = [];
    rows.forEach((row) => {
      if (row.entered) people.push({ name: A.fullname(row), stamp: row.entered });
      row.people.forEach((person) => {
        if (person.entered && !person.child) people.push({ name: person.name, stamp: person.entered });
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

  function draw() {
    const text = A.clean(A.q('#search').value);
    const date = A.q('#date').value;
    const refFilter = A.q('#ref').value;
    const status = A.q('#status').value;

    const list = rows.filter((row) =>
      (!date || A.day(row.created) === date)
      && (!refFilter || A.who(row, hosts) === refFilter)
      && (!status || A.states[row.contacted] === status)
      && A.clean([row.phone, A.fullname(row), row.code, ...row.people.map((p) => p.name + p.code)].join(' ')).includes(text)
    );

    const people = list.reduce((sum, row) => sum + 1 + companionsOf(row).length, 0);
    const present = list.reduce((sum, row) => sum + Number(!!row.entered) + companionsOf(row).filter((p) => p.entered).length, 0);
    const kids = list.reduce((sum, row) => sum + A.kidsOf(row).length, 0);
    A.q('#countSignups').textContent = fa(list.length);
    A.q('#countPeople').textContent = fa(people);
    A.q('#countIn').textContent = fa(present);
    A.q('#countKids').textContent = fa(kids);
    A.q('#summary').textContent = 'در فهرست فعلی: ' + fa(list.length) + ' ثبت‌نام — ' + fa(people)
      + ' نفر — ' + fa(present) + ' حاضر — ' + fa(kids) + ' کودک (در بخش غرفه)';

    visible = [];
    list.forEach((row) => {
      visible.push({ person: { name: A.fullname(row), code: row.code, entered: row.entered }, row, main: true });
      companionsOf(row).forEach((person) => visible.push({ person, row, main: false }));
    });

    const body = A.q('table.data tbody');
    body.replaceChildren();
    visible.forEach(({ person, row, main }) => {
      const tr = body.insertRow();
      const cell = (content) => tr.insertCell().append(content);

      cell(person.name);
      if (row.guest || !person.code) {
        const chip = document.createElement('span');
        chip.className = 'chip';
        chip.textContent = 'بدون کد';
        cell(chip);
      } else {
        const code = document.createElement('code');
        code.textContent = person.code;
        cell(code);
      }
      cell(main && row.phone ? A.contact(row) : '—');

      if (main) {
        const select = document.createElement('select');
        [2, 4, 0].forEach((value) => select.add(A.toneOption(new Option(A.states[value], value), value)));
        select.value = row.contacted;
        select.dataset.v = row.contacted;
        select.addEventListener('change', async () => {
          select.disabled = true;
          if (!await attempt({ id: row.id, contacted: Number(select.value) })) select.disabled = false;
        });
        cell(select);
      } else {
        const note = document.createElement('span');
        note.className = 'detail';
        note.textContent = 'تابع ثبت‌کننده';
        cell(note);
      }

      cell(A.day(row.created));
      cell(main ? row.kind : 'همراه');
      cell(main ? fa(A.kidsOf(row).length) : '—');
      cell(A.who(row, hosts));
    });
    if (window.Picker) window.Picker.enhanceAll(body);
    drawRecent();

    if (!visible.length) {
      const row = body.insertRow();
      const td = row.insertCell();
      td.colSpan = 10;
      td.className = 'detail';
      td.textContent = 'موردی پیدا نشد.';
    }
  }

  function fa(n) {
    return String(n).replace(/[0-9]/g, (d) => '۰۱۲۳۴۵۶۷۸۹'[d]);
  }

  A.q('#search').addEventListener('input', draw);
  ['#date', '#ref', '#status'].forEach((id) => A.q(id).addEventListener('change', draw));
  A.q('#refresh').addEventListener('click', async () => {
    if (await attempt({})) notice.textContent = 'فهرست تازه شد.';
  });

  if (A.q('#familyIn')) {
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
    });
  }

  /* مهمان بدون کد: نام و نام خانوادگی و دعوت‌کنندهٔ اختیاری */
  if (A.q('#guestForm')) {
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
      const res = await attempt({ guest: { first, last, inviter: form.elements.ginviter.value.trim() } });
      button.disabled = false;
      if (!res) { out.textContent = 'ثبت مهمان انجام نشد؛ پیام بالا را ببین.'; return; }
      form.reset();
      out.textContent = 'مهمان بدون کد ثبت شد: ' + first + ' ' + last;
    });
  }

  A.q('#check').addEventListener('submit', async (event) => {
    event.preventDefault();
    const input = event.target.querySelector('input');
    const code = A.clean(input.value);
    input.select();
    if (/^[0-9]{3}$/.test(code)) {
      notice.innerHTML = 'این کد کودک است. ثبت ورود و تحویل کودک فقط در <a href="kids/">غرفه کودک</a> انجام می‌شود.';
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
      companionsOf(row).forEach((p) => persons.push({ name: p.name, code: p.code, entered: p.entered }));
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

  A.q('#export').addEventListener('click', async () => {
    const book = new ExcelJS.Workbook();
    const sheet = book.addWorksheet('پذیرش', { views: [{ rightToLeft: true, state: 'frozen', ySplit: 1 }] });
    sheet.addRow(['نام', 'کد', 'نقش', 'ثبت‌کننده', 'موبایل', 'نوع ثبت‌نام', 'تاریخ ثبت', 'وضعیت پیگیری', 'دعوت‌کننده', 'تعداد کودک', 'ساعت ورود']);
    visible.forEach(({ person, row, main }) => {
      sheet.addRow([
        person.name, row.guest ? 'بدون کد' : person.code, main ? 'ثبت‌کننده' : 'همراه', A.fullname(row), row.phone,
        row.kind, A.day(row.created), A.states[row.contacted],
        A.who(row, hosts), A.kidsOf(row).length, person.entered ? A.clock(person.entered) : ''
      ]);
    });
    sheet.columns.forEach((column) => { column.width = 22; });
    sheet.getRow(1).font = { bold: true };
    const link = document.createElement('a');
    link.href = URL.createObjectURL(new Blob([await book.xlsx.writeBuffer()], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' }));
    link.download = 'Noise-admission.xlsx';
    link.click();
    setTimeout(() => URL.revokeObjectURL(link.href), 3000);
    notice.textContent = 'فایل اکسل پذیرش ساخته شد.';
  });

  A.bindGate(load);
})();
