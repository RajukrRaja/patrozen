import test from 'node:test';
import assert from 'node:assert/strict';
import { revealReply, splitCharacters } from '../../public/js/chat-typewriter.js';

test('reveals exactly two characters per frame until the last character', async () => {
  const frames = [];
  const intervals = [];
  await revealReply('Hello', value => frames.push(value), {
    wait: async interval => intervals.push(interval),
  });
  assert.deepEqual(frames, ['He', 'Hell', 'Hello']);
  assert.deepEqual(intervals, [18, 18]);
});

test('preserves complete Hindi graphemes and emoji', async () => {
  const text = 'नमस्ते 👋🏽';
  const frames = [];
  const characters = splitCharacters(text);
  await revealReply(text, value => frames.push(value), {wait: async () => {}});
  assert.equal(frames.at(-1), text);
  assert.equal(frames[0], characters.slice(0, 2).join(''));
  assert.equal(characters.at(-1), '👋🏽');
});

test('shows the full answer immediately when animations are disabled', async () => {
  const frames = [];
  await revealReply('Hello', value => frames.push(value), {
    shouldSkip: () => true,
    wait: async () => assert.fail('Unexpected animation delay'),
  });
  assert.deepEqual(frames, ['Hello']);
});

test('show full reply completes an animation already in progress', async () => {
  const frames = [];
  let skip = false;
  await revealReply('Hello there!', value => frames.push(value), {
    shouldSkip: () => skip,
    wait: async () => { skip = true; },
  });
  assert.deepEqual(frames, ['He', 'Hello there!']);
});
