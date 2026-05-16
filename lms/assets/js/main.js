// LearnHub — main.js
document.addEventListener('DOMContentLoaded', function () {

  // ── Auto-dismiss alerts ───────────────────────────────────────
  document.querySelectorAll('.alert').forEach(function (el) {
    setTimeout(function () {
      el.style.transition = 'opacity .45s, transform .45s';
      el.style.opacity    = '0';
      el.style.transform  = 'translateY(-8px)';
      setTimeout(function () { el.remove(); }, 460);
    }, 4000);
  });

  // ── Progress bar entrance animation ──────────────────────────
  document.querySelectorAll('.progress-bar').forEach(function (bar) {
    var target = bar.style.width;
    bar.style.width = '0';
    requestAnimationFrame(function () {
      setTimeout(function () { bar.style.width = target; }, 80);
    });
  });

  // ── Role selector cards on register ──────────────────────────
  function updateRoleCards() {
    document.querySelectorAll('input[name="role"]').forEach(function (r) {
      var lbl = r.closest('label');
      if (!lbl) return;
      lbl.style.borderColor = r.checked ? 'var(--sky-dark)' : 'var(--border)';
      lbl.style.background  = r.checked ? 'var(--sky-faint)' : '';
    });
  }
  document.querySelectorAll('input[name="role"]').forEach(function (r) {
    r.addEventListener('change', updateRoleCards);
  });
  updateRoleCards();

  // ── Touch feedback on buttons ─────────────────────────────────
  document.querySelectorAll('.btn').forEach(function (btn) {
    btn.addEventListener('touchstart', function () {
      btn.style.opacity = '.82';
    }, { passive: true });
    btn.addEventListener('touchend', function () {
      btn.style.opacity = '';
    }, { passive: true });
  });

  // ── Active link highlight in nav ──────────────────────────────
  var path = window.location.pathname;
  document.querySelectorAll('.nav-center a').forEach(function (a) {
    var href = (a.getAttribute('href') || '').split('?')[0];
    var page = href.split('/').filter(Boolean).pop();
    if (page && path.endsWith(page)) a.classList.add('active');
  });

  // ── Mark bottom nav active ────────────────────────────────────
  document.querySelectorAll('.mobile-bottom-nav a').forEach(function (a) {
    var href = (a.getAttribute('href') || '').split('?')[0];
    if (href && window.location.href.includes(href) && href !== '/lms/index.php') {
      a.classList.add('active');
    }
  });

});
