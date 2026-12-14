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
    <style>
        :root {
            --blue: {{ $siteTheme->primary_color }};
            --blue-dark: color-mix(in srgb, {{ $siteTheme->primary_color }} 82%, #000);
            --blue-light: color-mix(in srgb, {{ $siteTheme->primary_color }} 12%, #fff);
            --night: {{ $siteTheme->accent_color }};
            --bg-soft: {{ $siteTheme->background_color }};
            --paper: {{ $siteTheme->surface_color }};
        }
    </style>
    @stack('styles')
</head>

<body class="@yield('body_class')">
    <!-- ================= NAVBAR ================= -->
    <header class="site-header">
        <div class="site-wordmark">
            <a href="{{ route('home') }}">
                <img class="navbar-logo" src="{{ $siteLogoUrl }}" alt="Bima Technologies">
            </a>
        </div>

        <nav class="site-nav">
            <a href="{{ route('home') }}"   class="{{ request()->routeIs('home')      ? 'active' : '' }}">Home</a>
            <a href="{{ route('about') }}"  class="{{ request()->routeIs('about')     ? 'active' : '' }}">About</a>
            <a href="{{ route('project') }}" class="{{ request()->routeIs('project')  ? 'active' : '' }}">Project</a>
            <a href="{{ route('kerjasama') }}" class="{{ request()->routeIs('kerjasama') ? 'active' : '' }}">Kerja Sama</a>
        </nav>

        <a href="{{ route('login') }}" class="nav-cta-btn">
            Login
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
                <span class="global-cta-eyebrow">{{ $footerContent['cta_eyebrow'] }}</span>
                <h2>{{ $footerContent['cta_title'] }}</h2>
                <p>{{ $footerContent['cta_description'] }}</p>
            </div>
            <div class="global-cta-right">
                <a href="{{ route('contact') }}" class="cta-btn-primary">
                    {{ $footerContent['cta_contact_label'] }}
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ route('project') }}" class="cta-btn-ghost">{{ $footerContent['cta_project_label'] }}</a>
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
                    <p>{{ $footerContent['footer_description'] }}</p>
                    <div class="footer-contact-info">
                        <span>{{ $footerContent['footer_email'] }}</span>
                        <span>{{ $footerContent['footer_phone'] }}</span>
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
                        <h4>{{ $footerContent['footer_services_title'] }}</h4>
                        <ul>
                            <li><a href="{{ route('project') }}">{{ $footerContent['footer_service_1'] }}</a></li>
                            <li><a href="{{ route('project') }}">{{ $footerContent['footer_service_2'] }}</a></li>
                            <li><a href="{{ route('project') }}">{{ $footerContent['footer_service_3'] }}</a></li>
                            <li><a href="{{ route('project') }}">{{ $footerContent['footer_service_4'] }}</a></li>
                            <li><a href="{{ route('project') }}">{{ $footerContent['footer_service_5'] }}</a></li>
                        </ul>
                    </div>

                    <div class="footer-nav-group">
                        <h4>Lokasi</h4>
                        <address>
                            {{ $footerContent['footer_address_1'] }}<br>
                            {{ $footerContent['footer_address_2'] }}<br>
                            {{ $footerContent['footer_address_3'] }}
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
