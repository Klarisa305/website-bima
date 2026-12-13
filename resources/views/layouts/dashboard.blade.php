<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard - CV BIMA TECHNOLOGIES')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.8.2/dist/css/tabler.min.css" integrity="sha384-+TS7OjqSlhcgzIIcweirDqFhRQGHKsiqpF30Bfmn7jOGD9YCklOK6/4sJVMvs0TS" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    @stack('styles')
</head>

<body>
    <div class="cms-app-shell">
        <aside class="cms-sidebar" id="cms-sidebar">
            <a class="cms-brand" href="{{ route('dashboard') }}">
                <img src="{{ asset('image/bima-technologies.png') }}" alt="Bima Technologies">
                <span>
                    <strong>BIMA CMS</strong>
                    <small>Content management</small>
                </span>
            </a>

            <nav class="cms-sidebar-nav" aria-label="Navigasi dashboard">
                <div class="cms-nav-section">
                    <span class="cms-nav-heading">MENU UTAMA</span>
                    <a class="cms-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></svg>
                        <span>Ringkasan</span>
                    </a>
                </div>

                <div class="cms-nav-section">
                    <span class="cms-nav-heading">KONTEN WEBSITE</span>
                    <a class="cms-nav-link {{ request()->route('page') === 'home' ? 'active' : '' }}" href="{{ route('dashboard.content.edit', 'home') }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/></svg>
                        <span>Home</span>
                    </a>
                    <a class="cms-nav-link {{ request()->route('page') === 'about' ? 'active' : '' }}" href="{{ route('dashboard.content.edit', 'about') }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 11v5m0-8h.01"/></svg>
                        <span>About</span>
                    </a>
                    <a class="cms-nav-link {{ request()->routeIs('dashboard.content.edit') && request()->route('page') === 'project' ? 'active' : '' }}" href="{{ route('dashboard.content.edit', 'project') }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M8 4V2m8 2V2M3 10h18"/></svg>
                        <span>Halaman Proyek</span>
                    </a>
                    <a class="cms-nav-link {{ request()->routeIs('dashboard.content.edit') && request()->route('page') === 'kerjasama' ? 'active' : '' }}" href="{{ route('dashboard.content.edit', 'kerjasama') }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m16 0v-2a4 4 0 0 0-3-3.87M14 3.13a4 4 0 0 1 0 7.75"/><circle cx="10" cy="7" r="4"/></svg>
                        <span>Kerja Sama</span>
                    </a>
                    <a class="cms-nav-link {{ request()->routeIs('dashboard.content.edit') && request()->route('page') === 'footer' ? 'active' : '' }}" href="{{ route('dashboard.content.edit', 'footer') }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16M4 12h16M4 19h16"/></svg>
                        <span>Footer & Kontak</span>
                    </a>
                </div>

                <div class="cms-nav-section">
                    <span class="cms-nav-heading">DATA WEBSITE</span>
                    <a class="cms-nav-link {{ request()->routeIs('dashboard.projects.*') ? 'active' : '' }}" href="{{ route('dashboard.projects.index') }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 7h18v13H3zM7 7V4h10v3M3 12h18"/></svg>
                        <span>Data Proyek</span>
                    </a>
                    <a class="cms-nav-link {{ request()->routeIs('dashboard.partners.*') ? 'active' : '' }}" href="{{ route('dashboard.partners.index') }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="4"/><path d="M3 21v-2a6 6 0 0 1 12 0v2m2-13a4 4 0 0 1 0 8m1 2a5 5 0 0 1 3 4v1"/></svg>
                        <span>Data Mitra</span>
                    </a>
                    <a class="cms-nav-link {{ request()->routeIs('dashboard.dokumen') ? 'active' : '' }}" href="{{ route('dashboard.dokumen') }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8m-8 4h8"/></svg>
                        <span>Dokumen</span>
                    </a>
                </div>

                <div class="cms-nav-section">
                    <span class="cms-nav-heading">PENGATURAN</span>
                    <a class="cms-nav-link {{ request()->routeIs('dashboard.theme.*') ? 'active' : '' }}" href="{{ route('dashboard.theme.edit') }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3a9 9 0 1 0 0 18h1a2 2 0 0 0 1.7-3.1 1.8 1.8 0 0 1 1.5-2.9H18a3 3 0 0 0 3-3 9 9 0 0 0-9-9z"/><circle cx="7.5" cy="10" r=".75"/><circle cx="11" cy="6.5" r=".75"/><circle cx="15.5" cy="8" r=".75"/></svg>
                        <span>Warna Tema</span>
                    </a>
                </div>
            </nav>

            <div class="cms-sidebar-bottom">
                <a class="cms-nav-link" href="{{ route('home') }}" target="_blank" rel="noopener">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 3h7v7m-1-6-9 9"/><path d="M19 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h6"/></svg>
                    <span>Lihat Website</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="cms-nav-link cms-logout" type="submit">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5m5 5H3"/><path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <button class="cms-sidebar-overlay" type="button" aria-label="Tutup menu" tabindex="-1"></button>

        <div class="cms-content">
            <div class="cms-mobile-bar">
                <button class="btn btn-ghost-secondary btn-icon" type="button" data-sidebar-toggle aria-label="Buka menu">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <strong>@yield('page-title', 'Dashboard')</strong>
            </div>

            <main class="cms-page-content">
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <strong>Periksa kembali data yang dimasukkan.</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @if (session('status'))
                    <div class="alert alert-success" role="status">{{ session('status') }}</div>
                @endif
                @yield('content')
            </main>

            <footer class="cms-footer">
                &copy; {{ date('Y') }} CV BIMA TECHNOLOGIES
            </footer>
        </div>
    </div>

    <script src="{{ asset('js/script.js') }}"></script>
    @stack('scripts')
</body>

</html>
