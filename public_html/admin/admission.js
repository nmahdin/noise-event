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

  /* ---------- گزارش دعوت‌کننده‌ها ---------- */
  /* هر گروه: شمار پرونده، بزرگسال به تفکیک جنسیت، کودک به تفکیک جنسیت و حاضرها */
  let reportSort = { key: 'everyone', dir: -1 };
  let reportRows = [];
  let reportTotals = null;
  let reportSource = [];

  const REPORT_HEADERS = [
    'دعوت‌کننده', 'افراد', 'خانم', 'آقا', 'دختر', 'پسر', 'حاضر', 'وارد نشده',
    'حضور بزرگسال', 'حضور کودک', 'سهم از کل', 'نسبت حضور', 'نسبت به میانگین'
  ];

  function reportGroups(list) {
    const map = new Map();
    list.forEach((row) => {
      const name = A.who(row, hosts);
      const group = map.get(name) || {
        name, files: 0, people: 0, women: 0, men: 0, noGender: 0,
        kids: 0, girls: 0, boys: 0, present: 0, kidsPresent: 0, open: false, members: []
      };
      group.files += 1;
      group.open = group.open || (!row.inviter && (!row.ref || row.ref === 'Z'));
      [row].concat(companionsOf(row)).forEach((person, index) => {
        group.people += 1;
        if (person.gender === 'f') group.women += 1;
        else if (person.gender === 'm') group.men += 1;
        else group.noGender += 1;
        if (person.entered) group.present += 1;
        group.members.push({
          name: personLabel(person, index === 0),
          role: index === 0 ? 'سرپرست' : 'همراه',
          gender: person.gender,
          entered: Boolean(person.entered)
        });
      });
      A.kidsOf(row).forEach((kid) => {
        group.kids += 1;
        if (kid.gender === 'f') group.girls += 1;
        else if (kid.gender === 'm') group.boys += 1;
        if (kid.entered) group.kidsPresent += 1;
        group.members.push({
          name: (kid.name || 'کودک').trim(),
          role: 'کودک',
          gender: kid.gender,
          entered: Boolean(kid.entered)
        });
      });
      map.set(name, group);
    });

    const everyone = [...map.values()].reduce((sum, g) => sum + g.people + g.kids, 0);
    const here = [...map.values()].reduce((sum, g) => sum + g.present + g.kidsPresent, 0);
    const overall = everyone ? Math.round((here / everyone) * 100) : 0;

    return [...map.values()].map((group) => {
      const all = group.people + group.kids;
      const present = group.present + group.kidsPresent;
      const share = all ? Math.round((present / all) * 100) : 0;
      return {
        ...group,
        everyone: all,
        here: present,
        absent: Math.max(0, all - present),
        share,
        adultShare: group.people ? Math.round((group.present / group.people) * 100) : 0,
        kidShare: group.kids ? Math.round((group.kidsPresent / group.kids) * 100) : null,
        shareTotal: everyone ? Math.round((all / everyone) * 100) : 0,
        diff: share - overall
      };
    });
  }

  function sortReport(rows) {
    const { key, dir } = reportSort;
    return [...rows].sort((a, b) => {
      const one = a[key];
      const two = b[key];
      if (typeof one === 'string' || typeof two === 'string') {
        return String(one).localeCompare(String(two), 'fa') * dir;
      }
      if (one === two) return a.name.localeCompare(b.name, 'fa');
      return (Number(one || 0) - Number(two || 0)) * dir;
    });
  }

  function shareCell(value, tone) {
    const cell = document.createElement('span');
    cell.className = 'share-cell' + (tone ? ' ' + tone : '');
    const bar = document.createElement('span');
    bar.className = 'share-bar';
    const fill = document.createElement('i');
    fill.style.width = Math.max(0, Math.min(100, value)) + '%';
    bar.append(fill);
    const label = document.createElement('b');
    label.textContent = fa(value) + '٪';
    cell.append(bar, label);
    return cell;
  }

  function percentCell(value) {
    return value === null || value === undefined ? '—' : fa(value) + '٪';
  }

  /* نام هر نفر: سرپرست از پرونده و همراه و کودک از فهرست اعضا می‌آید. */
  function personLabel(person, isHost) {
    const name = isHost
      ? (String(person.first_name || '') + ' ' + String(person.last_name || '')).trim()
      : String(person.name || '').trim();
    return name || 'بی‌نام';
  }

  function genderLabel(member) {
    if (member.gender === 'f') return member.role === 'کودک' ? 'دختر' : 'خانم';
    if (member.gender === 'm') return member.role === 'کودک' ? 'پسر' : 'آقا';
    return '';
  }

  /* عنوان گروه مثل «A — مریم» یا «A (دعوت مستقیم)» است؛ برای سلام فقط نام می‌ماند. */
  function greetName(group) {
    if (group.open) return '';
    return String(group.name).replace(' (دعوت مستقیم)', '').split(' — ').pop().trim();
  }

  /* متن گزارش: تعداد ثبت‌نام‌شده‌ها و بعد فهرست نام‌ها با نقش، جنسیت و وضعیت ورود. */
  function reportMessage(group) {
    const lines = [];
    const greet = greetName(group);
    lines.push(greet ? 'سلام ' + greet + '؛' : 'سلام؛');
    lines.push((group.open ? 'با دعوت عمومی ' : 'با دعوت شما ') + fa(group.everyone)
      + ' نفر ثبت‌نام کرده‌اند و تا این لحظه ' + fa(group.here) + ' نفر وارد شده‌اند.');
    lines.push('');
    lines.push('فهرست ثبت‌نام‌شده‌ها:');
    group.members.forEach((member, index) => {
      const details = [member.role, genderLabel(member), member.entered ? 'وارد شده' : 'وارد نشده']
        .filter(Boolean).join('، ');
      lines.push(fa(index + 1) + ') ' + member.name + ' (' + details + ')');
    });
    lines.push('');
    lines.push('با سپاس — برگزارکنندهٔ رویداد');
    return lines.join('\n');
  }

  async function copyReportMessage(group) {
    const out = A.q('#reportNotice');
    const text = reportMessage(group);
    const label = group.open ? 'دعوت عمومی' : greetName(group);
    try {
      await navigator.clipboard.writeText(text);
      out.textContent = 'گزارش «' + label + '» با ' + fa(group.everyone) + ' نفر کپی شد؛ می‌توانید آن را در پیام‌رسان بچسبانید.';
    } catch (err) {
      out.textContent = text;
    }
  }

  function drawChart(rows) {
    const box = A.q('#reportChart');
    if (!box) return;
    box.replaceChildren();
    const top = [...rows].sort((a, b) => b.everyone - a.everyone).slice(0, 7);
    if (!top.length) return;
    const max = Math.max(...top.map((g) => g.everyone), 1);
    const title = document.createElement('h3');
    title.textContent = '۷ دعوت‌کنندهٔ برتر بر اساس تعداد افراد';
    box.append(title);
    top.forEach((group) => {
      const line = document.createElement('div');
      line.className = 'chart-row';
      const name = document.createElement('span');
      name.className = 'chart-name';
      name.textContent = group.name;
      const track = document.createElement('span');
      track.className = 'chart-track';
      const total = document.createElement('i');
      total.className = 'chart-bar';
      total.style.width = Math.round((group.everyone / max) * 100) + '%';
      const here = document.createElement('i');
      here.className = 'chart-bar here';
      here.style.width = Math.round((group.here / max) * 100) + '%';
      track.append(total, here);
      const value = document.createElement('span');
      value.className = 'chart-value';
      value.textContent = fa(group.here) + ' از ' + fa(group.everyone);
      line.append(name, track, value);
      box.append(line);
    });
  }

  function drawReport(list) {
    const table = A.q('#inviterReport');
    if (!table) return;
    reportSource = list;
    const chartBox = A.q('#reportChart');
    if (chartBox) chartBox.replaceChildren();
    const notice = A.q('#reportNotice');
    if (notice) notice.textContent = '';
    const groups = reportGroups(list);
    const publicGroup = groups.filter((g) => g.open);
    const named = groups.filter((g) => !g.open);
    const sorted = sortReport(named).concat(sortReport(publicGroup));
    reportRows = sorted;

    const totals = sorted.reduce((sum, g) => {
      ['people', 'women', 'men', 'noGender', 'kids', 'girls', 'boys', 'present', 'kidsPresent', 'everyone', 'here', 'absent']
        .forEach((key) => { sum[key] = (sum[key] || 0) + g[key]; });
      return sum;
    }, {});
    totals.share = totals.everyone ? Math.round((totals.here / totals.everyone) * 100) : 0;
    totals.adultShare = totals.people ? Math.round((totals.present / totals.people) * 100) : 0;
    totals.kidShare = totals.kids ? Math.round((totals.kidsPresent / totals.kids) * 100) : null;
    reportTotals = totals;

    const body = table.querySelector('tbody');
    const foot = table.querySelector('tfoot');
    body.replaceChildren();
    foot.replaceChildren();

    sorted.forEach((group) => {
      const tr = body.insertRow();
      if (group.open) tr.className = 'public-row';
      const name = tr.insertCell();
      name.className = 'report-name-cell';
      const label = document.createElement('b');
      label.textContent = group.name;
      const files = document.createElement('small');
      files.textContent = fa(group.files) + ' پرونده';
      name.append(label, files);
      tr.insertCell().textContent = fa(group.everyone);
      tr.insertCell().textContent = fa(group.women);
      tr.insertCell().textContent = fa(group.men);
      tr.insertCell().textContent = fa(group.girls);
      tr.insertCell().textContent = fa(group.boys);
      const present = tr.insertCell();
      present.className = 'num ok';
      present.textContent = fa(group.here);
      const absent = tr.insertCell();
      absent.className = 'num' + (group.absent ? ' warn' : '');
      absent.textContent = fa(group.absent);
      tr.insertCell().textContent = percentCell(group.adultShare);
      tr.insertCell().textContent = percentCell(group.kidShare);
      tr.insertCell().textContent = fa(group.shareTotal) + '٪';
      tr.insertCell().append(shareCell(group.share));
      const diff = tr.insertCell();
      diff.className = 'num diff ' + (group.diff > 0 ? 'ok' : group.diff < 0 ? 'warn' : '');
      diff.textContent = (group.diff > 0 ? '+' : group.diff < 0 ? '−' : '') + fa(Math.abs(group.diff)) + '٪';

      const message = tr.insertCell();
      const button = document.createElement('button');
      button.type = 'button';
      button.className = 'btn ghost msg-btn';
      button.dataset.name = group.name;
      button.textContent = 'پیام';
      button.addEventListener('click', () => copyReportMessage(group));
      message.append(button);
    });

    if (!sorted.length) {
      const tr = body.insertRow();
      const cell = tr.insertCell();
      cell.colSpan = REPORT_HEADERS.length;
      cell.className = 'detail';
      cell.textContent = 'در این فهرست کسی نیست.';
      return;
    }

    const sum = foot.insertRow();
    sum.insertCell().textContent = 'جمع ' + fa(sorted.length) + ' دعوت‌کننده';
    sum.insertCell().textContent = fa(totals.everyone);
    sum.insertCell().textContent = fa(totals.women);
    sum.insertCell().textContent = fa(totals.men);
    sum.insertCell().textContent = fa(totals.girls);
    sum.insertCell().textContent = fa(totals.boys);
    sum.insertCell().textContent = fa(totals.here);
    sum.insertCell().textContent = fa(totals.absent);
    sum.insertCell().textContent = fa(totals.adultShare) + '٪';
    sum.insertCell().textContent = percentCell(totals.kidShare);
    sum.insertCell().textContent = '۱۰۰٪';
    sum.insertCell().textContent = fa(totals.share) + '٪';

    const note = A.q('#inviterNote');
    if (note) {
      const parts = [
        'افراد = سرپرست + همراه + کودک؛ خانم، آقا، دختر و پسر از جنسیت ثبت‌شده می‌آید.',
        'حاضر و وارد نشده روی همهٔ افراد حساب می‌شود و «نسبت به میانگین» اختلاف با میانگین حضور کل است.',
        'ردیف «دعوت عمومی» جدا و در پایان فهرست می‌آید. بر مبنای فهرست فعلی است و با هر صافی تازه می‌شود.'
      ];
      if (totals.noGender) {
        parts.push(fa(totals.noGender) + ' نفر از ردیف‌های قدیمی جنسیت ثبت‌شده ندارند و در ستون‌های خانم و آقا شمرده نشده‌اند.');
      }
      note.textContent = parts.join(' — ');
    }
    drawChart(sorted);
  }

  /* مرتب‌سازی گزارش با کلیک روی سرستون */
  A.all('#inviterReport thead th[data-key]').forEach((th) => {
    th.addEventListener('click', () => {
      const key = th.dataset.key;
      reportSort = { key, dir: reportSort.key === key ? -reportSort.dir : (key === 'name' ? 1 : -1) };
      A.all('#inviterReport thead th').forEach((cell) => cell.setAttribute('aria-sort', 'none'));
      th.setAttribute('aria-sort', reportSort.dir === 1 ? 'ascending' : 'descending');
      drawReport(reportSource);
    });
  });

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
      notice.textContent = 'کتابخانهٔ اکسل بارگذاری نشد؛ اتصال را بررسی و دوباره تلاش کنید.';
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

  /* اکسل گزارش دعوت‌کننده‌ها: همان جدول با جمع کل */
  const reportExcel = A.q('#reportExcel');
  if (reportExcel) {
    reportExcel.addEventListener('click', async () => {
      const out = A.q('#reportNotice');
      reportExcel.disabled = true;
      out.textContent = 'در حال آماده‌سازی فایل اکسل گزارش…';
      let ExcelJS;
      try {
        ExcelJS = await A.loadExcel();
      } catch (err) {
        reportExcel.disabled = false;
        out.textContent = 'کتابخانهٔ اکسل بار نشد؛ اتصال را بررسی کنید و دوباره اقدام کنید.';
        return;
      }
      reportExcel.disabled = false;
      const book = new ExcelJS.Workbook();
      const sheet = book.addWorksheet('گزارش دعوت‌کننده‌ها', { views: [{ rightToLeft: true, state: 'frozen', ySplit: 1 }] });
      sheet.addRow(REPORT_HEADERS);
      reportRows.forEach((group) => {
        sheet.addRow([
          group.name, group.everyone, group.women, group.men, group.girls, group.boys, group.here, group.absent,
          group.adultShare + '٪', group.kidShare === null ? '—' : group.kidShare + '٪',
          group.shareTotal + '٪', group.share + '٪',
          (group.diff > 0 ? '+' : group.diff < 0 ? '−' : '') + Math.abs(group.diff) + '٪'
        ]);
      });
      if (reportTotals && reportRows.length) {
        sheet.addRow([
          'جمع ' + reportRows.length + ' دعوت‌کننده', reportTotals.everyone, reportTotals.women, reportTotals.men,
          reportTotals.girls, reportTotals.boys, reportTotals.here, reportTotals.absent,
          reportTotals.adultShare + '٪', reportTotals.kidShare === null ? '—' : reportTotals.kidShare + '٪',
          '۱۰۰٪', reportTotals.share + '٪', '۰٪'
        ]);
      }
      sheet.columns.forEach((column) => { column.width = 20; });
      sheet.getRow(1).font = { bold: true };
      const link = document.createElement('a');
      link.href = URL.createObjectURL(new Blob([await book.xlsx.writeBuffer()], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' }));
      link.download = 'Noise-inviters.xlsx';
      link.click();
      setTimeout(() => URL.revokeObjectURL(link.href), 3000);
      out.textContent = 'فایل اکسل گزارش ساخته شد.';
    });
  }

  A.bindGate(load);
})();
