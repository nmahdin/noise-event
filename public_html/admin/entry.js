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
    drawFind();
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
    let everyone = 0;
    let guests = 0;
    rows.forEach((row) => {
      if (row.guest) guests += 1;
      people += 1 + companions(row).length;
      present += Number(!!row.entered) + companions(row).filter((p) => p.entered).length;
      everyone += 1 + row.people.length;
      present += row.people.filter((p) => p.child && p.entered).length;
    });
    if (A.q('#countIn')) A.q('#countIn').textContent = A.fa(present);
    if (A.q('#countWait')) A.q('#countWait').textContent = A.fa(Math.max(0, everyone - present));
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
    people.slice(0, 7).forEach((person) => {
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

  /* ---------- پنجرهٔ ثبت ورود خانواده ---------- */
  const dialog = A.q('#familyDialog');
  let pending = null; // { row, codes: Set }

  const roleOf = (row, person) => (person.child ? 'کودک' : 'همراه');

  function openFamily(row) {
    const list = A.q('#familyList');
    const note = A.q('#familyNote');
    const out = A.q('#familyOutput');
    list.replaceChildren();
    out.textContent = '';
    pending = { row, codes: new Set([row.code]) };

    const item = (title, sub, person, locked) => {
      const li = document.createElement('li');
      li.className = 'entry-person';
      const text = document.createElement('div');
      const name = document.createElement('b');
      name.textContent = title;
      const meta = document.createElement('small');
      meta.textContent = sub;
      text.append(name, meta);
      li.append(text);

      if (locked) {
        const chip = document.createElement('span');
        chip.className = 'chip ok';
        chip.textContent = person.entered ? 'قبلاً وارد شده' : 'حاضر';
        li.append(chip);
        return li;
      }
      if (person.entered) {
        const chip = document.createElement('span');
        chip.className = 'chip ok';
        chip.textContent = 'قبلاً وارد شده';
        li.append(chip);
        return li;
      }
      const wrap = document.createElement('div');
      wrap.className = 'switch';
      const label = document.createElement('label');
      const box = document.createElement('input');
      box.type = 'checkbox';
      box.setAttribute('role', 'switch');
      box.checked = true;
      box.dataset.code = person.code;
      const caption = document.createElement('span');
      caption.textContent = 'حاضر است';
      label.append(box, caption);
      wrap.append(label);
      box.addEventListener('change', () => {
        if (box.checked) pending.codes.add(person.code);
        else pending.codes.delete(person.code);
        caption.textContent = box.checked ? 'حاضر است' : 'غایب';
        summarize();
      });
      li.append(wrap);
      pending.codes.add(person.code);
      return li;
    };

    const guardianGender = A.genderLabel(row, false);
    list.append(item(A.fullname(row), 'سرپرست' + (guardianGender ? ' ' + guardianGender : '') + ' — ' + row.code, { entered: row.entered }, true));
    row.people.forEach((person) => {
      const role = person.child ? A.genderLabel(person, true) : 'همراه ' + A.genderLabel(person, false);
      list.append(item(person.name, (role.trim() || roleOf(row, person)) + ' — ' + person.code, person, false));
    });

    function summarize() {
      note.textContent = 'سرپرست همیشه ثبت می‌شود. کلید هر نفر را خاموش کنید تا در ورود ثبت نشود. '
        + 'اکنون ' + A.fa(pending.codes.size) + ' نفر از ' + A.fa(1 + row.people.length) + ' نفر انتخاب شده‌اند.';
    }
    summarize();
    dialog.showModal();
  }

  A.q('#familyCancel').addEventListener('click', () => {
    dialog.close();
    pending = null;
    A.q('#check input').focus();
  });

  A.q('#familyConfirm').addEventListener('click', async () => {
    if (!pending) return;
    const button = A.q('#familyConfirm');
    const out = A.q('#familyOutput');
    const codes = [...pending.codes];
    button.disabled = true;
    const res = await attempt({ enterCodes: codes });
    button.disabled = false;
    if (!res) { out.textContent = 'ثبت ورود انجام نشد؛ پیام بالای صفحه را ببینید.'; return; }
    dialog.close();
    pending = null;
    notice.textContent = res.notice || (res.changed ? 'ورود ' + A.fa(codes.length) + ' نفر ثبت شد ✓' : 'این افراد قبلاً وارد شده بودند.');
    const input = A.q('#check input');
    input.value = '';
    input.focus();
  });

  A.q('#check').addEventListener('submit', async (event) => {
    event.preventDefault();
    const input = event.target.querySelector('input');
    const code = A.clean(input.value);
    if (!/^[A-Z][0-9]{3}$/.test(code) && !/^[0-9]{3}$/.test(code)) {
      notice.textContent = 'کد پذیرش یک حرف و سه رقم است (مثل A123)؛ کد کودک سه رقم است (مثل 101).';
      input.select();
      return;
    }
    input.value = code;

    const owner = rows.find((row) => row.code === code);
    const holder = rows.find((row) => row.people.some((person) => person.code === code));
    const done = (message) => {
      notice.textContent = message;
      input.value = '';
      input.select();
    };

    if (owner && owner.people.length) {
      /* سرپرستِ خانواده: پنجرهٔ حاضر/غایب باز می‌شود، حتی اگر بعضی‌ها آمده باشند */
      const waiting = !owner.entered || owner.people.some((person) => !person.entered);
      if (waiting) { openFamily(owner); return; }
      done('همهٔ اعضای این خانواده قبلاً وارد شده‌اند — ' + A.fullname(owner));
      return;
    }

    if (!owner && !holder) {
      notice.textContent = 'این کد در فهرست پذیرش نیست.';
      input.select();
      return;
    }

    /* یک نفر تنها (سرپرست بی‌همراه، همراه یا کودک): همان لحظه ثبت می‌شود */
    const res = await attempt({ enterCodes: [code] });
    if (!res) return;
    const freshOwner = rows.find((row) => row.code === code);
    const fresh = freshOwner
      || rows.flatMap((row) => row.people).find((person) => person.code === code);
    const name = freshOwner ? A.fullname(freshOwner) : (fresh ? fresh.name : code);
    const stamp = fresh ? A.clock(fresh.entered) : '';
    done((res.changed ? 'ورود ثبت شد ✓ ' : 'قبلاً وارد شده بود — ') + name + ' — ' + stamp);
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
    const gender = form.elements.ggender.value;
    if (!first || !last) {
      out.textContent = 'نام و نام خانوادگی مهمان را بنویسید.';
      return;
    }
    if (gender !== 'f' && gender !== 'm') {
      out.textContent = 'مشخص کنید مهمان خانم است یا آقا.';
      return;
    }
    const button = form.querySelector('button[type=submit]');
    button.disabled = true;
    const res = await attempt({ guest: { first, last, gender, ref: A.q('#ginviter').value } });
    button.disabled = false;
    if (!res) { out.textContent = 'ثبت مهمان انجام نشد؛ پیام بالا را ببینید.'; return; }
    form.reset();
    A.q('#ginviter').value = 'Z';
    out.textContent = 'مهمان بدون کد ثبت شد: ' + first + ' ' + last;
  });

  /* ---------- جست‌وجوی نام و ثبت ورود سریع از همان فهرست ---------- */
  const findInput = A.q('#findName');
  const findList = A.q('#findList');
  const MAX_RESULTS = 8;

  /* نام یا شماره که پیدا شد، همراهان و کودکان همان خانواده هم در فهرست می‌آیند. */
  function matches(needle) {
    const found = [];
    const seen = new Set();
    const digits = A.latin(needle).replace(/[^0-9]/g, '');
    const hitPhone = (row) => digits.length >= 3 && A.latin(row.phone).replace(/[^0-9]/g, '').includes(digits);
    const push = (hit) => {
      const key = hit.person ? hit.person.code : hit.row.code;
      if (seen.has(key)) return;
      seen.add(key);
      found.push(hit);
    };
    rows.forEach((row) => {
      const headMatch = A.clean(A.fullname(row)).includes(needle) || hitPhone(row);
      const matchedMembers = row.people.filter((person) => A.clean(person.name).includes(needle));
      if (headMatch) push({ row, person: null });
      matchedMembers.forEach((person) => push({ row, person }));
      /* سرپرست و بقیهٔ همان خانواده: همراه‌ها و کودکان */
      if (headMatch || matchedMembers.length) {
        if (!headMatch) push({ row, person: null });
        row.people.forEach((person) => push({ row, person }));
      }
    });
    return found;
  }

  async function enterFrom(hit) {
    const out = A.q('#findOutput');
    if (out) out.textContent = '';
    if (!hit.person) {
      if (hit.row.people.length) { openFamily(hit.row); return; }
      if (hit.row.entered) {
        notice.textContent = 'این نفر قبلاً وارد شده است — ' + A.fullname(hit.row) + ' — ' + A.clock(hit.row.entered);
        return;
      }
      const res = await attempt({ enterCodes: [hit.row.code] });
      if (!res) return;
      notice.textContent = (res.changed ? 'ورود ثبت شد ✓ ' : 'قبلاً وارد شده بود — ') + A.fullname(hit.row);
      return;
    }
    if (hit.person.entered) {
      notice.textContent = 'این نفر قبلاً وارد شده است — ' + hit.person.name + ' — ' + A.clock(hit.person.entered);
      return;
    }
    const res = await attempt({ enterCodes: [hit.person.code] });
    if (!res) return;
    notice.textContent = (res.changed ? 'ورود ثبت شد ✓ ' : 'قبلاً وارد شده بود — ') + hit.person.name;
  }

  function drawFind() {
    if (!findList) return;
    const needle = A.clean(findInput.value);
    const out = A.q('#findOutput');
    findList.replaceChildren();
    const typed = A.latin(needle).replace(/[^0-9]/g, '');
    const onlyDigits = typed.length === needle.replace(/\s/g, '').length && typed.length > 0;
    if (needle.length < (onlyDigits ? 3 : 2)) {
      if (out) out.textContent = '';
      return;
    }
    const hits = matches(needle);
    if (!hits.length) {
      const item = document.createElement('li');
      item.className = 'muted';
      item.textContent = 'کسی با این نام پیدا نشد.';
      findList.append(item);
      if (out) out.textContent = '';
      return;
    }
    hits.slice(0, MAX_RESULTS).forEach((hit) => {
      const person = hit.person;
      const name = person ? person.name : A.fullname(hit.row);
      const code = person ? person.code : hit.row.code;
      const guardianName = A.fullname(hit.row);
      const role = person
        ? (person.child ? 'کودکِ ' : 'همراهِ ') + guardianName
        : (hit.row.people.length ? 'سرپرست خانواده' : hit.row.kind);
      const entered = person ? person.entered : hit.row.entered;

      /* خط اول: نام و نام خانوادگی — خط دوم: کد، نقش، شماره و دکمهٔ ثبت ورود */
      const item = document.createElement('li');
      item.className = 'find-row';

      const title = document.createElement('b');
      title.className = 'find-name';
      title.textContent = name;

      /* خط اول: نام، surname، و برچسب جنسیت */
      const top = document.createElement('div');
      top.className = 'find-head';
      top.append(title);
      const gender = A.genderLabel(person || hit.row, !!(person && person.child));
      if (gender) {
        const gen = document.createElement('span');
        gen.className = 'chip gen';
        gen.textContent = gender;
        top.append(gen);
      }

      const line = document.createElement('div');
      line.className = 'find-line';

      const meta = document.createElement('small');
      const phone = hit.row.phone ? A.fa(A.latin(hit.row.phone)) : '';
      meta.textContent = code + ' — ' + role + (phone ? ' — ' + phone : '');

      const chip = document.createElement('span');
      chip.className = 'chip' + (entered ? ' ok' : '');
      chip.textContent = entered ? 'وارد شده' : 'وارد نشده';

      const button = document.createElement('button');
      button.type = 'button';
      button.className = 'btn';
      button.textContent = 'ثبت ورود';
      button.disabled = !!entered;
      button.addEventListener('click', () => enterFrom(hit));

      const actions = document.createElement('div');
      actions.className = 'find-actions';
      actions.append(chip, button);
      line.append(meta, actions);
      item.append(top, line);
      findList.append(item);
    });
    if (out) {
      out.textContent = hits.length > MAX_RESULTS
        ? A.fa(hits.length - MAX_RESULTS) + ' نتیجهٔ دیگر هم وجود دارد؛ نام را دقیق‌تر بنویسید.'
        : '';
    }
  }

  if (findInput) {
    findInput.addEventListener('input', drawFind);
    findInput.addEventListener('keydown', (event) => {
      if (event.key !== 'Enter') return;
      event.preventDefault();
      const button = findList.querySelector('.find-row button:not([disabled])');
      if (button) button.click();
    });
  }

  A.bindGate(load);
})();
