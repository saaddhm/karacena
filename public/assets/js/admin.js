/**
 * Administration — menu latéral responsive
 */
(function () {
  'use strict';

  var sidebar = document.getElementById('admin-sidebar');
  var toggle = document.getElementById('sidebar-toggle');
  var backdrop = document.getElementById('admin-sidebar-backdrop');
  var mq = window.matchMedia('(max-width: 768px)');

  if (!sidebar || !toggle) {
    return;
  }

  function isMobileMenu() {
    return mq.matches;
  }

  function setOpen(open) {
    sidebar.classList.toggle('open', open);
    if (backdrop) {
      backdrop.classList.toggle('is-visible', open && isMobileMenu());
      backdrop.setAttribute('aria-hidden', open ? 'false' : 'true');
    }
    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    toggle.setAttribute('aria-label', open ? 'Fermer le menu' : 'Ouvrir le menu');
    document.body.classList.toggle('admin-sidebar-open', open && isMobileMenu());
    if (open && isMobileMenu()) {
      document.body.style.overflow = 'hidden';
    } else {
      document.body.style.overflow = '';
    }
  }

  function closeSidebar() {
    setOpen(false);
  }

  function toggleSidebar() {
    if (!isMobileMenu()) {
      return;
    }
    setOpen(!sidebar.classList.contains('open'));
  }

  toggle.addEventListener('click', function (e) {
    e.preventDefault();
    e.stopPropagation();
    toggleSidebar();
  });

  if (backdrop) {
    backdrop.addEventListener('click', closeSidebar);
  }

  sidebar.querySelectorAll('a[href]').forEach(function (link) {
    link.addEventListener('click', function () {
      if (isMobileMenu()) {
        closeSidebar();
      }
    });
  });

  function onViewportChange() {
    if (!isMobileMenu()) {
      closeSidebar();
    }
  }

  if (typeof mq.addEventListener === 'function') {
    mq.addEventListener('change', onViewportChange);
  } else {
    mq.addListener(onViewportChange);
  }

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && sidebar.classList.contains('open')) {
      closeSidebar();
    }
  });
})();
