export function initLandingNavigation({
  root,
  header,
  menu,
  brand,
  actions,
  toggle,
  onSectionChange
}) {
  const mobile = matchMedia('(max-width: 980px)');
  const reduced = matchMedia('(prefers-reduced-motion: reduce)');
  const preview = document.querySelector('.preview-bar');
  const toggleIcon = toggle.querySelector('img');
  const menuIcon = toggleIcon?.getAttribute('src');
  const sections = [...menu.querySelectorAll('a[href^="#"]')].map(link => ({
    link,
    section: root.querySelector(link.getAttribute('href'))
  })).filter(item => item.section);
  const abort = new AbortController();
  let open = false,
    frame = 0,
    current = null;
  header.dataset.navEnhanced = 'true';
  function setOpen(value, restoreFocus = false) {
    open = mobile.matches && value;
    header.classList.toggle('lq-menu-open', open);
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? 'Tutup navigasi' : 'Buka navigasi');
    if (toggleIcon && menuIcon) toggleIcon.setAttribute('src', open ? menuIcon.replace(/[^/]+$/, 'x.svg') : menuIcon);
    menu.inert = mobile.matches && !open;
    if (restoreFocus) toggle.focus();
    schedule();
  }
  function update() {
    frame = 0;
    const top = Math.max(0, preview?.getBoundingClientRect().bottom || 0);
    const focusedSide = brand.contains(document.activeElement) || actions.contains(document.activeElement);
    const compact = scrollY > 96 && !focusedSide && !open;
    header.classList.toggle('lq-nav-compact', compact);
    header.style.setProperty('--lq-nav-top', `${Math.round(top + 14)}px`);
    brand.inert = !mobile.matches && compact;
    actions.inert = !mobile.matches && compact;
    if (sections.length) {
      const target = [...sections].reverse().find(item => item.section.getBoundingClientRect().top <= 170) || sections[0];
      if (target.link !== current) {
        current = target.link;
        onSectionChange?.(target.link);
      }
    }
  }
  function schedule() {
    if (!frame) frame = requestAnimationFrame(update);
  }
  toggle.addEventListener('click', () => {
    setOpen(!open);
    if (open) menu.querySelector('a')?.focus();
  }, {
    signal: abort.signal
  });
  document.addEventListener('pointerdown', event => {
    if (open && !header.contains(event.target)) setOpen(false);
  }, {
    signal: abort.signal
  });
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && open) {
      event.preventDefault();
      setOpen(false, true);
    }
  }, {
    signal: abort.signal
  });
  header.addEventListener('focusin', schedule, {
    signal: abort.signal
  });
  header.addEventListener('focusout', () => {
    requestAnimationFrame(() => {
      if (open && !header.contains(document.activeElement)) setOpen(false);
      schedule();
    });
  }, {
    signal: abort.signal
  });
  root.querySelectorAll('a[href^="#r-"]').forEach(link => link.addEventListener('click', event => {
    const destination = root.querySelector(link.getAttribute('href'));
    if (!destination) return;
    event.preventDefault();
    setOpen(false);
    const next = menu.querySelector(`a[href="${link.getAttribute('href')}"]`);
    if (next) {
      current = next;
      onSectionChange?.(next);
    }
    const heading = destination.querySelector('h1,h2') || destination;
    if (!heading.hasAttribute('tabindex')) heading.setAttribute('tabindex', '-1');
    heading.focus({
      preventScroll: true
    });
    const behavior = reduced.matches ? 'auto' : 'smooth';
    if (destination === sections[0]?.section) window.scrollTo({
      top: 0,
      behavior
    });else destination.scrollIntoView({
      behavior,
      block: 'start'
    });
  }, {
    signal: abort.signal
  }));
  menu.querySelectorAll('a:not([href^="#"])').forEach(link => link.addEventListener('click', () => setOpen(false), {
    signal: abort.signal
  }));
  window.addEventListener('scroll', schedule, {
    passive: true,
    signal: abort.signal
  });
  window.addEventListener('resize', schedule, {
    passive: true,
    signal: abort.signal
  });
  mobile.addEventListener('change', () => setOpen(false), {
    signal: abort.signal
  });
  window.addEventListener('pagehide', event => {
    if (event.persisted) return;
    abort.abort();
    if (frame) cancelAnimationFrame(frame);
  }, {
    once: true
  });
  setOpen(false);
  if (frame) cancelAnimationFrame(frame);
  update();
  return {
    refresh: schedule
  };
}
