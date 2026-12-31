/* انتخابگر سفارشی: هر <select> را به یک لیست بازشو تبدیل می‌کند؛ مقدار اصلی در همان select می‌ماند. */
(function (global) {
  'use strict';

  const instances = new WeakMap();
  let openedAt = 0;
  let counter = 0;
  const valueDescriptor = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, 'value');
  const indexDescriptor = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, 'selectedIndex');

  function labelOf(select) {
    const option = select.options[select.selectedIndex];
    return option ? option.text : '';
  }

  /* گزینه‌ای که هم برچسب دارد هم کد (dataset.label + dataset.code) کدش جدا و درشت نوشته می‌شود. */
  function partsOf(option) {
    const data = option && option.dataset;
    if (!data || !data.label || !data.code) return null;
    return { label: data.label, code: data.code };
  }

  function withCode(node, parts) {
    const text = document.createElement('span');
    text.className = 'picker-text';
    text.textContent = parts.label;
    const code = document.createElement('b');
    code.className = 'picker-code';
    code.textContent = parts.code;
    node.replaceChildren(text, code);
    node.classList.add('has-code');
  }

  function buildList(instance) {
    const { select, list } = instance;
    list.replaceChildren();
    Array.from(select.options).forEach((option, index) => {
      const item = document.createElement('li');
      item.setAttribute('role', 'option');
      item.dataset.index = String(index);
      if (option.dataset && option.dataset.tone) item.dataset.tone = option.dataset.tone;
      const parts = partsOf(option);
      if (parts) withCode(item, parts);
      else item.textContent = option.text;
      if (option.disabled) item.setAttribute('aria-disabled', 'true');
      if (index === select.selectedIndex) item.setAttribute('aria-selected', 'true');
      list.append(item);
    });
    if (!list.children.length) {
      const empty = document.createElement('li');
      empty.className = 'picker-empty';
      empty.textContent = 'گزینه‌ای نیست';
      list.append(empty);
    }
  }

  function sync(instance) {
    const chosen = instance.select.options[instance.select.selectedIndex];
    const tone = chosen && chosen.dataset ? chosen.dataset.tone : '';
    if (tone) instance.wrap.dataset.tone = tone;
    else delete instance.wrap.dataset.tone;
    const parts = partsOf(chosen);
    if (parts) {
      withCode(instance.label, parts);
    } else {
      instance.label.classList.remove('has-code');
      instance.label.replaceChildren();
      instance.label.textContent = labelOf(instance.select) || 'انتخاب کنید';
    }
    Array.from(instance.list.children).forEach((item) => {
      const selected = Number(item.dataset.index) === instance.select.selectedIndex;
      if (selected) item.setAttribute('aria-selected', 'true');
      else item.removeAttribute('aria-selected');
    });
  }

  function close(instance) {
    if (!instance.open) return;
    const list = instance.list;
    instance.open = false;
    list.hidden = true;
    list.removeAttribute('style');
    list.classList.remove('is-up');
    if (list.parentNode !== instance.wrap) instance.wrap.append(list);
    instance.wrap.classList.remove('is-open');
    instance.button.setAttribute('aria-expanded', 'false');
  }

  function closeAll(except) {
    document.querySelectorAll('.picker.is-open').forEach((wrap) => {
      const other = instances.get(wrap.querySelector('select'));
      if (other && other !== except) close(other);
    });
  }

  /* آیا جدول یا کادر اسکرول‌داری جلوی دیده شدن لیست را می‌گیرد؟ */
  function clipped(select) {
    let node = select.parentElement;
    while (node && node !== document.body && node !== document.documentElement) {
      if (node.tagName === 'DIALOG') return null;
      const style = window.getComputedStyle(node);
      if (/(auto|scroll|hidden)/.test(style.overflow + style.overflowY + style.overflowX)) return node;
      node = node.parentElement;
    }
    return null;
  }

  function open(instance) {
    closeAll(instance);
    const list = instance.list;
    const button = instance.button;
    instance.open = true;
    openedAt = Date.now();
    list.hidden = false;
    instance.wrap.classList.add('is-open');
    button.setAttribute('aria-expanded', 'true');
    list.classList.remove('is-up');

    // در پاپ‌آپ (dialog) لیست همان‌جا داخل خودش باز می‌شود؛ بیرون از dialog در لایهٔ غیرفعال می‌افتاد.
    if (clipped(instance.select)) {
      const rect = button.getBoundingClientRect();
      document.body.append(list);
      list.style.position = 'fixed';
      list.style.left = Math.round(rect.left) + 'px';
      list.style.right = 'auto';
      list.style.top = 'auto';
      list.style.bottom = 'auto';
      list.style.width = Math.max(120, Math.round(rect.width)) + 'px';
      const spaceBelow = window.innerHeight - rect.bottom;
      if (spaceBelow < 180 && rect.top > spaceBelow) {
        list.style.top = Math.max(8, Math.round(rect.top - Math.min(240, list.scrollHeight) - 6)) + 'px';
      } else {
        list.style.top = Math.round(rect.bottom + 4) + 'px';
      }
    } else {
      instance.wrap.append(list);
      const rect = button.getBoundingClientRect();
      if (rect.bottom + 260 > window.innerHeight && rect.top > 260) list.classList.add('is-up');
    }

    const selected = list.querySelector('[aria-selected="true"]');
    if (selected && selected.scrollIntoView) selected.scrollIntoView({ block: 'nearest' });
  }

  function choose(instance, index) {
    if (index < 0 || index >= instance.select.options.length) return;
    if (instance.select.options[index].disabled) return;
    instance.select.selectedIndex = index;
    sync(instance);
    close(instance);
    instance.button.focus();
    instance.select.dispatchEvent(new Event('change', { bubbles: true }));
  }

  /* برچسب‌هایی که به این select اشاره می‌کنند؛ کلیک روی آن‌ها مرورگر را وادار به باز کردن لیست خودش می‌کرد. */
  function labelsOf(select) {
    const found = [];
    const wrapper = select.closest ? select.closest('label') : null;
    if (wrapper) found.push(wrapper);
    if (select.id) {
      document.querySelectorAll('label[for]').forEach((label) => {
        if (label.htmlFor === select.id && !found.includes(label)) found.push(label);
      });
    }
    return found;
  }

  function enhance(select) {
    if (!select || instances.has(select) || select.multiple) return;
    if (select.dataset.picker === 'off') return;

    const wrap = document.createElement('div');
    wrap.className = 'picker';
    select.parentNode.insertBefore(wrap, select);
    wrap.append(select);
    select.classList.add('picker-native');
    select.setAttribute('tabindex', '-1');

    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'picker-button';
    button.setAttribute('aria-haspopup', 'listbox');
    button.setAttribute('aria-expanded', 'false');
    if (select.getAttribute('aria-label')) button.setAttribute('aria-label', select.getAttribute('aria-label'));

    // هر برچسبی که به select وصل بود به دکمهٔ انتخابگر وصل می‌شود تا لیست خود مرورگر باز نشود.
    counter += 1;
    let buttonId = (select.id || 'picker-' + counter) + '-button';
    while (document.getElementById(buttonId) && document.getElementById(buttonId) !== button) buttonId += '-' + counter;
    button.id = buttonId;
    labelsOf(select).forEach((labelEl) => labelEl.setAttribute('for', buttonId));

    const label = document.createElement('span');
    const caret = document.createElement('i');
    caret.className = 'picker-caret';
    caret.setAttribute('aria-hidden', 'true');
    button.append(label, caret);

    const list = document.createElement('ul');
    list.className = 'picker-list';
    list.setAttribute('role', 'listbox');
    list.hidden = true;

    wrap.append(button, list);
    const instance = { select, wrap, button, label, list, open: false };
    instances.set(select, instance);

    // مقدار و اندیس از هر راهی که تغییر کنند، دکمه به‌روز می‌شود
    Object.defineProperty(select, 'value', {
      configurable: true,
      get() { return valueDescriptor.get.call(select); },
      set(next) { valueDescriptor.set.call(select, next); sync(instance); }
    });
    Object.defineProperty(select, 'selectedIndex', {
      configurable: true,
      get() { return indexDescriptor.get.call(select); },
      set(next) { indexDescriptor.set.call(select, next); sync(instance); }
    });

    new MutationObserver(() => { buildList(instance); sync(instance); })
      .observe(select, { childList: true, subtree: true });

    button.addEventListener('click', (event) => {
      event.preventDefault();
      if (instance.open) close(instance);
      else { buildList(instance); open(instance); }
    });

    button.addEventListener('keydown', (event) => {
      if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
        event.preventDefault();
        if (!instance.open) { buildList(instance); open(instance); return; }
        const step = event.key === 'ArrowDown' ? 1 : -1;
        choose(instance, Math.min(select.options.length - 1, Math.max(0, select.selectedIndex + step)));
      } else if (event.key === 'Escape') {
        close(instance);
      }
    });

    list.addEventListener('click', (event) => {
      // کلیک داخل لیست نه به برچسب برسد و نه باعث باز شدن دوباره شود
      event.preventDefault();
      event.stopPropagation();
      const item = event.target.closest('li[data-index]');
      if (item) choose(instance, Number(item.dataset.index));
    });

    // کلیک و اسکرول داخل لیست به دکمه/صفحه نرسد
    list.addEventListener('mousedown', (event) => event.stopPropagation());
    list.addEventListener('wheel', (event) => event.stopPropagation(), { passive: true });

    list.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') { close(instance); button.focus(); }
      if (event.key === 'Enter') { event.preventDefault(); close(instance); button.focus(); }
    });

    // کلیک یا فشردن ماوس روی خود select پنهان هم لیست مرورگر را باز نکند
    ['click', 'mousedown', 'mouseup'].forEach((type) => {
      select.addEventListener(type, (event) => { event.preventDefault(); event.stopPropagation(); });
    });

    buildList(instance);
    sync(instance);
  }

  function enhanceAll(root) {
    (root || document).querySelectorAll('select').forEach(enhance);
  }

  function refresh() {
    document.querySelectorAll('.picker').forEach((wrap) => {
      const instance = instances.get(wrap.querySelector('select'));
      if (instance) { buildList(instance); sync(instance); }
    });
  }

  document.addEventListener('click', (event) => {
    if (!event.target.closest('.picker') && !event.target.closest('.picker-list')) closeAll(null);
  });

  // اسکرولِ خودِ لیست یا اسکرول ناشی از کلیک نباید لیست را ببندد.
  const closeOnScroll = (event) => {
    if (Date.now() - openedAt < 350) return;
    const target = event && event.target;
    if (target && target.closest && target.closest('.picker-list')) return;
    closeAll(null);
  };
  window.addEventListener('scroll', closeOnScroll, true);
  window.addEventListener('resize', closeOnScroll);

  document.addEventListener('DOMContentLoaded', () => enhanceAll());

  global.Picker = { enhance, enhanceAll, refresh };
})(window);
