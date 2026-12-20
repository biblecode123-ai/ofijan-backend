import { test } from 'node:test';
import assert from 'node:assert/strict';
import { toAnswer } from './bridge.mjs';

test('letters and digits on their own are answers', () => {
  const a = toAnswer({ content: 'b!', user: { id: '7', displayId: 'hanna', nickname: 'Hanna' }, common: { createTime: '1766230000123' } });
  assert.deepEqual(a, { user_id: '7', unique_id: 'hanna', nickname: 'Hanna', comment: 'b!', at: 1766230000123 });
  assert.equal(toAnswer({ content: '3', user: { id: '8' } }).comment, '3');
});

test('ordinary chat is ignored', () => {
  assert.equal(toAnswer({ content: 'Abebe is here', user: { id: '1' } }), null);
  assert.equal(toAnswer({ content: '100', user: { id: '1' } }), null);
  assert.equal(toAnswer({ content: 'G', user: { id: '1' } }), null);
  assert.equal(toAnswer({ content: 'A', user: {} }), null);
});

test('legacy event shape and seconds timestamps', () => {
  const a = toAnswer({ comment: 'C', userId: '9', uniqueId: 'dawit', createTime: 1766230000 });
  assert.equal(a.user_id, '9');
  assert.equal(a.at, 1766230000000);
});
