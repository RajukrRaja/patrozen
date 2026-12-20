import { CrepeBuilder } from '@milkdown/crepe/builder';
import { blockEdit } from '@milkdown/crepe/feature/block-edit';
import { codeMirror } from '@milkdown/crepe/feature/code-mirror';
import { cursor } from '@milkdown/crepe/feature/cursor';
import { imageBlock } from '@milkdown/crepe/feature/image-block';
import { linkTooltip } from '@milkdown/crepe/feature/link-tooltip';
import { listItem } from '@milkdown/crepe/feature/list-item';
import { placeholder } from '@milkdown/crepe/feature/placeholder';
import { table } from '@milkdown/crepe/feature/table';
import { toolbar } from '@milkdown/crepe/feature/toolbar';
import { topBar } from '@milkdown/crepe/feature/top-bar';
import { languages } from '@codemirror/language-data';
import '@milkdown/crepe/theme/common/style.css';
import '@milkdown/crepe/theme/frame.css';
import '../../public/css/blog-editor.css';

const form = document.getElementById('blog-editor-form');
const source = document.getElementById('blog-body');
const mount = document.getElementById('blog-visual-editor');
const modes = document.getElementById('blog-editor-modes');
const surface = document.getElementById('blog-editor-surface');
const message = document.getElementById('blog-editor-message');
const expand = document.getElementById('blog-expand');
let editor;
let visual = false;
let uploads = 0;

function notify(text = '', error = false) {
    message.textContent = text;
    message.classList.toggle('is-error', error);
}

function updateSource(markdown) {
    if (source.value !== markdown) {
        source.value = markdown;
        source.dispatchEvent(new Event('input', { bubbles: true }));
    }
}

function sync() {
    if (visual) updateSource(editor.getMarkdown());
}

function setMode(next) {
    if (uploads) {
        notify('Wait for the image upload to finish.', true);
        return;
    }
    if (next === 'source') sync();
    else if (!visual) editor.setMarkdown(source.value, { addToHistory: false });
    visual = next === 'visual';
    mount.hidden = !visual;
    source.hidden = visual;
    source.required = !visual;
    modes.querySelectorAll('[data-mode]').forEach(button => {
        button.setAttribute('aria-pressed', String(button.dataset.mode === next));
    });
    notify();
}

async function uploadImage(file) {
    if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > 4 * 1024 * 1024) {
        notify('Select a JPG, PNG or WebP image up to 4 MB.', true);
        throw new Error('Invalid image');
    }
    uploads++;
    notify('Uploading image…');
    try {
        const data = new FormData();
        data.append('image', file);
        const response = await fetch(surface.dataset.uploadUrl, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { Accept: 'application/json', 'X-CSRF-TOKEN': form.querySelector('[name="_token"]').value },
            body: data,
        });
        const result = await response.json();
        if (!response.ok || typeof result.url !== 'string') throw new Error('Upload failed');
        const url = new URL(result.url, window.location.origin);
        if (url.origin !== window.location.origin || !['http:', 'https:'].includes(url.protocol)) throw new Error('Invalid image URL');
        notify('Image uploaded');
        return url.href;
    } catch (error) {
        notify('Image upload failed. Try again.', true);
        throw error;
    } finally {
        uploads--;
    }
}

function setExpanded(value) {
    surface.closest('.blog-editor-content').classList.toggle('blog-editor-expanded', value);
    document.documentElement.classList.toggle('blog-editor-lock', value);
    expand.setAttribute('aria-pressed', String(value));
    expand.setAttribute('aria-label', value ? 'Exit expanded editor' : 'Expand editor');
    expand.title = value ? 'Exit expanded editor' : 'Expand editor';
}

async function initialize() {
    if (!form || !source || !mount || !modes || !surface || !message || !expand) return;
    try {
        editor = new CrepeBuilder({
            root: mount,
            defaultValue: source.value,
            preserveSource: true,
            ariaLabelledBy: 'blog-body-label',
            tabIndent: false,
        })
            .addFeature(cursor)
            .addFeature(listItem)
            .addFeature(linkTooltip)
            .addFeature(imageBlock, { onUpload: uploadImage, resizable: false })
            .addFeature(blockEdit)
            .addFeature(placeholder, { text: 'Write your article…' })
            .addFeature(codeMirror, { languages: [...languages] })
            .addFeature(table)
            .addFeature(toolbar)
            .addFeature(topBar);
        editor.on(listener => listener.markdownUpdated((_, markdown) => {
            if (visual) updateSource(markdown);
        }));
        await editor.create();
        setMode('visual');
        modes.hidden = false;
    } catch (error) {
        visual = false;
        source.hidden = false;
        source.required = true;
        mount.hidden = true;
        notify('Visual editor unavailable. Markdown editing is available.', true);
        try { await editor?.destroy(); } catch { /* textarea stays usable */ }
        return;
    }
    modes.addEventListener('click', event => {
        const button = event.target.closest('button[data-mode]');
        if (!button || button.getAttribute('aria-pressed') === 'true') return;
        try { setMode(button.dataset.mode); } catch {
            notify('Could not switch editing mode. Your content is still available.', true);
        }
    });
    expand.addEventListener('click', () => setExpanded(expand.getAttribute('aria-pressed') !== 'true'));
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && expand.getAttribute('aria-pressed') === 'true') setExpanded(false);
    });
    form.addEventListener('submit', event => {
        if (uploads) {
            event.preventDefault();
            notify('Wait for the image upload to finish.', true);
            return;
        }
        try { sync(); } catch {
            event.preventDefault();
            notify('Could not read the editor. Please try switching to Markdown.', true);
            return;
        }
        if (!source.value.trim() || source.value.length > 100000) {
            event.preventDefault();
            setMode('source');
            notify(!source.value.trim() ? 'Article body is required.' : 'Keep the body below 100,000 characters.', true);
            source.focus();
        }
    });
}
initialize();
