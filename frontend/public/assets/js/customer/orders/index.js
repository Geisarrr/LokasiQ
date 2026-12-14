import { chat } from '../../shared/chat.js';
export function init() {
  chat();
  const buttons = [...document.querySelectorAll('[data-customer-filter]')];
  const cards = [...document.querySelectorAll('[data-customer-order]')];
  buttons.forEach(button => button.addEventListener('click', () => {
    const filter = button.dataset.customerFilter;
    buttons.forEach(item => item.setAttribute('aria-pressed', String(item.dataset.customerFilter === filter)));
    cards.forEach(card => card.hidden = filter !== 'all' && card.dataset.status !== filter);
    document.querySelector('[data-customer-filter-empty]').hidden = cards.some(card => !card.hidden);
  }));
}
