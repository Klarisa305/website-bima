<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CV BIMA TECHNOLOGIES')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300..800;1,9..40,300..800&family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
</head>

<body>
    <!-- ================= NAVBAR ================= -->
    <header class="site-header">
        <div class="site-wordmark">
            <a href="{{ route('home') }}">
                <span class="wordmark-main">CV BIMA</span><span class="wordmark-accent">TECHNOLOGIES</span>
            </a>
        </div>

        <nav class="site-nav">
            <a href="{{ route('home') }}"   class="{{ request()->routeIs('home')      ? 'active' : '' }}">Home</a>
            <a href="{{ route('about') }}"  class="{{ request()->routeIs('about')     ? 'active' : '' }}">About</a>
            <a href="{{ route('project') }}" class="{{ request()->routeIs('project')  ? 'active' : '' }}">Project</a>
            <a href="{{ route('kerjasama') }}" class="{{ request()->routeIs('kerjasama') ? 'active' : '' }}">Kerja Sama</a>
        </nav>

        <a href="{{ route('contact') }}" class="nav-cta-btn">
            Hubungi Kami
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
    </header>

    <!-- ================= MAIN CONTENT ================= -->
    <main>
        @yield('content')
    </main>

    <!-- ================= CTA STRIP ================= -->
    <section class="global-cta">
        <div class="global-cta-inner">
            <div class="global-cta-left">
                <span class="global-cta-eyebrow">MULAI SEKARANG</span>
                <h2>Siap Memulai Proyek Bersama?</h2>
                <p>Bersama-sama menciptakan solusi teknologi yang memberikan dampak nyata bagi organisasi Anda.</p>
            </div>
            <div class="global-cta-right">
                <a href="{{ route('contact') }}" class="cta-btn-primary">
                    Hubungi Kami
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ route('project') }}" class="cta-btn-ghost">Lihat Proyek</a>
            </div>
        </div>
    </section>

    <!-- ================= FOOTER ================= -->
    <footer class="site-footer">
        <div class="footer-inner">
            <div class="footer-top">
                <div class="footer-brand-col">
                    <div class="footer-wordmark">
                        <span class="wordmark-main">CV BIMA</span><span class="wordmark-accent">TECHNOLOGIES</span>
                    </div>
                    <p>Perusahaan teknologi informasi dan pengembangan solusi digital terpercaya yang berfokus pada inovasi, kualitas, dan nilai nyata bagi mitra sejak 2016.</p>
                    <div class="footer-contact-info">
                        <span>cv.bimatechnologies@gmail.com</span>
                        <span>0822-3224-8889</span>
                    </div>
                </div>

                <div class="footer-nav-wrap">
                    <div class="footer-nav-group">
                        <h4>Navigasi</h4>
                        <ul>
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li><a href="{{ route('about') }}">About</a></li>
                            <li><a href="{{ route('project') }}">Project</a></li>
                            <li><a href="{{ route('kerjasama') }}">Kerja Sama</a></li>
                            <li><a href="{{ route('contact') }}">Contact</a></li>
                        </ul>
                    </div>

                    <div class="footer-nav-group">
                        <h4>Layanan</h4>
                        <ul>
                            <li><a href="{{ route('project') }}">Sistem Informasi &amp; Web</a></li>
                            <li><a href="{{ route('project') }}">Portal Satu Data</a></li>
                            <li><a href="{{ route('project') }}">Command Center</a></li>
                            <li><a href="{{ route('project') }}">Cloud &amp; DevOps</a></li>
                            <li><a href="{{ route('project') }}">Jaringan &amp; CCTV</a></li>
                        </ul>
                    </div>

                    <div class="footer-nav-group">
                        <h4>Lokasi</h4>
                        <address>
                            Komplek Karimata Square Blok B1,<br>
                            Jl. Karimata, Sumbersari,<br>
                            Kab. Jember, Jawa Timur 68121
                        </address>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <span>&copy; {{ date('Y') }} <strong>CV BIMA TECHNOLOGIES</strong>. All rights reserved.</span>
                <div class="footer-social-pills">
                    <a href="#" class="social-pill">INSTAGRAM</a>
                    <a href="#" class="social-pill">LINKEDIN</a>
                    <a href="#" class="social-pill">WHATSAPP</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/script.js') }}"></script>
    @stack('scripts')
</body>

</html>
