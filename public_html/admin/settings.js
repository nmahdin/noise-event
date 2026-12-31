/* تنظیمات ثبت‌نام: تکمیل ظرفیت و پایان برنامه */
(function () {
  'use strict';
  const A = ADMIN;
  const notice = A.q('#notice');
  const full = A.q('#full');
  const ended = A.q('#ended');

  function apply(res) {
    const settings = res.settings || { mode: 'open', full: false, ended: false };
    full.checked = settings.full === true;
    ended.checked = settings.ended === true;
    A.q('#currentMode').textContent = A.modeText(settings.mode);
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

  A.q('#settings').addEventListener('submit', async (event) => {
    event.preventDefault();
    const button = event.target.querySelector('button[type=submit]');
    button.disabled = true;
    const res = await attempt({ settings: { full: full.checked, ended: ended.checked } });
    button.disabled = false;
    if (res) notice.textContent = res.notice || 'تنظیمات ذخیره شد.';
  });

  A.q('#reload').addEventListener('click', async () => {
    if (await attempt({})) notice.textContent = 'تنظیمات از سرور بازخوانی شد.';
  });

  A.bindGate(load);
})();
