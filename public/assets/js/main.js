document.addEventListener('DOMContentLoaded', () => {
  // メニュー
  const btn = document.querySelector('.menu-btn');
  const nav = document.getElementById('gnav');
  if (btn && nav) {
    btn.addEventListener('click', () => {
      const open = btn.getAttribute('aria-expanded') !== 'true';
      btn.setAttribute('aria-expanded', String(open));
      btn.setAttribute('aria-label', open ? 'メニューを閉じる' : 'メニューを開く');
      nav.classList.toggle('is-open', open);
      document.body.style.overflow = open ? 'hidden' : '';
    });
    nav.querySelectorAll('a').forEach(a => a.addEventListener('click', () => {
      btn.setAttribute('aria-expanded', 'false'); nav.classList.remove('is-open'); document.body.style.overflow = '';
    }));
  }

  // スクロールで表示
  const io = 'IntersectionObserver' in window ? new IntersectionObserver(entries => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); } });
  }, { rootMargin: '0px 0px -8% 0px' }) : null;
  document.querySelectorAll('.reveal').forEach((el, i) => {
    el.style.transitionDelay = (i % 3) * 0.08 + 's';
    io ? io.observe(el) : el.classList.add('is-in');
  });

  // タブ
  document.querySelectorAll('[data-tabs]').forEach(root => {
    const btns = root.querySelectorAll('[data-tab]');
    btns.forEach(b => b.addEventListener('click', () => {
      btns.forEach(x => { x.classList.toggle('is-active', x === b); x.setAttribute('aria-selected', String(x === b)); });
      root.querySelectorAll('[data-panel]').forEach(p => { const on = p.dataset.panel === b.dataset.tab; p.hidden = !on; p.classList.toggle('is-active', on); });
    }));
  });

  // 案件の絞り込み
  const filter = document.querySelector('[data-case-filter]');
  if (filter) {
    const cards = document.querySelectorAll('[data-case]');
    const count = filter.querySelector('[data-count]');
    const empty = document.querySelector('.case-empty');
    const apply = () => {
      const v = {}; filter.querySelectorAll('select').forEach(s => v[s.name] = s.value);
      let n = 0;
      cards.forEach(c => {
        const ok = Object.keys(v).every(k => !v[k] || c.dataset[k] === v[k]);
        c.style.display = ok ? 'contents' : 'none'; if (ok) n++;
      });
      count.textContent = n; if (empty) empty.style.display = n ? 'none' : 'block';
    };
    filter.addEventListener('change', apply);
  }

  // フォーム：相談の種類に応じて項目を出し分け
  const form = document.querySelector('[data-contact-form]');
  if (form) {
    const update = () => {
      const t = (form.querySelector('input[name="type"]:checked') || {}).value || '';
      form.querySelectorAll('[data-show-for]').forEach(el => {
        const on = el.dataset.showFor.split(' ').includes(t);
        el.style.display = on ? 'grid' : 'none';
        el.querySelectorAll('input, select, textarea').forEach(i => i.disabled = !on);
      });
    };
    form.addEventListener('change', e => { if (e.target.name === 'type') update(); });
    update();
  }
});
