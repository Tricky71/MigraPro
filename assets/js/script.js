
document.addEventListener('DOMContentLoaded', () => {
  const header = document.getElementById('header');
  const burger = document.querySelector('.app-header__burger');
  const nav = document.getElementById('app-header-nav');

  if (!header || !burger || !nav) return;

  const focusableSelector = 'a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])';
  let lastFocused = null;

  const isDesktop = () => window.matchMedia('(min-width: 1024px)').matches;

  const getSubmenuParents = () => nav.querySelectorAll('.app-header__nav-item--has-sub');

  const closeAllSubmenus = () => {
    getSubmenuParents().forEach(el => {
      el.classList.remove('is-open');
      const link = el.querySelector(':scope > .app-header__nav-link');
      if (link) link.setAttribute('aria-expanded', 'false');
    });
  };

  const open = () => {
    lastFocused = document.activeElement;
    closeAllSubmenus();
    header.classList.add('is-open');
    burger.setAttribute('aria-expanded', 'true');
    burger.setAttribute('aria-label', 'Закрыть меню');
    document.body.style.overflow = 'hidden';
    const first = nav.querySelector('.app-header__nav-item:not(.app-header__nav-item--has-sub) .app-header__nav-link') || nav.querySelector(focusableSelector);
    if (first) first.focus({ preventScroll: true });
  };

  const close = () => {
    closeAllSubmenus();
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

  burger.addEventListener('click', toggle);

  
  getSubmenuParents().forEach(item => {
    const link = item.querySelector(':scope > .app-header__nav-link');
    if (!link) return;
    link.addEventListener('click', (e) => {
      if (!isDesktop()) {
        e.preventDefault();
        const willOpen = !item.classList.contains('is-open');
        closeAllSubmenus();
        if (willOpen) {
          item.classList.add('is-open');
          link.setAttribute('aria-expanded', 'true');
        }
      }
    });
  });

  // close menu on link click (mobile) — but not on parent toggle itself
  nav.addEventListener('click', (e) => {
    const link = e.target.closest('a');
    if (!link || isDesktop()) return;
    const parentItem = link.closest('.app-header__nav-item--has-sub');
    // parent toggle — handled above
    if (parentItem && link === parentItem.querySelector(':scope > .app-header__nav-link')) return;
    // submenu link — close whole menu
    if (link.closest('.app-header__submenu')) { close(); return; }
    // regular top link
    if (!parentItem) close();
  });

  // Escape: close submenu or menu
  document.addEventListener('keydown', (e) => {
    if (e.key !== 'Escape') return;
    const openSub = nav.querySelector('.app-header__nav-item--has-sub.is-open');
    if (openSub && !header.classList.contains('is-open')) {
      // desktop: only submenu open
      e.preventDefault();
      closeAllSubmenus();
      const l = openSub.querySelector(':scope > .app-header__nav-link');
      if (l) l.focus();
      return;
    }
    if (header.classList.contains('is-open')) {
      e.preventDefault();
      close();
    } else if (openSub) {
      e.preventDefault();
      closeAllSubmenus();
    }
  });

  // click outside
  document.addEventListener('click', (e) => {
    // close submenus when clicking outside nav (desktop) or outside header (mobile)
    if (!nav.contains(e.target)) closeAllSubmenus();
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

  // sticky header 1024: static -> sticky when reaches top
  const onScroll = () => {
    if (!isDesktop()) { header.classList.remove('is-stuck'); return; }
    if (window.scrollY > 50) header.classList.add('is-stuck');
    else header.classList.remove('is-stuck');
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
});
