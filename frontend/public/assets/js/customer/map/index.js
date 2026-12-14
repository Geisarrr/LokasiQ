import { areas } from '../../shared/areas.js';
export function init() {
  areas();
  const form = document.querySelector('[data-corridor-filter]');
  if (!form) return;
  const search = form.elements.search;
  const city = form.elements.city;
  const params = new URLSearchParams(location.search);
  const focusedArea = {
    tebet: 'Tebet',
    bintaro: 'Bintaro',
    margonda: 'Margonda'
  }[params.get('area')];
  if (focusedArea) search.value = focusedArea;
  if ([...city.options].some(option => option.value === params.get('city'))) city.value = params.get('city');
  const cards = [...document.querySelectorAll('[data-corridor-list] .cx-corridor')];
  function filter() {
    cards.forEach(card => {
      const text = card.textContent.toLocaleLowerCase('id');
      card.hidden = !text.includes(search.value.toLocaleLowerCase('id')) || city.value !== 'all' && !text.includes(city.value.toLocaleLowerCase('id'));
    });
    document.querySelector('[data-corridor-empty]').hidden = cards.some(card => !card.hidden);
  }
  form.addEventListener('submit', event => event.preventDefault());
  form.addEventListener('input', filter);
  form.addEventListener('reset', () => {
    search.value = '';
    city.value = 'all';
    filter();
  });
  filter();
}
