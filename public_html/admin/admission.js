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
      const code = document.createElement('code');
      code.textContent = person.code;
      cell(code);
      cell(main ? A.contact(row) : '—');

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
      cell(A.clock(row.created));
      cell(person.entered ? A.clock(person.entered) : '—');
      cell(main ? row.kind : 'همراه');
      cell(main ? fa(A.kidsOf(row).length) : '—');
      cell(A.who(row, hosts));
    });
    if (window.Picker) window.Picker.enhanceAll(body);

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
    sheet.addRow(['نام', 'کد', 'نقش', 'ثبت‌کننده', 'موبایل', 'نوع ثبت‌نام', 'تاریخ ثبت', 'ساعت ثبت', 'وضعیت پیگیری', 'دعوت‌کننده', 'تعداد کودک', 'ساعت ورود']);
    visible.forEach(({ person, row, main }) => {
      sheet.addRow([
        person.name, person.code, main ? 'ثبت‌کننده' : 'همراه', A.fullname(row), row.phone,
        row.kind, A.day(row.created), A.clock(row.created), A.states[row.contacted],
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
