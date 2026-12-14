import EditorJS from '@editorjs/editorjs';
import Header from '@editorjs/header';
import List from '@editorjs/list';
import Quote from '@editorjs/quote';
import CodeTool from '@editorjs/code';
import Delimiter from '@editorjs/delimiter';
import Embed from '@editorjs/embed';
import ImageTool from '@editorjs/image';

async function uploadMedia(file, config) {
    const body = new FormData();
    body.append('file', file);
    body.append('upload_session', config.uploadSession);
    if (config.postId) body.append('post_id', config.postId);
    const response = await fetch(config.mediaUrl, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': config.csrf, Accept: 'application/json' },
        body,
    });
    const data = await response.json();
    if (!response.ok || data.success !== 1) throw new Error(data.message || 'Media upload failed.');
    return data;
}

class VideoTool {
    static get toolbox() { return { title: 'Video', icon: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="m16 13 5 3V8l-5 3"/><rect x="3" y="5" width="13" height="14" rx="2"/></svg>' }; }
    constructor({ data, config }) { this.data = data || {}; this.config = config; }
    render() {
        const root = document.createElement('div');
        root.className = 'post-tool-card';
        root.innerHTML = `<label class="post-tool-label">Video URL or upload</label><input class="post-tool-input" type="url" placeholder="https://youtube.com/... or uploaded video URL"><label class="post-tool-label">MP4 / WebM</label><input class="post-tool-file" data-video-file type="file" accept="video/mp4,video/webm"><label class="post-tool-label">Poster image (optional)</label><input class="post-tool-file" data-poster-file type="file" accept="image/*"><p class="post-tool-status" role="status"></p><div class="post-tool-preview"></div>`;
        const url = root.querySelector('input[type=url]');
        const file = root.querySelector('[data-video-file]');
        const poster = root.querySelector('[data-poster-file]');
        const status = root.querySelector('[role=status]');
        const preview = root.querySelector('.post-tool-preview');
        url.value = this.data.url || '';
        const renderPreview = () => { preview.innerHTML = this.data.url ? `<video controls preload="metadata" src="${this.data.url}" ${this.data.poster ? `poster="${this.data.poster}"` : ''}></video>` : ''; };
        url.addEventListener('input', () => { this.data = { url: url.value, source: 'embed' }; renderPreview(); });
        file.addEventListener('change', async () => {
            if (!file.files[0]) return;
            status.textContent = 'Uploading video…';
            try {
                const result = await uploadMedia(file.files[0], this.config);
                this.data = { url: result.file.url, mediaId: result.file.mediaId, source: 'upload' };
                url.value = result.file.url;
                status.textContent = 'Video uploaded.';
                renderPreview();
            } catch (error) { status.textContent = error.message; }
        });
        poster.addEventListener('change', async () => {
            if (!poster.files[0]) return;
            status.textContent = 'Uploading poster…';
            try {
                const result = await uploadMedia(poster.files[0], this.config);
                this.data.poster = result.file.url;
                this.data.posterMediaId = result.file.mediaId;
                status.textContent = 'Poster uploaded.';
                renderPreview();
            } catch (error) { status.textContent = error.message; }
        });
        renderPreview();
        return root;
    }
    save() { return this.data; }
}

class GalleryTool {
    static get toolbox() { return { title: 'Gallery', icon: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-5-5L5 21"/></svg>' }; }
    constructor({ data, config }) { this.data = { items: data?.items || [] }; this.config = config; }
    render() {
        const root = document.createElement('div');
        root.className = 'post-tool-card';
        root.innerHTML = `<label class="post-tool-label">Gallery images</label><input class="post-tool-file" type="file" accept="image/*" multiple><p class="post-tool-status" role="status"></p><div class="post-gallery-preview"></div>`;
        const input = root.querySelector('input');
        const status = root.querySelector('[role=status]');
        const preview = root.querySelector('.post-gallery-preview');
        const draw = () => {
            preview.innerHTML = '';
            this.data.items.forEach((item, index) => {
                const figure = document.createElement('figure');
                figure.innerHTML = `<img src="${item.url}" alt=""><button type="button" aria-label="Remove image">×</button>`;
                figure.querySelector('button').addEventListener('click', () => { this.data.items.splice(index, 1); draw(); });
                preview.appendChild(figure);
            });
        };
        input.addEventListener('change', async () => {
            status.textContent = `Uploading ${input.files.length} image(s)…`;
            try {
                for (const file of input.files) {
                    const result = await uploadMedia(file, this.config);
                    this.data.items.push({ url: result.file.url, mediaId: result.file.mediaId, caption: '' });
                }
                status.textContent = 'Gallery uploaded.';
                draw();
            } catch (error) { status.textContent = error.message; }
        });
        draw();
        return root;
    }
    save() { return this.data; }
}

class LinkBlock {
    static get toolbox() { return { title: 'Link', icon: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M10 13a5 5 0 0 0 7.5.5l2-2a5 5 0 0 0-7-7l-1 1"/><path d="M14 11a5 5 0 0 0-7.5-.5l-2 2a5 5 0 0 0 7 7l1-1"/></svg>' }; }
    constructor({ data }) { this.data = data || {}; }
    render() {
        const root = document.createElement('div');
        root.className = 'post-tool-card post-tool-grid';
        root.innerHTML = '<input class="post-tool-input" type="text" placeholder="Link title"><input class="post-tool-input" type="url" placeholder="https://…">';
        const [title, url] = root.querySelectorAll('input');
        title.value = this.data.title || ''; url.value = this.data.url || '';
        title.addEventListener('input', () => { this.data.title = title.value; });
        url.addEventListener('input', () => { this.data.url = url.value; });
        return root;
    }
    save() { return this.data; }
}

export function initPostEditor() {
    const holder = document.getElementById('post-editor');
    const config = window.postEditorConfig;
    if (!holder || !config) return;

    const form = document.getElementById('post-form');
    const blocksInput = document.getElementById('blocks');
    const tagsInput = document.getElementById('tags');
    const tagsField = document.getElementById('tags-field');
    const saveState = document.getElementById('save-state');
    const localKey = `post-draft:${config.postId || 'new'}`;
    let initialData = config.data;
    if (!config.postId) {
        try { initialData = JSON.parse(localStorage.getItem(localKey))?.blocks || initialData; } catch {}
    }

    const toolConfig = { uploadSession: config.uploadSession, postId: config.postId, mediaUrl: config.mediaUrl, csrf: config.csrf };
    const editor = new EditorJS({
        holder: 'post-editor',
        data: initialData,
        placeholder: 'Start writing, or press + to add media…',
        autofocus: !config.postId,
        tools: {
            header: { class: Header, inlineToolbar: true, config: { levels: [2, 3, 4], defaultLevel: 2 } },
            list: { class: List, inlineToolbar: true },
            quote: { class: Quote, inlineToolbar: true },
            code: CodeTool,
            delimiter: Delimiter,
            embed: { class: Embed, config: { services: { youtube: true, vimeo: true } } },
            image: { class: ImageTool, config: { uploader: { uploadByFile: (file) => uploadMedia(file, toolConfig) } } },
            video: { class: VideoTool, config: toolConfig },
            gallery: { class: GalleryTool, config: toolConfig },
            linkTool: LinkBlock,
        },
        onChange: () => scheduleSave(),
    });

    let timer;
    const persist = async (autosave = false) => {
        const output = await editor.save();
        blocksInput.value = JSON.stringify(output);
        tagsInput.value = JSON.stringify(tagsField.value.split(',').map((tag) => tag.trim()).filter(Boolean));
        localStorage.setItem(localKey, JSON.stringify({ blocks: output, savedAt: Date.now() }));
        if (!autosave || !config.autosaveUrl) return;
        saveState.textContent = 'Saving…';
        try {
            const response = await fetch(config.autosaveUrl, {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': config.csrf, Accept: 'application/json' },
                body: JSON.stringify({ title: form.title.value, excerpt: form.excerpt.value, blocks: output, tags: JSON.parse(tagsInput.value) }),
            });
            if (!response.ok) throw new Error();
            saveState.textContent = 'Saved';
        } catch { saveState.textContent = 'Autosave failed'; }
    };
    const scheduleSave = () => { clearTimeout(timer); saveState.textContent = 'Unsaved changes'; timer = setTimeout(() => persist(Boolean(config.postId)), 1200); };
    form.addEventListener('input', scheduleSave);
    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        await persist(false);
        localStorage.removeItem(localKey);
        form.submit();
    });
    editor.isReady.then(() => persist(false));
}

