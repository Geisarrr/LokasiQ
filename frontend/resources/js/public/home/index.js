import { initLandingNavigation } from '../../shared/landing-navigation.js';
import { initLandingMotion } from '../../shared/landing-motion.js';
import { initStickyPortalReveal } from '../../shared/sticky-portal-reveal.js';

(() => {
  const root = document.getElementById('lq-roundor');
  if (!root) return;
  const nav = root.querySelector('.r-navigation');
  const pill = root.querySelector('.r-nav-pill');
  const portal = root.querySelector('[data-portal]');

  function navTo(a) {
    if (!a || !pill) return;
    root.querySelectorAll('.r-navigation a').forEach(n => n.removeAttribute('aria-current'));
    a.setAttribute('aria-current', 'location');
    pill.style.width = a.offsetWidth + 'px';
    pill.style.transform = 'translateX(' + a.offsetLeft + 'px)';
  }

  navTo(nav?.querySelector('a'));

  initLandingNavigation({
    root,
    header: root.querySelector('.r-header'),
    menu: nav,
    brand: root.querySelector('.r-logo'),
    actions: root.querySelector('.r-header-actions'),
    toggle: root.querySelector('[data-landing-toggle]'),
    onSectionChange: navTo
  });

  initLandingMotion(root);

  const disposePortal = initStickyPortalReveal(portal);

  const observer = new ResizeObserver(() => {
    const current = nav?.querySelector('[aria-current]');
    if (current) navTo(current);
  });
  if (nav) observer.observe(nav);
  document.fonts?.ready.then(() => {
    const current = nav?.querySelector('[aria-current]');
    if (current) navTo(current);
  });

  window.addEventListener('pagehide', () => {
    observer.disconnect();
    disposePortal();
  }, { once: true });
})();
