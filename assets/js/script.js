/**
 * MigraPro — Header (CSP-compliant, no inline handlers)
 * - burger toggle with aria-expanded
 * - focus management + Escape + click outside
 * - defensive: no layout break on long text
 */

document.addEventListener('DOMContentLoaded', () => {
  const header = document.getElementById('header');
  const burger = document.querySelector('.app-header__burger');
  const nav = document.getElementById('app-header-nav');

  if (!header || !burger || !nav) return;

  const focusableSelector = 'a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])';
  let lastFocused = null;

  const isDesktop = () => window.matchMedia('(min-width: 1024px)').matches;

  const closeSubmenu = () => {
    const si = document.getElementById('nav-services');
    const sl = si ? si.querySelector('.app-header__nav-link') : null;
    if (si) si.classList.remove('is-open');
    if (sl) sl.setAttribute('aria-expanded', 'false');
  };

  const open = () => {
    lastFocused = document.activeElement;
    closeSubmenu();
    header.classList.add('is-open');
    burger.setAttribute('aria-expanded', 'true');
    burger.setAttribute('aria-label', 'Закрыть меню');
    document.body.style.overflow = 'hidden';
    // focus first non-services link to avoid :focus-within auto-open
    const first = nav.querySelector('.app-header__nav-item:not(.app-header__nav-item--has-sub) .app-header__nav-link') || nav.querySelector(focusableSelector);
    if (first) first.focus({ preventScroll: true });
  };

  const close = () => {
    closeSubmenu();
    header.classList.remove('is-open');
    burger.setAttribute('aria-expanded', 'false');
    burger.setAttribute('aria-label', 'Открыть меню');
    document.body.style.overflow = '';
    if (lastFocused && typeof lastFocused.focus === 'function') {
      lastFocused.focus({ preventScroll: true });
    } else {
      burger.focus({ preventScroll: true });
    }
  };

  const toggle = () => {
    if (header.classList.contains('is-open')) close();
    else open();
  };

  // click on burger
  burger.addEventListener('click', toggle);

  // submenu — chevron inside a, click on a toggles on mobile, hover on desktop
  const servicesItem = document.getElementById('nav-services');
  const submenu = document.getElementById('submenu-services');
  const servicesLink = servicesItem ? servicesItem.querySelector('.app-header__nav-link') : null;
  const toggleSubmenu = (force) => {
    if (!servicesItem || !servicesLink) return;
    const willOpen = typeof force === 'boolean' ? force : !servicesItem.classList.contains('is-open');
    servicesItem.classList.toggle('is-open', willOpen);
    servicesLink.setAttribute('aria-expanded', String(willOpen));
  };
  if (servicesLink) servicesLink.addEventListener('click', (e) => {
    if (!isDesktop()) { e.preventDefault(); toggleSubmenu(); }
  });

  // close on link click (mobile) — but not on Услуги toggle or submenu links
  nav.addEventListener('click', (e) => {
    const link = e.target.closest('a');
    if (link && !isDesktop()) {
      if (link.closest('.app-header__submenu')) return;
      if (link.closest('#nav-services')) return;
      close();
    }
  });

  // Escape
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && header.classList.contains('is-open')) {
      e.preventDefault();
      close();
    }
  });

  // click outside
  document.addEventListener('click', (e) => {
    if (!header.classList.contains('is-open')) return;
    if (isDesktop()) return;
    if (!header.contains(e.target)) close();
  });

  // reset on resize to desktop
  window.addEventListener('resize', () => {
    if (isDesktop() && header.classList.contains('is-open')) {
      header.classList.remove('is-open');
      burger.setAttribute('aria-expanded', 'false');
      burger.setAttribute('aria-label', 'Открыть меню');
      document.body.style.overflow = '';
    }
  });

  // sticky header 1024: static -> sticky when reaches top, return on scroll up
  const onScroll = () => {
    if (!isDesktop()) { header.classList.remove('is-stuck'); return; }
    if (window.scrollY > 50) header.classList.add('is-stuck');
    else header.classList.remove('is-stuck');
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
});
