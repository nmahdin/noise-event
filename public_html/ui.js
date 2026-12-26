/* انتخابگر سفارشی: هر <select> را به یک لیست بازشو تبدیل می‌کند؛ مقدار اصلی در همان select می‌ماند. */
(function (global) {
  'use strict';

  const instances = new WeakMap();
  const valueDescriptor = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, 'value');
  const indexDescriptor = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, 'selectedIndex');

  function labelOf(select) {
    const option = select.options[select.selectedIndex];
    return option ? option.text : '';
  }

  function buildList(instance) {
    const { select, list } = instance;
    list.replaceChildren();
    Array.from(select.options).forEach((option, index) => {
      const item = document.createElement('li');
      item.setAttribute('role', 'option');
      item.dataset.index = String(index);
      item.textContent = option.text;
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
    instance.label.textContent = labelOf(instance.select) || 'انتخاب کن';
    Array.from(instance.list.children).forEach((item) => {
      const selected = Number(item.dataset.index) === instance.select.selectedIndex;
      if (selected) item.setAttribute('aria-selected', 'true');
      else item.removeAttribute('aria-selected');
    });
  }

  function close(instance) {
    if (!instance.open) return;
    instance.open = false;
    instance.list.hidden = true;
    instance.list.removeAttribute('style');
    instance.wrap.append(instance.list);
    instance.wrap.classList.remove('is-open');
    instance.button.setAttribute('aria-expanded', 'false');
  }

  function closeAll(except) {
    document.querySelectorAll('.picker.is-open').forEach((wrap) => {
      const other = instances.get(wrap.querySelector('select'));
      if (other && other !== except) close(other);
    });
  }

  function open(instance) {
    closeAll(instance);
    const list = instance.list;
    const rect = instance.button.getBoundingClientRect();
    instance.open = true;
    list.hidden = false;
    // لیست بیرون از جدول‌های اسکرول‌دار و صفحه‌های بریده‌شده باز می‌شود
    document.body.append(list);
    list.style.position = 'fixed';
    list.style.left = Math.round(rect.left) + 'px';
    list.style.width = Math.round(rect.width) + 'px';
    list.style.right = 'auto';
    const spaceBelow = window.innerHeight - rect.bottom;
    if (spaceBelow < 170 && rect.top > spaceBelow) {
      list.style.top = Math.max(8, Math.round(rect.top - Math.min(240, list.scrollHeight) - 6)) + 'px';
    } else {
      list.style.top = Math.round(rect.bottom + 4) + 'px';
    }
    instance.wrap.classList.add('is-open');
    instance.button.setAttribute('aria-expanded', 'true');
    const selected = list.querySelector('[aria-selected="true"]');
    if (selected) selected.scrollIntoView({ block: 'nearest' });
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
      const item = event.target.closest('li[data-index]');
      if (item) choose(instance, Number(item.dataset.index));
    });

    list.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') { close(instance); button.focus(); }
      if (event.key === 'Enter') { event.preventDefault(); close(instance); button.focus(); }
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

  window.addEventListener('scroll', () => closeAll(null), true);
  window.addEventListener('resize', () => closeAll(null));

  document.addEventListener('DOMContentLoaded', () => enhanceAll());

  global.Picker = { enhance, enhanceAll, refresh };
})(window);
