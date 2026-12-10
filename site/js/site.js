(function () {
  var t = document.querySelector('.nav-toggle'), n = document.getElementById('nav');
  if (t && n) t.addEventListener('click', function () {
    var open = n.classList.toggle('is-open');
    t.setAttribute('aria-expanded', open ? 'true' : 'false');
  });

  document.querySelectorAll('.filters').forEach(function (bar) {
    var grid = bar.parentNode.querySelector('[data-filterable]');
    var empty = bar.parentNode.querySelector('.empty');
    if (!grid) return;
    bar.addEventListener('click', function (ev) {
      var b = ev.target.closest('.chip');
      if (!b) return;
      bar.querySelectorAll('.chip').forEach(function (c) { c.classList.toggle('is-on', c === b); });
      var f = b.getAttribute('data-filter'), shown = 0;
      grid.querySelectorAll('.card').forEach(function (c) {
        var ok = f === 'all' || c.getAttribute('data-area') === f;
        c.hidden = !ok; if (ok) shown++;
      });
      if (empty) empty.hidden = shown > 0;
    });
  });
})();

(function () {
  var din = document.getElementById('dateIn'), dout = document.getElementById('dateOut');
  if (!din || !dout) return;
  function nextDay(v) {
    var p = v.split('-'), d = new Date(Date.UTC(+p[0], +p[1] - 1, +p[2] + 1));
    return d.toISOString().slice(0, 10);
  }
  din.addEventListener('change', function () {
    dout.min = nextDay(din.value);
    if (dout.value <= din.value) dout.value = nextDay(din.value);
  });
  document.querySelectorAll('.book__form').forEach(function (f) {
    f.addEventListener('submit', function (ev) {
      if (!din.value) din.value = din.min;
      if (!dout.value || dout.value <= din.value) dout.value = nextDay(din.value);
      f.txtDateStart.value = din.value; f.txtDateEnd.value = dout.value;
    });
  });
})();
