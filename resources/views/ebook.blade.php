@extends('layout')

@section('title', 'E-Book — MedMind')

@push('head')
    <script type="module" src="{{ asset('assets/ebook.js') }}"></script>
@endpush

@section('content')
    <section class="panel reader" aria-labelledby="reader-title" data-reader data-base="{{ route('ebook') }}">
        <p class="eyebrow">E-book MedMind</p>
        <h1 id="reader-title">What’s Wrong With My Brain?</h1>

        <div class="reader-toolbar">
            <form method="get" action="{{ route('ebook') }}" class="page-picker">
                <label for="page">Halaman</label>
                <select name="page" id="page">
                    @foreach($pages as $id => $label)
                        <option value="{{ $id }}" data-image="{{ route('ebook.image', ['filename' => $label.'.png']) }}" @selected($page === (string) $id)>{{ $label }}</option>
                    @endforeach
                </select>
                <noscript><button type="submit">Buka</button></noscript>
            </form>
            <button class="icon-button audio-toggle" type="button" aria-label="Nyalakan audio" aria-pressed="false" data-audio-toggle>
                <img src="{{ asset('assets/media/audio-off.svg') }}" data-off="{{ asset('assets/media/audio-off.svg') }}"
                    data-on="{{ asset('assets/media/audio-on.svg') }}" alt="" width="22" height="22">
            </button>
            <audio preload="none" loop src="{{ asset(config('medmind.audio')) }}"></audio>
        </div>
        <p class="audio-status" role="status" data-audio-status hidden></p>

        <div class="book-sheet" data-sheet>
            <img data-leaf src="{{ route('ebook.image', ['filename' => $pages[$page].'.png']) }}" alt="E-book MedMind, halaman {{ $pages[$page] }}">
            <p data-page-error role="status" hidden>Halaman ini gagal dimuat. Coba pilih halaman lain atau muat ulang.</p>
        </div>

        <div class="reader-pagination" aria-label="Navigasi halaman e-book">
            <a class="page-step" data-step="-1" @if($previous !== null) href="{{ route('ebook', ['page' => $previous]) }}" @else aria-disabled="true" @endif aria-label="Halaman sebelumnya"><span aria-hidden="true">←</span> <span>Sebelumnya</span></a>
            <span class="page-count" aria-live="polite" data-page-count>{{ $position }} / {{ count($pages) }}</span>
            <a class="page-step" data-step="1" @if($next !== null) href="{{ route('ebook', ['page' => $next]) }}" @else aria-disabled="true" @endif aria-label="Halaman berikutnya"><span>Berikutnya</span> <span aria-hidden="true">→</span></a>
        </div>
    </section>

    @include('components.brain')
@endsection
