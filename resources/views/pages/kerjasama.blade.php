@extends('layouts.app')

@section('title', 'Kerja Sama - CV BIMA TECHNOLOGIES')

@section('content')
    <!-- HEADER -->
    <div class="page-header">
        <span class="eyebrow">PARTNERSHIP</span>
        <h1>Mitra &amp; <span>Kerja Sama</span></h1>
        <p>Membangun kolaborasi strategis dan berdampak nyata bersama institusi pemerintahan, kepolisian, kejaksaan, fasilitas kesehatan, dan universitas.</p>
    </div>

    <!-- PARTNER LIST -->
    <section class="section">
        <div class="partner-grid">

            <div class="partner-card">
                <div class="partner-logo">
                    <img class="partner-logo-img" src="{{ asset('image/logo jemberr.png') }}" alt="Pemerintah Daerah Kabupaten Jember">
                </div>
                <h3>PEMERINTAH DAERAH KABUPATEN JEMBER</h3>
                <span>Technology Partner</span>
                <p>Kolaborasi dalam pengembangan teknologi dan solusi IoT.</p>
            </div>

            <div class="partner-card">
                <div class="partner-logo">
                    <img class="partner-logo-img" src="{{ asset('image/pasuruan.png') }}" alt="Badan Pendapatan Daerah Kota Pasuruan">
                </div>
                <h3>BADAN PENDAPATAN DAERAH KOTA PASURUAN</h3>
                <span>Digital Partner</span>
                <p>Kolaborasi dalam pengembangan aplikasi dan website.</p>
            </div>

            <div class="partner-card">
                <div class="partner-logo">
                    <img class="partner-logo-img" src="{{ asset('image/Lambang_Kabupaten_Sleman.png') }}" alt="Pemerintah Daerah Kabupaten Sleman">
                </div>
                <h3>PEMERINTAH DAERAH KABUPATEN SLEMAN</h3>
                <span>Business Partner</span>
                <p>Kerja sama dalam pengembangan layanan bisnis.</p>
            </div>

            <div class="partner-card">
                <div class="partner-logo">
                    <img class="partner-logo-img" src="{{ asset('image/bangkesbangpol.jpg') }}" alt="Bangkesbangpol Kabupaten Jember">
                </div>
                <h3>BANGKESBANGPOL KABUPATEN JEMBER</h3>
                <span>Business Partner</span>
                <p>Kerja sama dalam pengembangan layanan bisnis.</p>
            </div>

            <div class="partner-card">
                <div class="partner-logo">
                    <img class="partner-logo-img" src="{{ asset('image/polres jember.png') }}" alt="Polres Jember">
                </div>
                <h3>POLRES JEMBER</h3>
                <span>Business Partner</span>
                <p>Kerja sama dalam pengembangan layanan bisnis.</p>
            </div>

            <div class="partner-card">
                <div class="partner-logo">
                    <img class="partner-logo-img" src="{{ asset('image/polres jember.png') }}" alt="Polres Banyuwangi">
                </div>
                <h3>POLRES BANYUWANGI</h3>
                <span>Business Partner</span>
                <p>Kerja sama dalam pengembangan layanan bisnis.</p>
            </div>

            <div class="partner-card">
                <div class="partner-logo">
                    <img class="partner-logo-img" src="{{ asset('image/polres jember.png') }}" alt="Polres Mojokerto">
                </div>
                <h3>POLRES MOJOKERTO</h3>
                <span>Business Partner</span>
                <p>Kerja sama dalam pengembangan layanan bisnis.</p>
            </div>

            <div class="partner-card">
                <div class="partner-logo">
                    <img class="partner-logo-img" src="{{ asset('image/polres waringin.jpg') }}" alt="Polres Kota Waringin Timur">
                </div>
                <h3>POLRES KOTA WARINGIN TIMUR</h3>
                <span>Business Partner</span>
                <p>Kerja sama dalam pengembangan layanan bisnis.</p>
            </div>

            <div class="partner-card">
                <div class="partner-logo">
                    <img class="partner-logo-img" src="{{ asset('image/kejaksaan.png') }}" alt="Kejaksaan Negeri Sumenep">
                </div>
                <h3>KEJAKSAAN NEGERI SUMENEP</h3>
                <span>Business Partner</span>
                <p>Kerja sama dalam pengembangan layanan bisnis.</p>
            </div>

            <div class="partner-card">
                <div class="partner-logo">
                    <img class="partner-logo-img" src="{{ asset('image/kejaksaan.png') }}" alt="Kejaksaan Negeri Sleman">
                </div>
                <h3>KEJAKSAAN NEGERI SLEMAN</h3>
                <span>Business Partner</span>
                <p>Kerja sama dalam pengembangan layanan bisnis.</p>
            </div>

            <div class="partner-card">
                <div class="partner-logo">
                    <img class="partner-logo-img" src="{{ asset('image/kejaksaan.png') }}" alt="Kejaksaan Negeri Bantul">
                </div>
                <h3>KEJAKSAAN NEGERI BANTUL</h3>
                <span>Business Partner</span>
                <p>Kerja sama dalam pengembangan layanan bisnis.</p>
            </div>

            <div class="partner-card">
                <div class="partner-logo">
                    <img class="partner-logo-img" src="{{ asset('image/kejaksaan.png') }}" alt="Kejaksaan Negeri Jakarta Selatan">
                </div>
                <h3>KEJAKSAAN NEGERI JAKARTA SELATAN</h3>
                <span>Business Partner</span>
                <p>Kerja sama dalam pengembangan layanan bisnis.</p>
            </div>

            <div class="partner-card">
                <div class="partner-logo">
                    <img class="partner-logo-img" src="{{ asset('image/dinas.png') }}" alt="Dinas Perhubungan Kabupaten Jember">
                </div>
                <h3>DINAS PERHUBUNGAN KABUPATEN JEMBER</h3>
                <span>Business Partner</span>
                <p>Kerja sama dalam pengembangan layanan bisnis.</p>
            </div>

            <div class="partner-card">
                <div class="partner-logo">
                    <img class="partner-logo-img" src="{{ asset('image/dinas.png') }}" alt="Kementerian Perhubungan Surabaya">
                </div>
                <h3>KEMENTERIAN PERHUBUNGAN SURABAYA</h3>
                <span>Business Partner</span>
                <p>Kerja sama dalam pengembangan layanan bisnis.</p>
            </div>

            <div class="partner-card">
                <div class="partner-logo">
                    <img class="partner-logo-img" src="{{ asset('image/kominfo.jpg') }}" alt="Dinas Komunikasi dan Informatika Jember">
                </div>
                <h3>DINAS KOMUNIKASI DAN INFORMATIKA JEMBER</h3>
                <span>Business Partner</span>
                <p>Kerja sama dalam pengembangan layanan bisnis.</p>
            </div>

            <div class="partner-card">
                <div class="partner-logo">
                    <img class="partner-logo-img" src="{{ asset('image/kominfo.jpg') }}" alt="Dinas Komunikasi dan Informatika Kabupaten Jember">
                </div>
                <h3>DINAS KOMUNIKASI DAN INFORMATIKA KABUPATEN JEMBER</h3>
                <span>Business Partner</span>
                <p>Kerja sama dalam pengembangan layanan bisnis.</p>
            </div>

            <div class="partner-card">
                <div class="partner-logo">
                    <img class="partner-logo-img" src="{{ asset('image/kominfo.jpg') }}" alt="Dinas Komunikasi dan Informatika Kota Pasuruan">
                </div>
                <h3>DINAS KOMUNIKASI DAN INFORMATIKA KOTA PASURUAN</h3>
                <span>Business Partner</span>
                <p>Kerja sama dalam pengembangan layanan bisnis.</p>
            </div>

            <div class="partner-card">
                <div class="partner-logo">
                    <img class="partner-logo-img" src="{{ asset('image/komisi.jpg') }}" alt="Kabupaten Lumajang">
                </div>
                <h3>KABUPATEN LUMAJANG</h3>
                <span>Business Partner</span>
                <p>Kerja sama dalam pengembangan layanan bisnis.</p>
            </div>

            <div class="partner-card">
                <div class="partner-logo">
                    <img class="partner-logo-img" src="{{ asset('image/kesehatan jember.jpg') }}" alt="Dinas Kesehatan Kabupaten Jember">
                </div>
                <h3>DINAS KESEHATAN KABUPATEN JEMBER</h3>
                <span>Business Partner</span>
                <p>Kerja sama dalam pengembangan layanan bisnis.</p>
            </div>

            <div class="partner-card">
                <div class="partner-logo">
                    <img class="partner-logo-img" src="{{ asset('image/kalisat.jpg') }}" alt="Rumah Sakit Daerah Kalisat">
                </div>
                <h3>RUMAH SAKIT DAERAH KALISAT</h3>
                <span>Business Partner</span>
                <p>Kerja sama dalam pengembangan layanan bisnis.</p>
            </div>

            <div class="partner-card">
                <div class="partner-logo">
                    <img class="partner-logo-img" src="{{ asset('image/tempurejo.jpg') }}" alt="PT. Tempurejo Jember">
                </div>
                <h3>PT. TEMPUREJO JEMBER</h3>
                <span>Business Partner</span>
                <p>Kerja sama dalam pengembangan layanan bisnis.</p>
            </div>

            <div class="partner-card">
                <div class="partner-logo">
                    <img class="partner-logo-img" src="{{ asset('image/sariguna.png') }}" alt="PT. Sariguna Primatirta Jember">
                </div>
                <h3>PT. SARIGUNA PRIMATIRTA JEMBER</h3>
                <span>Business Partner</span>
                <p>Kerja sama dalam pengembangan layanan bisnis.</p>
            </div>

            <div class="partner-card">
                <div class="partner-logo">
                    <img class="partner-logo-img" src="{{ asset('image/unej.png') }}" alt="Universitas Jember">
                </div>
                <h3>UNIVERSITAS JEMBER</h3>
                <span>Business Partner</span>
                <p>Kerja sama dalam pengembangan layanan bisnis.</p>
            </div>

            <div class="partner-card">
                <div class="partner-logo">
                    <img class="partner-logo-img" src="{{ asset('image/porong.jpg') }}" alt="Rumah Sakit Bhayangkara Porong">
                </div>
                <h3>RUMAH SAKIT BHAYANGKARA PORONG</h3>
                <span>Business Partner</span>
                <p>Kerja sama dalam pengembangan layanan bisnis.</p>
            </div>

            <div class="partner-card">
                <div class="partner-logo">
                    <img class="partner-logo-img" src="{{ asset('image/pdam.jpg') }}" alt="PDAM Lawu Tirta Magetan">
                </div>
                <h3>PDAM LAWU TIRTA MAGETAN</h3>
                <span>Business Partner</span>
                <p>Kerja sama dalam pengembangan layanan bisnis.</p>
            </div>

            <div class="partner-card">
                <div class="partner-logo">
                    <img class="partner-logo-img" src="{{ asset('image/dpm.jpg') }}" alt="DPM PTSP Kab. Jember">
                </div>
                <h3>DPM PTSP KAB.JEMBER</h3>
                <span>Business Partner</span>
                <p>Kerja sama dalam pengembangan layanan bisnis.</p>
            </div>

            <div class="partner-card">
                <div class="partner-logo">
                    <img class="partner-logo-img" src="{{ asset('image/ut.png') }}" alt="Universitas Terbuka">
                </div>
                <h3>UNIVERSITAS TERBUKA</h3>
                <span>Business Partner</span>
                <p>Kerja sama dalam pengembangan layanan bisnis.</p>
            </div>

            <div class="partner-card">
                <div class="partner-logo">
                    <img class="partner-logo-img" src="{{ asset('image/grand.jpg') }}" alt="Grand Petruk Palace Jember">
                </div>
                <h3>GRAND PETRUK PALACE JEMBER</h3>
                <span>Business Partner</span>
                <p>Kerja sama dalam pengembangan layanan bisnis.</p>
            </div>

        </div>
    </section>
@endsection
