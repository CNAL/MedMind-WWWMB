import { ModelViewerElement } from './viewer/model-viewer.min.js';

ModelViewerElement.dracoDecoderLocation = new URL('./viewer/draco/', import.meta.url).href;

for (const section of document.querySelectorAll('[data-brain]')) {
    const viewer = section.querySelector('model-viewer');
    const status = section.querySelector('[data-model-status]');
    const controls = section.querySelectorAll('button');
    const initialOrbit = viewer.getAttribute('camera-orbit');

    function ready() {
        status.hidden = true;
        controls.forEach((button) => { button.disabled = false; });
    }

    viewer.addEventListener('load', ready);
    if (viewer.loaded) ready();

    viewer.addEventListener('error', () => {
        status.textContent = 'Model 3D gagal dimuat. Muat ulang halaman untuk mencoba lagi.';
        status.hidden = false;
        controls.forEach((button) => { button.disabled = true; });
    });

    function zoom(factor) {
        const { theta, phi, radius } = viewer.getCameraOrbit();
        viewer.cameraOrbit = `${theta}rad ${phi}rad ${radius * factor}m`;
    }

    section.querySelector('[data-zoom="in"]').addEventListener('click', () => zoom(.75));
    section.querySelector('[data-zoom="out"]').addEventListener('click', () => zoom(1.33));
    section.querySelector('[data-reset]').addEventListener('click', () => {
        viewer.cameraOrbit = initialOrbit;
        viewer.cameraTarget = 'auto auto auto';
        viewer.fieldOfView = 'auto';
    });
}
