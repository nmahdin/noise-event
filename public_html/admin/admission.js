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

  /* گزارش پایان فهرست: شمار ثبت‌نام، نفر، حاضر، واردنشده، کودک و نسبت حضور هر دعوت‌کننده */
  function drawReport(list) {
    const table = A.q('#inviterReport');
    if (!table) return;
    const groups = new Map();
    list.forEach((row) => {
      const key = A.who(row, hosts);
      const group = groups.get(key) || { people: 0, present: 0, kids: 0, kidsPresent: 0 };
      group.people += 1 + companionsOf(row).length;
      group.present += Number(!!row.entered) + companionsOf(row).filter((p) => p.entered).length;
      group.kids += A.kidsOf(row).length;
      // کودکان هم در «حاضر» و «وارد نشده» شمرده می‌شوند
      group.kidsPresent += A.kidsOf(row).filter((p) => p.entered).length;
      groups.set(key, group);
    });

    const total = { people: 0, present: 0, kids: 0 };
    const body = table.querySelector('tbody');
    const foot = table.querySelector('tfoot');
    body.replaceChildren();
    foot.replaceChildren();

    const sorted = [...groups.entries()]
      .sort((a, b) => (b[1].people - a[1].people) || a[0].localeCompare(b[0], 'fa'));

    sorted.forEach(([name, group]) => {
      const everyone = group.people + group.kids;
      const here = group.present + group.kidsPresent;
      const absent = Math.max(0, everyone - here);
      const share = everyone ? Math.round((here / everyone) * 100) : 0;
      total.people += group.people;
      total.kids += group.kids;
      total.present += group.present + group.kidsPresent;

      const tr = body.insertRow();
      tr.insertCell().textContent = name;
      tr.insertCell().textContent = fa(everyone);
      tr.insertCell().textContent = fa(group.people);
      tr.insertCell().textContent = fa(group.kids);
      const present = tr.insertCell();
      present.className = 'num ok';
      present.textContent = fa(here);
      const absentCell = tr.insertCell();
      absentCell.className = 'num' + (absent ? ' warn' : '');
      absentCell.textContent = fa(absent);
      const shareCell = tr.insertCell();
      shareCell.className = 'share-cell';
      const bar = document.createElement('span');
      bar.className = 'share-bar';
      const fill = document.createElement('i');
      fill.style.width = share + '%';
      bar.append(fill);
      const label = document.createElement('b');
      label.textContent = fa(share) + '٪';
      shareCell.append(bar, label);
    });

    if (!sorted.length) {
      const tr = body.insertRow();
      const cell = tr.insertCell();
      cell.colSpan = 7;
      cell.className = 'detail';
      cell.textContent = 'در این فهرست کسی نیست.';
    } else {
      const tr = foot.insertRow();
      const everyone = total.people + total.kids;
      tr.insertCell().textContent = 'جمع ' + fa(sorted.length) + ' دعوت‌کننده';
      tr.insertCell().textContent = fa(everyone);
      tr.insertCell().textContent = fa(total.people);
      tr.insertCell().textContent = fa(total.kids);
      tr.insertCell().textContent = fa(total.present);
      tr.insertCell().textContent = fa(Math.max(0, everyone - total.present));
      const share = everyone ? Math.round((total.present / everyone) * 100) : 0;
      tr.insertCell().textContent = fa(share) + '٪';
    }

    const note = A.q('#inviterNote');
    if (note) note.textContent = sorted.length
      ? 'افراد = سرپرست + همراه + کودک — بزرگسال = سرپرست و همراه — حاضر و وارد نشده روی همهٔ افراد حساب می‌شود. بر مبنای فهرست فعلی و با هر صافی تازه می‌شود.'
      : '';
  }

  function draw() {
    const text = A.clean(A.q('#search').value);
    const date = A.q('#date').value;
    const refFilter = A.q('#ref').value;
    const status = A.q('#status').value;
    const presence = A.q('#presence') ? A.q('#presence').value : '';

    const list = rows.filter((row) =>
      (!date || A.day(row.created) === date)
      && (!refFilter || A.who(row, hosts) === refFilter)
      && (!status || A.states[row.contacted] === status)
      && A.clean([row.phone, A.fullname(row), row.code, ...row.people.map((p) => p.name + p.code)].join(' ')).includes(text)
    );

    const people = list.reduce((sum, row) => sum + 1 + companionsOf(row).length, 0);
    const present = list.reduce((sum, row) => sum
      + Number(!!row.entered)
      + companionsOf(row).filter((p) => p.entered).length
      + A.kidsOf(row).filter((p) => p.entered).length, 0);
    const kids = list.reduce((sum, row) => sum + A.kidsOf(row).length, 0);
    const expected = people + kids;
    A.q('#countSignups').textContent = fa(list.length);
    if (A.q('#countExpected')) A.q('#countExpected').textContent = fa(expected);
    if (A.q('#countAdults')) A.q('#countAdults').textContent = fa(people);
    A.q('#countIn').textContent = fa(present);
    A.q('#countKids').textContent = fa(kids);
    A.q('#summary').textContent = 'در فهرست فعلی: ' + fa(list.length) + ' ثبت‌نام — ' + fa(expected)
      + ' نفر (' + fa(people) + ' بزرگسال و ' + fa(kids) + ' کودک) — ' + fa(present) + ' حاضر';

    visible = [];
    list.forEach((row) => {
      visible.push({ person: { name: A.fullname(row), code: row.code, entered: row.entered, gender: row.gender }, row, main: true });
      companionsOf(row).forEach((person) => visible.push({ person, row, main: false }));
      A.kidsOf(row).forEach((person) => visible.push({ person, row, main: false, kid: true }));
    });

    // صافی حضور: فقط اعضایی که وارد شده‌اند یا فقط واردنشده‌ها
    if (presence === 'in') visible = visible.filter(({ person }) => !!person.entered);
    if (presence === 'out') visible = visible.filter(({ person }) => !person.entered);

    const body = A.q('table.data tbody');
    body.replaceChildren();
    visible.forEach(({ person, row, main, kid }) => {
      const tr = body.insertRow();
      if (kid) tr.className = 'kid-row';
      const cell = (content) => tr.insertCell().append(content);

      const gender = A.genderLabel(person, !!kid);
      if (kid || gender) {
        const name = document.createElement('span');
        name.textContent = person.name;
        const box = document.createElement('span');
        box.className = 'name-cell';
        box.append(name);
        if (kid) {
          const chip = document.createElement('span');
          chip.className = 'chip kid';
          chip.textContent = 'کودک';
          box.append(chip);
        }
        if (gender) {
          const chip = document.createElement('span');
          chip.className = 'chip gen';
          chip.textContent = gender;
          box.append(chip);
        }
        cell(box);
      } else {
        cell(person.name);
      }
      if ((main && row.guest) || !person.code) {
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

      if (person.entered) {
        // هر کسی که وارد شده، دیگر وضعیت پیگیری ندارد؛ فقط «وارد شده» می‌ماند.
        const box = document.createElement('span');
        box.className = 'followup-off';
        const chip = document.createElement('span');
        chip.className = 'chip ok';
        chip.textContent = 'وارد شده';
        chip.title = 'ورود این نفر ثبت شده است؛ وضعیت پیگیری نمایش داده نمی‌شود.';
        box.append(chip);
        cell(box);
      } else if (main) {
        const select = document.createElement('select');
        [2, 4, 0].forEach((value) => select.add(A.toneOption(new Option(A.states[value], value), value)));
        select.value = row.contacted;
        select.dataset.v = row.contacted;
        select.addEventListener('change', async () => {
          select.disabled = true;
          if (!await attempt({ id: row.id, contacted: Number(select.value) })) select.disabled = false;
        });
        cell(select);
      } else if (kid) {
        const note = document.createElement('span');
        note.className = 'detail';
        const link = document.createElement('a');
        link.href = 'kids/';
        link.textContent = 'غرفه کودک';
        note.append('در ' , link);
        cell(note);
      } else {
        const note = document.createElement('span');
        note.className = 'detail';
        note.textContent = 'تابع ثبت‌کننده';
        cell(note);
      }

      cell(A.day(row.created));
      cell(person.entered ? A.clock(person.entered) : '—');
      cell(main ? row.kind : kid ? 'کودک' : 'همراه');
      cell(main ? fa(A.kidsOf(row).length) : '—');
      cell(A.who(row, hosts));
    });
    if (window.Picker) window.Picker.enhanceAll(body);
    drawReport(list);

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
  ['#date', '#ref', '#status', '#presence'].forEach((id) => {
    if (A.q(id)) A.q(id).addEventListener('change', draw);
  });
  A.q('#refresh').addEventListener('click', async () => {
    if (await attempt({})) notice.textContent = 'فهرست تازه شد.';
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
      notice.textContent = 'کتابخانهٔ اکسل بار نشد؛ اتصال را بررسی کن و دوباره بزن.';
      return;
    }
    button.disabled = false;
    const book = new ExcelJS.Workbook();
    const sheet = book.addWorksheet('پذیرش', { views: [{ rightToLeft: true, state: 'frozen', ySplit: 1 }] });
    sheet.addRow(['نام', 'کد', 'نقش', 'جنسیت', 'ثبت‌کننده', 'موبایل', 'نوع ثبت‌نام', 'تاریخ ثبت', 'وضعیت', 'دعوت‌کننده', 'تعداد کودک', 'ساعت ورود']);
    visible.forEach(({ person, row, main }) => {
      sheet.addRow([
        person.name, main && row.guest ? 'بدون کد' : person.code,
        main ? 'ثبت‌کننده' : (person.child ? 'کودک' : 'همراه'),
        A.genderLabel(person, !!person.child),
        A.fullname(row), row.phone,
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
