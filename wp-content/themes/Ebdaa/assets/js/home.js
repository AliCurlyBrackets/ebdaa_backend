(function () {
  'use strict';

  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return [].slice.call((c || document).querySelectorAll(s)); };

  /* ========== الأسئلة الشائعة (أكورديون) ========== */
  var faq = $('#faq .faq');
  if (faq) {
    var setOpen = function (q, open) {
      q.classList.toggle('open', open);
      var b = $('button', q);
      if (b) b.setAttribute('aria-expanded', open ? 'true' : 'false');
    };
    $$('.q', faq).forEach(function (q) { setOpen(q, q.classList.contains('open')); });

    // مرحلة capture + stopPropagation: أي معالج تاني على الأزرار ما بيتنفذش
    faq.addEventListener('click', function (e) {
      var btn = e.target.closest('.q > button');
      if (!btn) return;
      e.stopPropagation();
      var q = btn.parentNode, willOpen = !q.classList.contains('open');
      $$('.q', faq).forEach(function (x) { setOpen(x, false); });
      if (willOpen) setOpen(q, true);
    }, true);
  }

  /* ========== الهيدر والقائمة ========== */
  var hd = $('#hd');
  if (hd) {
    addEventListener('scroll', function () {
      hd.classList.toggle('s', scrollY > 30);
    }, { passive: true });
  }

  var bg = $('#bg'), mn = $('#mn');
  if (bg && mn) {
    bg.onclick = function () { mn.classList.toggle('open'); };
    $$('#mn a').forEach(function (a) {
      a.addEventListener('click', function () { mn.classList.remove('open'); });
    });
  }

  /* ========== الظهور التدريجي + العدّادات ========== */
  function count(el) {
    var n = +el.dataset.n, s = el.dataset.s || '+', t0 = performance.now();
    (function f(t) {
      var p = Math.min((t - t0) / 1800, 1);
      el.textContent = Math.round(n * (1 - Math.pow(1 - p, 3))) + (p >= 1 ? s : '');
      if (p < 1) requestAnimationFrame(f);
    })(t0);
  }

  var rv = $$('.rv');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (e) {
        if (e.isIntersecting) {
          e.target.classList.add('in');
          $$('[data-n]', e.target).forEach(count);
          io.unobserve(e.target);
        }
      });
    }, { threshold: .15 });
    rv.forEach(function (e) { io.observe(e); });
  } else {
    rv.forEach(function (e) {
      e.classList.add('in');
      $$('[data-n]', e).forEach(count);
    });
  }

  /* ========== تمييز القسم الحالي في القائمة ========== */
  var secs = $$('section[id]'), links = $$('#mn a');
  if (secs.length && links.length) {
    addEventListener('scroll', function () {
      var y = scrollY + 140, cur = secs[0];
      secs.forEach(function (s) { if (s.offsetTop <= y) cur = s; });
      links.forEach(function (a) {
        a.classList.toggle('on', a.getAttribute('href') === '#' + cur.id);
      });
    }, { passive: true });
  }

  /* ========== حركة الهيرو مع الماوس ========== */
  var hero = $('.hero'), person = $('.person'), brush = $('.brush');
  if (hero && person && brush && matchMedia('(pointer:fine)').matches) {
    hero.addEventListener('mousemove', function (e) {
      var x = e.clientX / innerWidth - .5, y = e.clientY / innerHeight - .5;
      person.style.translate = x * -14 + 'px ' + y * -10 + 'px';
      brush.style.translate = x * 26 + 'px ' + y * 18 + 'px';
      $$('.fc').forEach(function (f, i) {
        f.style.translate = x * (i ? 30 : -30) + 'px ' + y * 24 + 'px';
      });
    });
  }

  /* ========== آراء العملاء (سلايدر) ========== */
  var sl = $$('.sl'), pg = $('#pg'), ci = 0, tm;
  if (sl.length && pg) {
    sl.forEach(function (_, i) {
      var b = document.createElement('button');
      b.type = 'button';
      b.setAttribute('aria-label', 'شهادة ' + (i + 1));
      b.onclick = function () { go(i); };
      pg.appendChild(b);
    });
    var go = function (i) {
      ci = i;
      sl.forEach(function (s, k) { s.classList.toggle('on', k === i); });
      $$('button', pg).forEach(function (b, k) { b.classList.toggle('on', k === i); });
      clearInterval(tm);
      tm = setInterval(function () { go((ci + 1) % sl.length); }, 5000);
    };
    go(0);
  }

  /* ========== صور كروت المشاريع (متغيرات CSS) ========== */
  (function initImgs() {
    var m = { realestate: '--i-p1', law: '--i-p2', edu: '--i-p3', stores: '--i-p4', companies: '--i-p5' },
        r = document.documentElement.style;
    $$('a.pc').forEach(function (a) {
      var k = (a.getAttribute('href') || '').split('#')[1], i = $('img', a);
      if (m[k] && i) r.setProperty(m[k], 'url("' + i.src + '")');
    });
    var l = $('img.lap');
    if (l) r.setProperty('--i-lap', 'url("' + l.src + '")');
  })();

  /* ========== نموذج التواصل ========== */
  var fm = $('#fm');
  if (fm) {
    fm.addEventListener('submit', function (e) {
      e.preventDefault();
      this.innerHTML = '<div class="ok">✓ شكراً لك! استلمنا طلبك وسنتواصل معك خلال 24 ساعة.</div>';
    });
  }

  /* ========== الانتقال لقسم من الـ hash عند التحميل ========== */
  if (location.hash) {
    var target = document.getElementById(location.hash.slice(1));
    if (target) setTimeout(function () { target.scrollIntoView(); }, 400);
  }
})();
