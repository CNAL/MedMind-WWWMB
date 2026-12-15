<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="MedMind. E-book interaktif untuk menjelajahi 12 saraf kranial melalui studi kasus dan model otak 3D.">
    <title>@yield('title', 'MedMind — What’s Wrong With My Brain?')</title>
    <link rel="icon" href="{{ asset('assets/brand/medmind.png') }}">
    <link rel="stylesheet" href="{{ asset('assets/medmind.css') }}">
    @stack('head')
</head>
<body>
    <a class="skip-link" href="#content">Langsung ke isi</a>
    <header class="site-header">
        <div class="wrap header-inner">
            <a href="{{ route('home') }}" class="brand" aria-label="MedMind, beranda">
                <img src="{{ asset('assets/brand/medmind.png') }}" alt="MedMind" width="2048" height="1536">
            </a>
            <nav class="nav" aria-label="Navigasi utama">
                <a href="{{ route('ebook') }}" @if(request()->routeIs('ebook')) aria-current="page" @endif>E-Book</a>
                <a href="{{ route('tutorial') }}" @if(request()->routeIs('tutorial')) aria-current="page" @endif>Tutorial</a>
            </nav>
            <div class="header-partners">
                <img class="telkom" src="{{ asset('assets/brand/telkom.png') }}" alt="Telkom University">
                <img class="trm" src="{{ asset('assets/brand/trm.png') }}" alt="Teknologi Rekayasa Multimedia">
            </div>
        </div>
    </header>

    <main class="wrap content" id="content">@yield('content')</main>

    <footer class="site-footer">
        <div class="wrap footer-inner">
            <div class="footer-brand">
                <div class="footer-logos">
                    <img src="{{ asset('assets/brand/medmind.png') }}" alt="MedMind">
                    <img class="telkom" src="{{ asset('assets/brand/telkom.png') }}" alt="Telkom University">
                    <img class="trm" src="{{ asset('assets/brand/trm.png') }}" alt="Teknologi Rekayasa Multimedia">
                </div>
                <small>© 2026 | MedMind</small>
            </div>
            <small class="project-credit">Projek TUBES AR, PWI 2, PPBM | TRM | Kelompok 16</small>
        </div>
    </footer>
</body>
</html>
