@extends('layout')

@section('content')
    <section class="panel hero" aria-labelledby="book-title">
        <div class="hero-copy">
            <p class="eyebrow">E-book interaktif · 12 saraf kranial</p>
            <h1 id="book-title">What’s Wrong<br class="wide-only"> With My Brain?</h1>
            <p>Pelajari 12 saraf kranial melalui cerita pasien. Baca gejalanya, pilih saraf yang paling mungkin terlibat, lalu buka halaman penjelasan untuk melihat fungsi dan perannya.</p>
            <p>Halaman <i>Scan Me</i> mendampingi pengalaman AR di aplikasi mobile. Di website ini, kamu juga bisa memutar dan memperbesar model otak 3D langsung dari browser.</p>
            <a class="primary" href="{{ route('ebook') }}">Buka e-book <span aria-hidden="true">→</span></a>
        </div>
        <a class="book-preview" href="{{ route('ebook', ['page' => 1]) }}" aria-label="Lihat Study Case halaman 1">
            <img class="sample-page" src="{{ route('ebook.image', ['filename' => '1.png']) }}" alt="Contoh halaman Study Case" width="1055" height="1491">
            <img class="sample-cover" src="{{ route('ebook.image', ['filename' => 'COVER.png']) }}" alt="Sampul What’s Wrong With My Brain?">
        </a>
    </section>

    @include('components.brain')

    <section class="architecture" aria-labelledby="architecture-title">
        <h2 id="architecture-title">Arsitektur sistem</h2>
        <div class="architecture-grid">
            <article class="panel stack-card"><h3>Backend web &amp; REST API</h3><p>Laravel dan Blade menyajikan website. Klien terotorisasi dapat membaca manifest e-book dan model lewat REST API dengan token Bearer.</p></article>
            <article class="panel stack-card"><h3>Aplikasi mobile AR</h3><p>Komponen mobile dirancang untuk menggunakan halaman <i>Scan Me</i> sebagai titik masuk pengalaman augmented reality.</p></article>
            <article class="panel stack-card"><h3>Aset 3D &amp; 2D</h3><p>Model otak Blender diekspor ke GLB untuk viewer web. Halaman e-book menggunakan aset 2D dari desain buku MedMind.</p></article>
        </div>
    </section>

    <section class="team" aria-labelledby="team-title">
        <h2 id="team-title">Tim pengembang</h2>
        <div class="team-grid">
            <article class="panel team-card"><h3>Chrysels</h3></article>
            <article class="panel team-card"><h3>Fhadila</h3></article>
        </div>
    </section>
@endsection
