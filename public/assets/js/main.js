/**
 * Karacena — navigation, en-tête au scroll, flash, accessibilité
 */
(function () {
  'use strict';

  var header = document.getElementById('site-header');
  var toggle = document.getElementById('nav-toggle');
  var menu = document.getElementById('nav-menu');
  var hasHero = document.querySelector('.hero');

  function setHeaderScrolled() {
    if (!header) return;
    if (!hasHero) {
      header.classList.remove('transparent');
      header.classList.add('scrolled');
      return;
    }
    var y = window.scrollY || document.documentElement.scrollTop;
    if (y > 24) {
      header.classList.add('scrolled');
      header.classList.remove('transparent');
    } else {
      header.classList.remove('scrolled');
      header.classList.add('transparent');
    }
  }

  if (header) {
    if (hasHero) {
      header.classList.add('transparent');
      setHeaderScrolled();
      window.addEventListener('scroll', setHeaderScrolled, { passive: true });
    } else {
      header.classList.remove('transparent');
      header.classList.add('scrolled');
    }
  }

  if (toggle && menu) {
    toggle.addEventListener('click', function () {
      var open = !menu.classList.contains('open');
      menu.classList.toggle('open', open);
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      toggle.setAttribute('aria-label', open ? 'Fermer le menu' : 'Ouvrir le menu');
      document.body.style.overflow = open ? 'hidden' : '';
    });

    menu.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        menu.classList.remove('open');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'Ouvrir le menu');
        document.body.style.overflow = '';
      });
    });

    window.addEventListener('resize', function () {
      if (window.matchMedia('(min-width: 768px)').matches) {
        menu.classList.remove('open');
        toggle.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
      }
    });
  }

  document.querySelectorAll('.flash-close').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var flash = btn.closest('.flash');
      if (flash) {
        flash.style.opacity = '0';
        flash.style.transform = 'translateY(-8px)';
        flash.style.transition = 'opacity 0.25s ease, transform 0.25s ease';
        setTimeout(function () {
          flash.remove();
        }, 260);
      }
    });
  });
})();
