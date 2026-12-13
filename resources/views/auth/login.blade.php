<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CV BIMA TECHNOLOGIES</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <!-- ================= NAVBAR ================= -->
    <header class="site-header">
        <div class="site-wordmark">
            <a href="{{ route('home') }}">
                <img class="navbar-logo" src="{{ asset('image/bima-technologies.png') }}" alt="Bima Technologies">
            </a>
        </div>

        <nav class="site-nav">
            <a href="{{ route('home') }}">Home</a>
        </nav>
    </header>

    <!-- ================= LOGIN ================= -->
    <main class="login-wrap">
        <div class="login-card">
            <span class="eyebrow">COMPANY LOGIN</span>
            <h1>Selamat Datang</h1>
            <p>Login untuk mengakses sistem internal CV BIMA TECHNOLOGIES.</p>

            @if ($errors->any())
                <div class="login-message error-text" role="alert">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.authenticate') }}" class="contact-form">
                @csrf
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email" autocomplete="username" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required>
                </div>

                <label class="form-group remember-login">
                    <input type="checkbox" name="remember" value="1">
                    <span>Ingat saya</span>
                </label>

                <button type="submit" class="btn login-submit">Login</button>
            </form>

            <div class="login-info">
                <p>Gunakan akun administrator yang telah dibuat untuk mengakses dashboard.</p>
            </div>
        </div>
    </main>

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
                        <h4>Layanan Utama</h4>
                        <ul>
                            <li><a href="{{ route('project') }}">Sistem Informasi &amp; Web</a></li>
                            <li><a href="{{ route('project') }}">Portal Satu Data &amp; SIMKES</a></li>
                            <li><a href="{{ route('project') }}">Command Center &amp; Monitoring</a></li>
                            <li><a href="{{ route('project') }}">Cloud Server &amp; DevOps</a></li>
                            <li><a href="{{ route('project') }}">Infrastruktur Jaringan &amp; CCTV</a></li>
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
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/script.js') }}"></script>
</body>

</html>
