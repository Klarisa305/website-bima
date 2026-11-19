@extends('layouts.app')

@section('title', 'Contact - CV BIMA TECHNOLOGIES')

@section('content')
    <!-- HEADER -->
    <div class="page-header">
        <span class="eyebrow">CONTACT US</span>
        <h1>Mari <span>Terhubung</span></h1>
        <p>Konsultasikan kebutuhan sistem informasi, pengembangan aplikasi, infrastruktur IT, maupun peluang kerja sama strategis bersama tim kami.</p>
    </div>

    <!-- CONTACT SECTION -->
    <section class="section">
        <div class="contact-grid">
            <!-- CONTACT PERSON & OFFICE -->
            <div class="contact-info">
                <span class="eyebrow">INFO KONTAK</span>
                <h2 style="font-family: 'Space Grotesk', sans-serif; font-size: 32px; font-weight: 600; color: var(--night); margin-top: 4px; margin-bottom: 24px;">Kantor &amp; Layanan Klien</h2>

                <div class="contact-item">
                    <div class="contact-icon-box">📍</div>
                    <div>
                        <h4>Alamat Kantor</h4>
                        <p>Komplek Karimata Square Blok B1, Jl. Karimata, Sumbersari, Kec. Sumbersari, Kabupaten Jember, Jawa Timur 68121</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon-box">📧</div>
                    <div>
                        <h4>Email Resmi</h4>
                        <p><a href="mailto:cv.bimatechnologies@gmail.com" style="color: var(--blue); font-weight: 600;">cv.bimatechnologies@gmail.com</a></p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon-box">📞</div>
                    <div>
                        <h4>Telepon &amp; WhatsApp</h4>
                        <p><a href="https://wa.me/6282232248889" target="_blank" style="color: var(--blue); font-weight: 600;">0822-3224-8889</a> (Fast Response)</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon-box">🕒</div>
                    <div>
                        <h4>Jam Operasional</h4>
                        <p>Senin – Jumat: 08.00 – 17.00 WIB<br>Sabtu – Minggu: Berdasarkan Perjanjian</p>
                    </div>
                </div>
            </div>

            <!-- FORM -->
            <div class="contact-card" style="background: var(--paper); border: 1px solid var(--rule); border-radius: var(--radius); padding: clamp(28px, 4vw, 42px);">
                <span class="eyebrow" style="margin-bottom: 8px;">KIRIM PESAN</span>
                <h3 style="font-family: 'Space Grotesk', sans-serif; font-size: 24px; font-weight: 600; color: var(--night); margin-bottom: 24px;">Sampaikan Kebutuhan Anda</h3>

                <form id="contactForm" method="POST" action="#" class="contact-form">
                    @csrf
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Nama Lengkap</label>
                            <input type="text" id="name" name="name" required placeholder="Contoh: Budi Santoso">
                        </div>

                        <div class="form-group">
                            <label for="email">Alamat Email</label>
                            <input type="email" id="email" name="email" required placeholder="name@instansi.go.id">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="subject">Subjek / Kebutuhan</label>
                        <input type="text" id="subject" name="subject" placeholder="Contoh: Konsultasi Portal Satu Data / SIMKES">
                    </div>

                    <div class="form-group">
                        <label for="message">Pesan / Detail Kebutuhan</label>
                        <textarea id="message" name="message" rows="5" required placeholder="Jelaskan kebutuhan sistem, perkiraan waktu pelaksanaan, atau pertanyaan Anda..."></textarea>
                    </div>

                    <button type="submit" class="btn" style="width: 100%; justify-content: center; margin-top: 8px;">
                        Kirim Pesan
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </button>
                </form>

                <div id="contactMessage" style="margin-top: 16px; font-size: 13px;"></div>
            </div>
        </div>
    </section>
@endsection
