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
    <header class="navbar">
        <div class="logo">
            <a href="{{ route('home') }}">CV BIMA<span>TECHNOLOGIES</span></a>
        </div>

        <nav>
            <a href="{{ route('home') }}">Home</a>
        </nav>
    </header>

    <!-- ================= LOGIN ================= -->
    <main class="login-page">
        <div class="login-box">
            <span class="label">COMPANY LOGIN</span>
            <h1>Selamat Datang</h1>
            <p>Login untuk mengakses sistem internal CV BIMA TECHNOLOGIES.</p>

            <form id="loginForm">
                @csrf
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Masukkan username" autocomplete="username" required>

                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required>

                <button type="submit" class="btn login-button">Login</button>
            </form>

            <div id="loginMessage" class="login-message"></div>

            <!-- DEMO LOGIN -->
            <div class="login-info">
                <strong>Akun Demo</strong>
                <p>Username: <b>admin</b></p>
                <p>Password: <b>12345</b></p>
            </div>
        </div>
    </main>

    <!-- ================= FOOTER ================= -->
    <footer class="site-footer">
        <div class="footer-container">
            <div class="footer-col footer-brand">
                <div class="footer-logo">
                    <a href="{{ route('home') }}">CV BIMA<span>TECHNOLOGIES</span></a>
                </div>
                <p>
                    Perusahaan teknologi informasi dan pengembangan solusi digital terpercaya yang berfokus pada inovasi, kualitas, dan nilai nyata bagi mitra sejak 2016.
                </p>
            </div>

            <div class="footer-col">
                <h4>Navigasi</h4>
                <ul class="footer-links">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('about') }}">About</a></li>
                    <li><a href="{{ route('project') }}">Project</a></li>
                    <li><a href="{{ route('kerjasama') }}">Kerja Sama</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Layanan Utama</h4>
                <ul class="footer-links">
                    <li><a href="{{ route('project') }}">Sistem Informasi &amp; Web</a></li>
                    <li><a href="{{ route('project') }}">Portal Satu Data &amp; SIMKES</a></li>
                    <li><a href="{{ route('project') }}">Command Center &amp; Monitoring</a></li>
                    <li><a href="{{ route('project') }}">Cloud Server &amp; DevOps</a></li>
                    <li><a href="{{ route('project') }}">Infrastruktur Jaringan &amp; CCTV</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Hubungi Kami</h4>
                <ul class="footer-contact">
                    <li>
                        <span class="contact-icon">📍</span>
                        <span>Komplek Karimata Square Blok B1, Jl. Karimata, Sumbersari, Kab. Jember, Jawa Timur 68121</span>
                    </li>
                    <li>
                        <span class="contact-icon">📧</span>
                        <span>cv.bimatechnologies@gmail.com</span>
                    </li>
                    <li>
                        <span class="contact-icon">📞</span>
                        <span>0822-3224-8889 (Telp / WhatsApp)</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} <strong>CV BIMA TECHNOLOGIES</strong>. All rights reserved.</p>
        </div>
    </footer>

    <script src="{{ asset('js/script.js') }}"></script>
</body>

</html>
