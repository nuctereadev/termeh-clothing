(function () {
  "use strict";

  var FA = "۰۱۲۳۴۵۶۷۸۹";
  function fa(n) { return String(n).replace(/\d/g, function (d) { return FA[d]; }); }
  var cfg = window.TERMEH || { cartCount: 0, cartTotal: "۰" };
  var token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

  var toastEl = document.getElementById('toast'), toastTimer;
  function toast(msg) {
    if (!toastEl) return;
    toastEl.textContent = msg;
    toastEl.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () { toastEl.classList.remove('show'); }, 2600);
  }

  function setCart(count, total) {
    var a = document.getElementById('cart-count');
    var b = document.getElementById('bottom-cart-count');
    var t = document.getElementById('cart-total');
    if (a) a.textContent = fa(count);
    if (b) b.textContent = fa(count);
    if (t && total) t.textContent = total + ' تومان';
  }
  setCart(cfg.cartCount, cfg.cartTotal);

  /* favorites (saved in the browser) */
  var FAV_KEY = 'termeh_favs';
  function getFavs() {
    try { return JSON.parse(localStorage.getItem(FAV_KEY) || '[]').map(String); } catch (err) { return []; }
  }
  function syncFavs() {
    var list = getFavs();
    document.querySelectorAll('.fav[data-id]').forEach(function (f) {
      var isOn = list.indexOf(String(f.getAttribute('data-id'))) !== -1;
      f.classList.toggle('on', isOn);
      if (f.classList.contains('pd-fav')) f.textContent = isOn ? '♥' : '♡';
    });
    var badge = document.getElementById('fav-count');
    if (badge) { badge.textContent = fa(list.length); badge.hidden = list.length === 0; }
  }
  function toggleFav(fav) {
    var id = fav.getAttribute('data-id');
    if (!id) return;
    var list = getFavs();
    var i = list.indexOf(String(id));
    if (i === -1) { list.push(String(id)); toast('به علاقه‌مندی‌ها اضافه شد'); }
    else { list.splice(i, 1); toast('از علاقه‌مندی‌ها حذف شد'); }
    try { localStorage.setItem(FAV_KEY, JSON.stringify(list)); } catch (err) {}
    syncFavs();
  }
  syncFavs();

  /* toast & favorites */
  document.addEventListener('click', function (e) {
    var t = e.target.closest('[data-toast]');
    if (t) { toast(t.getAttribute('data-toast')); return; }

    var fav = e.target.closest('.fav');
    if (fav) { toggleFav(fav); return; }

    var step = e.target.closest('.qstep');
    if (step) {
      var box = step.closest('.qty-pick');
      var input = box ? box.querySelector('input') : null;
      if (input) {
        var max = parseInt(input.getAttribute('max'), 10) || 99;
        input.value = Math.min(max, Math.max(1, (parseInt(input.value, 10) || 1) + parseInt(step.getAttribute('data-step'), 10)));
      }
    }
  });

  var favBtn = document.getElementById('fav-btn');
  if (favBtn) favBtn.addEventListener('click', function () {
    var c = getFavs().length;
    toast(c ? fa(c) + ' کالا در علاقه‌مندی‌های شماست' : 'هنوز کالایی را به علاقه‌مندی‌ها اضافه نکرده‌اید');
  });

  /* add to cart */
  document.addEventListener('click', function (e) {
    var add = e.target.closest('.add');
    if (!add) return;
    e.preventDefault();
    add.disabled = true;

    var qtySource = add.getAttribute('data-qty');
    var qtyInput = qtySource ? document.getElementById(qtySource) : null;
    var qty = qtyInput ? Math.max(1, parseInt(qtyInput.value, 10) || 1) : 1;

    fetch(add.getAttribute('data-url'), {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token },
      body: JSON.stringify({ qty: qty })
    }).then(function (res) {
      return res.json().then(function (data) { return { ok: res.ok, data: data }; });
    }).then(function (r) {
      if (!r.ok) { toast('افزودن به سبد انجام نشد.'); return; }
      setCart(r.data.count, r.data.total);
      toast(r.data.message || 'به سبد خرید اضافه شد');
    }).catch(function () {
      toast('ارتباط برقرار نشد. صفحه را دوباره باز کنید.');
    }).then(function () { add.disabled = false; });
  });

  /* tabs */
  document.querySelectorAll('[data-tabs]').forEach(function (tabs) {
    var rail = document.getElementById(tabs.getAttribute('data-tabs'));
    if (!rail) return;
    tabs.addEventListener('click', function (e) {
      var btn = e.target.closest('button');
      if (!btn) return;
      tabs.querySelectorAll('button').forEach(function (b) { b.classList.remove('on'); });
      btn.classList.add('on');
      var f = btn.getAttribute('data-f');
      var shown = 0;
      rail.querySelectorAll('.pcard').forEach(function (c) {
        var ok = f === 'all' || c.getAttribute('data-cat') === f;
        c.classList.toggle('hide', !ok);
        if (ok) shown++;
      });
      if (!shown) toast('در این دسته فعلاً محصولی نیست');
      rail.scrollTo({ left: 0, behavior: 'smooth' });
    });
  });

  /* rail arrows */
  document.querySelectorAll('[data-rail]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var rail = document.getElementById(btn.getAttribute('data-rail'));
      if (!rail) return;
      rail.scrollBy({ left: parseInt(btn.getAttribute('data-dir'), 10) * 300, behavior: 'smooth' });
    });
  });

  /* scroll buttons */
  document.querySelectorAll('[data-scroll]').forEach(function (el) {
    el.addEventListener('click', function () {
      var target = document.querySelector(el.getAttribute('data-scroll'));
      if (target) target.scrollIntoView({ behavior: 'smooth' });
    });
  });

  /* topbar close */
  var close = document.getElementById('topbar-close');
  if (close) close.addEventListener('click', function () {
    var bar = document.getElementById('topbar');
    if (bar) bar.remove();
  });

  /* search */
  var search = document.getElementById('search-input');
  if (search) search.addEventListener('keydown', function (e) {
    if (e.key === 'Enter' && !this.value.trim()) { e.preventDefault(); toast('نام لباس یا دسته را وارد کنید'); }
  });

  /* newsletter */
  var news = document.getElementById('news-form');
  if (news) news.addEventListener('submit', function (e) {
    e.preventDefault();
    var input = news.querySelector('input');
    var email = (input.value || '').trim();
    if (!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(email)) { toast('ایمیل معتبر وارد کنید'); return; }

    fetch(news.getAttribute('action'), {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token },
      body: JSON.stringify({ email: email })
    }).then(function (res) {
      return res.json().then(function (data) { return { ok: res.ok, data: data }; });
    }).then(function (r) {
      toast(r.ok ? (r.data.message || 'عضویت شما در خبرنامه ترمه ثبت شد') : 'ایمیل معتبر وارد کنید');
      if (r.ok) news.reset();
    }).catch(function () { toast('ثبت نشد. دوباره تلاش کنید.'); });
  });

  /* countdowns */
  function pad(n) { return fa(('0' + n).slice(-2)); }
  var saleEnd = Date.now() + (2 * 24 * 3600 + 8 * 3600 + 14 * 60 + 32) * 1000;

  function tick() {
    var now = new Date();
    var diff = Math.max(0, saleEnd - now.getTime()) / 1000;
    var d = document.getElementById('cd-d'), h = document.getElementById('cd-h'),
        m = document.getElementById('cd-m'), s = document.getElementById('cd-s');
    if (d && h && m && s) {
      d.textContent = pad(Math.floor(diff / 86400));
      h.textContent = pad(Math.floor(diff % 86400 / 3600));
      m.textContent = pad(Math.floor(diff % 3600 / 60));
      s.textContent = pad(Math.floor(diff % 60));
    }

    var next = new Date(now);
    next.setHours(10, 0, 0, 0);
    if (next <= now) next.setDate(next.getDate() + 1);
    var d2 = (next - now) / 1000;
    var ad = document.getElementById('am-d'), ah = document.getElementById('am-h'),
        am = document.getElementById('am-m'), as = document.getElementById('am-s');
    if (ad && ah && am && as) {
      ad.textContent = pad(0);
      ah.textContent = pad(Math.floor(d2 / 3600));
      am.textContent = pad(Math.floor(d2 % 3600 / 60));
      as.textContent = pad(Math.floor(d2 % 60));
    }
  }
  if (document.getElementById('cd-d') || document.getElementById('am-h')) {
    tick();
    setInterval(tick, 1000);
  }
})();
