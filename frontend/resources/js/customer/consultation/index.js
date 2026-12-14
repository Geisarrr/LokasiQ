import { read, update } from '../../shared/store.js';
import { confirmDialog, notify } from '../../shared/ui.js';
export function init() {
  const form = document.querySelector('[data-consultation-form]');
  if (!form) return;
  const order = document.body.dataset.order;
  const saved = read().scheduleProposals?.[order];
  if (saved) {
    form.elements.date.value = saved.date;
    form.elements.time.value = saved.time;
    form.elements.note.value = saved.note || '';
  }
  let [year, month] = form.elements.date.value.split('-').map(Number);
  month -= 1;
  const grid = form.querySelector('[data-calendar-grid]');
  const dateLabel = form.querySelector('[data-session-date-label]');
  const result = form.querySelector('[data-consultation-result]');
  const earliest = '2026-10-26';
  function labels() {
    const date = new Date(`${form.elements.date.value}T12:00:00+07:00`);
    dateLabel.textContent = date.toLocaleDateString('id-ID', {
      day: 'numeric',
      month: 'long',
      year: 'numeric',
      timeZone: 'Asia/Jakarta'
    });
    form.querySelector('[data-session-time-label]').textContent = `${form.elements.time.value.replace(':', '.')} WIB · 30 menit`;
    form.querySelectorAll('[data-session-time]').forEach(button => button.setAttribute('aria-pressed', String(button.dataset.sessionTime === form.elements.time.value)));
  }
  function calendar() {
    grid.replaceChildren();
    form.querySelector('[data-calendar-month]').textContent = new Date(year, month, 1).toLocaleDateString('id-ID', {
      month: 'long',
      year: 'numeric'
    });
    for (const weekday of ['SEN', 'SEL', 'RAB', 'KAM', 'JUM', 'SAB', 'MIN']) {
      const span = document.createElement('span');
      span.textContent = weekday;
      grid.append(span);
    }
    const offset = (new Date(year, month, 1).getDay() + 6) % 7;
    for (let i = 0; i < offset; i++) grid.append(document.createElement('span'));
    for (let day = 1; day <= new Date(year, month + 1, 0).getDate(); day++) {
      const value = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
      const button = document.createElement('button');
      button.type = 'button';
      button.textContent = day;
      button.disabled = value < earliest || new Date(year, month, day).getDay() === 0;
      button.setAttribute('aria-label', `${day} ${form.querySelector('[data-calendar-month]').textContent}`);
      button.setAttribute('aria-pressed', String(form.elements.date.value === value));
      button.addEventListener('click', () => {
        form.elements.date.value = value;
        calendar();
        labels();
      });
      grid.append(button);
    }
    form.querySelector('[data-calendar-prev]').disabled = year === 2026 && month <= 9;
    form.querySelector('[data-calendar-next]').disabled = year === 2026 && month >= 11;
  }
  form.querySelector('[data-calendar-prev]').addEventListener('click', () => {
    month--;
    if (month < 0) {
      month = 11;
      year--;
    }
    calendar();
  });
  form.querySelector('[data-calendar-next]').addEventListener('click', () => {
    month++;
    if (month > 11) {
      month = 0;
      year++;
    }
    calendar();
  });
  form.querySelectorAll('[data-session-time]').forEach(button => button.addEventListener('click', () => {
    form.elements.time.value = button.dataset.sessionTime;
    labels();
  }));
  form.addEventListener('submit', async event => {
    event.preventDefault();
    if (!form.reportValidity()) return;
    const proposedAt = new Date(`${form.elements.date.value}T${form.elements.time.value}:00+07:00`).getTime();
    if (proposedAt <= Date.now()) {
      result.hidden = false;
      result.textContent = 'Pilih tanggal dan waktu usulan yang belum lewat.';
      return;
    }
    const shortNotice = startWithin24Hours();
    function startWithin24Hours() {
      return new Date('2026-10-27T10:00:00+07:00').getTime() - Date.now() < 24 * 60 * 60 * 1000;
    }
    const ok = await confirmDialog({
      title: 'Simpan usulan waktu konsultasi?',
      description: `${dateLabel.textContent}, ${form.elements.time.value} WIB. Jadwal yang sudah terkonfirmasi tidak berubah. Hak reschedule belum terpakai.${shortNotice ? ' Pemberitahuan kurang dari 24 jam sebelum sesi contoh perlu peninjauan pengecualian.' : ''}`,
      confirm: 'Simpan usulan'
    });
    if (!ok) return;
    update(state => {
      state.scheduleProposals ??= {};
      state.scheduleProposals[order] = {
        date: form.elements.date.value,
        time: form.elements.time.value,
        note: form.elements.note.value,
        status: 'Menunggu kesepakatan'
      };
    });
    result.hidden = false;
    result.textContent = 'Usulan tersimpan: menunggu kesepakatan pelanggan–mitra dan koordinasi admin. Jadwal contoh yang terkonfirmasi tetap 27 Okt, 10.00 WIB.';
    notify('Usulan waktu contoh tersimpan.');
  });
  calendar();
  labels();
}
