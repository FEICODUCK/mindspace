<?php /* Beranda tamu MindSpace (HomeController). Gaya: assets/homepage.css */ ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MindSpace - Your Safe Space</title>
    <meta name="description" content="Temukan ruang aman untuk memahami diri dan menjaga kesehatan mental bersama MindSpace.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="assets/homepage.css">
</head>
<body class="homepage">

<header class="hp-navbar">
    <div class="hp-container hp-nav-inner">
        <a href="index.php" class="hp-brand">
            <span class="hp-brand-icon">M</span>
            MindSpace
        </a>

        <nav class="hp-nav-links">
            <a href="#home">Beranda</a>
            <a href="#about">Tentang</a>
            <a href="#services">Layanan</a>
            <a href="#steps">Cara Kerja</a>
        </nav>

        <div class="hp-nav-actions">
            <a href="<?= url('auth', 'login') ?>" class="hp-login">Login</a>
            <a href="<?= url('auth', 'register') ?>" class="hp-register">Daftar</a>
        </div>
    </div>
</header>

<main>

    <!-- HERO -->
    <section class="hp-hero" id="home">
        <div class="hp-container hp-hero-grid">
            <div class="hp-hero-content">
                <h1>
                    Find Your Space,
                    <span>Find Your Peace.</span>
                </h1>

                <p>
                    Setiap perasaan layak didengar. MindSpace hadir
                    sebagai ruang aman bagi mahasiswa untuk mengenali
                    diri, mendapatkan dukungan, dan menjaga kesehatan mental.
                </p>

                <div class="hp-hero-buttons">
                    <a href="<?= url('auth', 'register') ?>" class="hp-btn-primary">
                        Mulai Sekarang
                        <span>→</span>
                    </a>

                    <a href="#about" class="hp-btn-outline">
                        Kenali MindSpace
                    </a>
                </div>
            </div>

            <div class="hp-hero-visual">
                <div class="hp-blob hp-blob-one"></div>
                <div class="hp-blob hp-blob-two"></div>

                <div class="hp-illustration">
                    <svg viewBox="0 0 450 430" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="225" cy="210" r="155" fill="#DCE8DF"/>
                        <circle cx="225" cy="210" r="115" fill="#8BAE9A" opacity=".4"/>

                        <path d="M225 305C178 271 135 232 135 183C135 146 162 123 196 123C211 123 224 132 225 145C236 132 249 123 264 123C298 123 315 146 315 183C315 232 272 271 225 305Z" fill="#456B5A"/>

                        <path d="M225 145C225 132 211 123 196 123" stroke="#F7F5EF" stroke-width="5" fill="none" stroke-linecap="round"/>

                        <path d="M80 330C60 270 80 200 125 150" stroke="#456B5A" stroke-width="4" fill="none" stroke-linecap="round"/>
                        <path d="M370 330C390 270 370 200 325 150" stroke="#456B5A" stroke-width="4" fill="none" stroke-linecap="round"/>

                        <path d="M95 280C70 260 72 235 90 225C110 240 112 260 95 280Z" fill="#8BAE9A"/>
                        <path d="M355 280C380 260 378 235 360 225C340 240 338 260 355 280Z" fill="#8BAE9A"/>

                        <circle cx="115" cy="105" r="9" fill="#456B5A"/>
                        <circle cx="335" cy="100" r="7" fill="#8BAE9A"/>
                        <path d="M335 320L345 330L335 340L325 330Z" fill="#456B5A"/>
                    </svg>
                </div>

                <div class="hp-floating-note">
                    <span class="hp-note-icon">♡</span>
                    <div>
                        <strong>You matter.</strong>
                        <small>Your feelings are valid.</small>
                    </div>
                </div>

                <div class="hp-floating-tag">
                    <span>✦</span> Take a moment for yourself
                </div>

                <!-- Foto: Unsplash -->
                <figure class="hp-photo hp-photo-leaf">
                    <img src="https://images.unsplash.com/photo-1780295583321-4d9366071f01?auto=format&fit=crop&w=300&h=300&q=70"
                         alt="Daun hijau yang disinari cahaya matahari" width="150" height="150">
                </figure>
                <figure class="hp-photo hp-photo-journal">
                    <img src="https://images.unsplash.com/photo-1643148636637-58b3eb95cdad?auto=format&fit=crop&w=420&h=300&q=70"
                         alt="Buku jurnal dan secangkir kopi di atas meja" width="210" height="150">
                </figure>
            </div>

        </div>
    </section>

    <!-- ABOUT -->
    <section class="hp-about hp-section" id="about">
        <div class="hp-container hp-about-grid">

            <div class="hp-about-visual">
                <img class="hp-about-photo" src="https://images.unsplash.com/photo-1757743066530-e06e9757468a?auto=format&fit=crop&w=900&h=840&q=70"
                     alt="Tanaman sukulen hijau dalam cahaya lembut" width="450" height="420" loading="lazy">

                <div class="hp-about-card">
                    <span class="hp-about-symbol">M</span>
                    <h3>MindSpace</h3>
                    <p>A little space for a better you.</p>
                    <div class="hp-about-line"></div>
                    <small>MENTAL WELL-BEING SUPPORT</small>
                </div>

                <span class="hp-about-decoration">✳</span>
            </div>

            <div class="hp-about-content">
                <span class="hp-section-label">GET TO KNOW US</span>

                <h2>
                    Your Mind Deserves
                    <span>Care Too.</span>
                </h2>

                <p>
                    MindSpace merupakan sistem informasi manajemen
                    konseling kesehatan mental kampus yang dirancang
                    untuk mempermudah mahasiswa mengakses layanan konseling.
                </p>

                <p>
                    Mulai dari mengenali kondisi diri melalui asesmen,
                    memilih layanan Reguler atau Premium, hingga membuat janji
                    pertemuan daring maupun luring dengan konselor.
                    Semua dapat dilakukan dalam satu platform.
                </p>

                <a href="#services" class="hp-text-link">
                    Lihat Layanan Kami <span>→</span>
                </a>
            </div>

        </div>
    </section>

    <!-- SERVICES -->
    <section class="hp-services hp-section" id="services">
        <div class="hp-container">

            <div class="hp-section-heading">
                <span class="hp-section-label">WHAT WE OFFER</span>
                <h2>Pilih Layanan yang Sesuai.</h2>
                <p>
                    MindSpace menyediakan dua jenis layanan, Reguler dan Premium.
                    Keduanya dapat dijalani secara daring maupun luring.
                </p>
            </div>

            <div class="hp-service-grid hp-service-grid-two">

                <article class="hp-service-card">
                    <div class="hp-service-icon">♡</div>
                    <span class="hp-service-number">01</span>
                    <h3>Layanan Reguler</h3>
                    <p>
                        Layanan konseling dasar untuk berbagi cerita dan berdiskusi
                        bersama konselor kampus mengenai hal yang sedang kamu hadapi.
                    </p>
                    <div class="hp-service-modes">
                        <span class="hp-mode">Daring</span>
                        <span class="hp-mode">Luring</span>
                    </div>
                    <a href="<?= url('auth', 'login') ?>">Pilih Layanan Reguler →</a>
                </article>

                <article class="hp-service-card hp-service-featured">
                    <div class="hp-service-icon">✧</div>
                    <span class="hp-service-number">02</span>
                    <h3>Layanan Premium</h3>
                    <p>
                        Layanan konseling dengan pendampingan yang lebih intensif
                        dan personal bagi kamu yang membutuhkan dukungan lebih mendalam.
                    </p>
                    <div class="hp-service-modes">
                        <span class="hp-mode">Daring</span>
                        <span class="hp-mode">Luring</span>
                    </div>
                    <a href="<?= url('auth', 'login') ?>">Pilih Layanan Premium →</a>
                </article>

            </div>

            <div class="hp-mode-info">
                <div>
                    <strong>Pertemuan Daring</strong>
                    <small>Konseling secara online, dari mana saja kamu merasa nyaman.</small>
                </div>
                <div>
                    <strong>Pertemuan Luring</strong>
                    <small>Konseling tatap muka langsung bersama konselor di kampus.</small>
                </div>
            </div>

        </div>
    </section>

    <!-- STEPS -->
    <section class="hp-steps hp-section" id="steps">
        <div class="hp-container">

            <div class="hp-section-heading">
                <span class="hp-section-label">GETTING STARTED</span>
                <h2>Three Steps to Begin.</h2>
                <p>
                    Memulai perjalanan memahami diri bisa dimulai
                    dari langkah sederhana.
                </p>
            </div>

            <div class="hp-step-grid">

                <div class="hp-step">
                    <span class="hp-step-number">01</span>
                    <div class="hp-step-line"></div>
                    <h3>Create Your Account</h3>
                    <p>
                        Daftarkan akun mahasiswa menggunakan
                        informasi akademikmu.
                    </p>
                </div>

                <div class="hp-step">
                    <span class="hp-step-number">02</span>
                    <div class="hp-step-line"></div>
                    <h3>Know Yourself</h3>
                    <p>
                        Isi asesmen untuk mengenali kebutuhan
                        dan kondisi dirimu.
                    </p>
                </div>

                <div class="hp-step">
                    <span class="hp-step-number">03</span>
                    <div class="hp-step-line"></div>
                    <h3>Meet Your Counselor</h3>
                    <p>
                        Pilih layanan Reguler atau Premium, lalu buat janji
                        daring atau luring dengan konselor.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="hp-cta">
        <div class="hp-container hp-cta-inner">
            <span class="hp-section-label">A SPACE FOR YOU</span>
            <h2>
                You Don't Have to
                Figure It All Out Alone.
            </h2>
            <p>
                Tidak apa-apa untuk memulai secara perlahan.
                Berikan dirimu kesempatan untuk didengar.
            </p>
            <a href="<?= url('auth', 'register') ?>" class="hp-btn-light">
                Start Your Journey <span>→</span>
            </a>
        </div>
    </section>

</main>

<!-- FOOTER -->
<footer class="hp-footer">
    <div class="hp-container hp-footer-main">

        <div class="hp-footer-brand">
            <a href="index.php" class="hp-brand hp-footer-logo">
                <span class="hp-brand-icon">M</span>
                MindSpace
            </a>
            <p>
                A safe space to understand yourself
                and take care of your mental well-being.
            </p>
        </div>

        <div class="hp-footer-links">
            <h4>Explore</h4>
            <a href="#home">Beranda</a>
            <a href="#about">Tentang</a>
            <a href="#services">Layanan</a>
        </div>

        <div class="hp-footer-links">
            <h4>Account</h4>
            <a href="<?= url('auth', 'login') ?>">Login</a>
            <a href="<?= url('auth', 'register') ?>">Daftar</a>
        </div>

    </div>

    <div class="hp-container hp-footer-bottom">
        <span>© <?= date('Y') ?> MindSpace. All rights reserved.</span>
        <span>Made with care ♡</span>
        <span class="hp-credit">
            Foto oleh Uran Wang, Priscilla Du Preez, dan Christian Lue di
            <a href="https://unsplash.com" target="_blank" rel="noopener">Unsplash</a>
        </span>
    </div>
</footer>

</body>
</html>