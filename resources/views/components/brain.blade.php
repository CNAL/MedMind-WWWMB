@pushOnce('head')
    <script type="module" src="{{ asset('assets/brain.js') }}"></script>
@endPushOnce

<section class="panel brain" aria-labelledby="brain-title" data-brain>
    <div class="section-intro">
        <h2 id="brain-title">Jelajahi otak 3D</h2>
        <p>Geser untuk memutar. Gunakan roda gulir, cubit, atau tombol untuk mengatur zoom.</p>
    </div>
    <div class="brain-stage">
        <model-viewer src="{{ asset(config('medmind.model')) }}" alt="Model 3D otak dan saraf kranial MedMind"
            camera-controls touch-action="pan-y" interaction-prompt="none" loading="lazy"
            camera-orbit="30deg 67deg 115%" min-camera-orbit="auto auto 35%" max-camera-orbit="auto auto 240%"
            shadow-intensity="0.35">
        </model-viewer>
        <p class="model-status" data-model-status role="status">Memuat model 3D…</p>
        <div class="brain-tools" aria-label="Kontrol model 3D">
            <button type="button" data-zoom="out" aria-label="Perkecil model" disabled>−</button>
            <button type="button" data-zoom="in" aria-label="Perbesar model" disabled>+</button>
            <button type="button" data-reset aria-label="Kembalikan posisi awal" disabled>Reset</button>
        </div>
    </div>
    <noscript><p>Aktifkan JavaScript untuk memutar model 3D.</p></noscript>
</section>
