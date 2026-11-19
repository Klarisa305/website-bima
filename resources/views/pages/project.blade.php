@extends('layouts.app')

@section('title', 'Project - CV BIMA TECHNOLOGIES')

@section('content')
    <!-- HEADER -->
    <div class="page-header">
        <span class="eyebrow">OUR PORTFOLIO</span>
        <h1>Project &amp; <span>Solusi Digital</span></h1>
        <p>Ragam sistem informasi, platform pemantauan cerdas, dan infrastruktur teknologi yang telah kami kembangkan dan implementasikan.</p>
    </div>

    <!-- PROJECT SECTION -->
    <section class="section">
        <!-- Filter Tabs -->
        <div class="project-filter">
            <button type="button" class="filter-btn active" data-filter="all">Semua Project</button>
            <button type="button" class="filter-btn" data-filter="web">Web &amp; Sistem Informasi</button>
            <button type="button" class="filter-btn" data-filter="digital">Digital System</button>
            <button type="button" class="filter-btn" data-filter="monitoring">Smart Monitoring</button>
            <button type="button" class="filter-btn" data-filter="support">IT Support &amp; Infra</button>
        </div>

        <div class="project-grid">

            <div class="project-card" data-category="web">
                <span class="project-tag">WEB &amp; SISTEM</span>
                <h3>Sistem Informasi Pelayanan Masyarakat</h3>
                <p>
                    Sistem digitalisasi konsep pelayanan publik terpadu: pelayanan persuratan, pengaduan masyarakat mandiri, hingga indeks kepuasan masyarakat (IKM) real-time.
                </p>
                <div class="project-meta">
                    <span>Layanan Publik</span>
                    <span>Transparan &amp; Efisien</span>
                </div>
            </div>

            <div class="project-card" data-category="web">
                <span class="project-tag">WEB &amp; SISTEM</span>
                <h3>Portal Data [BIG DATA] Satu Data</h3>
                <p>
                    Dashboard analitik agregasi data pemerintah daerah untuk integrasi lintas OPD, analisa tren, dan sarana pendukung pengambilan keputusan (Executive Decision Support).
                </p>
                <div class="project-meta">
                    <span>Pemerintah Daerah</span>
                    <span>Big Data GIS</span>
                </div>
            </div>

            <div class="project-card" data-category="web">
                <span class="project-tag">WEB &amp; SISTEM</span>
                <h3>Web Profil Instansi &amp; Lembaga</h3>
                <p>
                    Media digital representasi institusi modern dengan arsitektur UI/UX elegan, performa responsif cepat, dan kemudahan pengelolaan konten terpadu.
                </p>
                <div class="project-meta">
                    <span>Instansi &amp; OPD</span>
                    <span>Responsive UI</span>
                </div>
            </div>

            <div class="project-card" data-category="web">
                <span class="project-tag">WEB &amp; SISTEM</span>
                <h3>Sistem Informasi Kesehatan [SIMKES]</h3>
                <p>
                    Solusi komprehensif operasional Rumah Sakit, Puskesmas, dan Klinik: rekam medis elektronik terintegrasi, manajemen farmasi, laboratorium, dan billing sistem.
                </p>
                <div class="project-meta">
                    <span>Fasilitas Kesehatan</span>
                    <span>Rekam Medis Digital</span>
                </div>
            </div>

            <div class="project-card" data-category="digital">
                <span class="project-tag">DIGITAL SYSTEM</span>
                <h3>Tanda Tangan Elektronik (TTE)</h3>
                <p>
                    Integrasi sistem autentikasi dan penandatanganan dokumen legal digital tersertifikasi PSrE Indonesia yang diakui secara sah oleh Kementerian Kominfo.
                </p>
                <div class="project-meta">
                    <span>Legalitas Digital</span>
                    <span>PSrE Kominfo</span>
                </div>
            </div>

            <div class="project-card" data-category="monitoring">
                <span class="project-tag">SMART MONITORING</span>
                <h3>Public Safety Center [PSC 119]</h3>
                <p>
                    Sistem tanggap darurat dan koordinasi armada medis berbasis peta geospasial (GIS) dan pelacakan GPS armada secara akurat dan real-time.
                </p>
                <div class="project-meta">
                    <span>Gawat Darurat</span>
                    <span>GIS &amp; Tracking</span>
                </div>
            </div>

            <div class="project-card" data-category="digital">
                <span class="project-tag">DIGITAL SYSTEM</span>
                <h3>Media Informasi Publik &amp; IKM</h3>
                <p>
                    Portal komunikasi dua arah untuk transparansi sosialisasi kebijakan, edukasi publik, serta pengukuran indeks kepuasan masyarakat secara terukur.
                </p>
                <div class="project-meta">
                    <span>Komunikasi Publik</span>
                    <span>Analytics</span>
                </div>
            </div>

            <div class="project-card" data-category="digital">
                <span class="project-tag">DIGITAL SYSTEM</span>
                <h3>Sistem Integrasi Basis Data Terpadu</h3>
                <p>
                    Arsitektur data warehouse dan enterprise service bus (ESB) yang mengintegrasikan berbagai aplikasi silo menjadi satu ekosistem data yang terhubung.
                </p>
                <div class="project-meta">
                    <span>Enterprise Data</span>
                    <span>API &amp; Middleware</span>
                </div>
            </div>

            <div class="project-card" data-category="monitoring">
                <span class="project-tag">SMART MONITORING</span>
                <h3>Command Center &amp; War Room</h3>
                <p>
                    Ruang kendali terintegrasi dengan layar videowall multisumber, dashboard krisis, CCTV streaming, dan koordinasi tindakan instansi secara langsung.
                </p>
                <div class="project-meta">
                    <span>Ruang Kendali</span>
                    <span>Multi-Screen Ops</span>
                </div>
            </div>

            <div class="project-card" data-category="support">
                <span class="project-tag">IT SUPPORT &amp; INFRA</span>
                <h3>Cloud Server &amp; Dedicated Hosting</h3>
                <p>
                    Layanan penyimpanan terpusat, komputasi awan scalable, dan VPS redundan dengan uptime 99.9% untuk sistem pelayanan publik 24/7.
                </p>
                <div class="project-meta">
                    <span>Infrastruktur Cloud</span>
                    <span>High Uptime</span>
                </div>
            </div>

            <div class="project-card" data-category="support">
                <span class="project-tag">IT SUPPORT &amp; INFRA</span>
                <h3>Manajemen Domain &amp; DNS Enterprise</h3>
                <p>
                    Pengelolaan tata kelola domain instansi (.go.id, .ac.id, dll) dan nameserver aman dengan mitigasi downtime dan proteksi DNS spoofing.
                </p>
                <div class="project-meta">
                    <span>Keamanan Jaringan</span>
                    <span>DNS Governance</span>
                </div>
            </div>

            <div class="project-card" data-category="support">
                <span class="project-tag">IT SUPPORT &amp; INFRA</span>
                <h3>Infrastruktur Jaringan &amp; Fiber Optic</h3>
                <p>
                    Perancangan dan penarikan jaringan LAN, WAN, router enterprise, server rack, dan media transmisi berkecepatan tinggi untuk gedung instansi.
                </p>
                <div class="project-meta">
                    <span>Konektivitas</span>
                    <span>LAN / WAN Enterprise</span>
                </div>
            </div>

            <div class="project-card" data-category="monitoring">
                <span class="project-tag">SMART MONITORING</span>
                <h3>Videowall &amp; Videotron Display</h3>
                <p>
                    Instalasi monitor industrial LFD multi-panel ultra-narrow bezel untuk command center serta layar LED display videotron outdoor/indoor.
                </p>
                <div class="project-meta">
                    <span>Visual Display</span>
                    <span>LED &amp; LFD Video Wall</span>
                </div>
            </div>

            <div class="project-card" data-category="monitoring">
                <span class="project-tag">SMART MONITORING</span>
                <h3>Surveillance CCTV &amp; AI Analytics</h3>
                <p>
                    Jaringan kamera pengawas terpusat resolusi tinggi dengan NVR enterprise, penyimpanan rekaman aman, dan integrasi pemantauan jarak jauh.
                </p>
                <div class="project-meta">
                    <span>Keamanan Fisik</span>
                    <span>24/7 Surveillance</span>
                </div>
            </div>

            <div class="project-card" data-category="digital">
                <span class="project-tag">DIGITAL SYSTEM</span>
                <h3>Sistem Mesin Antrian Otomatis</h3>
                <p>
                    Sistem antrean cerdas touchscreen dengan panggilan suara otomatis, display nomor loket, dan pencatatan riwayat durasi pelayanan.
                </p>
                <div class="project-meta">
                    <span>Pelayanan Publik</span>
                    <span>Smart Queue</span>
                </div>
            </div>

            <div class="project-card" data-category="support">
                <span class="project-tag">IT SUPPORT &amp; INFRA</span>
                <h3>Perangkat Keras &amp; Komputer Aksesori</h3>
                <p>
                    Pengadaan workstation, PC client, server rack, UPS daya cadangan, dan aksesoris resmi bergaransi resmi untuk kelancaran operasional kerja.
                </p>
                <div class="project-meta">
                    <span>Hardware Procurement</span>
                    <span>Garansi Resmi</span>
                </div>
            </div>

        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const filterBtns = document.querySelectorAll('.filter-btn');
        const projectCards = document.querySelectorAll('.project-card');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                filterBtns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                const filter = this.getAttribute('data-filter');

                projectCards.forEach(card => {
                    const cat = card.getAttribute('data-category');
                    if (filter === 'all' || cat === filter) {
                        card.style.display = 'flex';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });
    });
</script>
@endpush
