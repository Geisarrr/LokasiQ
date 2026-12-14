const key = 'lokasiq-frontend-preview-v1';
const defaults = {
  areas: [],
  offers: {},
  weights: [40, 30, 20, 10],
  messages: {},
  requests: [],
  profiles: {},
  draft: {},
  published: false,
  refunds: {}
};
let memory = structuredClone(defaults);
export function read() {
  try {
    const parsed = JSON.parse(localStorage.getItem(key) || 'null');
    if (parsed && typeof parsed === 'object') memory = {
      ...defaults,
      ...parsed
    };
  } catch {}
  return structuredClone(memory);
}
export function update(change) {
  const next = read();
  change(next);
  memory = next;
  try {
    localStorage.setItem(key, JSON.stringify(next));
  } catch {}
  window.dispatchEvent(new CustomEvent('lq:state', {
    detail: structuredClone(next)
  }));
  return next;
}
export function reset() {
  memory = structuredClone(defaults);
  try {
    localStorage.removeItem(key);
  } catch {}
  window.dispatchEvent(new CustomEvent('lq:state', {
    detail: read()
  }));
}
