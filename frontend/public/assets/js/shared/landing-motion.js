export function initLandingMotion(root) {
  const reduced = matchMedia('(prefers-reduced-motion: reduce)');
  const desktop = matchMedia('(min-width: 981px)');
  const abort = new AbortController();
  const hero = root.querySelector('.r-hero, .cx-hero');
  const pending = new Set();
  let frame = 0;
  document.body.dataset.landingMotion = 'elegant';
  root.classList.add('lq-landing-intro');
  const observer = 'IntersectionObserver' in window ? new IntersectionObserver(entries => {
    for (const entry of entries) {
      if (!entry.isIntersecting) continue;
      entry.target.classList.remove('lq-landing-pending');
      pending.delete(entry.target);
      observer.unobserve(entry.target);
    }
  }, {
    rootMargin: '0px 0px -24px 0px',
    threshold: 0
  }) : null;
  if (!reduced.matches && observer) {
    const targets = root.querySelectorAll('.r-section-head, .r-service, .r-feature-photo, .r-feature-copy, .r-about, .cx-section-head, .cx-steps > .panel, .cx-corridor, .cx-dark.cx-cta, .cx-benefits');
    targets.forEach(element => {
      const rect = element.getBoundingClientRect();
      if (!rect.width || !rect.height || rect.top < innerHeight + 24) return;
      const siblings = [...element.parentElement.children];
      const isCard = element.matches('.r-service, .cx-steps > .panel, .cx-corridor');
      if (isCard) element.style.setProperty('--lq-reveal-delay', `${Math.min(siblings.indexOf(element), 2) * 80}ms`);
      element.classList.add('lq-landing-reveal', 'lq-landing-pending');
      pending.add(element);
      observer.observe(element);
    });
  }
  function update() {
    frame = 0;
    const motionButton = root.querySelector('[data-motion]');
    const enabled = !reduced.matches && desktop.matches && motionButton?.getAttribute('aria-pressed') !== 'false';
    const rect = hero?.getBoundingClientRect();
    const visible = rect && rect.bottom > 0 && rect.top < innerHeight;
    const distance = enabled && visible ? Math.max(-18, Math.min(18, -rect.top * .045)) : 0;
    root.style.setProperty('--lq-hero-drift', `${distance.toFixed(2)}px`);
  }
  function schedule() {
    if (!frame) frame = requestAnimationFrame(update);
  }
  window.addEventListener('scroll', schedule, {
    passive: true,
    signal: abort.signal
  });
  window.addEventListener('resize', schedule, {
    passive: true,
    signal: abort.signal
  });
  root.querySelector('[data-motion]')?.addEventListener('click', schedule, {
    signal: abort.signal
  });
  document.addEventListener('focusin', event => {
    for (const element of pending) {
      if (!element.contains(event.target)) continue;
      element.classList.remove('lq-landing-pending');
      pending.delete(element);
      observer?.unobserve(element);
    }
  }, {
    signal: abort.signal
  });
  reduced.addEventListener('change', () => {
    if (reduced.matches) {
      pending.forEach(element => element.classList.remove('lq-landing-pending'));
      pending.clear();
      observer?.disconnect();
    }
    schedule();
  }, {
    signal: abort.signal
  });
  window.addEventListener('pagehide', event => {
    if (event.persisted) return;
    abort.abort();
    observer?.disconnect();
    if (frame) cancelAnimationFrame(frame);
  }, {
    once: true
  });
  update();
}
