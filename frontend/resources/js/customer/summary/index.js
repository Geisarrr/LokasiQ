import { read, update } from '../../shared/store.js';
import { surveyChecklist } from '../shared.js';
export function init() {
  surveyChecklist();
  const buttons = [...document.querySelectorAll('[data-summary-rating]')];
  const result = document.querySelector('[data-rating-result]');
  const order = document.body.dataset.order;
  function render(value) {
    buttons.forEach(button => button.setAttribute('aria-pressed', String(Number(button.dataset.summaryRating) === value)));
    if (value) result.textContent = `Penilaian format demo: ${value}/5. Disimpan lokal, bukan ulasan sesi yang telah berlangsung.`;
  }
  buttons.forEach(button => button.addEventListener('click', () => {
    const value = Number(button.dataset.summaryRating);
    update(state => {
      state.summaryRatings ??= {};
      state.summaryRatings[order] = value;
    });
    render(value);
  }));
  render(read().summaryRatings?.[order]);
}
