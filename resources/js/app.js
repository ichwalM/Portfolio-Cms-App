import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

import './image-upload';
if (document.getElementById('post-editor')) {
    import('./post-editor').then(({ initPostEditor }) => initPostEditor());
}
