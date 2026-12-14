import { read } from '../../shared/store.js';
export function init() {
  const scope = document.querySelector('[data-session-countdown]');
  if (!scope) return;
  const order = document.body.dataset.order;
  const proposal = read().scheduleProposals?.[order];
  if (proposal?.note) document.querySelector('[data-saved-agenda]').textContent = proposal.note + ' · agenda pada usulan yang menunggu kesepakatan.';
  const start = new Date(scope.dataset.start).getTime();
  function tick() {
    const remaining = Math.max(0, Math.floor((start - Date.now()) / 1000));
    const values = {
      days: Math.floor(remaining / 86400),
      hours: Math.floor(remaining / 3600) % 24,
      minutes: Math.floor(remaining / 60) % 60,
      seconds: remaining % 60
    };
    for (const [key, value] of Object.entries(values)) scope.querySelector(`[data-unit="${key}"]`).textContent = String(value).padStart(2, '0');
    if (!remaining) document.querySelector('[data-countdown-status]').textContent = 'Waktu jadwal contoh telah tercapai. Tautan pertemuan aktual belum tersedia pada demo.';
  }
  tick();
  const timer = setInterval(tick, 1000);
  window.addEventListener('pagehide', () => clearInterval(timer), {
    once: true
  });
  document.querySelector('[data-download-calendar]').addEventListener('click', () => {
    const ics = ['BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//LokasiQ//Frontend Preview//ID', 'BEGIN:VEVENT', 'UID:lokasiq-preview-103@lokasiq.test', 'DTSTAMP:20261026T000000Z', 'DTSTART:20261027T030000Z', 'DTEND:20261027T033000Z', 'SUMMARY:LokasiQ - konsultasi contoh Kopi Sela', 'DESCRIPTION:Jadwal fixture untuk pratinjau. Tautan pertemuan belum tersedia.', 'END:VEVENT', 'END:VCALENDAR', ''].join('\r\n');
    const url = URL.createObjectURL(new Blob([ics], {
      type: 'text/calendar;charset=utf-8'
    }));
    const link = document.createElement('a');
    link.href = url;
    link.download = 'lokasiq-103-jadwal-contoh.ics';
    link.click();
    setTimeout(() => URL.revokeObjectURL(url), 1000);
  });
}
