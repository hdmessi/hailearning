/* H.A.I Learning - tương tác trang (thay cho phần React/Next.js của bản cũ). */
(function () {
  'use strict';
  // Để trống: gửi về cùng website (application/classes/Controller/Home/Api.php).
  var API_BASE = '';
  var ERR_NET = 'Lỗi kết nối. Vui lòng kiểm tra lại.';

  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  function el(tag, cls, text) { var e = document.createElement(tag); if (cls) e.className = cls; if (text != null) e.textContent = text; return e; }
  function lock(on) { document.body.style.overflow = on ? 'hidden' : ''; }
  function post(path, data) {
    return fetch(API_BASE + path, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(data) })
      .then(function (r) { return r.json().then(function (j) { return { ok: r.ok && j.success, message: j.message, error: j.error || (!j.success && j.message) }; }); });
  }
  function values(form) {
    var o = {};
    $$('input[name],textarea[name],select[name]', form).forEach(function (i) { o[i.name] = i.value; });
    return o;
  }
  function alertBox(form, type, msg) {
    var a = form.previousElementSibling;
    if (!a || !a.hasAttribute('data-form-alert')) { a = el('div'); a.setAttribute('data-form-alert', ''); form.parentNode.insertBefore(a, form); }
    a.className = 'alert text-center mb-4 alert-' + (type === 'success' ? 'success' : 'danger');
    a.textContent = msg;
  }

  /* ---- Menu mobile ---- */
  var menu = $('.mobile-slide-menu'), menuOv = $('.mobile-menu-overlay');
  function toggleMenu(on) { if (!menu) return; menu.classList.toggle('mobile-menu-open', on); menuOv.classList.toggle('mobile-overlay-open', on); lock(on); }
  $$('.sidebar__toggle').forEach(function (b) { b.addEventListener('click', function () { toggleMenu(true); }); });
  $$('.mobile-menu-close,.mobile-menu-overlay').forEach(function (b) { b.addEventListener('click', function () { toggleMenu(false); }); });
  $$('.mobile-menu-toggle').forEach(function (b) {
    b.addEventListener('click', function () {
      var sub = b.closest('.mobile-menu-item').querySelector('.mobile-submenu'); if (!sub) return;
      var open = sub.classList.toggle('mobile-submenu-open');
      $('i', b).className = 'fas ' + (open ? 'fa-minus' : 'fa-plus');
    });
  });

  /* ---- Tìm kiếm ---- */
  var idx;
  function loadIndex() { return idx || (idx = fetch('/search-index.json').then(function (r) { return r.json(); })); }
  function norm(s) { return s.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/đ/g, 'd'); }
  function find(q) { q = norm(q.trim()); return loadIndex().then(function (l) { return l.filter(function (x) { return norm(x.t).indexOf(q) >= 0; }); }); }
  var pop = $('.search-popup');
  if (pop) {
    var inp = $('#search', pop), box, timer;
    var clear = function () { if (box) { box.remove(); box = null; } };
    var close = function () { pop.classList.remove('active'); inp.value = ''; clear(); };
    $$('.main-header__search').forEach(function (b) { b.addEventListener('click', function () { if (pop.classList.toggle('active')) inp.focus(); else close(); }); });
    $('.search-popup__overlay', pop).addEventListener('click', close);
    inp.addEventListener('input', function () {
      clearTimeout(timer); if (!inp.value.trim()) return clear();
      timer = setTimeout(function () {
        var q = inp.value;
        find(q).then(function (res) {
          clear(); if (!inp.value.trim()) return;
          box = el('div', 'search-results-dropdown');
          if (!res.length) box.appendChild(el('div', 'sr-empty', 'Không tìm thấy kết quả phù hợp cho "' + q + '"'));
          var g; res.forEach(function (r) { if (r.g !== g) { g = r.g; box.appendChild(el('div', 'sr-head', g)); } var a = el('a', '', r.t); a.href = r.u; box.appendChild(a); });
          $('.search-popup__content', pop).appendChild(box);
        });
      }, 250);
    });
    $('form', pop).addEventListener('submit', function (e) { e.preventDefault(); if (inp.value.trim()) location.href = '/blog/?search=' + encodeURIComponent(inp.value.trim()); });
  }
  var side = $('.search-widget form');
  if (side) side.addEventListener('submit', function (e) { e.preventDefault(); var v = $('input', side).value.trim(); if (v) location.href = '/blog/?search=' + encodeURIComponent(v); });

  // /blog/?search=... : lọc bài viết ngay trên trang danh sách
  var q = new URLSearchParams(location.search).get('search'), list = $('.news-standard-wrapper .col-lg-8');
  if (q && list && /^\/blog\/?$/.test(location.pathname)) {
    if (side) $('input', side).value = q;
    var tpl = $('.news-standard-post', list).cloneNode(true);
    find(q).then(function (res) {
      res = res.filter(function (x) { return x.img; });
      $$('.hai-pagination').forEach(function (n) { n.remove(); });
      list.textContent = '';
      if (!res.length) list.appendChild(el('p', '', 'Không tìm thấy bài viết phù hợp với "' + q + '".'));
      res.forEach(function (r) {
        var c = tpl.cloneNode(true), im = $('img', c), li = $$('.news-list li', c);
        im.src = r.img; im.alt = r.t; $('h3 a', c).textContent = r.t; $$('a', c).forEach(function (a) { a.href = r.u; });
        li[0].lastChild.textContent = ' By ' + r.a; li[1].lastChild.textContent = ' ' + r.d; if (li[2]) li[2].remove();
        list.appendChild(c);
      });
    });
  }

  /* ---- Slider trang chủ ---- */
  var slides = $$('.home-hero-slide');
  if (slides.length > 1) {
    var cur = 0, dots = $$('.home-hero-dot'), auto;
    var show = function (n) {
      cur = (n + slides.length) % slides.length;
      slides.forEach(function (s, i) { var a = i === cur; s.classList.toggle('is-active', a); s.style.opacity = a ? 1 : 0; s.style.pointerEvents = a ? 'auto' : 'none'; s.style.transform = a ? 'scale(1)' : 'scale(1.03)'; });
      dots.forEach(function (d, i) { d.style.width = i === cur ? '28px' : '10px'; d.style.background = i === cur ? '#AD3F32' : 'rgba(255,255,255,0.45)'; });
      clearInterval(auto); auto = setInterval(function () { show(cur + 1); }, HERO_MS);
    };
    var HERO_MS = 4500;
    $('.home-hero-nav-prev').addEventListener('click', function () { show(cur - 1); });
    $('.home-hero-nav-next').addEventListener('click', function () { show(cur + 1); });
    dots.forEach(function (d, i) { d.addEventListener('click', function () { show(i); }); });
    show(0);
  }

  /* ---- Accordion (chính sách, FAQ, chương trình học) ---- */
  function setAcc(btn, open) {
    var body = btn.nextElementSibling, item = btn.parentNode, ic = btn.querySelector(':scope > i');
    body.hidden = !open;
    if (btn.classList.contains('legal-accordion-trigger')) {
      item.classList.toggle('is-open', open); btn.setAttribute('aria-expanded', open);
      ic.className = 'fa-solid fa-chevron-' + (open ? 'up' : 'down') + ' legal-accordion-icon'; return;
    }
    item.style.borderColor = open ? 'rgba(226,6,44,0.25)' : '#e2e8f0';
    btn.style.background = open ? 'rgba(226,6,44,0.04)' : '#fff';
    var badge = $('span', btn), num = $('span', badge) || badge;
    badge.style.background = open ? '#e2062c' : '#f1f5f9'; num.style.color = open ? '#fff' : '#64748b';
    var chev = /chevron/.test(ic.className);
    ic.className = 'fa-solid ' + (chev ? (open ? 'fa-chevron-up' : 'fa-chevron-down') : (open ? 'fa-minus' : 'fa-plus'));
    ic.style.color = open ? '#e2062c' : '#94a3b8';
  }
  $$('[data-acc-group]').forEach(function (g) {
    var bs = $$(':scope > [data-acc-item] > [data-acc]', g);
    bs.forEach(function (b) { b.addEventListener('click', function () { var open = b.nextElementSibling.hidden; bs.forEach(function (x) { setAcc(x, x === b && open); }); }); });
  });
  function openHash() {
    var t = location.hash && document.getElementById(location.hash.slice(1));
    if (!t || !t.hasAttribute('data-acc-item')) return;
    $$('[data-acc]', t.parentNode).forEach(function (x) { setAcc(x, x.parentNode === t); });
    setTimeout(function () { t.scrollIntoView({ behavior: 'smooth' }); }, 150);
  }
  window.addEventListener('hashchange', openHash); openHash();

  /* ---- Lọc chương trình ---- */
  var ps = $('#program-search');
  if (ps) {
    var label = { open: 'Đang Mở Đơn', coming_soon: 'Sắp Mở Đơn', closed: 'Đã Đóng Đơn' }, tab = 'all';
    var tabs = $$('[id^="filter-tab-"]'), cards = $$('.program-card').map(function (c) { return c.parentNode; });
    var none = el('p', '', 'Không tìm thấy kết quả. Thử từ khóa khác hoặc bỏ bộ lọc.'); none.hidden = true; none.style.textAlign = 'center';
    if (cards.length) cards[0].parentNode.appendChild(none);
    var apply = function () {
      var k = norm(ps.value.trim()), n = 0;
      cards.forEach(function (c) { var ok = (tab === 'all' || c.textContent.indexOf(label[tab]) >= 0) && (!k || norm($('.card-title', c).parentNode.textContent).indexOf(k) >= 0); c.hidden = !ok; if (ok) n++; });
      none.hidden = n > 0;
      tabs.forEach(function (t) { var a = t.id === 'filter-tab-' + tab, s = $('span', t); t.style.background = a ? 'var(--theme)' : 'transparent'; t.style.color = a ? '#fff' : 'var(--text)'; t.style.fontWeight = a ? 700 : 500; s.style.background = a ? 'rgba(255,255,255,0.22)' : 'var(--bg)'; s.style.color = a ? '#fff' : 'var(--text)'; });
    };
    tabs.forEach(function (t) { t.addEventListener('click', function () { tab = t.id.replace('filter-tab-', ''); apply(); }); });
    ps.addEventListener('input', apply);
  }

  /* ---- Nút liên hệ nổi ---- */
  var fw = $('.floating-contact-widget');
  if (fw) {
    var trg = $('.floating-contact-widget__trigger', fw), pane = $('#floating-contact-panel'), inner = $('.floating-contact-widget__trigger-inner', fw), icon = inner.innerHTML;
    var imgs = $$('img', pane).map(function (i) { return i.getAttribute('src'); }), k = 0;
    var setF = function (on) { fw.classList.toggle('is-open', on); trg.setAttribute('aria-expanded', on); pane.setAttribute('aria-hidden', !on); inner.innerHTML = on ? '<i class="fa-solid fa-xmark" aria-hidden="true"></i>' : icon; };
    trg.addEventListener('click', function () { setF(!fw.classList.contains('is-open')); });
    document.addEventListener('click', function (e) { if (fw.classList.contains('is-open') && e.composedPath().indexOf(fw) < 0) setF(false); });
    setInterval(function () { var i = $('img', inner); if (i && imgs.length > 1) i.src = imgs[++k % imgs.length]; }, 1800);
  }

  /* ---- Modal tư vấn ---- */
  var FIELDS = [['name', 'Họ và tên', 'text', 1], ['email', 'Email', 'email', 1], ['phone', 'Điện thoại', 'tel', 1], ['address', 'Địa chỉ', 'text', 0], ['date', 'Ngày nhận tư vấn', 'date', 1], ['message', 'Ghi chú', 'textarea', 1]];
  function openModal(o) {
    var ov = el('div', 'cm-overlay');
    ov.innerHTML = '<div class="cm-panel" role="dialog" aria-modal="true"><div class="cm-header"><div class="cm-header-text"><h5 class="cm-title"></h5><p class="cm-subtitle"></p></div><button type="button" class="cm-close" aria-label="Đóng"><i class="fa-solid fa-xmark"></i></button></div><div class="cm-body"><form novalidate><div class="cm-error-banner" hidden></div><div class="cm-fields">' +
      FIELDS.map(function (f) { var a = ' class="cm-input" name="' + f[0] + '"' + (f[3] ? ' required' : ''); return '<div class="cm-field"><label class="cm-label">' + f[1] + (f[3] ? '<span class="cm-required"> *</span>' : '') + '</label>' + (f[2] === 'textarea' ? '<textarea rows="4"' + a + '></textarea>' : '<input type="' + f[2] + '"' + a + '>') + '</div>'; }).join('') +
      '</div><button type="submit" class="theme-btn cm-submit" disabled>NHẬN TƯ VẤN</button><div class="cm-legal-consent"><div class="form-check"><input class="form-check-input" type="checkbox" id="modal-agree-terms"><label class="form-check-label cm-consent-label" for="modal-agree-terms">Tôi đồng ý với <a href="/legal#dieu-khoan" target="_blank">Điều khoản</a> và <a href="/legal#bao-mat" target="_blank">Chính sách bảo mật</a>.</label></div></div></form></div></div>';
    $('.cm-title', ov).textContent = o.title; $('.cm-subtitle', ov).textContent = o.subtitle;
    var f = $('form', ov), sub = $('.cm-submit', ov), agree = $('#modal-agree-terms', ov), er = $('.cm-error-banner', ov);
    var esc = function (e) { if (e.key === 'Escape') shut(); };
    var shut = function () { ov.remove(); lock(false); document.removeEventListener('keydown', esc); };
    document.addEventListener('keydown', esc);
    ov.addEventListener('click', function (e) { if (e.target === ov) shut(); });
    $('.cm-close', ov).addEventListener('click', shut);
    agree.addEventListener('change', function () { sub.disabled = !agree.checked; });
    f.addEventListener('submit', function (e) {
      e.preventDefault(); var fail = function (m) { er.hidden = false; er.textContent = m; };
      if (!f.checkValidity()) return fail('Vui lòng điền đầy đủ và đúng các trường bắt buộc.');
      sub.disabled = true; sub.textContent = 'Đang gửi...';
      var d = values(f); d.programName = o.program || ''; d.source = o.source; d.formType = o.program ? 'program_consultation' : 'general';
      post('/api/contact/submit', d).then(function (r) {
        if (!r.ok) return fail(r.error || 'Có lỗi xảy ra. Vui lòng thử lại.');
        var b = $('.cm-body', ov); b.innerHTML = '<div class="cm-success"><i class="fa-solid fa-circle-check cm-success-icon"></i><p class="cm-success-msg"></p></div>'; $('.cm-success-msg', b).textContent = r.message || 'Cảm ơn bạn! Chúng tôi sẽ liên hệ sớm.';
      }).catch(function () { fail(ERR_NET); }).then(function () { sub.disabled = !agree.checked; sub.textContent = 'NHẬN TƯ VẤN'; });
    });
    document.body.appendChild(ov); lock(true);
  }
  $$('.feature-section button.theme-btn,.faq-section button.theme-btn').forEach(function (b) { b.addEventListener('click', function () { openModal({ title: 'NHẬN TƯ VẤN', subtitle: 'Bạn thắc mắc về chương trình đào tạo? Hãy gửi tin nhắn cho chúng tôi ngay hôm nay để nhận tư vấn!', source: 'modal' }); }); });
  var ph = $('.program-detail-hero');
  if (ph) {
    var bt = $$('button', ph), name = $('h1', ph).textContent;
    bt[0].addEventListener('click', function () { openModal({ title: 'Đăng Ký Tư Vấn Chương Trình', subtitle: 'Bạn đang quan tâm: ' + name, program: name, source: 'program_detail' }); });
    bt[1].addEventListener('click', function () { var o = $('#program-overview'); if (o) o.scrollIntoView({ behavior: 'smooth' }); });
  }

  /* ---- Lịch hẹn ---- */
  var dates = $('#dates');
  if (dates) {
    var now = new Date(), v = new Date(now.getFullYear(), now.getMonth(), 1), di = $('input[name="appointmentDate"]'), nav = $$('.calendar-header button');
    var p2 = function (n) { return String(n).padStart(2, '0'); };
    var draw = function () {
      var y = v.getFullYear(), m = v.getMonth(), i; $('#month-year').textContent = 'Tháng ' + (m + 1) + ' ' + y; dates.textContent = '';
      for (i = 0; i < (v.getDay() + 6) % 7; i++) dates.appendChild(el('div', 'date empty'));
      for (i = 1; i <= new Date(y, m + 1, 0).getDate(); i++) (function (d) {
        var iso = y + '-' + p2(m + 1) + '-' + p2(d), c = el('div', 'date' + (new Date(y, m, d).toDateString() === now.toDateString() ? ' today' : '') + (di.value === iso ? ' active-date' : ''), d);
        c.style.cursor = 'pointer'; c.addEventListener('click', function () { di.value = iso; draw(); }); dates.appendChild(c);
      })(i);
    };
    nav[0].addEventListener('click', function () { v.setMonth(v.getMonth() - 1); draw(); });
    nav[1].addEventListener('click', function () { v.setMonth(v.getMonth() + 1); draw(); });
    di.addEventListener('change', draw); draw();
  }

  /* ---- Form liên hệ / đặt lịch / bình luận ---- */
  $$('form.contact-form-items').forEach(function (f) {
    var agree = $('.legal-consent-check input', f), sub = $('button[type="submit"]', f), path, extra = function (d) { return d; };
    if (agree) { agree.checked = false; agree.addEventListener('change', function () { sub.disabled = !agree.checked; }); }
    if ($('#appointment-agree-terms', f)) { path = '/api/appointment/submit'; extra = function (d) { d.visaTypes = $$('[id^="visa-"]:checked', f).map(function (c) { return c.parentNode.textContent.trim(); }); return d; }; }
    else if ($('[name="authorName"]', f)) path = '/api/blog/' + location.pathname.replace(/\/(index\.html)?$/, '').split('/').pop() + '/comments', extra = function (d) { Object.keys(d).forEach(function (k) { if (!d[k].trim()) delete d[k]; }); return d; };
    else path = '/api/contact/submit';
    f.addEventListener('submit', function (e) {
      e.preventDefault(); sub.disabled = true;
      post(path, extra(values(f))).then(function (r) {
        if (r.ok) { alertBox(f, 'success', r.message || 'Cảm ơn bạn! Chúng tôi sẽ liên hệ sớm.'); f.reset(); } else alertBox(f, 'error', r.error || 'Có lỗi xảy ra. Vui lòng thử lại.');
      }).catch(function () { alertBox(f, 'error', ERR_NET); }).then(function () { sub.disabled = agree ? !agree.checked : false; });
    });
  });
})();
