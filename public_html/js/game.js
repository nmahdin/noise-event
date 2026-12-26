/* بازی حراج توجه — نمایش شفاف قانون، مرحله، هزینه و نتیجه */
(function () {
  'use strict';
  const { q, fa } = NOISE;

  const BUDGET = 100;
  const BIDS = [0, 20, 40, 60];
  const ROUNDS = [
    {
      src: 'اعلان ۱ — شبکهٔ اجتماعی',
      title: 'خبر فوری!',
      desc: 'همه درباره‌ش حرف می‌زنن…',
      price: 20,
      reveal: 'این «خبر فوری» فقط یک تیتر بود: چند ثانیه از توجهت را گرفت و بعد معلوم شد خبری نیست.'
    },
    {
      src: 'اعلان ۲ — تبلیغ',
      title: 'جایزهٔ امروزت رو بگیر!',
      desc: 'تا چند لحظهٔ دیگه فرصت داری.',
      price: 40,
      reveal: 'جایزه‌اش یک اعلان تازه بود. گران‌ترین اعلان این بازی، ارزان‌ترین ارزش را داشت.'
    },
    {
      src: 'اعلان ۳ — پیام مستقیم',
      title: 'یک پیام از دوستت',
      desc: 'امشب چند دقیقه وقت داری؟',
      price: 20,
      reveal: '«دلم می‌خواد یه کم با هم حرف بزنیم.» این یکی واقعاً ارزش وقتت را داشت.'
    }
  ];

  const state = { round: 0, budget: BUDGET, log: [] };
  const intro = q('#intro');
  const play = q('#play');
  const summary = q('#summary');
  const options = q('#options');
  const bidBox = q('#bid');
  const outcome = q('#outcome');

  function show(section) {
    [intro, play, summary].forEach((s) => { s.hidden = s !== section; });
    window.scrollTo(0, 0);
  }

  function renderBudget() {
    q('#balance').textContent = fa(state.budget);
  }

  function renderRound() {
    document.querySelectorAll('[data-transient]').forEach((el) => el.remove());
    const round = ROUNDS[state.round];
    q('#stepText').textContent = 'اعلان ' + fa(state.round + 1) + ' از ' + fa(ROUNDS.length);
    q('#stepState').textContent = 'مرحلهٔ پیشنهاد';
    const bar = q('#bar');
    bar.style.width = Math.round((state.round / ROUNDS.length) * 100) + '%';
    bar.parentElement.setAttribute('aria-valuenow', String(state.round + 1));
    q('#src').textContent = round.src;
    q('#adTitle').textContent = round.title;
    q('#adDesc').textContent = round.desc;
    q('#ask').textContent = 'برای باز کردن این اعلان چند واحد پیشنهاد می‌دهی؟';

    options.replaceChildren();
    BIDS.forEach((value) => {
      const button = document.createElement('button');
      button.type = 'button';
      button.textContent = value === 0 ? 'رد می‌کنم (۰ واحد)' : fa(value) + ' واحد';
      if (value === 0) button.classList.add('reject');
      if (value > state.budget) {
        button.disabled = true;
        button.textContent += ' — بیش از بودجه';
      }
      button.addEventListener('click', () => choose(value));
      options.append(button);
    });

    if (state.budget < 20) {
      const note = document.createElement('p');
      note.className = 'notice warn';
      note.textContent = 'بودجهٔ پیشنهاد برای اعلان‌های بعدی کافی نیست؛ فقط می‌توانی رد کنی.';
      options.after(note);
      note.dataset.transient = '1';
    }

    bidBox.hidden = false;
    outcome.hidden = true;
    renderBudget();
  }

  function choose(value) {
    const round = ROUNDS[state.round];
    const won = value > 0 && value >= round.price;
    const cost = won ? value : 0;
    state.budget -= cost;
    state.log.push({ round: state.round, bid: value, price: round.price, won, cost });

    const box = q('#resultCard');
    box.classList.toggle('lost', !won);
    if (value === 0) {
      q('#resTitle').textContent = 'اعلان را رد کردی';
      q('#resText').textContent = 'توجهت پیش خودت ماند. ' + round.reveal;
    } else if (won) {
      q('#resTitle').textContent = 'اعلان را باز کردی';
      q('#resText').textContent = round.reveal;
    } else {
      q('#resTitle').textContent = 'پیشنهادت کافی نبود';
      q('#resText').textContent = 'قیمت پایه ' + fa(round.price) + ' واحد بود و پیشنهاد تو ' + fa(value)
        + ' واحد. اعلان بسته ماند و چیزی از بودجه‌ات کم نشد. ' + round.reveal;
    }
    q('#resBid').textContent = fa(value) + ' واحد';
    q('#resPrice').textContent = fa(round.price) + ' واحد';
    q('#resCost').textContent = cost ? fa(cost) + ' واحد' : '۰ — چیزی کم نشد';
    q('#resLeft').textContent = fa(state.budget) + ' واحد';

    q('#stepState').textContent = 'نتیجهٔ اعلان';
    q('#next').textContent = state.round === ROUNDS.length - 1 ? 'دیدن نتیجهٔ نهایی' : 'اعلان بعدی';
    bidBox.hidden = true;
    outcome.hidden = false;
    renderBudget();
    q('#resultCard').scrollIntoView({ behavior: 'smooth', block: 'center' });
  }

  function next() {
    state.round += 1;
    if (state.round >= ROUNDS.length) finish();
    else renderRound();
  }

  function finish() {
    const log = q('#log');
    log.replaceChildren();
    state.log.forEach((entry) => {
      const round = ROUNDS[entry.round];
      const tr = document.createElement('tr');
      const cells = [
        round.title,
        entry.bid ? fa(entry.bid) : 'رد کردم',
        fa(entry.price),
        entry.won ? 'باز شد' : 'بسته ماند',
        entry.cost ? fa(entry.cost) : '۰'
      ];
      cells.forEach((text, index) => {
        const td = document.createElement('td');
        td.textContent = text;
        if (index === 3) td.className = entry.won ? 'ok' : 'no';
        tr.append(td);
      });
      log.append(tr);
    });
    const spent = state.log.reduce((sum, e) => sum + e.cost, 0);
    q('#sumCost').textContent = fa(spent) + ' واحد';
    q('#sumLeft').textContent = fa(state.budget) + ' واحد';
    q('#reflection').textContent = spent
      ? 'اگر از اول می‌دانستی پشت هر اعلان چیست، باز همین ' + fa(spent) + ' واحد را خرج می‌کردی؟'
      : 'هیچ واحدی خرج نکردی؛ یعنی هیچ اعلانی هم نتوانست توجهت را بگیرد. همیشه همین‌قدر حواست جمع است؟';
    show(summary);
  }

  q('#start').addEventListener('click', () => {
    state.round = 0;
    state.budget = BUDGET;
    state.log = [];
    show(play);
    renderRound();
  });
  q('#next').addEventListener('click', next);
  q('#again').addEventListener('click', () => {
    state.round = 0;
    state.budget = BUDGET;
    state.log = [];
    show(play);
    renderRound();
  });
})();
