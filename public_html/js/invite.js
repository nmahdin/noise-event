/* نمایش نام دعوت‌کننده در صفحهٔ دعوت اختصاصی */
(function () {
  'use strict';
  const { q, send } = NOISE;
  const ref = NOISE.ref();
  const line = q('#hostLine');
  if (!ref || !line) return;

  send('/host', { ref })
    .then((data) => {
      if (!data || !data.label) return;
      line.textContent = 'این دعوت از طرف «' + data.label + '» است.';
    })
    .catch(() => { /* نمایش نام اجباری نیست */ });
})();
