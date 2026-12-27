/* TechSate Technologies — home page work gallery: sector filters + cursor spotlight */
(function () {
  'use strict';
  var grid = document.querySelector('[data-wk-grid]');
  var bar = document.querySelector('[data-wk-filters]');
  var countEl = document.querySelector('[data-wk-count]');
  if (!grid || !bar) return;

  var cards = [].slice.call(grid.querySelectorAll('.wk-card'));
  var LABELS = {
    all: 'All projects',
    education: 'Education',
    institutional: 'Institutional',
    media: 'Media & knowledge',
    commerce: 'Commerce',
    automotive: 'Automotive',
    realestate: 'Real estate',
    ngo: 'NGO & non-profit'
  };
  var ORDER = ['education', 'institutional', 'media', 'commerce', 'automotive', 'realestate', 'ngo'];

  function tokens(card) {
    var t = (card.getAttribute('data-cat') || '').split(/\s+/).filter(Boolean).map(function (x) {
      return x === 'knowledge' ? 'media' : x;
    });
    return t.filter(function (x, i) { return t.indexOf(x) === i; });
  }
  var counts = { all: cards.length };
  cards.forEach(function (c) {
    c._cats = tokens(c);
    c._cats.forEach(function (t) { counts[t] = (counts[t] || 0) + 1; });
  });

  var current = 'all';
  var buttons = {};
  ['all'].concat(ORDER).forEach(function (key) {
    if (!counts[key]) return;
    var b = document.createElement('button');
    b.type = 'button';
    b.className = 'wk-f' + (key === 'all' ? ' on' : '');
    b.setAttribute('aria-pressed', key === 'all' ? 'true' : 'false');
    b.innerHTML = LABELS[key] + ' <small>' + counts[key] + '</small>';
    b.addEventListener('click', function () { apply(key); });
    bar.appendChild(b);
    buttons[key] = b;
  });

  function apply(key) {
    if (key === current) return;
    current = key;
    Object.keys(buttons).forEach(function (k) {
      var on = k === key;
      buttons[k].classList.toggle('on', on);
      buttons[k].setAttribute('aria-pressed', on ? 'true' : 'false');
    });
    grid.classList.toggle('filtered', key !== 'all');
    var n = 0;
    cards.forEach(function (c) {
      var show = key === 'all' || c._cats.indexOf(key) !== -1;
      c.classList.remove('pop');
      c.classList.toggle('off', !show);
      if (show) {
        c.classList.add('in'); /* already revealed: never leave a card hidden by the scroll-reveal */
        c.style.setProperty('--k', n++);
        void c.offsetWidth;
        c.classList.add('pop');
      }
    });
    update(n);
  }
  function update(n) {
    if (!countEl) return;
    countEl.textContent = 'Showing ' + n + (n === 1 ? ' project' : ' projects') + (current === 'all' ? '' : ' in ' + LABELS[current]);
  }
  update(cards.length);

  /* cursor spotlight (fine pointers only) */
  if (window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
    cards.forEach(function (c) {
      var raf = 0, x = 0, y = 0;
      c.addEventListener('pointermove', function (e) {
        var r = c.getBoundingClientRect();
        x = e.clientX - r.left; y = e.clientY - r.top;
        if (!raf) raf = requestAnimationFrame(function () {
          raf = 0;
          c.style.setProperty('--mx', x + 'px');
          c.style.setProperty('--my', y + 'px');
        });
      });
    });
  }
})();
