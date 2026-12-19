<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jomlo Festival 2026 — Sendiri Tetap Seru!</title>
    <meta name="description" content="Festival musik tahunan untuk merayakan kebersamaan, musik indie, dan kenalan baru. Tanpa baper, penuh keseruan.">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <!-- 1. HEADER & NAVIGASI -->
    <header class="navbar">
        <div class="container nav-container">
            <a href="#hero" class="logo">JOMLO<span>FEST</span></a>

            <button class="hamburger" id="hamburger" aria-label="Buka menu navigasi" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <nav class="nav-menu" id="navMenu">
                <a href="#keunggulan">Keunggulan</a>
                <a href="#lineup">Lineup</a>
                <a href="#testimoni">Testimoni</a>
                <a href="#faq">FAQ</a>
                <a href="#tiket" class="btn btn-sm">Beli Tiket</a>
            </nav>
        </div>
    </header>

    <main>
        <!-- 2. HERO SECTION -->
        <section id="hero" class="hero">
            <div class="container hero-grid">
                <div class="hero-content">
                    <span class="badge">14 November 2026 &bull; Stadion Mandala Krida, Yogyakarta</span>
                    <h1>Sendiri Tetap Seru, Nyanyi Bareng di Jomlo Festival!</h1>
                    <p>Bukan sekadar konser musik indie dan pop galau. Ini ruang aman buat kamu yang datang sendiri maupun bareng geng untuk menikmati panggung megah, kuliner malam, dan kenalan baru.</p>
                    <div class="hero-actions">
                        <a href="#tiket" class="btn btn-primary">Amankan Tiketmu</a>
                        <a href="#lineup" class="btn btn-outline">Lihat Lineup</a>
                    </div>
                </div>
                <div class="hero-visual">
                        <img src="{{ asset('images/jomlo_fest.jpeg') }}" alt="Suasana panggung konser Jomlo Festival">
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. KEUNGGULAN / FITUR -->
        <section id="keunggulan" class="section">
            <div class="container">
                <div class="section-header">
                    <h2>Kenapa Wajib Datang?</h2>
                    <p>Empat alasan kenapa malam minggumu tidak akan terasa sepi di sini</p>
                </div>

                <div class="cards-grid">
                    <article class="card">
                        <h3>Lineup Paling Relate</h3>
                        <p>Kurasi 12 musisi indie, pop akustik, dan band nostalgia yang siap mengajak satu stadion karaoke massal.</p>
                    </article>
                    <article class="card">
                        <h3>Zona Kenalan Baru</h3>
                        <p>Ada sesi <em>Speed Befriending</em> dan papan pesan interaktif buat kamu yang datang solo dan ingin dapat teman baru.</p>
                    </article>
                    <article class="card">
                        <h3>Pasar Kuliner Malam</h3>
                        <p>Lebih dari 30 tenant makanan lokal, kopi susu, hingga camilan hangat yang siap menemani waktu tunggu antar panggung.</p>
                    </article>
                    <article class="card">
                        <h3>Photo Booth Neon</h3>
                        <p>Abadikan momen seru dengan instalasi lampu neon tematik yang siap langsung masuk feed media sosialmu.</p>
                    </article>
                </div>
            </div>
        </section>

        <!-- FITUR INTERAKTIF TAMBAHAN: FILTER LINEUP -->
        <section id="lineup" class="section section-alt">
            <div class="container">
                <div class="section-header">
                    <h2>Lineup Pengisi Acara</h2>
                    <p>Ini dia roundown untuk berdendang di panggung Jomlo Festival! </p>
                </div>

                <div class="filter-buttons" role="tablist" aria-label="Filter jadwal lineup">
                    <button class="filter-btn active" data-filter="all">Semua</button>
                </div>

                <div class="lineup-grid">
                    <article class="lineup-card" data-sesi="sore">
                        <h3>LAVORA</h3>
                        <h3>15.30 WIB</h3>
                    </article>
                    <article class="lineup-card" data-sesi="sore">
                        <h3>GUYON WATON</h3>
                        <h3>16.45 WIB</h3>
                    </article>
                    <article class="lineup-card" data-sesi="sore">
                        <h3>AFTERSHINE</h3>
                        <h3>18.00 WIB</h3>
                    </article>
                    <article class="lineup-card" data-sesi="sore">
                        <h3>KING NASSAR</h3>
                        <h3>19.15 WIB</h3>
                    </article>
                    <article class="lineup-card" data-sesi="sore">
                        <h3>DENNY CAKNAN</h3>
                        <h3>20.30 WIB</h3>
                    </article>
                    <article class="lineup-card" data-sesi="sore">
                        <h3>NDX AKA</h3>
                        <h3>22.00 WIB</h3>
                    </article>
                </div>
            </div>
        </section>

        <!-- 4. SOCIAL PROOF (STATISTIK & TESTIMONI) -->
        <section id="testimoni" class="section">
            <div class="container">
                <div class="stats-grid">
                    <div class="stat-item">
                        <h3>15.000++</h3>
                        <p>Pengunjung Edisi Lalu</p>
                    </div>
                    <div class="stat-item">
                        <h3>6</h3>
                        <p>Musisi &amp; Band</p>
                    </div>
                    <div class="stat-item">
                        <h3>1</h3>
                        <p>Panggung Utama</p>
                    </div>
                    <div class="stat-item">
                        <h3>4.9/5</h3>
                        <p>Rating Kepuasan</p>
                    </div>
                </div>

                <div class="section-header" style="margin-top: 3rem;">
                    <h2>Kata Mereka yang Sudah Datang</h2>
                    <p>Datang sendiri, pulang bawa cerita dan teman baru.</p>
                </div>

                <div class="cards-grid three-cols">
                    <blockquote class="testimonial-card">
                        <p>"Awalnya ragu datang sendirian, eh ternyata di Zona Kenalan malah dapat geng baru buat nonton bareng sampai acara selesai."</p>
                        <footer><strong>— Dimas Pratama</strong>, Mahasiswa Yogyakarta</footer>
                    </blockquote>
                    <blockquote class="testimonial-card">
                        <p>"Sound system-nya jernih banget, antrean masuk rapi, dan jadwal tampilnya tepat waktu. Wajib jadi agenda tahunan!"</p>
                        <footer><strong>— Salsabila Putri</strong>, Desainer Grafis</footer>
                    </blockquote>
                    <blockquote class="testimonial-card">
                        <p>"Tenant kulinernya variatif dan harganya masuk akal. Pulang konser hati senang, perut juga kenyang."</p>
                        <footer><strong>— Raka Wijaya</strong>, Karyawan Swasta</footer>
                    </blockquote>
                </div>
            </div>
        </section>

        <!-- FAQ ACCORDION (INTERAKTIVITAS) -->
        <section id="faq" class="section section-alt">
            <div class="container faq-container">
                <div class="section-header">
                    <h2>Pertanyaan yang Sering Ditanyakan</h2>
                    <p>Klik pertanyaan di bawah ini untuk melihat jawabannya.</p>
                </div>

                <div class="faq-item">
                    <button class="faq-question" aria-expanded="false">Apakah boleh datang bersama pasangan atau teman?</button>
                    <div class="faq-answer">
                        <p>Tentu saja boleh! Namanya Jomlo Festival, tapi semua orang bebas datang sendiri, bersama teman, maupun pasangan.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question" aria-expanded="false">Bagaimana cara penukaran e-ticket menjadi gelang?</button>
                    <div class="faq-answer">
                        <p>Tunjukkan bukti konfirmasi pemesanan beserta kartu identitas di booth penukaran tiket mulai pukul 13.00 WIB di hari acara.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question" aria-expanded="false">Apakah tersedia area parkir dan musala?</button>
                    <div class="faq-answer">
                        <p>Ya, area festival dilengkapi kantong parkir resmi untuk motor/mobil, musala yang bersih, serta pos kesehatan siaga.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 5. FORM CTA PENUTUP -->
        <section id="tiket" class="section">
            <div class="container form-wrapper">
                <div class="section-header">
                    <h2>Pesan Tiketmu Sekarang</h2>
                    <p>Kuota Presale terbatas. Simulasikan pemesananmu lewat formulir di bawah ini.</p>
                </div>

                <form id="ticketForm" class="ticket-form" novalidate>
                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" placeholder="Contoh: Budi Santoso" required>
                        <small class="error-msg" id="errorNama"></small>
                    </div>

                    <div class="form-group">
                        <label for="email">Alamat Email</label>
                        <input type="email" id="email" name="email" placeholder="Contoh: budi@email.com" required>
                        <small class="error-msg" id="errorEmail"></small>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="kategori">Kategori Tiket</label>
                            <select id="kategori" name="kategori" required>
                                <option value="75000">Presale — Rp75.000</option>
                                <option value="120000">Regular — Rp120.000</option>
                                <option value="200000">VIP — Rp200.000</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="jumlah">Jumlah Tiket</label>
                            <input type="number" id="jumlah" name="jumlah" min="1" max="5" value="1" required>
                            <small class="error-msg" id="errorJumlah"></small>
                        </div>
                    </div>

                    <div class="total-box">
                        <span>Estimasi Total:</span>
                        <strong id="totalHarga">Rp75.000</strong>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">Pesan Tiket (Simulasi)</button>

                    <div id="formSuccess" class="success-alert" role="status" hidden></div>
                </form>
            </div>
        </section>
    </main>

    <!-- POSTER RESMI JOMLO FEST 2026 -->
