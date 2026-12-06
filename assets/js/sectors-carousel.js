/* TechSate Technologies — sector carousel: arrows, drag, progress, gentle autoplay */
(function () {
  'use strict';
  var root = document.querySelector('[data-sx]');
  if (!root) return;
  var track = root.querySelector('[data-sx-track]');
  var cards = [].slice.call(track.querySelectorAll('.sx-card'));
  var thumb = root.querySelector('.sx-prog i');
  var prog = root.querySelector('.sx-prog');
  var countEl = root.querySelector('[data-sx-count]');
  var prev = root.querySelector('.sx-btn.prev');
  var next = root.querySelector('.sx-btn.next');
  var n = cards.length;
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var flags = { hover: false, focus: false, drag: false, away: false, hidden: document.hidden };
  var lastAct = 0;

  function stepPx() {
    var gap = parseFloat(getComputedStyle(track).columnGap) || 24;
    return cards[0].getBoundingClientRect().width + gap;
  }
  function maxScroll() { return Math.max(0, track.scrollWidth - track.clientWidth); }
  /* works in both left-to-right and right-to-left (Arabic) layouts */
  function sign() { return getComputedStyle(track).direction === 'rtl' ? -1 : 1; }
  function pos() { return Math.abs(track.scrollLeft); }
  function toPos(p, smooth) { track.scrollTo({ left: sign() * p, behavior: smooth === false || reduce ? 'auto' : 'smooth' }); }
  function visibleCount() { return Math.max(1, Math.round(track.clientWidth / stepPx() + 0.15)); }

  function update() {
    var max = maxScroll(), sl = pos();
    var vis = Math.min(n, visibleCount());
    var tw = Math.max(18, (vis / n) * 100);
    thumb.style.width = tw + '%';
    var travel = prog.clientWidth * (1 - tw / 100);
    thumb.style.transform = 'translateX(' + (sign() * (max ? (sl / max) * travel : 0)).toFixed(1) + 'px)';
    var first = Math.min(n - vis, Math.round(sl / stepPx())) + 1;
    if (sl >= max - 4) first = n - vis + 1;
    var last = Math.min(n, first + vis - 1);
    if (countEl) countEl.innerHTML = '<b>' + pad(first) + (vis > 1 ? '–' + pad(last) : '') + '</b> / ' + pad(n);
  }
  function pad(x) { return (x < 10 ? '0' : '') + x; }

  var ticking = false;
  track.addEventListener('scroll', function () {
    if (ticking) return;
    ticking = true;
    requestAnimationFrame(function () { ticking = false; update(); });
  }, { passive: true });
  window.addEventListener('resize', update);

  function go(dir) {
    lastAct = Date.now();
    var max = maxScroll(), sl = pos(), st = stepPx();
    if (dir > 0) {
      if (sl >= max - 4) toPos(0);
      else toPos(Math.min(max, (Math.round(sl / st) + 1) * st));
    } else {
      if (sl <= 4) toPos(max);
      else toPos(Math.max(0, (Math.round(sl / st) - 1) * st));
    }
  }
  prev.addEventListener('click', function () { go(-1); });
  next.addEventListener('click', function () { go(1); });
  track.addEventListener('keydown', function (e) {
    if (e.key === 'ArrowRight') { go(1); e.preventDefault(); }
    else if (e.key === 'ArrowLeft') { go(-1); e.preventDefault(); }
  });

  /* mouse drag (touch uses native scrolling) */
  var down = false, moved = false, sx = 0, ss = 0, suppress = false;
  track.addEventListener('pointerdown', function (e) {
    if (e.pointerType !== 'mouse' || e.button !== 0) return;
    down = true; moved = false; sx = e.clientX; ss = track.scrollLeft;
  });
  window.addEventListener('pointermove', function (e) {
    if (!down) return;
    var dx = e.clientX - sx;
    if (!moved && Math.abs(dx) < 6) return;
    if (!moved) { moved = true; flags.drag = true; track.classList.add('drag'); }
    track.scrollLeft = ss - dx;
  });
  function endDrag() {
    if (!down) return;
    down = false;
    if (!moved) return;
    suppress = true; setTimeout(function () { suppress = false; }, 60);
    track.classList.remove('drag');
    flags.drag = false; lastAct = Date.now();
    var st = stepPx();
    toPos(Math.max(0, Math.min(maxScroll(), Math.round(pos() / st) * st)));
  }
  window.addEventListener('pointerup', endDrag);
  window.addEventListener('pointercancel', endDrag);
  track.addEventListener('click', function (e) { if (suppress) { e.preventDefault(); e.stopPropagation(); } }, true);

  /* gentle autoplay: pauses on hover, focus, drag, off-screen and recent interaction */
  root.addEventListener('mouseenter', function () { flags.hover = true; });
  root.addEventListener('mouseleave', function () { flags.hover = false; });
  root.addEventListener('focusin', function () { flags.focus = true; });
  root.addEventListener('focusout', function () { flags.focus = false; });
  document.addEventListener('visibilitychange', function () { flags.hidden = document.hidden; });
  if ('IntersectionObserver' in window) {
    new IntersectionObserver(function (es) { flags.away = !es[0].isIntersecting; }, { threshold: 0.35 }).observe(root);
  }
  track.addEventListener('touchstart', function () { lastAct = Date.now(); }, { passive: true });
  if (!reduce) {
    setInterval(function () {
      if (flags.hover || flags.focus || flags.drag || flags.away || flags.hidden) return;
      if (Date.now() - lastAct < 6000) return;
      go(1); lastAct = 0;
    }, 5000);
  }

  update();
})();
