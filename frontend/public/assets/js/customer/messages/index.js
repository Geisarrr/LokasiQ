import { chat } from '../../shared/chat.js';
import { support } from '../../shared/requests.js';
export function init() {
  chat();
  support();
}
