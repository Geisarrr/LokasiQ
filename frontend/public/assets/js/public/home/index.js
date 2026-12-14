import { initLandingNavigation } from '../../shared/landing-navigation.js';
import { initLandingMotion } from '../../shared/landing-motion.js';
(() => {
  const root = document.getElementById('lq-roundor'),
    scene = root.querySelector('.r-photo-scene'),
    photo = root.querySelector('.r-main-photo'),
    canvas = root.querySelector('.r-optics'),
    lens = root.querySelector('.r-lens'),
    modal = root.querySelector('.r-modal-layer'),
    nav = root.querySelector('.r-navigation'),
    pill = root.querySelector('.r-nav-pill');
  const saved = {};
  const state = {
    density: typeof saved.density === 'number' ? saved.density : 64,
    refraction: typeof saved.refraction === 'number' ? saved.refraction : 1.1,
    motion: typeof saved.motion === 'boolean' ? saved.motion : true
  };
  const reduced = matchMedia('(prefers-reduced-motion:reduce)'),
    reducedTransparency = matchMedia('(prefers-reduced-transparency:reduce)');
  let returnFocus = null,
    gl = null,
    program = null,
    tex = null,
    raf = 0,
    ready = false,
    visible = true,
    disposed = false,
    lastT = 0;
  const target = {
      x: 0,
      y: 0
    },
    spring = {
      x: 0,
      y: 0,
      vx: 0,
      vy: 0
    };
  let uniforms = {};
  root.querySelector('[data-same-photo]').src = photo.src;
  function persist() {}
  function navTo(a) {
    root.querySelectorAll('.r-navigation a').forEach(n => n.removeAttribute('aria-current'));
    a.setAttribute('aria-current', 'location');
    pill.style.width = a.offsetWidth + 'px';
    pill.style.transform = 'translateX(' + a.offsetLeft + 'px)';
  }
  navTo(nav.querySelector('a'));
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
  function controls() {
    root.style.setProperty('--glass-fill', String(state.density / 100));
    lens.style.setProperty('--glass-fill', String(state.density / 100));
    root.querySelector('[data-motion]').setAttribute('aria-pressed', String(state.motion));
    root.querySelector('[data-motion]').setAttribute('aria-label', state.motion ? 'Nonaktifkan respons gerak kaca' : 'Aktifkan respons gerak kaca');
    if (!state.motion || reduced.matches) {
      target.x = 0;
      target.y = 0;
    }
    schedule();
  }
  function frame(t) {
    raf = 0;
    if (disposed || !visible) return;
    const dt = Math.min((t - (lastT || t - 16)) / 1000, .032);
    lastT = t;
    const moving = state.motion && !reduced.matches;
    const tx = moving ? target.x : 0,
      ty = moving ? target.y : 0;
    spring.vx += (tx - spring.x) * 110 * dt;
    spring.vy += (ty - spring.y) * 110 * dt;
    spring.vx *= Math.exp(-19 * dt);
    spring.vy *= Math.exp(-19 * dt);
    spring.x += spring.vx * dt;
    spring.y += spring.vy * dt;
    if (Math.abs(tx - spring.x) < .0005 && Math.abs(spring.vx) < .0005) spring.x = tx;
    if (Math.abs(ty - spring.y) < .0005 && Math.abs(spring.vy) < .0005) spring.y = ty;
    lens.style.setProperty('--lens-x', (spring.x * 3.5).toFixed(3) + 'px');
    lens.style.setProperty('--lens-y', (spring.y * 2.5).toFixed(3) + 'px');
    scene.style.setProperty('--shine-x', 50 + spring.x * 45 + '%');
    scene.style.setProperty('--shine-y', 25 + spring.y * 35 + '%');
    draw();
    if (Math.abs(tx - spring.x) + Math.abs(ty - spring.y) + Math.abs(spring.vx) + Math.abs(spring.vy) > .002) schedule();else lastT = 0;
  }
  function schedule() {
    if (!raf && !disposed && visible) raf = requestAnimationFrame(frame);
  }
  scene.addEventListener('pointermove', e => {
    if (e.pointerType === 'touch' || !state.motion || reduced.matches) return;
    const b = scene.getBoundingClientRect();
    target.x = (e.clientX - b.left) / b.width * 2 - 1;
    target.y = (e.clientY - b.top) / b.height * 2 - 1;
    schedule();
  });
  scene.addEventListener('pointerleave', () => {
    target.x = 0;
    target.y = 0;
    schedule();
  });
  root.querySelector('[data-motion]').addEventListener('click', () => {
    state.motion = !state.motion;
    controls();
    persist();
  });
  function closeModal() {
    modal.hidden = true;
    root.querySelector('header').inert = false;
    root.querySelector('.landing-main').inert = false;
    root.querySelector('footer').inert = false;
    returnFocus?.focus();
  }
  const copy = {
    brief: ['Mulai dengan rencana Anda.', 'Ceritakan kebutuhan kedai dan area yang ingin Anda pertimbangkan.'],
    photo: ['Ruang yang terasa tepat.', 'Foto Anda menjadi acuan suasana visual. Ini adalah inspirasi ruang, bukan listing properti.'],
    area: ['Pahami karakter kawasannya.', 'Tinjau kandidat area dan alasan pemilihan berdasarkan kebutuhan kedai Anda.'],
    property: ['Bandingkan pilihannya.', 'Periksa informasi properti, biaya sewa, dan bukti yang tersedia dalam konteks rencana Anda.'],
    consultation: ['Diskusikan pertimbangannya.', 'Bahas hasil riset dan tanyakan hal yang perlu dipahami sebelum menentukan langkah selanjutnya.']
  };
  function openModal(type, trigger) {
    const c = copy[type] || copy.brief;
    returnFocus = trigger;
    root.querySelector('#r-dialog-title').textContent = c[0];
    root.querySelector('[data-dialog-copy]').textContent = c[1];
    const form = root.querySelector('.r-search');
    root.querySelector('[data-context]').textContent = form.elements.area.value + ' · ' + form.elements.concept.value;
    modal.hidden = false;
    root.querySelector('header').inert = true;
    root.querySelector('.landing-main').inert = true;
    root.querySelector('footer').inert = true;
    modal.querySelector('button').focus();
  }
  root.querySelectorAll('[data-modal]').forEach(b => b.addEventListener('click', () => openModal(b.dataset.modal, b)));
  root.querySelector('.r-search').addEventListener('submit', e => {
    e.preventDefault();
    location.href = '/paket?area=' + encodeURIComponent(root.querySelector('[name=area]').value);
  });
  root.querySelectorAll('[data-close]').forEach(b => b.addEventListener('click', closeModal));
  root.addEventListener('keydown', e => {
    if (modal.hidden) return;
    if (e.key === 'Escape') closeModal();
    if (e.key === 'Tab') {
      const f = [...modal.querySelectorAll('button,textarea')];
      if (e.shiftKey && document.activeElement === f[0]) {
        e.preventDefault();
        f.at(-1).focus();
      } else if (!e.shiftKey && document.activeElement === f.at(-1)) {
        e.preventDefault();
        f[0].focus();
      }
    }
  });
  const vertex = 'attribute vec2 a_pos; void main(){gl_Position=vec4(a_pos,0.,1.);}';
  const fragment = `precision highp float;
 uniform sampler2D u_photo;uniform vec2 u_size;uniform vec2 u_resolution;uniform float u_aspect;uniform vec4 u_rect;uniform vec2 u_pointer;uniform float u_density;uniform float u_strength;
 float sd(vec2 p,vec2 b,float r){vec2 q=abs(p)-b+r;return min(max(q.x,q.y),0.)+length(max(q,0.))-r;}
 vec2 imageUV(vec2 uv){float a=u_size.x/u_size.y;vec2 s=vec2(1.);if(u_aspect>a)s.x=a/u_aspect;else s.y=u_aspect/a;return clamp((uv-.5)*s+.5,vec2(.001),vec2(.999));}
 vec3 samplePhoto(vec2 uv){return texture2D(u_photo,imageUV(uv)).rgb;}
 void main(){vec2 pixel=gl_FragCoord.xy*u_size/u_resolution;vec2 uv=pixel/u_size;vec3 base=samplePhoto(uv);vec2 halfSize=u_rect.zw*.5;vec2 p=pixel-u_rect.xy-halfSize;float d=sd(p,halfSize,24.);float mask=1.-smoothstep(-.5,.8,d);if(mask>.001){float width=17.;float edge=1.-smoothstep(0.,width,-d);vec2 n=normalize(vec2(sd(p+vec2(.5,0.),halfSize,24.)-sd(p-vec2(.5,0.),halfSize,24.),sd(p+vec2(0.,.5),halfSize,24.)-sd(p-vec2(0.,.5),halfSize,24.))+vec2(.00001));vec2 shift=n*(pow(edge,1.5)*10.*u_strength)/u_size;vec2 center=(u_rect.xy+halfSize)/u_size;vec2 refracted=center+(uv-center)*.975-shift;vec2 blur=vec2(3.8)/u_size;vec3 c=samplePhoto(refracted)*.24;c+=samplePhoto(refracted+vec2(blur.x,0.))*.12;c+=samplePhoto(refracted-vec2(blur.x,0.))*.12;c+=samplePhoto(refracted+vec2(0.,blur.y))*.12;c+=samplePhoto(refracted-vec2(0.,blur.y))*.12;c+=samplePhoto(refracted+blur)*.07;c+=samplePhoto(refracted-blur)*.07;c+=samplePhoto(refracted+vec2(-blur.x,blur.y))*.07;c+=samplePhoto(refracted+vec2(blur.x,-blur.y))*.07;c=mix(c,vec3(.9686,.9569,.9373),u_density);vec2 light=normalize(vec2(-.6,.8)+u_pointer*.4);float spec=pow(max(dot(n,light),0.),5.);float rim=1.-smoothstep(0.,2.,abs(d+1.));c+=vec3(1.)*(spec*pow(edge,3.)*.18+rim*.23);c-=vec3(.12,.09,.06)*pow(edge,2.)*(1.-spec)*.35;float shine=pow(max(0.,1.-length((uv-center)*vec2(1.,1.4)-u_pointer*.06)*2.),3.);c+=vec3(1.)*shine*.035;base=mix(base,c,mask);}gl_FragColor=vec4(base,1.);}`;
  function shader(type, source) {
    const s = gl.createShader(type);
    gl.shaderSource(s, source);
    gl.compileShader(s);
    if (!gl.getShaderParameter(s, gl.COMPILE_STATUS)) throw Error('Shader unavailable');
    return s;
  }
  function init() {
    if (ready || disposed || reducedTransparency.matches) return;
    try {
      gl = canvas.getContext('webgl', {
        alpha: false,
        antialias: false,
        premultipliedAlpha: false,
        preserveDrawingBuffer: false
      });
      if (!gl) return;
      program = gl.createProgram();
      const vs = shader(gl.VERTEX_SHADER, vertex),
        fs = shader(gl.FRAGMENT_SHADER, fragment);
      gl.attachShader(program, vs);
      gl.attachShader(program, fs);
      gl.linkProgram(program);
      if (!gl.getProgramParameter(program, gl.LINK_STATUS)) throw Error('Renderer unavailable');
      gl.deleteShader(vs);
      gl.deleteShader(fs);
      gl.useProgram(program);
      const buffer = gl.createBuffer();
      gl.bindBuffer(gl.ARRAY_BUFFER, buffer);
      gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 1, -1, -1, 1, -1, 1, 1, -1, 1, 1]), gl.STATIC_DRAW);
      const pos = gl.getAttribLocation(program, 'a_pos');
      gl.enableVertexAttribArray(pos);
      gl.vertexAttribPointer(pos, 2, gl.FLOAT, false, 0, 0);
      tex = gl.createTexture();
      gl.bindTexture(gl.TEXTURE_2D, tex);
      gl.pixelStorei(gl.UNPACK_FLIP_Y_WEBGL, true);
      gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_S, gl.CLAMP_TO_EDGE);
      gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_T, gl.CLAMP_TO_EDGE);
      gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, gl.LINEAR);
      gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MAG_FILTER, gl.LINEAR);
      gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGB, gl.RGB, gl.UNSIGNED_BYTE, photo);
      for (const key of ['photo', 'size', 'resolution', 'aspect', 'rect', 'pointer', 'density', 'strength']) uniforms[key] = gl.getUniformLocation(program, 'u_' + key);
      ready = true;
      scene.dataset.optics = 'ready';
      resize();
    } catch (e) {
      ready = false;
      delete scene.dataset.optics;
      canvas.style.display = 'none';
    }
  }
  function draw() {
    if (!ready || !gl || disposed || !visible) return;
    const b = scene.getBoundingClientRect(),
      r = lens.getBoundingClientRect();
    if (b.width === 0 || b.height === 0) return;
    gl.useProgram(program);
    gl.uniform1i(uniforms.photo, 0);
    gl.uniform2f(uniforms.size, b.width, b.height);
    gl.uniform2f(uniforms.resolution, canvas.width, canvas.height);
    gl.uniform1f(uniforms.aspect, photo.naturalWidth / photo.naturalHeight);
    gl.uniform4f(uniforms.rect, r.left - b.left, b.bottom - r.bottom, r.width, r.height);
    gl.uniform2f(uniforms.pointer, spring.x, -spring.y);
    gl.uniform1f(uniforms.density, state.density / 100);
    gl.uniform1f(uniforms.strength, state.refraction);
    gl.drawArrays(gl.TRIANGLES, 0, 6);
  }
  function resize() {
    const b = scene.getBoundingClientRect();
    if (b.width < 1) return;
    const ratio = Math.min(devicePixelRatio || 1, 1.5);
    canvas.width = Math.round(b.width * ratio);
    canvas.height = Math.round(b.height * ratio);
    if (ready) {
      gl.viewport(0, 0, canvas.width, canvas.height);
      gl.uniform2f(uniforms.size, b.width, b.height);
      gl.viewport(0, 0, canvas.width, canvas.height);
    }
    const current = nav.querySelector('[aria-current]');
    if (current) navTo(current);
    schedule();
  }
  canvas.addEventListener('webglcontextlost', e => {
    e.preventDefault();
    ready = false;
    delete scene.dataset.optics;
    canvas.style.display = 'none';
  });
  canvas.addEventListener('webglcontextrestored', () => {
    gl = null;
    program = null;
    tex = null;
    canvas.style.display = '';
    init();
  });
  const observer = new ResizeObserver(resize);
  observer.observe(scene);
  observer.observe(nav);
  const intersection = new IntersectionObserver(entries => {
    visible = entries[0].isIntersecting;
    if (visible) schedule();else if (raf) {
      cancelAnimationFrame(raf);
      raf = 0;
    }
  }, {
    threshold: 0
  });
  intersection.observe(scene);
  document.addEventListener('visibilitychange', () => {
    if (document.hidden) {
      if (raf) cancelAnimationFrame(raf);
      raf = 0;
    } else schedule();
  });
  reduced.addEventListener('change', controls);
  document.fonts?.ready.then(resize);
  controls();
  if (photo.complete && photo.naturalWidth) init();else photo.addEventListener('load', init, {
    once: true
  });
  window.addEventListener('pagehide', () => {
    disposed = true;
    if (raf) cancelAnimationFrame(raf);
    observer.disconnect();
    intersection.disconnect();
    if (gl) {
      if (tex) gl.deleteTexture(tex);
      if (program) gl.deleteProgram(program);
      gl.getExtension('WEBGL_lose_context')?.loseContext();
    }
  }, {
    once: true
  });
})();
