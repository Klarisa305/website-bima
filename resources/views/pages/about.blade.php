@extends('layouts.app')

@section('title', 'About - CV BIMA TECHNOLOGIES')

@section('content')
    {{-- HEADER --}}
    <div class="page-header">
        <span class="eyebrow">ABOUT US</span>
        <h1>Mengenal <span>Perusahaan</span></h1>
        <p>CV. Bima Technologies berdiri pada tahun 2016. Kami memenuhi dan mendukung kebutuhan pelanggan di bidang Teknologi dan Informasi.</p>
    </div>

    {{-- ABOUT --}}
    <section class="section">
        <div class="about-grid">
            <div>
                <span class="eyebrow">TENTANG KAMI</span>
                <h2>CV BIMA TECHNOLOGIES</h2>
                <p>
                    CV. Bima Technologies sebagai salah satu perusahaan yang bergerak di bidang jasa Teknologi Dan Informasi yang telah menunjukkan eksistensinya dengan baik di bidangnya.
                </p>
                <p>
                    CV. Bima Technologies telah berkembang menjadi sebuah perusahaan TI yang cukup terpercaya, berpengalaman dan mampu dengan baik melayani karena didukung oleh tim kreatif yang memiliki keahlian serta pengalaman, percaya diri dan responsif.
                </p>
            </div>

            <div class="about-highlight">
                "Technology should solve real problems and create real value."
            </div>
        </div>
    </section>

    {{-- VISI MISI --}}
    <div class="section-bg-soft" style="border-top:1px solid var(--rule); border-bottom:1px solid var(--rule);">
        <section class="section">
            <div class="section-header">
                <span class="eyebrow">OUR DIRECTION</span>
                <h2>Visi &amp; <span>Misi</span></h2>
            </div>

            <div class="vision-grid">
                <div class="vision-card">
                    <h3>Visi</h3>
                    <p>
                        Untuk menjadi penyedia solusi yang terbaik dan kompeten di bidang teknologi di Indonesia.
                    </p>
                </div>

                <div class="vision-card">
                    <h3>Misi</h3>
                    <ul>
                        <li>Fokus pada solusi pelanggan.</li>
                        <li>Membangun iklim perusahaan dengan rasa profesionalisme kreativitas dan inovasi.</li>
                        <li>Meningkatkan nilai bagi stakeholder.</li>
                    </ul>
                </div>
            </div>
        </section>
    </div>

    {{-- STRUKTUR ORGANISASI --}}
    <section class="section">
        <div class="section-header centered">
            <span class="eyebrow">OUR TEAM</span>
            <h2>Struktur <span>Organisasi</span></h2>
            <p>Tim yang bekerja bersama, mencapai tujuan perusahaan.</p>
        </div>

        <div class="organization">
            <!-- LEVEL 1: DIREKTUR -->
            <div class="org-level">
                <div class="person main-person">
                    <div class="avatar">DU</div>
                    <h3>Bayu Raharjo S.Kom</h3>
                    <p>Direktur Utama</p>
                </div>
            </div>

            <div class="org-line"></div>

            <!-- LEVEL 2: MANAGERS -->
            <div class="org-grid">
                <div class="person">
                    <div class="avatar">MO</div>
                    <h3>Nama Manager</h3>
                    <p>Manager Operasional</p>
                </div>

                <div class="person">
                    <div class="avatar">MT</div>
                    <h3>Nama Teknisi</h3>
                    <p>Manager Teknologi</p>
                </div>

                <div class="person">
                    <div class="avatar">KA</div>
                    <h3>Nama Admin</h3>
                    <p>Kepala Administrasi</p>
                </div>
            </div>

            <!-- LEVEL 3: STAFF -->
            <div class="org-grid">
                <div class="person">
                    <div class="avatar">ST</div>
                    <h3>Staff Teknologi</h3>
                    <p>Technology Team</p>
                </div>

                <div class="person">
                    <div class="avatar">SA</div>
                    <h3>Staff Admin</h3>
                    <p>Administration</p>
                </div>

                <div class="person">
                    <div class="avatar">CS</div>
                    <h3>Customer Service</h3>
                    <p>Customer Support</p>
                </div>
            </div>
        </div>
    </section>
@endsection
