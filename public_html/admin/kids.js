/* غرفه کودک */
(function () {
  'use strict';
  const A = ADMIN;
  const notice = A.q('#notice');
  const dialog = A.q('#dialog');
  let rows = [];
  let hosts = [];
  let moves = [];
  let current = null;
  let visible = [];

  function fa(n) {
    return String(n).replace(/[0-9]/g, (d) => '۰۱۲۳۴۵۶۷۸۹'[d]);
  }

  function apply(res) {
    rows = res.rows;
    hosts = res.hosts;
    moves = res.moves;
    rows.forEach((row) => { row.people = res.members.filter((p) => p.owner === row.id); });
    A.fillSelect(A.q('#date'), 'همهٔ تاریخ‌ها', [...new Set(rows.map((r) => A.day(r.created)))]);
    draw();
  }

  async function load(extra) {
    apply(await A.manage(extra));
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

  function draw() {
    const text = A.clean(A.q('#search').value);
    const room = A.q('#room').value;
    const date = A.q('#date').value;

    const list = rows.filter((row) => (!date || A.day(row.created) === date)
      && A.clean([row.phone, A.fullname(row), row.code, ...row.people.map((p) => p.name + p.code)].join(' ')).includes(text));

    visible = [];
    list.forEach((row) => {
      A.kidsOf(row).forEach((person) => {
        visible.push({ person, row });
      });
    });
    if (room === 'وارد برنامه نشده') visible = visible.filter(({ person }) => !person.entered);
    else if (room === 'به غرفه نیامده') visible = visible.filter(({ person }) => !person.booth);
    else if (room) visible = visible.filter(({ person }) => A.place(person) === room);

    const inEvent = visible.filter(({ person }) => person.entered).length;
    const inRoom = visible.filter(({ person }) => person.booth && !person.departed).length;
    const delivered = visible.filter(({ person }) => person.departed).length;
    A.q('#countKids').textContent = fa(visible.length);
    A.q('#countEvent').textContent = fa(inEvent);
    A.q('#countIn').textContent = fa(inRoom);
    A.q('#countOut').textContent = fa(delivered);
    A.q('#summary').textContent = 'در فهرست فعلی: ' + fa(visible.length) + ' کودک — ' + fa(inEvent)
      + ' وارد برنامه — ' + fa(inRoom) + ' داخل غرفه — ' + fa(delivered) + ' تحویل از غرفه — ' + fa(list.length) + ' خانواده';

    const body = A.q('table.data tbody');
    body.replaceChildren();
    visible.forEach(({ person, row }) => {
      const tr = body.insertRow();
      const cell = (content) => tr.insertCell().append(content);

      const gender = A.genderLabel(person, true);
      if (gender) {
        const name = document.createElement('span');
        name.textContent = person.name;
        const chip = document.createElement('span');
        chip.className = 'chip gen';
        chip.textContent = gender;
        const box = document.createElement('span');
        box.className = 'name-cell';
        box.append(name, chip);
        cell(box);
      } else {
        cell(person.name);
      }
      const code = document.createElement('code');
      code.textContent = person.code;
      cell(code);
      const eventChip = document.createElement('span');
      eventChip.className = 'chip' + (person.entered ? ' ok' : '');
      eventChip.textContent = A.eventState(person);
      cell(eventChip);
      const state = document.createElement('span');
      state.className = 'state ' + A.stateClass(person);
      state.textContent = A.place(person);
      cell(state);
      cell(A.fullname(row));
      cell(A.contact(row));
      cell(person.entered ? A.clock(person.entered) : '—');
      const boothCell = document.createElement('span');
      boothCell.className = 'detail';
      boothCell.textContent = person.departed
        ? 'تحویل ' + A.clock(person.departed)
        : person.booth ? 'ورود ' + A.clock(person.booth) : '—';
      cell(boothCell);
      cell(A.button('پرونده', () => identify(person, row)));
    });

    if (!visible.length) {
      const row = body.insertRow();
      const td = row.insertCell();
      td.colSpan = 9;
      td.className = 'detail';
      td.textContent = 'کودکی پیدا نشد.';
    }
  }

  function identify(person, row) {
    current = { person, row };
    A.q('#dlgName').textContent = person.name + ' — ' + person.code;
    A.q('#dlgState').textContent = (person.entered
      ? 'ورود به برنامه: ' + A.day(person.entered) + ' ' + A.clock(person.entered)
      : 'ورود به برنامه ثبت نشده است.')
      + ' — ' + (person.departed
        ? 'غرفه: تحویل از غرفه در ' + A.clock(person.departed)
        : person.booth ? 'غرفه: داخل غرفه از ' + A.clock(person.booth) : 'غرفه: به غرفه نیامده');
    A.q('#dlgGuardian').textContent = 'سرپرست: ' + A.fullname(row) + ' — ' + row.phone;
    A.q('#dlgHistory').textContent = moves.filter((m) => m.code === person.code)
      .map((m) => (m.direction === 'in' ? 'ورود ' : 'تحویل ') + A.day(m.stamp) + ' ' + A.clock(m.stamp))
      .join(' / ') || 'تا این لحظه ورود و خروجی ثبت نشده است.';
    A.q('#move').textContent = A.place(person) === 'داخل غرفه' ? 'ثبت تحویل از غرفه' : 'ثبت ورود به غرفه';
    A.q('#verified').checked = false;
    dialog.showModal();
  }

  A.q('#close').addEventListener('click', () => dialog.close());
  A.q('#handover').addEventListener('submit', async (event) => {
    event.preventDefault();
    if (!current) return;
    const { person } = current;
    const move = A.place(person) === 'داخل غرفه' ? 'out' : 'in';
    const button = A.q('#move');
    button.disabled = true;
    const res = await attempt({ move, child: person.code, verified: A.q('#verified').checked });
    button.disabled = false;
    dialog.close();
    notice.textContent = res ? res.notice : 'عملیات تأیید نشد.';
  });

  /* کودک مهمان: نام و نام خانوادگی کودک + شمارهٔ همراه */
  A.q('#guestKid').addEventListener('submit', async (event) => {
    event.preventDefault();
    const form = A.q('#guestKid');
    const out = A.q('#guestKidNotice');
    const first = form.elements.kfirst.value.trim();
    const last = form.elements.klast.value.trim();
    const phone = form.elements.kphone.value.trim();
    const gender = form.elements.kgender.value;
    if (!first || !last) {
      out.textContent = 'نام و نام خانوادگی کودک را بنویسید.';
      return;
    }
    if (gender !== 'f' && gender !== 'm') {
      out.textContent = 'مشخص کنید کودک دختر است یا پسر.';
      return;
    }
    if (!/^0?9[0-9]{9}$/.test(A.latin(phone).replace(/[^0-9]/g, ''))) {
      out.textContent = 'شمارهٔ تماس همراه را درست وارد کنید؛ مانند 09121234567.';
      return;
    }
    const button = form.querySelector('button[type=submit]');
    button.disabled = true;
    const res = await attempt({ guestKid: { first, last, phone, gender } });
    button.disabled = false;
    if (!res) { out.textContent = 'ثبت کودک انجام نشد؛ پیام بالا را ببینید.'; return; }
    form.reset();
    out.textContent = res.notice || 'کودک مهمان ثبت شد.';
  });

  A.q('#search').addEventListener('input', draw);
  ['#room', '#date'].forEach((id) => A.q(id).addEventListener('change', draw));
  A.q('#refresh').addEventListener('click', async () => {
    if (await attempt({})) notice.textContent = 'فهرست تازه شد.';
  });

  A.q('#check').addEventListener('submit', async (event) => {
    event.preventDefault();
    const input = event.target.querySelector('input');
    const code = A.clean(input.value);
    input.select();
    if (/^[A-Z][0-9]{3}$/.test(code)) {
      notice.innerHTML = 'این کد پذیرش است. ثبت ورود آن در <a href="../">پذیرش</a> انجام می‌شود.';
      return;
    }
    if (!/^[0-9]{3}$/.test(code)) {
      notice.textContent = 'کد کودک سه رقم است؛ مثل 123.';
      return;
    }
    if (!await attempt({})) return;
    for (const row of rows) {
      const person = A.kidsOf(row).find((p) => p.code === code);
      if (person) {
        identify(person, row);
        return;
      }
    }
    notice.textContent = 'کودکی با این کد پیدا نشد.';
  });

  A.initScan({
    accept: (code) => /^[0-9]{3}$/.test(code),
    rejectMessage: 'این کد پذیرش است. آن را در بخش پذیرش ثبت کنید.',
    onCode: (code) => {
      const input = A.q('#check input');
      input.value = code;
      A.q('#check').requestSubmit();
    }
  });

  A.q('#export').addEventListener('click', async () => {
    const button = A.q('#export');
    button.disabled = true;
    notice.textContent = 'در حال آماده‌سازی فایل اکسل…';
    let ExcelJS;
    try {
      ExcelJS = await A.loadExcel();
    } catch (err) {
      button.disabled = false;
      notice.textContent = 'کتابخانهٔ اکسل بارگذاری نشد؛ اتصال را بررسی و دوباره تلاش کنید.';
      return;
    }
    button.disabled = false;
    const book = new ExcelJS.Workbook();
    const sheet = book.addWorksheet('غرفه کودک', { views: [{ rightToLeft: true, state: 'frozen', ySplit: 1 }] });
    sheet.addRow(['کودک', 'کد', 'جنسیت', 'ورود به برنامه', 'وضعیت غرفه', 'سرپرست', 'موبایل', 'تاریخ ثبت', 'ساعت ورود به برنامه', 'ساعت ورود به غرفه', 'ساعت تحویل از غرفه', 'دعوت‌کننده']);
    visible.forEach(({ person, row }) => {
      sheet.addRow([
        person.name, person.code, A.genderLabel(person, true), A.eventState(person), A.place(person), A.fullname(row), row.phone,
        A.day(row.created),
        person.entered ? A.clock(person.entered) : '',
        person.booth ? A.clock(person.booth) : '',
        person.departed ? A.clock(person.departed) : '',
        A.who(row, hosts)
      ]);
    });
    sheet.columns.forEach((column) => { column.width = 22; });
    sheet.getRow(1).font = { bold: true };
    const link = document.createElement('a');
    link.href = URL.createObjectURL(new Blob([await book.xlsx.writeBuffer()], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' }));
    link.download = 'Noise-kids.xlsx';
    link.click();
    setTimeout(() => URL.revokeObjectURL(link.href), 3000);
    notice.textContent = 'فایل اکسل غرفه کودک ساخته شد.';
  });

  A.bindGate(load);
})();
