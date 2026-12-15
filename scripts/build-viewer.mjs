import { copyFile, mkdir } from 'node:fs/promises';

const root = new URL('../', import.meta.url);
const viewer = new URL('public/assets/viewer/', root);
const decoder = new URL('draco/', viewer);

await mkdir(decoder, { recursive: true });
await copyFile(
    new URL('node_modules/@google/model-viewer/dist/model-viewer.min.js', root),
    new URL('model-viewer.min.js', viewer),
);

for (const file of ['draco_decoder.js', 'draco_decoder.wasm', 'draco_wasm_wrapper.js']) {
    await copyFile(
        new URL(`node_modules/three/examples/jsm/libs/draco/gltf/${file}`, root),
        new URL(file, decoder),
    );
}
