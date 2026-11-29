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
            <p>Struktur kepemimpinan dan tim profesional CV Bima Technologies.</p>
        </div>

        <div class="org-scroll-hint">
            <span>&larr; Geser untuk melihat struktur organisasi lengkap &rarr;</span>
        </div>

        <div class="org-tree-wrapper">
            <div class="org-tree">
                <ul>
                    <li>
                        <!-- LEVEL 1: DIREKTUR -->
                        <div class="person main-person">
                            <div class="avatar">BR</div>
                            <h3>Bp Bayu Raharjo</h3>
                            <span class="role-badge">Direktur</span>
                        </div>

                        <!-- LEVEL 2: DUA CABANG -->
                        <ul>
                            <!-- CABANG KIRI: Official SPV & HR -->
                            <li>
                                <div class="person">
                                    <div class="avatar">NU</div>
                                    <h3>Nadya Ulhaq</h3>
                                    <span class="role-badge">Official SPV &amp; HR</span>
                                </div>
                            </li>

                            <!-- CABANG KANAN: Commercial SPU & Subordinates -->
                            <li class="branch-leader">
                                <div class="person leader-person">
                                    <div class="avatar">AK</div>
                                    <h3>Andre Krisna Pratama</h3>
                                    <span class="role-badge">Commercial SPU, Infrastruktur</span>
                                    <span class="role-sub">ISP Team Leader</span>
                                </div>

                                <!-- LEVEL 3: TIGA BAWAHAN ANDRE -->
                                <ul>
                                    <li>
                                        <div class="person sub-person">
                                            <div class="avatar">NI</div>
                                            <h3>Nabila Indah Palupi</h3>
                                            <span class="role-badge">Administrasi</span>
                                        </div>
                                    </li>

                                    <li>
                                        <div class="person sub-person">
                                            <div class="avatar">MA</div>
                                            <h3>Mudrik Azzain</h3>
                                            <span class="role-badge">Teknisi LSP</span>
                                        </div>
                                    </li>

                                    <li>
                                        <div class="person sub-person">
                                            <div class="avatar">FA</div>
                                            <h3>FARIS</h3>
                                            <span class="role-badge">LSP</span>
                                        </div>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </section>
@endsection
