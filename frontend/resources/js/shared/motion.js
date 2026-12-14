const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
const finePointer = matchMedia('(hover: hover) and (pointer: fine)');
const controls = '.button, .icon-button, .password-toggle, .r-primary, .r-round-btn, .r-motion, .r-cta-glass';
const cards = '.cx-order-card, .cx-corridor, .cx-property, .order-card, .area-card, .demo-role, .r-service, .cx-choice-cards > label';
const enhanced = new WeakSet();
const transitions = new WeakMap();
const activeTransitions = new Set();
export function enterPanel(element) {
  if (reducedMotion.matches || !element?.animate || element.hidden) return;
  transitions.get(element)?.cancel();
  const animation = element.animate([{
    opacity: 0.5,
    translate: '0 6px'
  }, {
    opacity: 1,
    translate: '0 0'
  }], {
    duration: 220,
    easing: 'cubic-bezier(.2,.8,.2,1)'
  });
  transitions.set(element, animation);
  activeTransitions.add(animation);
  animation.finished.then(() => activeTransitions.delete(animation), () => activeTransitions.delete(animation));
}
export function initMotion() {
  document.documentElement.dataset.motion = 'elegant';
  function enhance(root) {
    if (!(root instanceof Element)) return;
    const candidates = [...root.querySelectorAll(controls)];
    if (root.matches(controls)) candidates.unshift(root);
    const positions = candidates.filter(control => !enhanced.has(control)).map(control => ({
      control,
      isStatic: getComputedStyle(control).position === 'static'
    }));
    for (const {
      control,
      isStatic
    } of positions) {
      enhanced.add(control);
      control.classList.add('lq-motion-control');
      if (isStatic) control.classList.add('lq-motion-relative');
      let rect,
        frame = 0,
        x = 50,
        y = 50;
      const disabled = () => control.matches(':disabled,[aria-disabled="true"]');
      function draw() {
        control.style.setProperty('--lq-pointer-x', `${x}%`);
        control.style.setProperty('--lq-pointer-y', `${y}%`);
        frame = 0;
      }
      control.addEventListener('pointerenter', () => {
        if (!finePointer.matches || reducedMotion.matches || disabled()) return;
        rect = control.getBoundingClientRect();
      }, {
        passive: true
      });
      control.addEventListener('pointermove', event => {
        if (!finePointer.matches || reducedMotion.matches || disabled() || !rect) return;
        x = Math.max(0, Math.min(100, (event.clientX - rect.left) / rect.width * 100));
        y = Math.max(0, Math.min(100, (event.clientY - rect.top) / rect.height * 100));
        if (!frame) frame = requestAnimationFrame(draw);
      }, {
        passive: true
      });
      control.addEventListener('pointerleave', () => {
        rect = null;
        if (frame) cancelAnimationFrame(frame);
        frame = 0;
      }, {
        passive: true
      });
    }
    root.querySelectorAll(cards).forEach(card => card.classList.add('lq-motion-card'));
    if (root.matches(cards)) root.classList.add('lq-motion-card');
  }
  enhance(document.body);
  const pending = new Set();
  const observer = 'IntersectionObserver' in window ? new IntersectionObserver(entries => {
    for (const entry of entries) {
      if (!entry.isIntersecting) continue;
      entry.target.classList.remove('lq-reveal-pending');
      pending.delete(entry.target);
      observer.unobserve(entry.target);
    }
  }, {
    rootMargin: '0px 0px -24px 0px',
    threshold: 0
  }) : null;
  const landingPage = ['home', 'customer.home'].includes(document.body.dataset.page);
  if (!landingPage && !reducedMotion.matches && observer) {
    document.querySelectorAll('.cx-section, .r-services, .r-feature-wrap, .r-about, .section-title').forEach(section => {
      const rect = section.getBoundingClientRect();
      if (!rect.width || !rect.height || rect.top <= innerHeight + 32) return;
      section.classList.add('lq-reveal', 'lq-reveal-pending');
      pending.add(section);
      observer.observe(section);
    });
  }
  document.addEventListener('focusin', event => {
    for (const section of pending) {
      if (!section.contains(event.target)) continue;
      section.classList.remove('lq-reveal-pending');
      pending.delete(section);
      observer?.unobserve(section);
    }
  });
  reducedMotion.addEventListener('change', () => {
    if (!reducedMotion.matches) return;
    activeTransitions.forEach(animation => animation.cancel());
    activeTransitions.clear();
    document.querySelectorAll('.lq-reveal-pending').forEach(section => section.classList.remove('lq-reveal-pending'));
    pending.clear();
    observer?.disconnect();
    document.querySelectorAll('.lq-motion-control').forEach(control => {
      control.style.removeProperty('--lq-pointer-x');
      control.style.removeProperty('--lq-pointer-y');
    });
  });
  const updates = new MutationObserver(records => {
    for (const record of records) {
      if (record.type === 'childList') {
        for (const node of record.addedNodes) {
          if (!(node instanceof Element)) continue;
          enhance(node);
          if (node.matches('.message.own')) enterPanel(node);
        }
      } else if (!record.target.hidden && record.target.matches('[data-customer-order], [data-filter-row], .cx-corridor')) {
        enterPanel(record.target);
      }
    }
  });
  updates.observe(document.body, {
    childList: true,
    subtree: true,
    attributes: true,
    attributeFilter: ['hidden']
  });
}
