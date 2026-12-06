/* TechSate Technologies — cursor spotlight for the home-page service cards */
(function () {
  'use strict';
  if (!window.matchMedia || !window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;
  [].forEach.call(document.querySelectorAll('.svc .card'), function (card) {
    var raf = 0, x = 0, y = 0;
    function paint() {
      raf = 0;
      card.style.setProperty('--mx', x + 'px');
      card.style.setProperty('--my', y + 'px');
    }
    card.addEventListener('pointermove', function (e) {
      var r = card.getBoundingClientRect();
      x = e.clientX - r.left;
      y = e.clientY - r.top;
      if (!raf) raf = requestAnimationFrame(paint);
    });
  });
})();
