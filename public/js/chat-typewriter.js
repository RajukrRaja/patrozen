export function splitCharacters(text) {
  const value = String(text);
  if (typeof Intl.Segmenter === 'function') {
    return Array.from(new Intl.Segmenter(undefined, {granularity:'grapheme'}).segment(value), item => item.segment);
  }
  return Array.from(value);
}

export async function revealReply(text, render, {
  shouldSkip = () => false,
  wait = milliseconds => new Promise(resolve => setTimeout(resolve, milliseconds)),
  interval = 18
} = {}) {
  const characters = splitCharacters(text);
  let visible = '';

  if (shouldSkip()) {
    render(text);
    return;
  }

  for (let index = 0; index < characters.length; index += 2) {
    if (shouldSkip()) {
      render(text);
      return;
    }

    visible += characters.slice(index, index + 2).join('');
    render(visible);

    if (index + 2 < characters.length) {
      await wait(interval);
    }
  }
}
