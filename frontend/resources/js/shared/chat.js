import { read, update } from './store.js';
export function chat(audience = 'customer-admin') {
  const scope = document.querySelector('[data-chat="' + audience + '"]');
  const form = scope?.querySelector('[data-message-form]');
  if (!form) return;
  const key = document.body.dataset.order + '-' + audience,
    thread = scope.querySelector('[data-message-thread]');
  function append(message) {
    const item = document.createElement('div');
    item.className = 'message own';
    const author = document.createElement('small');
    author.textContent = message.author + ' · contoh lokal';
    const text = document.createElement('p');
    text.textContent = message.text;
    item.append(author, text);
    thread.append(item);
  }
  for (const message of read().messages[key] || []) append(message);
  form.addEventListener('submit', e => {
    e.preventDefault();
    const input = form.querySelector('textarea');
    const text = input.value.trim();
    if (!text) return;
    const message = {
      text,
      author: document.body.dataset.role === 'partner' ? 'Raka Pradana' : document.body.dataset.role === 'admin' ? 'Dimas Pratama' : 'Nara Aditya'
    };
    update(s => {
      s.messages[key] ??= [];
      s.messages[key].push(message);
    });
    append(message);
    input.value = '';
    thread.scrollTop = thread.scrollHeight;
  });
}
