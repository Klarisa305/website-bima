@extends('layouts.app')

@section('title', 'Home - CV BIMA TECHNOLOGIES')

@section('content')

    {{-- ================= HERO ================= --}}
    <div class="hero-region">
        <div class="hero">
            <div class="hero-topline">
                <span>PROFESSIONAL • INNOVATIVE • TRUSTED</span>
                <span>EST. 2016 · JEMBER, JAWA TIMUR</span>
            </div>

            <div class="hero-copy">
                <h1>
                    Membangun<br>
                    Solusi <span>Digital</span><br>
                    Masa Depan
                </h1>

                <div class="hero-aside">
                    <p>
                        CV BIMA TECHNOLOGIES adalah perusahaan teknologi informasi dan pengembangan solusi digital yang berfokus pada inovasi dan kualitas.
                    </p>
                    <a href="{{ route('about') }}" class="pill-link">
                        Tentang Kami
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>

            {{-- Stats strip --}}
            <div class="hero-stats">
                <div class="hero-stat">
                    <div class="hero-stat-num">10+</div>
                    <div class="hero-stat-label">Tahun Pengalaman</div>
                    <div class="hero-stat-desc">Berdiri sejak 2016</div>
                </div>
                <div class="hero-stat">
                    <div class="hero-stat-num">28+</div>
                    <div class="hero-stat-label">Mitra Instansi</div>
                    <div class="hero-stat-desc">Pemda, Polres, RS &amp; Universitas</div>
                </div>
                <div class="hero-stat">
                    <div class="hero-stat-num">25+</div>
                    <div class="hero-stat-label">Produk &amp; Solusi</div>
                    <div class="hero-stat-desc">Sistem informasi hingga infrastruktur</div>
                </div>
                <div class="hero-stat">
                    <div class="hero-stat-num">100%</div>
                    <div class="hero-stat-label">Komitmen Layanan</div>
                    <div class="hero-stat-desc">Dukungan purna jual aktif</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= LOGO MARQUEE ================= --}}
    <section class="logo-marquee-section">
        <div class="marquee-wrapper">
            <div class="marquee-track">
                @php
                    $partnerLogos = [
                        'logo jemberr.png',
                        'pasuruan.png',
                        'Lambang_Kabupaten_Sleman.png',
                        'polres jember.png',
                        'kejaksaan.png',
                        'dinas.png',
                        'kominfo.jpg',
                        'unej.png',
                        'ut.png',
                        'bangkesbangpol.jpg',
                        'polres waringin.jpg',
                        'komisi.jpg',
                        'kesehatan jember.jpg',
                        'kalisat.jpg',
                        'porong.jpg',
                        'pdam.jpg',
                        'dpm.jpg',
                        'sariguna.png',
                        'tempurejo.jpg',
                        'grand.jpg',
                    ];
                @endphp
                @for ($i = 0; $i < 2; $i++)
                    <div class="marquee-group" @if($i === 1) aria-hidden="true" @endif>
                        @foreach ($partnerLogos as $logoImg)
                            <div class="logo-marquee-item">
                                <img src="{{ asset('image/' . $logoImg) }}" alt="Partner Logo">
                            </div>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>
    </section>

    {{-- ================= ABOUT SINGKAT ================= --}}
    <section class="section">
        <div class="about-intro-grid">
            <div class="about-intro-label">
                <span class="eyebrow">TENTANG KAMI</span>
            </div>
            <div class="about-intro-content">
                <h2>Partner Teknologi <span>Terpercaya</span> Anda</h2>
                <p>Kami menyediakan berbagai solusi teknologi dan layanan digital untuk mendukung kebutuhan bisnis dan organisasi sejak 2016.</p>
                <a href="{{ route('about') }}" class="arrow-link">
                    Pelajari Lebih Lanjut
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>

        <div class="feature-grid">
            <div class="feature-card">
                <div class="number">01</div>
                <h3>Profesional</h3>
                <p>Dikerjakan oleh tim yang profesional dan berpengalaman di berbagai domain teknologi.</p>
            </div>
            <div class="feature-card">
                <div class="number">02</div>
                <h3>Inovatif</h3>
                <p>Menggunakan teknologi modern untuk menghasilkan solusi yang tepat sasaran dan terukur.</p>
            </div>
            <div class="feature-card">
                <div class="number">03</div>
                <h3>Terpercaya</h3>
                <p>Mengutamakan kepercayaan dan hubungan jangka panjang dengan setiap mitra kami.</p>
            </div>
        </div>
    </section>

    {{-- ================= LAYANAN ================= --}}
    <div class="section-bg-soft" style="border-top:1px solid var(--rule); border-bottom:1px solid var(--rule);">
        <section class="section">
            <div class="section-header">
                <span class="eyebrow">LAYANAN KAMI</span>
                <h2>Solusi Lengkap untuk<br>Kebutuhan <span>Digital</span> Anda</h2>
                <p>Dari pengembangan sistem hingga infrastruktur jaringan, kami siap mendukung transformasi digital Anda.</p>
            </div>

            <div class="service-grid">
                <div class="service-card">
                    <h3>Sistem Informasi &amp; Web</h3>
                    <p>Pengembangan aplikasi web dan sistem informasi manajemen yang disesuaikan dengan kebutuhan organisasi.</p>
                    <ul class="service-list">
                        <li>Portal Satu Data</li>
                        <li>SIMKES &amp; e-Health</li>
                        <li>Sistem Manajemen Desa</li>
                    </ul>
                </div>
                <div class="service-card">
                    <h3>Command Center &amp; Monitoring</h3>
                    <p>Pusat kendali dan pemantauan terintegrasi untuk pengambilan keputusan berbasis data secara real-time.</p>
                    <ul class="service-list">
                        <li>Dashboard Eksekutif</li>
                        <li>Monitoring Geospasial</li>
                        <li>Analitik Data Real-time</li>
                    </ul>
                </div>
                <div class="service-card">
                    <h3>Cloud Server &amp; DevOps</h3>
                    <p>Pengelolaan infrastruktur cloud dan otomasi deployment untuk performa dan keandalan sistem yang optimal.</p>
                    <ul class="service-list">
                        <li>Cloud Hosting &amp; VPS</li>
                        <li>CI/CD Pipeline</li>
                        <li>Backup &amp; Recovery</li>
                    </ul>
                </div>
                <div class="service-card">
                    <h3>Tanda Tangan Elektronik</h3>
                    <p>Solusi penandatanganan dokumen digital yang aman, sah secara hukum, dan terintegrasi dengan sistem yang ada.</p>
                    <ul class="service-list">
                        <li>TTE Tersertifikasi</li>
                        <li>Verifikasi Dokumen</li>
                        <li>Integrasi Sistem</li>
                    </ul>
                </div>
                <div class="service-card">
                    <h3>Infrastruktur Jaringan &amp; CCTV</h3>
                    <p>Perancangan dan instalasi jaringan komputer serta sistem pengawasan CCTV untuk keamanan lingkungan Anda.</p>
                    <ul class="service-list">
                        <li>Instalasi Jaringan LAN/WAN</li>
                        <li>CCTV &amp; Keamanan</li>
                        <li>Pemeliharaan Berkala</li>
                    </ul>
                </div>
                <div class="service-card">
                    <h3>Konsultasi IT</h3>
                    <p>Pendampingan strategis dalam perencanaan, implementasi, dan evaluasi teknologi informasi untuk institusi Anda.</p>
                    <ul class="service-list">
                        <li>Audit Sistem IT</li>
                        <li>Perencanaan Strategis</li>
                        <li>Pelatihan SDM</li>
                    </ul>
                </div>
            </div>
        </section>
    </div>

    {{-- ================= STATISTIK ================= --}}
    <section class="section">
        <div class="section-header-row">
            <div class="section-header">
                <span class="eyebrow">PENCAPAIAN KAMI</span>
                <h2>Angka yang<br><span>Berbicara</span></h2>
                <p>Sejak 2016, kami terus bertumbuh dan memberikan dampak nyata bagi mitra.</p>
            </div>
        </div>

        <div class="home-stat-grid">
            <div class="home-stat-card">
                <div class="home-stat-number">10+</div>
                <div class="home-stat-label">Tahun Pengalaman</div>
                <div class="home-stat-desc">Berdiri sejak 2016 dan terus berkembang</div>
            </div>
            <div class="home-stat-card">
                <div class="home-stat-number">28+</div>
                <div class="home-stat-label">Mitra Instansi</div>
                <div class="home-stat-desc">Pemda, Polres, RS, Universitas &amp; lebih</div>
            </div>
            <div class="home-stat-card">
                <div class="home-stat-number">25+</div>
                <div class="home-stat-label">Solusi &amp; Produk IT</div>
                <div class="home-stat-desc">Sistem informasi, monitoring, infrastruktur</div>
            </div>
            <div class="home-stat-card">
                <div class="home-stat-number">100%</div>
                <div class="home-stat-label">Komitmen Layanan</div>
                <div class="home-stat-desc">Dukungan purna jual dan pemeliharaan aktif</div>
            </div>
        </div>
    </section>

    {{-- ================= PROYEK UNGGULAN ================= --}}
    <div class="section-bg-soft" style="border-top:1px solid var(--rule);">
        <section class="section">
            <div class="section-header-row">
                <div class="section-header">
                    <span class="eyebrow">PROYEK UNGGULAN</span>
                    <h2>Karya <span>Terbaik</span> Kami</h2>
                    <p>Beberapa proyek yang telah kami selesaikan dan memberikan nilai nyata bagi klien.</p>
                </div>
                <a href="{{ route('project') }}" class="arrow-link">
                    Lihat Semua Proyek
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </div>

            <div class="project-grid">
                <div class="project-card">
                    <span class="project-tag">SISTEM INFORMASI</span>
                    <h3>Portal Satu Data Jember</h3>
                    <p>Platform integrasi data pemerintah daerah Kabupaten Jember yang menghubungkan seluruh OPD dalam satu ekosistem data terpadu.</p>
                    <div class="project-meta">
                        <span>Pemkab Jember</span>
                        <span>2022</span>
                    </div>
                </div>
                <div class="project-card">
                    <span class="project-tag">MONITORING</span>
                    <h3>Command Center Polres</h3>
                    <p>Pusat komando dan kendali terintegrasi berbasis GIS untuk pemantauan situasi keamanan dan koordinasi lapangan secara real-time.</p>
                    <div class="project-meta">
                        <span>Polres Jember</span>
                        <span>2023</span>
                    </div>
                </div>
                <div class="project-card">
                    <span class="project-tag">E-HEALTH</span>
                    <h3>SIMKES Rumah Sakit</h3>
                    <p>Sistem informasi manajemen kesehatan komprehensif yang mengintegrasikan rekam medis, farmasi, laboratorium, dan keuangan rumah sakit.</p>
                    <div class="project-meta">
                        <span>Dinas Kesehatan</span>
                        <span>2023</span>
                    </div>
                </div>
            </div>
        </section>
    </div>

    {{-- ================= TESTIMONI ================= --}}
    <section class="section">
        <div class="section-header centered">
            <span class="eyebrow">TESTIMONI</span>
            <h2>Apa Kata <span>Mitra</span> Kami</h2>
            <p>Kepercayaan mitra adalah bukti nyata komitmen kami dalam setiap proyek.</p>
        </div>

        <div class="testi-grid">
            <div class="testi-card">
                <div class="testi-stars">★★★★★</div>
                <p>"Sistem yang dibangun Bima Technologies sangat membantu operasional kami. Responsif, mudah digunakan, dan tim teknisnya sangat profesional dalam memberikan solusi."</p>
                <div class="testi-author">
                    <div class="testi-avatar">DS</div>
                    <div>
                        <strong>Dinas Sosial</strong>
                        <span>Kabupaten Jember</span>
                    </div>
                </div>
            </div>
            <div class="testi-card">
                <div class="testi-stars">★★★★★</div>
                <p>"Integrasi sistem kami menjadi jauh lebih baik setelah bekerja sama dengan CV Bima. Mereka memahami kebutuhan kami dan memberikan solusi yang tepat sasaran."</p>
                <div class="testi-author">
                    <div class="testi-avatar">PJ</div>
                    <div>
                        <strong>Polres Jember</strong>
                        <span>Jawa Timur</span>
                    </div>
                </div>
            </div>
            <div class="testi-card">
                <div class="testi-stars">★★★★★</div>
                <p>"Pelayanan cepat dan hasil memuaskan. Tim Bima Technologies selalu siap membantu kapanpun kami membutuhkan dukungan teknis, bahkan di luar jam kerja."</p>
                <div class="testi-author">
                    <div class="testi-avatar">RS</div>
                    <div>
                        <strong>Rumah Sakit Daerah</strong>
                        <span>Mitra Sejak 2021</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
