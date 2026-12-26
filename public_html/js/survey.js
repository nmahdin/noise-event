/* نظرسنجی عمومی: خواندن سؤال‌ها، نمایش فرم و ثبت پاسخ */
(function () {
  'use strict';
  const q = (s, root) => (root || document).querySelector(s);
  const form = q('#survey');
  const box = q('#questions');
  const out = form.querySelector('output');
  const closed = q('#surveyClosed');
  const done = q('#done');
  const codeInput = q('#code');
  const token = surveyToken();
  let questions = [];

  const MESSAGES = {
    closed: 'نظرسنجی بسته است. الان پاسخ تازه ثبت نمی‌شود.',
    done: 'برای این کد یا این مرورگر قبلاً پاسخ ثبت شده است.',
    code: 'این کد پذیرش پیدا نشد. کد یک حرف و سه رقم است؛ مثل A123.',
    answer: 'به سؤال‌های ستاره‌دار پاسخ بده.',
    429: 'کمی بعد دوباره تلاش کن.'
  };

  function surveyToken() {
    let value = '';
    try { value = localStorage.getItem('noise-survey') || ''; } catch (e) { /* حالت ناشناس */ }
    if (!/^[a-f0-9]{36}$/.test(value)) {
      const bytes = crypto.getRandomValues(new Uint8Array(18));
      value = Array.from(bytes, (x) => x.toString(16).padStart(2, '0')).join('');
      try { localStorage.setItem('noise-survey', value); } catch (e) { /* بی‌اهمیت */ }
    }
    return value;
  }

  const fa = (n) => String(n).replace(/[0-9]/g, (d) => '۰۱۲۳۴۵۶۷۸۹'[d]);

  function showDone(title) {
    form.hidden = true;
    closed.hidden = true;
    done.hidden = false;
    if (title) q('#doneTitle').textContent = title;
    done.scrollIntoView({ block: 'start' });
  }

  function render() {
    box.replaceChildren();
    questions.forEach((question) => {
      const field = document.createElement('fieldset');
      field.className = 'survey-q';
      field.dataset.question = String(question.id);
      const legend = document.createElement('legend');
      legend.textContent = question.prompt + (question.required ? ' *' : '');
      field.append(legend);

      if (question.kind === 'rating') {
        const rate = document.createElement('div');
        rate.className = 'rate';
        rate.setAttribute('role', 'radiogroup');
        rate.setAttribute('aria-label', question.prompt);
        [1, 2, 3, 4, 5].forEach((value) => {
          const label = document.createElement('label');
          const input = document.createElement('input');
          input.type = 'radio';
          input.name = 'q' + question.id;
          input.value = String(value);
          const span = document.createElement('span');
          span.textContent = fa(value);
          label.append(input, span);
          rate.append(label);
        });
        const hint = document.createElement('small');
        hint.textContent = '۱ یعنی ضعیف، ۵ یعنی عالی.';
        field.append(rate, hint);
      } else if (question.kind === 'choice') {
        const select = document.createElement('select');
        select.id = 'q' + question.id;
        select.setAttribute('aria-label', question.prompt);
        select.add(new Option('انتخاب کن', ''));
        question.options.forEach((option) => select.add(new Option(option, option)));
        field.append(select);
        if (window.Picker) window.Picker.enhance(select);
      } else {
        const area = document.createElement('textarea');
        area.id = 'q' + question.id;
        area.rows = 4;
        area.maxLength = 500;
        area.placeholder = 'هر چه دوست داری بنویس…';
        area.setAttribute('aria-label', question.prompt);
        field.append(area);
      }
      box.append(field);
    });
    if (!questions.length) {
      const empty = document.createElement('p');
      empty.className = 'muted';
      empty.textContent = 'هنوز سؤالی برای نظرسنجی ثبت نشده است.';
      box.append(empty);
    }
  }

  function collect() {
    const answers = {};
    let missing = false;
    questions.forEach((question) => {
      const field = box.querySelector('[data-question="' + question.id + '"]');
      let value = '';
      if (question.kind === 'rating') {
        const checked = field.querySelector('input[type=radio]:checked');
        value = checked ? Number(checked.value) : '';
      } else if (question.kind === 'choice') {
        value = field.querySelector('select').value;
      } else {
        value = field.querySelector('textarea').value.trim();
      }
      if (value === '' || value === null) {
        if (question.required) missing = true;
        return;
      }
      answers[question.id] = value;
    });
    return missing ? null : answers;
  }

  async function load() {
    let data;
    try {
      data = await NOISE.send('form', { token });
    } catch (err) {
      out.textContent = NOISE.reason(err);
      return;
    }
    if (!data.open) {
      form.hidden = true;
      closed.hidden = false;
      closed.scrollIntoView({ block: 'start' });
      return;
    }
    if (data.answered) {
      showDone('قبلاً پاسخ داده‌ای');
      q('#done').querySelector('p').textContent = 'برای این مرورگر یک پاسخ ثبت شده است. اگر می‌خواهی نظرت را عوض کنی، با برگزارکننده تماس بگیر.';
      return;
    }
    questions = data.questions || [];
    render();
    if (!questions.length) {
      form.querySelector('button[type=submit]').disabled = true;
    }
    if (NOISE.ref()) {
      const note = document.createElement('small');
      note.className = 'detail';
      note.textContent = 'این نظرسنجی از لینک دعوت ' + NOISE.ref() + ' باز شده است.';
      form.append(note);
    }
  }

  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    const button = form.querySelector('button[type=submit]');
    const answers = collect();
    if (!answers) {
      out.textContent = MESSAGES.answer;
      return;
    }
    button.disabled = true;
    out.textContent = '';
    const code = codeInput.value.trim().toUpperCase();
    try {
      await NOISE.send('survey', { token, code, ref: NOISE.ref(), answers });
      showDone('پاسخ تو ثبت شد');
    } catch (err) {
      const reason = err && err.message;
      if (reason === 'closed') {
        form.hidden = true;
        closed.hidden = false;
      } else if (reason === 'done') {
        showDone('قبلاً پاسخ داده‌ای');
      } else if (reason === 'code') {
        out.textContent = MESSAGES.code;
        codeInput.focus();
      } else if (reason === 'answer') {
        out.textContent = MESSAGES.answer;
      } else if (reason === '429') {
        out.textContent = MESSAGES['429'];
      } else {
        out.textContent = NOISE.reason(err);
      }
    } finally {
      button.disabled = false;
    }
  });

  codeInput.addEventListener('input', () => {
    codeInput.value = NOISE.latinDigits(codeInput.value).toUpperCase().replace(/[^A-Z0-9]/g, '').slice(0, 4);
  });

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', load);
  else load();
})();
