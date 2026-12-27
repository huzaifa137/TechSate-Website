/* TechSate Technologies — hero project showcase
   Continuous 3D coverflow: every slide follows one curved path whether it is entering or leaving.
   Spring-driven navigation, drag with momentum, intro spin, autoplay, keyboard and mouse tilt. */
(function () {
  'use strict';
  var root = document.getElementById('showcase');
  if (!root) return;

  var stage = root.querySelector('.sc-stage');
  var slides = [].slice.call(root.querySelectorAll('.sc-slide'));
  var dots = [].slice.call(root.querySelectorAll('.sc-dot'));
  var panel = root.querySelector('.sc-panel');
  var tag = root.querySelector('.sc-tag');
  var title = root.querySelector('.sc-title');
  var desc = root.querySelector('.sc-desc');
  var go = root.querySelector('.sc-go');
  var cnt = root.querySelector('.sc-count b');
  var n = slides.length;
  if (!n) return;

  root.classList.add('js');
  /* load every screenshot up front so a fast spin never shows an empty frame */
  [].forEach.call(root.querySelectorAll('img'), function (im) { im.loading = 'eager'; });

  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var fine = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  var mq = window.matchMedia('(max-width: 760px)');
  var flags = { hover: false, focus: false, drag: false, away: false, hidden: document.hidden, intro: false };

  /* ---------- the path every slide follows ----------
     rows are by distance from centre (0..4): [x shift %, depth px, turn deg, scale, opacity] */
  var DESK = [[0, 50, 0, 1, 1], [46, -90, 32, .84, .72], [76, -230, 42, .68, .32], [100, -320, 48, .55, 0], [112, -380, 52, .48, 0]];
  var MOB = [[0, 50, 0, 1, 1], [40, -90, 28, .8, .55], [68, -230, 38, .62, 0], [90, -300, 44, .5, 0], [100, -340, 48, .45, 0]];

  function cr(p0, p1, p2, p3, t) { /* Catmull-Rom: smooth through every row, no kinks */
    return 0.5 * ((2 * p1) + (-p0 + p2) * t + (2 * p0 - 5 * p1 + 4 * p2 - p3) * t * t + (-p0 + 3 * p1 - 3 * p2 + p3) * t * t * t);
  }
  function sample(T, k, ad, odd) {
    if (ad >= 4) return T[4][k];
    var i = Math.floor(ad), t = ad - i;
    var p1 = T[i][k], p2 = T[i + 1][k];
    var p0 = i === 0 ? (odd ? -p2 : p2) : T[i - 1][k];
    var p3 = i + 2 > 4 ? T[4][k] : T[i + 2][k];
    return cr(p0, p1, p2, p3, t);
  }
  function wrap(x) { x = ((x % n) + n) % n; return x > n / 2 ? x - n : x; }
  function clamp(v, a, b) { return v < a ? a : (v > b ? b : v); }

  /* ---------- state ---------- */
  var P = 0;            /* current position (float, in slides) */
  var target = 0;       /* where the spring is heading */
  var vel = 0;          /* slides per second */
  var mode = 'idle';    /* idle | spring | tween | drag */
  var idx = 0;          /* index of the slide nearest the centre */
  var raf = 0, last = 0;
  var spdShown = -1;
  var posCache = [];
  var tw = { t0: 0, from: 0, dur: 3800 };

  function setIndex(ni, animate) {
    idx = ni;
    dots.forEach(function (b, i) {
      var on = i === idx;
      b.classList.toggle('on', on);
      b.setAttribute('aria-current', on ? 'true' : 'false');
    });
    var a = slides[idx];
    tag.textContent = a.getAttribute('data-tag');
    title.textContent = a.getAttribute('data-name');
    desc.textContent = a.getAttribute('data-desc');
    go.setAttribute('href', a.getAttribute('data-href'));
    go.setAttribute('aria-label', 'View the ' + a.getAttribute('data-name') + ' case study');
    if (cnt) cnt.textContent = (idx + 1 < 10 ? '0' : '') + (idx + 1);
    slides.forEach(function (s, i) {
      var active = i === idx;
      s.setAttribute('aria-hidden', active ? 'false' : 'true');
      var hit = s.querySelector('.sc-hit');
      if (hit) hit.tabIndex = active ? 0 : -1;
    });
    if (animate) {
      panel.classList.remove('swap');
      void panel.offsetWidth;
      panel.classList.add('swap');
    }
  }

  function render() {
    var T = mq.matches ? MOB : DESK;
    var spd = clamp(Math.abs(vel) / 3.2, 0, 1);
    var spread = 1 + 0.1 * spd, zoom = 1 - 0.05 * spd;
    var ni = ((Math.round(P) % n) + n) % n;
    if (ni !== idx) setIndex(ni, true);

    for (var i = 0; i < n; i++) {
      var s = slides[i];
      var d = wrap(i - P);
      var ad = Math.min(Math.abs(d), 4), sg = d < 0 ? -1 : 1;
      var tx = sg * sample(T, 0, ad, true) * spread;
      var tz = sample(T, 1, ad, false);
      var ry = -sg * sample(T, 2, ad, true);
      var sc = Math.max(0.3, sample(T, 3, ad, false) * zoom);
      var op = clamp(sample(T, 4, ad, false), 0, 1);
      var st = s.style;
      st.transform = 'translate3d(' + tx.toFixed(2) + '%,0,' + tz.toFixed(1) + 'px) rotateY(' + ry.toFixed(2) + 'deg) scale(' + sc.toFixed(4) + ')';
      st.opacity = op.toFixed(3);
      st.visibility = op < 0.01 ? 'hidden' : 'visible';
      st.zIndex = Math.round(100 - Math.abs(d) * 10);
      st.pointerEvents = Math.abs(d) < 1.5 ? 'auto' : 'none';
      st.setProperty('--pd', clamp(d, -1.2, 1.2).toFixed(3));
      var r = i === idx ? 0 : (Math.round(d) || (d < 0 ? -1 : 1));
      var pos = Math.abs(r) <= 3 ? String(r) : 'hide';
      if (posCache[i] !== pos) { posCache[i] = pos; s.setAttribute('data-pos', pos); }
    }
    var sv = Math.round(spd * 50) / 50;
    if (sv !== spdShown) { spdShown = sv; stage.style.setProperty('--spd', sv.toFixed(2)); }
  }

  /* ---------- animation loop ---------- */
  var K = 95, C = 2 * Math.sqrt(K);
  function ease(u) { return u < 0.5 ? 4 * u * u * u : 1 - Math.pow(-2 * u + 2, 3) / 2; }

  function loop(ts) {
    raf = 0;
    if (!last) last = ts;
    var dt = Math.min((ts - last) / 1000, 0.034);
    last = ts;
    if (dt <= 0) dt = 1 / 60;

    if (mode === 'tween') {
      var u = Math.min((ts - tw.t0) / tw.dur, 1);
      var np = tw.from + n * ease(u);
      vel = (np - P) / dt;
      P = np;
      if (u >= 1) {
        P = tw.from + n; target = P; vel = 0; mode = 'spring';
        flags.intro = false;
        root.classList.remove('spinning');
        syncPause();
        setTimeout(showHint, 700);
      }
    } else if (mode === 'spring') {
      var a = K * (target - P) - C * vel;
      vel += a * dt;
      P += vel * dt;
      if (Math.abs(target - P) < 0.0008 && Math.abs(vel) < 0.01) {
        P = target; vel = 0; mode = 'idle';
        P = ((P % n) + n) % n; target = P;
      }
    } else if (mode === 'drag') {
      vel *= 0.92;
    }
    render();
    if (mode !== 'idle') ensureLoop(); else last = 0;
  }
  function ensureLoop() { if (!raf) raf = requestAnimationFrame(loop); }

  function kick() {
    if (reduce) { P = target; vel = 0; mode = 'idle'; render(); return; }
    if (mode !== 'tween' && mode !== 'drag') mode = 'spring';
    ensureLoop();
  }
  function step(k) { target = Math.round(target) + k; kick(); }
  function goTo(i) {
    var base = Math.round(target);
    target = base + wrap(i - ((base % n) + n) % n);
    kick();
  }

  /* ---------- autoplay: driven by the active dot's progress bar ---------- */
  root.addEventListener('animationend', function (e) {
    if (e.animationName === 'scFill' && !flags.intro && mode !== 'drag') step(1);
  });

  function syncPause() {
    var p = flags.hover || flags.focus || flags.drag || flags.away || flags.hidden || flags.intro;
    root.classList.toggle('paused', p);
  }
  if (fine) {
    root.addEventListener('mouseenter', function () { flags.hover = true; syncPause(); });
    root.addEventListener('mouseleave', function () { flags.hover = false; syncPause(); resetTilt(); });
  }
  root.addEventListener('focusin', function () { flags.focus = true; syncPause(); });
  root.addEventListener('focusout', function () { flags.focus = false; syncPause(); });
  document.addEventListener('visibilitychange', function () { flags.hidden = document.hidden; syncPause(); });
  if ('IntersectionObserver' in window) {
    new IntersectionObserver(function (es) { flags.away = !es[0].isIntersecting; syncPause(); }, { threshold: 0.25 }).observe(root);
  }

  /* ---------- controls ---------- */
  root.querySelector('.sc-arrow.prev').addEventListener('click', function () { step(-1); });
  root.querySelector('.sc-arrow.next').addEventListener('click', function () { step(1); });
  dots.forEach(function (b, i) { b.addEventListener('click', function () { goTo(i); }); });
  root.addEventListener('keydown', function (e) {
    if (e.key === 'ArrowLeft') { step(-1); e.preventDefault(); }
    else if (e.key === 'ArrowRight') { step(1); e.preventDefault(); }
  });

  var suppressClick = false;
  slides.forEach(function (s, i) {
    var hit = s.querySelector('.sc-hit');
    if (!hit) return;
    hit.addEventListener('click', function (e) {
      if (suppressClick) { e.preventDefault(); return; }
      if (i !== idx) { e.preventDefault(); goTo(i); }
    });
  });

  /* ---------- drag / swipe with momentum ---------- */
  var down = false, moved = false, startX = 0, startY = 0, startP = 0, lastX = 0, lastT = 0;
  function unit() { return Math.max(120, slides[0].offsetWidth * (mq.matches ? 0.4 : 0.46)); }

  stage.addEventListener('pointerdown', function (e) {
    if (e.pointerType === 'mouse' && e.button !== 0) return;
    down = true; moved = false;
    startX = lastX = e.clientX; startY = e.clientY; lastT = performance.now();
  });
  window.addEventListener('pointermove', function (e) {
    if (!down) return;
    var x = e.clientX - startX, y = e.clientY - startY;
    if (!moved) {
      if (Math.abs(x) < 8) return;
      if (Math.abs(y) > Math.abs(x)) { down = false; return; }
      moved = true;
      mode = 'drag'; startP = P; target = P; vel = 0;
      flags.drag = true; syncPause();
      stage.classList.add('drag');
    }
    var now = performance.now(), dtm = Math.max(1, now - lastT) / 1000;
    var np = startP - x / unit();
    var inst = (np - P) / dtm;
    vel = vel * 0.6 + inst * 0.4;
    P = np; lastX = e.clientX; lastT = now;
    ensureLoop();
  });
  function endDrag() {
    if (!down) return;
    down = false;
    if (!moved) return;
    suppressClick = true;
    setTimeout(function () { suppressClick = false; }, 60);
    stage.classList.remove('drag');
    flags.drag = false; syncPause();
    var t = Math.round(P + clamp(vel, -6, 6) * 0.22);
    var base = Math.round(startP);
    if (t === base && Math.abs(P - startP) > 0.18) t = base + (P > startP ? 1 : -1);
    target = clamp(t, Math.round(P) - 3, Math.round(P) + 3);
    mode = 'spring';
    ensureLoop();
  }
  window.addEventListener('pointerup', endDrag);
  window.addEventListener('pointercancel', endDrag);

  /* ---------- subtle mouse tilt on the active slide ---------- */
  var traf = 0, tx = 0, ty = 0;
  function applyTilt() {
    traf = 0;
    stage.style.setProperty('--tiltx', tx.toFixed(2) + 'deg');
    stage.style.setProperty('--tilty', ty.toFixed(2) + 'deg');
  }
  function resetTilt() { tx = 0; ty = 0; if (!traf) traf = requestAnimationFrame(applyTilt); }
  if (fine && !reduce) {
    stage.addEventListener('pointermove', function (e) {
      if (down) return;
      var r = stage.getBoundingClientRect();
      ty = ((e.clientX - r.left) / r.width - 0.5) * 9;
      tx = -((e.clientY - r.top) / r.height - 0.5) * 7;
      if (!traf) traf = requestAnimationFrame(applyTilt);
    });
  }

  /* ---------- intro: one smooth revolution, right to left, then the hint ---------- */
  var started = false, hintTimer = 0;
  function showHint() {
    root.classList.add('hint');
    clearTimeout(hintTimer);
    hintTimer = setTimeout(hideHint, 6000);
  }
  function hideHint() { clearTimeout(hintTimer); root.classList.remove('hint'); }

  function runIntro() {
    if (started) return;
    started = true;
    if (reduce) { setTimeout(showHint, 800); return; }
    flags.intro = true;
    root.classList.add('spinning');
    syncPause();
    tw.t0 = performance.now(); tw.from = P;
    mode = 'tween';
    last = 0;
    ensureLoop();
  }
  function stopIntro() {
    if (!flags.intro) return;
    flags.intro = false;
    root.classList.remove('spinning');
    if (mode === 'tween') {
      target = Math.round(P + clamp(vel, -6, 6) * 0.25);
      mode = 'spring';
      ensureLoop();
    }
    syncPause();
  }
  function userAct() { stopIntro(); hideHint(); }
  root.addEventListener('pointerdown', userAct, true);
  root.addEventListener('keydown', userAct, true);

  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (es) {
      if (es[0].isIntersecting) { io.disconnect(); setTimeout(runIntro, 1100); }
    }, { threshold: 0.5 });
    io.observe(root);
  }

  if (mq.addEventListener) mq.addEventListener('change', render);
  window.addEventListener('resize', function () { if (mode === 'idle') render(); });

  render();
})();
