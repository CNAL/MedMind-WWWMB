@extends('layout')

@section('title', 'Tutorial — MedMind')

@section('content')
    <section class="panel tutorial">
        <h1>Tutorial MedMind</h1>
        <ol class="tutorial-list">
            <li><h2>Buka dan baca e-book</h2><p>Pilih <b>E-Book</b>, lalu buka halaman dari menu <b>Halaman</b>. Gunakan tombol Sebelumnya dan Berikutnya, tombol panah pada keyboard, atau usap gambar pada layar sentuh.</p></li>
            <li><h2>Atur audio</h2><p>Tekan ikon speaker di sebelah pemilih halaman untuk memutar atau menjeda audio.</p></li>
            <li><h2>Putar model otak</h2><p>Geser model untuk memutar. Gunakan tombol + dan − untuk mengatur ukuran, lalu tekan Reset untuk kembali ke tampilan awal.</p></li>
        </ol>
        <a class="primary" href="{{ route('ebook') }}">Buka e-book <span aria-hidden="true">→</span></a>
    </section>
@endsection
