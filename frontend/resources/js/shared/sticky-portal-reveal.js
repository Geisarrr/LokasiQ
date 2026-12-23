const clamp = (v, lo, hi) => Math.min(hi, Math.max(lo, v));
const smooth = t => t * t * (3 - 2 * t);

function resolveColour(value, within, fallback) {
  const probe = document.createElement('span');
  probe.style.cssText = 'position:absolute;width:0;height:0;visibility:hidden';
  probe.style.color = fallback;
  probe.style.color = value;
  within.appendChild(probe);
  const css = getComputedStyle(probe).color;
  probe.remove();
  const c = document.createElement('canvas');
  c.width = c.height = 1;
  const g = c.getContext('2d', { willReadFrequently: true });
  g.fillStyle = fallback;
  g.fillStyle = css;
  g.fillRect(0, 0, 1, 1);
  const [r, gr, b] = g.getImageData(0, 0, 1, 1).data;
  return `rgb(${r}, ${gr}, ${b})`;
}

/**
 * Finds a glyph's largest enclosed counter (hole), safe for letters with tails like Q.
 * Flood-fills from outside the ink bounding box so every non-ink pixel that cannot reach
 * the outside is guaranteed to be inside a closed counter.
 */
function counterOf(ch, family, weight) {
  const S = 300;
  const W = S * 2;
  const ox = S * 0.5;
  const oy = S * 1.4;
  const c = document.createElement('canvas');
  c.width = c.height = W;
  const g = c.getContext('2d', { willReadFrequently: true });
  g.font = `${weight} ${S}px ${family}`;
  g.fillText(ch, ox, oy);
  const { data } = g.getImageData(0, 0, W, W);
  const ink = (x, y) => data[(y * W + x) * 4 + 3] > 127;

  let l = W, t = W, r = 0, b = 0;
  for (let y = 0; y < W; y++) {
    for (let x = 0; x < W; x++) {
      if (ink(x, y)) {
        if (x < l) l = x;
        if (x > r) r = x;
        if (y < t) t = y;
        if (y > b) b = y;
      }
    }
  }

  const bl = Math.max(0, l - 1);
  const bt = Math.max(0, t - 1);
  const br = Math.min(W - 1, r + 1);
  const bb = Math.min(W - 1, b + 1);

  // Mark every non-ink pixel reachable from the outer border of the bounding box.
  const outside = new Uint8Array(W * W);
  const stack = [];
  const pushOutside = (x, y) => {
    const i = y * W + x;
    if (outside[i] || ink(x, y)) return;
    outside[i] = 1;
    stack.push(x, y);
  };
  for (let x = bl; x <= br; x++) {
    pushOutside(x, bt);
    pushOutside(x, bb);
  }
  for (let y = bt; y <= bb; y++) {
    pushOutside(bl, y);
    pushOutside(br, y);
  }
  while (stack.length) {
    const y = stack.pop();
    const x = stack.pop();
    if (x > bl) pushOutside(x - 1, y);
    if (x < br) pushOutside(x + 1, y);
    if (y > bt) pushOutside(x, y - 1);
    if (y < bb) pushOutside(x, y + 1);
  }

  // Find the largest enclosed counter component.
  const visited = new Uint8Array(W * W);
  let bestCount = 0;
  let best = null;
  for (let y = t; y <= b; y++) {
    for (let x = l; x <= r; x++) {
      const idx = y * W + x;
      if (outside[idx] || visited[idx] || ink(x, y)) continue;
      let cl = x, cr = x, ct = y, cb = y, count = 0;
      const comp = [x, y];
      visited[idx] = 1;
      while (comp.length) {
        const cy = comp.pop();
        const cx = comp.pop();
        count++;
        if (cx < cl) cl = cx;
        if (cx > cr) cr = cx;
        if (cy < ct) ct = cy;
        if (cy > cb) cb = cy;
        const dirs = [cx + 1, cy, cx - 1, cy, cx, cy + 1, cx, cy - 1];
        for (let d = 0; d < 8; d += 2) {
          const nx = dirs[d], ny = dirs[d + 1];
          if (nx < l || nx > r || ny < t || ny > b) continue;
          const ni = ny * W + nx;
          if (!outside[ni] && !visited[ni] && !ink(nx, ny)) {
            visited[ni] = 1;
            comp.push(nx, ny);
          }
        }
      }
      if (count > bestCount) {
        bestCount = count;
        best = { cl, ct, cr, cb };
      }
    }
  }

  let cl, ct, cr, cb;
  if (best && bestCount > 20) {
    ({ cl, ct, cr, cb } = best);
  } else {
    cl = l + (r - l) * 0.3;
    ct = t + (b - t) * 0.3;
    cr = r - (r - l) * 0.3;
    cb = b - (b - t) * 0.3;
  }

  // Measure safe stroke thickness around the bowl (left, top, right) so Q's tail never leaks the cutout.
  const strokeLeft = Math.max(0, cl - l);
  const strokeRight = Math.max(0, r - cr);
  const strokeTop = Math.max(0, ct - t);
  const safeStroke = Math.min(strokeLeft, strokeRight, strokeTop);

  const f = (v, o) => (v - o) / S;
  return {
    hole: {
      l: f(cl, ox),
      r: f(cr + 1, ox),
      t: f(ct, oy),
      b: f(cb + 1, oy)
    },
    stroke: safeStroke / S
  };
}

