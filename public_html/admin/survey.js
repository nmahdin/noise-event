/* نظرسنجی: ساخت سؤال، باز و بسته کردن و دیدن نتیجه‌ها */
(function () {
  'use strict';
  const A = ADMIN;
  const surveyNotice = A.q('#surveyNotice');
  const questionNotice = A.q('#questionNotice');
  const notice = A.q('#notice');
  const list = A.q('#questionList');
  const results = A.q('#results');
  const table = A.q('#answersTable');
  const kind = A.q('#kind');
  const promptInput = A.q('#prompt');
  const optionsInput = A.q('#options');
  const requiredInput = A.q('#required');
  const addButton = A.q('#addQuestionBtn');
  const cancelEdit = A.q('#cancelEdit');
  const dialog = A.q('#questionDialog');
  const dialogTitle = A.q('#questionDialogTitle');
  const formNotice = A.q('#formNotice');
  const optionsField = A.q('#optionsField');

  const KINDS = { rating: 'امتیاز ۱ تا ۵', choice: 'چندگزینه‌ای', text: 'متن آزاد' };
  let state = { open: false, questions: [], answers: [] };
  let editing = 0;

  /* ---------- بارگذاری ---------- */
  function apply(res) {
    const survey = res.survey || { open: false, questions: [], answers: [] };
    state = survey;
    A.q('#open').checked = survey.open === true;
    drawAll();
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

  /* ---------- ابزار ---------- */
  const decimal = (value) => A.fa(Number(value).toFixed(1)).replace('.', '٫');

  function valuesOf(answer) {
    const map = {};
    (answer.values || []).forEach((v) => { map[v.question] = v.value; });
    return map;
  }

  function ratingOf(question) {
    const numbers = state.answers
      .map((a) => Number(valuesOf(a)[question.id]))
      .filter((n) => Number.isFinite(n) && n >= 1 && n <= 5);
    const sum = numbers.reduce((total, n) => total + n, 0);
    return { count: numbers.length, sum, average: numbers.length ? sum / numbers.length : 0 };
  }

  function bar(percent) {
    const track = document.createElement('span');
    track.className = 'track';
    const fill = document.createElement('i');
    fill.style.width = Math.max(0, Math.min(100, Math.round(percent))) + '%';
    track.append(fill);
    return track;
  }

  function row(key, percent, value) {
    const line = document.createElement('div');
    line.className = 'bar-row';
    const k = document.createElement('span');
    k.className = 'k';
    k.textContent = key;
    const v = document.createElement('span');
    v.className = 'v';
    v.textContent = A.fa(value);
    line.append(k, bar(percent), v);
    return line;
  }

  function publicUrl(ref) {
    const url = new URL(A.url('survey/'), location.href);
    if (ref) url.searchParams.set('ref', ref);
    return url.href;
  }

  async function copy(input, button) {
    try {
      await navigator.clipboard.writeText(input.value);
      button.textContent = 'کپی شد ✓';
      setTimeout(() => { button.textContent = 'کپی لینک'; }, 2000);
    } catch (e) {
      input.select();
      button.textContent = 'دستی کپی کنید';
    }
  }

  /* ---------- سؤال‌ها ---------- */
  function drawQuestions() {
    list.replaceChildren();
    if (!state.questions.length) {
      const empty = document.createElement('p');
      empty.className = 'muted';
      empty.textContent = 'هنوز سؤالی ساخته نشده است. صفحهٔ نظرسنجی تا وقتی سؤال نداشته باشد فرمی نشان نمی‌دهد.';
      list.append(empty);
      return;
    }
    state.questions.forEach((question, index) => {
      const item = document.createElement('div');
      item.className = 'q-item';

      const head = document.createElement('div');
      head.className = 'q-head';
      const title = document.createElement('b');
      title.textContent = (index + 1) + '. ' + question.prompt + (question.required ? ' *' : '');
      const badge = document.createElement('span');
      badge.className = 'q-kind';
      badge.textContent = KINDS[question.kind] || question.kind;
      const actions = document.createElement('div');
      actions.className = 'bar';
      actions.style.marginBlock = '0';
      actions.append(
        A.button('بالا', () => attempt({ surveyQuestionMove: { id: question.id, dir: 'up' } })),
        A.button('پایین', () => attempt({ surveyQuestionMove: { id: question.id, dir: 'down' } })),
        A.button('ویرایش', () => startEdit(question)),
        A.button('حذف', async () => {
          if (!confirm('این سؤال و پاسخ‌هایش حذف شود؟')) return;
          const res = await attempt({ surveyQuestionDelete: question.id });
          if (res) questionNotice.textContent = res.notice || 'سؤال حذف شد.';
        }, 'small ghost')
      );
      head.append(title, badge, actions);
      item.append(head);

      if (question.kind === 'choice' && question.options.length) {
        const options = document.createElement('small');
        options.textContent = 'گزینه‌ها: ' + question.options.join('، ');
        item.append(options);
      }
      list.append(item);
    });
  }

  function openDialog() {
    if (typeof dialog.showModal === 'function') dialog.showModal();
    else dialog.setAttribute('open', '');
    promptInput.focus();
  }

  function closeDialog() {
    if (typeof dialog.close === 'function') dialog.close();
    else dialog.removeAttribute('open');
  }

  function startNew() {
    editing = 0;
    kind.value = 'rating';
    promptInput.value = '';
    optionsInput.value = '';
    requiredInput.checked = false;
    syncKind();
    dialogTitle.textContent = 'سؤال تازه';
    addButton.textContent = 'ذخیرهٔ سؤال';
    questionNotice.textContent = '';
    formNotice.textContent = '';
    openDialog();
  }

  function startEdit(question) {
    editing = question.id;
    kind.value = question.kind;
    promptInput.value = question.prompt;
    optionsInput.value = question.options.join('، ');
    requiredInput.checked = question.required === true;
    syncKind();
    dialogTitle.textContent = 'ویرایش سؤال';
    addButton.textContent = 'ذخیرهٔ ویرایش';
    questionNotice.textContent = '';
    formNotice.textContent = '';
    openDialog();
  }

  function stopEdit() {
    editing = 0;
    promptInput.value = '';
    optionsInput.value = '';
    requiredInput.checked = false;
    dialogTitle.textContent = 'سؤال تازه';
    addButton.textContent = 'ذخیرهٔ سؤال';
  }

  function syncKind() {
    optionsField.hidden = kind.value !== 'choice';
  }

  kind.addEventListener('change', syncKind);
  A.q('#newQuestion').addEventListener('click', startNew);
  cancelEdit.addEventListener('click', () => { stopEdit(); formNotice.textContent = ''; closeDialog(); });
  dialog.addEventListener('click', (event) => {
    if (event.target === dialog) { stopEdit(); formNotice.textContent = ''; closeDialog(); }
  });

  A.q('#addQuestion').addEventListener('submit', async (event) => {
    event.preventDefault();
    const prompt = promptInput.value.trim();
    if (prompt.length < 3) {
      formNotice.textContent = 'متن سؤال را کامل بنویسید (دست‌کم ۳ نویسه).';
      promptInput.focus();
      return;
    }
    const options = optionsInput.value.split(/[،,\n]/).map((part) => part.trim()).filter(Boolean);
    if (kind.value === 'choice' && options.length < 2) {
      formNotice.textContent = 'برای سؤال چندگزینه‌ای دست‌کم دو گزینه را با «،» جدا کنید.';
      optionsInput.focus();
      return;
    }
    addButton.disabled = true;
    formNotice.textContent = '';
    const res = await attempt({
      surveyQuestion: {
        id: editing || undefined,
        kind: kind.value,
        prompt,
        options: kind.value === 'choice' ? options : [],
        required: requiredInput.checked
      }
    });
    addButton.disabled = false;
    if (res) {
      questionNotice.textContent = res.notice || 'سؤال ذخیره شد.';
      stopEdit();
      closeDialog();
    } else {
      formNotice.textContent = 'ذخیره نشد. اگر این سؤال پاسخ دارد، نوعش را نمی‌شود عوض کرد.';
    }
  });

  /* ---------- وضعیت ---------- */
  A.q('#saveOpen').addEventListener('click', async () => {
    const res = await attempt({ surveyOpen: A.q('#open').checked });
    if (res) surveyNotice.textContent = res.notice || 'وضعیت ذخیره شد.';
  });

  A.q('#reload').addEventListener('click', async () => {
    if (await attempt({})) surveyNotice.textContent = 'از سرور بازخوانی شد.';
  });

  A.q('#copyUrl').addEventListener('click', (event) => copy(A.q('#surveyUrl'), event.currentTarget));

  /* ---------- نتیجه‌ها ---------- */
  function drawResults() {
    results.replaceChildren();
    if (!state.questions.length) {
      const empty = document.createElement('p');
      empty.className = 'muted';
      empty.textContent = 'برای مشاهدهٔ نتیجه، نخست سؤال بسازید.';
      results.append(empty);
      return;
    }
    if (!state.answers.length) {
      const empty = document.createElement('p');
      empty.className = 'muted';
      empty.textContent = 'هنوز پاسخی ثبت نشده است. لینک نظرسنجی را برای مهمان‌ها بفرستید.';
      results.append(empty);
      return;
    }
    state.questions.forEach((question) => {
      const box = document.createElement('div');
      box.className = 'chart';
      const head = document.createElement('h3');
      head.textContent = question.prompt;
      box.append(head);

      if (question.kind === 'rating') {
        const stats = ratingOf(question);
        const line = document.createElement('p');
        line.className = 'muted';
        line.textContent = stats.count
          ? 'میانگین ' + decimal(stats.average) + ' از ۵ — ' + A.fa(stats.count) + ' پاسخ'
          : 'هنوز پاسخ امتیازی ندارد.';
        box.append(line);
        if (stats.count) {
          const bars = document.createElement('div');
          bars.className = 'bars';
          [5, 4, 3, 2, 1].forEach((score) => {
            const count = state.answers.filter((a) => Number(valuesOf(a)[question.id]) === score).length;
            bars.append(row(A.fa(score), (count / stats.count) * 100, count));
          });
          box.append(bars);
        }
      } else if (question.kind === 'choice') {
        const counts = question.options.map((option) => ({
          option,
          count: state.answers.filter((a) => valuesOf(a)[question.id] === option).length
        }));
        const total = counts.reduce((sum, item) => sum + item.count, 0);
        const bars = document.createElement('div');
        bars.className = 'bars';
        counts.forEach((item) => bars.append(row(item.option, total ? (item.count / total) * 100 : 0, item.count)));
        box.append(bars);
      } else {
        const texts = state.answers
          .map((a) => ({ text: valuesOf(a)[question.id], created: a.created }))
          .filter((item) => typeof item.text === 'string' && item.text.trim() !== '')
          .slice(0, 6);
        if (!texts.length) {
          const empty = document.createElement('p');
          empty.className = 'muted';
          empty.textContent = 'هنوز متنی نوشته نشده است.';
          box.append(empty);
        } else {
          const wrap = document.createElement('div');
          wrap.className = 'texts';
          texts.forEach((item) => {
            const quote = document.createElement('blockquote');
            quote.textContent = item.text;
            const when = document.createElement('small');
            when.className = 'detail';
            when.textContent = A.day(item.created) + ' — ' + A.clock(item.created);
            quote.append(when);
            wrap.append(quote);
          });
          box.append(wrap);
        }
      }
      results.append(box);
    });
  }

  /* ---------- جدول پاسخ‌ها ---------- */
  function filtered() {
    const text = A.clean(A.q('#search').value);
    const who = A.q('#who').value;
    return state.answers.filter((answer) => {
      if (who === 'code' && !answer.code) return false;
      if (who === 'anon' && answer.code) return false;
      const haystack = A.clean([answer.code || '', ...(answer.values || []).map((v) => v.value)].join(' '));
      return haystack.includes(text);
    });
  }

  function drawTable() {
    const rows = filtered();
    const head = table.tHead;
    head.replaceChildren();
    const headRow = head.insertRow();
    ['زمان ثبت', 'کد پذیرش'].forEach((label) => {
      const th = document.createElement('th');
      th.textContent = label;
      headRow.append(th);
    });
    state.questions.forEach((question) => {
      const th = document.createElement('th');
      th.textContent = question.prompt;
      headRow.append(th);
    });

    const body = table.tBodies[0];
    body.replaceChildren();
    rows.forEach((answer) => {
      const tr = body.insertRow();
      const cell = (content) => tr.insertCell().append(content);
      cell(A.day(answer.created) + ' — ' + A.clock(answer.created));
      if (answer.code) {
        const code = document.createElement('code');
        code.textContent = answer.code;
        cell(code);
      } else {
        const anon = document.createElement('span');
        anon.className = 'detail';
        anon.textContent = 'بی‌نام';
        cell(anon);
      }
      const values = valuesOf(answer);
      state.questions.forEach((question) => {
        const value = values[question.id];
        if (value === undefined) { cell('—'); return; }
        if (question.kind === 'rating') cell(A.fa(value) + ' / ۵');
        else cell(String(value));
      });
    });
    if (!rows.length) {
      const tr = body.insertRow();
      const td = tr.insertCell();
      td.colSpan = 2 + state.questions.length;
      td.className = 'detail';
      td.textContent = state.answers.length ? 'پاسخی با این صافی پیدا نشد.' : 'هنوز پاسخی ثبت نشده است.';
    }

    const withCode = rows.filter((answer) => answer.code).length;
    A.q('#summary').textContent = 'در فهرست فعلی: ' + A.fa(rows.length) + ' پاسخ — '
      + A.fa(withCode) + ' با کد پذیرش — ' + A.fa(rows.length - withCode) + ' بی‌نام';
  }

  function drawTiles() {
    const answers = state.answers;
    A.q('#countAnswers').textContent = A.fa(answers.length);
    A.q('#countCode').textContent = A.fa(answers.filter((a) => a.code).length);
    A.q('#countAnon').textContent = A.fa(answers.filter((a) => !a.code).length);
    const ratings = [];
    state.answers.forEach((answer) => {
      const values = valuesOf(answer);
      state.questions.filter((question) => question.kind === 'rating').forEach((question) => {
        const value = Number(values[question.id]);
        if (Number.isFinite(value) && value >= 1 && value <= 5) ratings.push(value);
      });
    });
    A.q('#avgAll').textContent = ratings.length
      ? decimal(ratings.reduce((sum, n) => sum + n, 0) / ratings.length)
      : '—';
  }

  function drawAll() {
    A.q('#surveyUrl').value = publicUrl('');
    A.q('#openUrl').href = publicUrl('');
    drawQuestions();
    drawResults();
    drawTable();
    drawTiles();
    if (window.Picker) window.Picker.refresh();
  }

  A.q('#search').addEventListener('input', drawTable);
  A.q('#who').addEventListener('change', drawTable);
  A.q('#refresh').addEventListener('click', async () => {
    if (await attempt({})) notice.textContent = 'پاسخ‌ها تازه شد.';
  });

  A.q('#export').addEventListener('click', async () => {
    const book = new ExcelJS.Workbook();
    const sheet = book.addWorksheet('نظرسنجی', { views: [{ rightToLeft: true, state: 'frozen', ySplit: 1 }] });
    sheet.addRow(['زمان ثبت', 'کد پذیرش', ...state.questions.map((question) => question.prompt)]);
    filtered().forEach((answer) => {
      const values = valuesOf(answer);
      sheet.addRow([
        A.day(answer.created) + ' — ' + A.clock(answer.created),
        answer.code || 'بی‌نام',
        ...state.questions.map((question) => {
          const value = values[question.id];
          if (value === undefined) return '';
          return question.kind === 'rating' ? Number(value) : String(value);
        })
      ]);
    });
    sheet.columns.forEach((column) => { column.width = 24; });
    sheet.getRow(1).font = { bold: true };
    const link = document.createElement('a');
    link.href = URL.createObjectURL(new Blob([await book.xlsx.writeBuffer()], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' }));
    link.download = 'Noise-survey.xlsx';
    link.click();
    setTimeout(() => URL.revokeObjectURL(link.href), 3000);
    notice.textContent = 'فایل اکسل نظرسنجی ساخته شد.';
  });

  syncKind();
  A.bindGate(load);
})();
