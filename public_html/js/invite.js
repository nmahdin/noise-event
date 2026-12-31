/* نمایش نام دعوت‌کننده در صفحهٔ دعوت اختصاصی */
(function () {
  'use strict';
  const { q, send } = NOISE;
  const ref = NOISE.ref();
  const line = q('#hostLine');
  const name = q('#hostName');
  if (!ref || !line || !name) return;

  send('/host', { ref })
    .then((data) => {
      if (!data || !data.label) return;
      line.textContent = 'این دعوت از طرف «' + data.label + '» است. ثبت‌نام شما به همین دعوت متصل می‌شود.';
      name.textContent = 'کد دعوت: ' + data.ref;
    })
    .catch(() => { /* نمایش نام اجباری نیست */ });
})();