<section id="poster" class="section">
    <div class="container">
        <div class="section-header">
            <h2>Poster Resmi Jomlo Festival 2026</h2>
            <p>Simpan posternya biar nggak ketinggalan jadwal, lineup, dan harga tiket resmi.</p>
        </div>

        <div class="poster-wrapper">
            <img src="{{ asset('images/jomlo26.jpg') }}" alt="Poster resmi Jomlo Festival 2026 Jogja Emang Koplo">
        </div>
    </div>
</section>

    <!-- 6. FOOTER -->
    <footer class="footer">
        <div class="container footer-grid">
            <div>
                <a href="#hero" class="logo">JOMLO<span>FEST</span></a>
                <p>Stadion Mandala Krida, Yogyakarta<br>Sabtu, 14 November 2026</p>
            </div>
            <div>
                <h4>Navigasi</h4>
                <ul>
                    <li><a href="#keunggulan">Keunggulan</a></li>
                    <li><a href="#lineup">Lineup</a></li>
                    <li><a href="#testimoni">Testimoni</a></li>
                    <li><a href="#faq">FAQ</a></li>
                </ul>
            </div>
            <div>
                <h4>Ikuti Kami</h4>
                <ul>
                    <li><a href="https://instagram.com" target="_blank" rel="noopener">Instagram</a></li>
                    <li><a href="https://tiktok.com" target="_blank" rel="noopener">TikTok</a></li>
                    <li><a href="mailto:halo@jomlofest.id">halo@jomlofest.id</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 Jomlo Festival. Seluruh hak cipta dilindungi.</p>
        </div>
    </footer>

    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>