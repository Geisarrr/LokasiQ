import { notify, confirmDialog, initTabs, initFilters } from './shared/ui.js';
import { read, update } from './shared/store.js';
import { initMotion } from './shared/motion.js';
import { initLandingNavigation } from './shared/landing-navigation.js';
initMotion();
initTabs();
initFilters();
document.querySelectorAll('[data-theme-toggle]').forEach(b => b.addEventListener('click', () => {
  const theme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
  document.documentElement.dataset.theme = theme;
  try {
    localStorage.setItem('lq-theme', theme);
  } catch {}
  b.setAttribute('aria-label', 'Ganti ke tema ' + (theme === 'dark' ? 'terang' : 'gelap'));
}));
const landingHeader = ['customer', 'partner'].includes(document.body.dataset.role)
  ? document.querySelector('.lq-landing-header')
  : null;
if (landingHeader) {
  initLandingNavigation({
    root: document.body,
    header: landingHeader,
    menu: landingHeader.querySelector('.lq-landing-menu'),
    brand: landingHeader.querySelector('.lq-landing-brand'),
    actions: landingHeader.querySelector('.lq-landing-actions'),
    toggle: landingHeader.querySelector('.lq-landing-toggle')
  });
}
const navToggle = landingHeader ? null : document.querySelector('[data-nav-toggle]');
navToggle?.addEventListener('click', () => {
  const nav = document.getElementById(navToggle.getAttribute('aria-controls'));
  const open = !nav.classList.contains('open');
  nav.classList.toggle('open', open);
  navToggle.setAttribute('aria-expanded', String(open));
  if (open) nav.querySelector('a,button')?.focus();
});
function closeNavigation() {
  const openNavigation = document.querySelector('#workspace-nav.open,#web-nav.open');
  if (!openNavigation) return;
  openNavigation.classList.remove('open');
  navToggle?.setAttribute('aria-expanded', 'false');
  navToggle?.focus();
}
document.querySelector('[data-nav-close]')?.addEventListener('click', closeNavigation);
document.addEventListener('keydown', e => {
  if (e.key === 'Escape') {
    closeNavigation();
  }
});
document.querySelectorAll('[data-password-toggle]').forEach(b => b.addEventListener('click', () => {
  const input = document.getElementById(b.dataset.passwordToggle);
  input.type = input.type === 'password' ? 'text' : 'password';
  b.setAttribute('aria-label', input.type === 'password' ? 'Tampilkan kata sandi' : 'Sembunyikan kata sandi');
}));
document.querySelectorAll('[data-action=notifications]').forEach(b => b.addEventListener('click', () => confirmDialog({
  title: 'Perlu perhatian Anda',
  description: 'Data contoh: Ruang Seduh menunggu pilihan area. Jadwal konsultasi Kopi Sela terkonfirmasi pada 27 Oktober 2026, 10.00 WIB.',
  confirm: 'Saya mengerti'
})));
document.querySelectorAll('[data-print]').forEach(b => b.addEventListener('click', () => window.print()));
document.querySelectorAll('[data-go]').forEach(b => b.addEventListener('click', () => {
  location.href = b.dataset.go;
}));
document.querySelectorAll('[data-local-form]').forEach(form => form.addEventListener('submit', e => {
  e.preventDefault();
  if (!form.reportValidity()) return;
  update(s => {
    s.settings = Object.fromEntries(new FormData(form));
  });
  notify('Konfigurasi contoh tersimpan di browser ini.');
}));
document.querySelectorAll('[data-info]').forEach(b => b.addEventListener('click', () => confirmDialog({
  title: b.dataset.info,
  description: b.dataset.description || 'Detail contoh untuk pratinjau frontend. Sumber dan data nyata akan dihubungkan pada tahap backend.',
  confirm: 'Tutup detail'
})));
document.querySelectorAll('[data-open-map]').forEach(b => b.addEventListener('click', () => {
  const box = b.closest('.map-panel');
  const iframe = document.createElement('iframe');
  iframe.title = 'Peta konteks area Tebet dari OpenStreetMap';
  iframe.loading = 'lazy';
  iframe.referrerPolicy = 'no-referrer';
  iframe.src = 'https://www.openstreetmap.org/export/embed.html?bbox=106.839%2C-6.241%2C106.865%2C-6.219&layer=mapnik&marker=-6.2307%2C106.8521';
  box.replaceChildren(iframe);
  const label = document.createElement('span');
  label.className = 'map-label';
  label.textContent = 'Konteks geografis · zona rekomendasi bersifat ilustratif';
  box.append(label);
}));
document.querySelectorAll('[data-catalog-action]').forEach(b => b.addEventListener('click', async () => {
  const result = await confirmDialog({
    title: b.dataset.catalogAction,
    description: 'Perubahan ini disimpan sebagai contoh di browser ini. Snapshot pesanan lama tetap terpisah.',
    confirm: 'Simpan contoh',
    fields: [{
      name: 'name',
      label: 'Nama',
      value: b.dataset.name || ''
    }, {
      name: 'source',
      label: 'Sumber / catatan',
      type: 'textarea'
    }]
  });
  if (result) {
    update(s => {
      s.catalogEdits ??= [];
      s.catalogEdits.push({
        ...result,
        kind: b.dataset.catalogAction
      });
    });
    const history = document.querySelector('[data-catalog-result]');
    if (history) {
      history.hidden = false;
      history.textContent = result.name + ' — ' + result.source + ' · tersimpan dalam pratinjau.';
    }
    notify('Perubahan contoh tersimpan.');
  }
}));
const page = document.body.dataset.page;
const [first, second] = page.split('.');
const role = second ? first : 'public',
  name = second || first;
if (page !== 'home') import('./' + role + '/' + name + '/index.js').then(module => module.init?.()).catch(error => console.error('Halaman belum berhasil diinisialisasi:', page, error));
export { notify, confirmDialog, read, update };