export function initStickyPortalReveal(el, options = {}) {
  if (!el) return () => {};
  const cv = el.querySelector('[data-portal-canvas]');
  const photo = el.querySelector('[data-portal-photo]');
  const hint = el.querySelector('[data-portal-hint]');
  const greeter = el.querySelector('[data-portal-greeter]');
  const outro = el.querySelector('[data-portal-outro]');
  if (!cv || !photo) return () => {};

  const word = options.word ?? el.dataset.word ?? 'LokasiQ';
  const defaultPick = Math.max(0, [...word].findIndex(ch => 'qQoO0'.includes(ch)));
  const pick = Number.isInteger(options.letter)
    ? options.letter
    : (el.dataset.letter !== undefined ? Number(el.dataset.letter) : defaultPick);
  const weight = Number(options.weight ?? el.dataset.weight ?? 600);
  const ground = options.ground ?? el.dataset.ground ?? 'var(--cream, #f7f4ef)';
  const ink = options.ink ?? el.dataset.ink ?? 'var(--espresso, #231815)';
  const accent = options.accent ?? el.dataset.accent ?? '';
  const length = Number(options.length ?? el.dataset.length ?? 2.5);

  el.style.height = `${(length + 1) * 100}svh`;

  const g = cv.getContext('2d');
  const reducedQuery = matchMedia('(prefers-reduced-motion: reduce)');
  let reduced = reducedQuery.matches;
  let p = 0;
  let frame = 0;
  let running = false;
  let visible = false;
  let landed = false;
  let then = performance.now();
  let mark = null;
  let size = { w: 0, h: 0, dpr: 1 };
  let drawn = '';
  let k = 0;
  let risen = reduced || getComputedStyle(cv).animationName === 'none';

  const settle = () => {
    risen = true;
    drawn = '';
    draw(k);
  };
  cv.addEventListener('animationend', settle);

  let colours = { ground: '#f7f4ef', ink: '#231815', accent: '' };
  const recolour = () => {
    colours = {
      ground: resolveColour(ground, el, '#f7f4ef'),
      ink: resolveColour(ink, el, '#231815'),
      accent: accent ? resolveColour(accent, el, '#a67c52') : ''
    };
    drawn = '';
    draw(k);
  };

  const measure = () => {
    const w = cv.clientWidth;
    const h = cv.clientHeight;
    if (!w || !h) return;
    const dpr = Math.min(2, window.devicePixelRatio || 1);
    cv.width = Math.round(w * dpr);
    cv.height = Math.round(h * dpr);
    size = { w, h, dpr };

    const family = getComputedStyle(cv).fontFamily;
    g.font = `${weight} 100px ${family}`;
    g.letterSpacing = '-4px';
    const probe = g.measureText(word);
    const fit = Math.min(
      ((w * (w < 640 ? 0.9 : 0.84)) / (probe.actualBoundingBoxRight + probe.actualBoundingBoxLeft)) * 100,
      h * 0.46
    );
    const font = `${weight} ${fit}px ${family}`;
    g.font = font;
    g.letterSpacing = `${-0.04 * fit}px`;
    const whole = g.measureText(word);
    const x = w / 2 - (whole.actualBoundingBoxRight - whole.actualBoundingBoxLeft) / 2;
    const y = h / 2 + (whole.actualBoundingBoxAscent - whole.actualBoundingBoxDescent) / 2;
    const prefixW = g.measureText(word.slice(0, pick)).width;
    const lx = x + prefixW;

    const { hole, stroke } = counterOf(word[pick] ?? 'Q', family, weight);
    const ax = ((hole.r - hole.l) / 2) * fit;
    const ay = ((hole.b - hole.t) / 2) * fit;
    const pad = stroke * fit * 0.42;
    const hx = ax + pad;
    const hy = ay + pad;

    mark = {
      font,
      size: fit,
      x,
      y,
      lx,
      cx: lx + ((hole.l + hole.r) / 2) * fit,
      cy: y + ((hole.t + hole.b) / 2) * fit,
      hx,
      hy,
      ax,
      ay
    };
    drawn = '';
    draw(k);
    wake();
  };

  const draw = progress => {
    if (!mark || !size.w) return;
    const { w, h, dpr } = size;
    const key = `${progress.toFixed(5)}|${w}|${h}|${colours.ground}|${colours.ink}|${colours.accent}`;
    if (key === drawn) return;
    drawn = key;

    const full = Math.hypot(w / 2 / (mark.ax * 0.92), h / 2 / (mark.ay * 0.92));
    const z = progress * 0.7 + smooth(progress) * 0.3;
    const s = full ** z;
    const m = smooth(clamp(progress * 1.25, 0, 1));
    const tx = mark.cx + (w / 2 - mark.cx) * m;
    const ty = mark.cy + (h / 2 - mark.cy) * m;

    g.setTransform(1, 0, 0, 1, 0, 0);
    g.clearRect(0, 0, cv.width, cv.height);
    if (progress >= 1) {
      if (risen) photo.style.opacity = '1';
      return;
    }

    g.setTransform(dpr, 0, 0, dpr, 0, 0);
    g.globalCompositeOperation = 'source-over';
    g.fillStyle = colours.ground;
    g.fillRect(0, 0, w, h);

    g.setTransform(dpr * s, 0, 0, dpr * s, dpr * (tx - mark.cx * s), dpr * (ty - mark.cy * s));
    g.globalCompositeOperation = 'destination-out';
    g.beginPath();
    g.ellipse(mark.cx, mark.cy, mark.hx, mark.hy, 0, 0, Math.PI * 2);
    g.fill();

    g.globalCompositeOperation = 'source-over';
    g.font = mark.font;
    g.letterSpacing = `${-0.04 * mark.size}px`;
    g.fillStyle = colours.ink;
    g.fillText(word, mark.x, mark.y);

    if (colours.accent && pick < word.length) {
      g.save();
      g.beginPath();
      g.rect(mark.lx - mark.size * 0.015, mark.y - mark.size * 1.2, mark.size * 2, mark.size * 2);
      g.clip();
      g.fillStyle = colours.accent;
      g.fillText(word, mark.x, mark.y);
      g.restore();
    }

    if (risen) photo.style.opacity = '1';
  };

  const wake = () => {
    if (running || !visible) return;
    running = true;
    then = performance.now();
    frame = requestAnimationFrame(tick);
  };

  function tick(now) {
    const dt = Math.min(0.05, (now - then) / 1000);
    then = now;
    const b = el.getBoundingClientRect();
    const target = clamp(-b.top / Math.max(1, b.height - window.innerHeight), 0, 1);
    p = reduced || Math.abs(target - p) > 0.5 ? target : p + (target - p) * (1 - Math.exp(-dt * 7));
    if (Math.abs(target - p) < 0.0002) p = target;
    k = clamp(p / 0.46, 0, 1);
    draw(k);

    const e = k * 0.6 + smooth(k) * 0.4;
    photo.style.transform = `translate3d(0, ${((1 - e) * window.innerHeight * 0.07).toFixed(1)}px, 0) scale(${(1.3 - 0.3 * e).toFixed(4)})`;
    if (hint) {
      hint.style.opacity = (0.72 * (1 - clamp(p / 0.05, 0, 1))).toFixed(3);
    }

    if (greeter) {
      const enter = smooth(clamp((p - 0.43) / 0.09, 0, 1));
      const exit = smooth(clamp((p - 0.73) / 0.09, 0, 1));
      const alpha = enter * (1 - exit);
      const figureY = (1 - enter) * 64 + exit * 48;
      const bubbleY = (1 - enter) * 28 - exit * 20;
      const scale = 0.96 + 0.04 * enter - 0.02 * exit;
      greeter.style.opacity = alpha.toFixed(3);
      greeter.style.setProperty('--greeter-figure-y', reduced ? '0px' : `${figureY.toFixed(1)}px`);
      greeter.style.setProperty('--greeter-bubble-y', reduced ? '0px' : `${bubbleY.toFixed(1)}px`);
      greeter.style.setProperty('--greeter-scale', reduced ? '1' : scale.toFixed(4));
      greeter.setAttribute('data-greeting', alpha > 0.05 ? 'active' : 'idle');
    }

    if (!landed && p > 0.85) {
      landed = true;
      outro?.setAttribute('data-arrived', 'true');
    } else if (landed && p < 0.81) {
      landed = false;
      outro?.setAttribute('data-arrived', 'false');
    }

    running = visible && p !== target;
    if (running) frame = requestAnimationFrame(tick);
  }

  const io = new IntersectionObserver(([entry]) => {
    visible = entry.isIntersecting;
    wake();
  });
  io.observe(el);

  recolour();
  const themed = new MutationObserver(recolour);
  themed.observe(document.documentElement, { attributes: true, attributeFilter: ['class', 'style', 'data-theme'] });
  const scheme = matchMedia('(prefers-color-scheme: dark)');
  scheme.addEventListener('change', recolour);
  const onReducedChange = () => {
    reduced = reducedQuery.matches;
    if (reduced) settle();
    wake();
  };
  reducedQuery.addEventListener('change', onReducedChange);

  window.addEventListener('scroll', wake, { passive: true });
  const ro = new ResizeObserver(() => measure());
  ro.observe(cv);
  document.fonts?.ready.then(measure);
  document.fonts?.addEventListener('loadingdone', measure);

  // Fallback timer in case animationend doesn't fire (e.g. background tab).
  const fallbackTimer = setTimeout(() => {
    if (!risen) settle();
  }, 1600);

  return () => {
    clearTimeout(fallbackTimer);
    cancelAnimationFrame(frame);
    window.removeEventListener('scroll', wake);
    io.disconnect();
    ro.disconnect();
    themed.disconnect();
    cv.removeEventListener('animationend', settle);
    scheme.removeEventListener('change', recolour);
    reducedQuery.removeEventListener('change', onReducedChange);
    document.fonts?.removeEventListener('loadingdone', measure);
  };
}
