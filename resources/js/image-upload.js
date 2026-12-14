const imageExtension = /\.(?:jpe?g|png|bmp|gif|webp)$/i;

for (const field of document.querySelectorAll('[data-image-upload]')) {
    const input = field.querySelector('input');
    const previews = field.querySelector('[data-upload-previews]');
    const status = field.querySelector('[data-upload-status]');
    const clear = field.querySelector('[data-upload-clear]');
    const template = field.querySelector('template');
    const maxMb = Number(field.dataset.maxMb);
    const acceptedTypes = new Set([...input.accept.split(','), 'image/x-ms-bmp', 'image/pjpeg']);
    const pendingUrls = new Set();

    function release(url) {
        if (pendingUrls.delete(url)) URL.revokeObjectURL(url);
    }

    function renderSelection() {
        pendingUrls.forEach(release);
        previews.replaceChildren();
        input.setCustomValidity('');
        input.removeAttribute('aria-invalid');

        const files = Array.from(input.files);
        clear.hidden = files.length === 0;
        status.textContent = files.length > 0
            ? `${files.length} ${files.length === 1 ? 'image' : 'images'} selected.`
            : '';

        function showError(caption, message) {
            caption.append(` — ${message}`);
            input.setCustomValidity(message);
            input.setAttribute('aria-invalid', 'true');
            status.textContent = 'Review the image errors below before saving.';
        }

        for (const file of files) {
            const preview = template.content.cloneNode(true);
            const image = preview.querySelector('img');
            const caption = preview.querySelector('figcaption');
            caption.textContent = file.name;

            const hasGenericType = !file.type || file.type === 'application/octet-stream';
            const isSupported = hasGenericType ? imageExtension.test(file.name) : acceptedTypes.has(file.type);

            if (file.size > maxMb * 1024 * 1024) {
                showError(caption, `Image exceeds ${maxMb} MB.`);
            } else if (!isSupported) {
                showError(caption, 'Choose a supported image format.');
            } else {
                const url = URL.createObjectURL(file);
                pendingUrls.add(url);

                image.onload = () => {
                    if (!pendingUrls.has(url)) return;
                    image.hidden = false;
                    release(url);
                };
                image.onerror = () => {
                    if (!pendingUrls.has(url)) return;
                    showError(caption, 'This image could not be displayed.');
                    release(url);
                };
                image.src = url;
            }

            previews.append(preview);
        }
    }

    input.addEventListener('change', renderSelection);
    clear.addEventListener('click', () => {
        input.value = '';
        renderSelection();
        input.focus();
    });
}
