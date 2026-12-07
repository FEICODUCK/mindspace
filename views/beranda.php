<?php /* Beranda tamu MindSpace (HomeController). Gaya: Tailwind CSS (CDN) saja, tanpa berkas CSS sendiri. */ ?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MindSpace - Your Safe Space</title>
    <meta name="description" content="Temukan ruang aman untuk memahami diri dan menjaga kesehatan mental bersama MindSpace.">
    <link rel="icon" type="image/svg+xml" href="assets/logo/mindspace-icon.svg">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script>
        tailwind.config = {
            theme: {
                // breakpoint disamakan dengan desain awal: HP <= 600px, tablet <= 900px
                screens: { tablet: '601px', desktop: '901px' },
                extend: {
                    colors: {
                        hp: {
                            green: '#456B5A',
                            sage: '#8BAE9A',
                            cream: '#F7F5EF',
                            dark: '#263B32',
                            muted: '#718076',
                        },
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        jakarta: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    backgroundImage: {
                        cta: "linear-gradient(rgba(29, 48, 40, .84), rgba(29, 48, 40, .92)), url('https://images.unsplash.com/photo-1780295583321-4d9366071f01?auto=format&fit=crop&w=1600&q=70')",
                    },
                },
            },
        };
    </script>
</head>
<body class="font-sans text-hp-dark bg-hp-cream leading-[1.55]">

<header class="sticky top-0 z-[99] bg-hp-cream/95 border-b border-hp-green/10">
    <div class="w-[90%] tablet:w-[88%] max-w-[1160px] mx-auto h-[70px] tablet:h-[82px] flex items-center justify-between">
        <a href="index.php" class="flex items-center">
            <img src="assets/logo/mindspace-logo.svg" alt="MindSpace" class="h-9 tablet:h-10 w-auto">
        </a>

        <nav class="hidden desktop:flex items-center gap-[35px]">
            <a href="#home" class="text-[13px] text-[#69786E] transition hover:text-hp-green">Beranda</a>
            <a href="#about" class="text-[13px] text-[#69786E] transition hover:text-hp-green">Tentang</a>
            <a href="#services" class="text-[13px] text-[#69786E] transition hover:text-hp-green">Layanan</a>
            <a href="#steps" class="text-[13px] text-[#69786E] transition hover:text-hp-green">Cara Kerja</a>
        </nav>

        <div class="flex items-center gap-[13px] tablet:gap-[22px] text-[11px] tablet:text-[13px] font-semibold">
            <a href="<?= url('auth', 'login') ?>" class="text-hp-green">Login</a>
            <a href="<?= url('auth', 'register') ?>" class="bg-hp-green text-white py-[10px] px-[15px] tablet:py-3 tablet:px-[23px] rounded-lg transition hover:bg-hp-dark">Daftar</a>
        </div>
    </div>
</header>

<main>

    <!-- HERO -->
    <section class="pt-[55px] tablet:pt-[75px] pb-[35px] overflow-hidden" id="home">
        <div class="w-[90%] tablet:w-[88%] max-w-[1160px] mx-auto grid grid-cols-1 desktop:grid-cols-[1.05fr_.95fr] items-center gap-[45px] min-h-[420px]">
            <div>
                <h1 class="font-jakarta text-[43px] tablet:text-[clamp(42px,5vw,64px)] font-extrabold leading-[1.19] tracking-[-2.5px] mt-[25px] mb-5">
                    Find Your Space,
                    <span class="block text-hp-green">Find Your Peace.</span>
                </h1>

                <p class="text-hp-muted max-w-[490px] leading-[1.9] text-sm">
                    Setiap perasaan layak didengar. MindSpace hadir
                    sebagai ruang aman bagi mahasiswa untuk mengenali
                    diri, mendapatkan dukungan, dan menjaga kesehatan mental.
                </p>

                <div class="flex flex-wrap gap-[13px] mt-[30px]">
                    <a href="<?= url('auth', 'register') ?>" class="inline-flex items-center justify-center gap-[18px] py-[15px] px-[22px] rounded-lg text-[13px] font-semibold transition bg-hp-green text-white hover:bg-hp-dark">
                        Mulai Sekarang
                        <span>→</span>
                    </a>

                    <a href="#about" class="inline-flex items-center justify-center gap-[18px] py-[15px] px-[22px] rounded-lg text-[13px] font-semibold transition border border-[#C5D1C8] text-hp-green hover:bg-[#E8EEE8]">
                        Kenali MindSpace
                    </a>
                </div>
            </div>

            <div class="relative flex items-center justify-center min-h-[330px] tablet:min-h-[380px] desktop:min-h-[420px]">
                <div class="absolute rounded-full bg-[#E0EAE1] w-[280px] h-[280px] tablet:w-[350px] tablet:h-[350px]"></div>
                <div class="absolute rounded-full bg-[#BDD0C2] opacity-60 w-[210px] h-[210px] tablet:w-[260px] tablet:h-[260px]"></div>

                <div class="relative z-[2] w-full max-w-[440px]">
                    <svg class="w-full h-auto" viewBox="0 0 450 430" xmlns="http://www.w3.org/2000/svg">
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

                <div class="absolute z-[3] bottom-[25px] tablet:bottom-[55px] right-0 flex items-center gap-3 py-[15px] px-5 bg-white rounded-xl shadow-[0_12px_35px_rgba(38,59,50,.12)]">
                    <span class="text-[26px] text-hp-green">♡</span>
                    <div>
                        <strong class="block text-xs">You matter.</strong>
                        <small class="block text-[10px] text-hp-muted mt-[5px]">Your feelings are valid.</small>
                    </div>
                </div>

                <div class="absolute z-[3] top-[10px] tablet:top-10 left-0 bg-white text-hp-green py-3 px-[17px] rounded-[30px] text-[10px] shadow-[0_8px_25px_rgba(38,59,50,.08)]">
                    <span>✦</span> Take a moment for yourself
                </div>

                <!-- Foto: Unsplash -->
                <figure class="absolute z-[3] m-0 overflow-hidden bg-[#CFE0D3] border-4 border-white shadow-[0_12px_35px_rgba(38,59,50,.15)] top-1 tablet:top-2 right-[14px] w-[84px] h-[84px] tablet:w-[118px] tablet:h-[118px] rounded-full">
                    <img class="block w-full h-full object-cover"
                         src="https://images.unsplash.com/photo-1780295583321-4d9366071f01?auto=format&fit=crop&w=300&h=300&q=70"
                         alt="Daun hijau yang disinari cahaya matahari" width="150" height="150">
                </figure>
                <figure class="absolute z-[3] m-0 overflow-hidden bg-[#CFE0D3] border-4 border-white shadow-[0_12px_35px_rgba(38,59,50,.15)] bottom-[6px] left-0 tablet:left-2 w-[110px] h-20 tablet:w-[170px] tablet:h-[120px] rounded-2xl">
                    <img class="block w-full h-full object-cover"
                         src="https://images.unsplash.com/photo-1643148636637-58b3eb95cdad?auto=format&fit=crop&w=420&h=300&q=70"
                         alt="Buku jurnal dan secangkir kopi di atas meja" width="210" height="150">
                </figure>
            </div>

        </div>
    </section>

    <!-- ABOUT -->
    <section class="bg-white py-[70px] tablet:py-[100px]" id="about">
        <div class="w-[90%] tablet:w-[88%] max-w-[1160px] mx-auto grid grid-cols-1 desktop:grid-cols-[.95fr_1.05fr] gap-[45px] desktop:gap-[95px] items-center">

            <div class="relative min-h-[420px] bg-[#EAF0EA] rounded-[20px] grid place-items-center overflow-hidden after:content-[''] after:absolute after:inset-0 after:bg-[linear-gradient(180deg,rgba(38,59,50,0)_45%,rgba(38,59,50,.4))]">
                <img class="absolute inset-0 w-full h-full object-cover" src="https://images.unsplash.com/photo-1757743066530-e06e9757468a?auto=format&fit=crop&w=900&h=840&q=70"
                     alt="Tanaman sukulen hijau dalam cahaya lembut" width="450" height="420" loading="lazy">

                <div class="relative z-[2] w-[245px] bg-white rounded-[17px] text-center py-8 px-5 shadow-[0_15px_35px_rgba(38,59,50,.09)]">
                    <img src="assets/logo/mindspace-icon.svg" alt="Logo MindSpace" class="w-[60px] h-[60px] mx-auto">
                    <h3 class="mt-[17px] font-jakarta font-bold text-[18.72px]">MindSpace</h3>
                    <p class="text-[11px] text-hp-muted mt-[7px]">A little space for a better you.</p>
                    <div class="h-px bg-[#E7ECE7] my-5"></div>
                    <small class="text-hp-green text-[8px] tracking-[1.5px] font-bold">MENTAL WELL-BEING SUPPORT</small>
                </div>

                <span class="absolute z-[2] top-[35px] right-[35px] text-white text-[35px]">✳</span>
            </div>

            <div>
                <h2 class="font-jakarta font-bold text-[30px] tablet:text-[37px] leading-[1.3] tracking-[-1px] my-[19px]">
                    Your Mind Deserves
                    <span class="text-hp-green">Care Too.</span>
                </h2>

                <p class="text-hp-muted text-[13px] leading-[2] mb-[15px]">
                    MindSpace merupakan sistem informasi manajemen
                    konseling kesehatan mental kampus yang dirancang
                    untuk mempermudah mahasiswa mengakses layanan konseling.
                </p>

                <p class="text-hp-muted text-[13px] leading-[2] mb-[15px]">
                    Mulai dari mengenali kondisi diri melalui asesmen,
                    memilih layanan Reguler atau Premium, hingga membuat janji
                    pertemuan daring maupun luring dengan konselor.
                    Semua dapat dilakukan dalam satu platform.
                </p>

                <a href="#services" class="inline-flex items-center gap-3 text-hp-green text-xs font-bold mt-[15px]">
                    Lihat Layanan Kami <span>→</span>
                </a>
            </div>

        </div>
    </section>

    <!-- SERVICES -->
    <section class="bg-hp-cream py-[70px] tablet:py-[100px]" id="services">
        <div class="w-[90%] tablet:w-[88%] max-w-[1160px] mx-auto">

            <div class="text-center mb-[50px]">
                <h2 class="font-jakarta font-bold text-[30px] tablet:text-[37px] leading-[1.3] tracking-[-1px] my-[19px]">Pilih Layanan yang Sesuai.</h2>
                <p class="text-hp-muted text-[13px] leading-[1.8]">
                    MindSpace menyediakan dua jenis layanan, Reguler dan Premium.
                    Keduanya dapat dijalani secara daring maupun luring.
                </p>
            </div>

            <div class="grid grid-cols-1 desktop:grid-cols-2 gap-[22px] max-w-[820px] mx-auto">

                <article class="relative bg-white p-[30px] border border-[#E9ECE6] rounded-[15px] transition duration-[250ms] hover:-translate-y-1.5 hover:shadow-[0_15px_35px_rgba(38,59,50,.08)]">
                    <div class="w-[53px] h-[53px] grid place-items-center bg-[#EAF0EA] text-hp-green rounded-[14px] text-2xl">♡</div>
                    <span class="absolute right-[30px] top-[35px] font-jakarta text-xs text-[#A8B8AC] font-bold">01</span>
                    <h3 class="font-jakarta font-bold text-[17px] mt-[25px] mb-3">Layanan Reguler</h3>
                    <p class="text-hp-muted text-xs leading-[1.9]">
                        Layanan konseling dasar untuk berbagi cerita dan berdiskusi
                        bersama konselor kampus mengenai hal yang sedang kamu hadapi.
                    </p>
                    <div class="flex gap-2 mt-[18px]">
                        <span class="bg-[#EAF0EA] text-hp-green text-[11px] font-bold py-[5px] px-3 rounded-full">Daring</span>
                        <span class="bg-[#EAF0EA] text-hp-green text-[11px] font-bold py-[5px] px-3 rounded-full">Luring</span>
                    </div>
                    <a href="<?= url('auth', 'login') ?>" class="inline-block text-hp-green text-[11px] font-bold mt-5">Pilih Layanan Reguler →</a>
                </article>

                <article class="relative bg-white p-[30px] border border-hp-sage rounded-[15px] shadow-[0_15px_35px_rgba(38,59,50,.08)] transition duration-[250ms] hover:-translate-y-1.5">
                    <div class="w-[53px] h-[53px] grid place-items-center bg-[#EAF0EA] text-hp-green rounded-[14px] text-2xl">✧</div>
                    <span class="absolute right-[30px] top-[35px] font-jakarta text-xs text-[#A8B8AC] font-bold">02</span>
                    <h3 class="font-jakarta font-bold text-[17px] mt-[25px] mb-3">Layanan Premium</h3>
                    <p class="text-hp-muted text-xs leading-[1.9]">
                        Layanan konseling dengan pendampingan yang lebih intensif
                        dan personal bagi kamu yang membutuhkan dukungan lebih mendalam.
                    </p>
                    <div class="flex gap-2 mt-[18px]">
                        <span class="bg-[#EAF0EA] text-hp-green text-[11px] font-bold py-[5px] px-3 rounded-full">Daring</span>
                        <span class="bg-[#EAF0EA] text-hp-green text-[11px] font-bold py-[5px] px-3 rounded-full">Luring</span>
                    </div>
                    <a href="<?= url('auth', 'login') ?>" class="inline-block text-hp-green text-[11px] font-bold mt-5">Pilih Layanan Premium →</a>
                </article>

            </div>

            <div class="grid grid-cols-1 desktop:grid-cols-2 gap-[22px] max-w-[820px] mt-7 mx-auto">
                <div class="bg-white border border-dashed border-hp-sage rounded-[15px] py-5 px-6">
                    <strong class="block font-jakarta text-sm text-hp-dark mb-[6px]">Pertemuan Daring</strong>
                    <small class="text-hp-muted text-xs leading-[1.8]">Konseling secara online, dari mana saja kamu merasa nyaman.</small>
                </div>
                <div class="bg-white border border-dashed border-hp-sage rounded-[15px] py-5 px-6">
                    <strong class="block font-jakarta text-sm text-hp-dark mb-[6px]">Pertemuan Luring</strong>
                    <small class="text-hp-muted text-xs leading-[1.8]">Konseling tatap muka langsung bersama konselor di kampus.</small>
                </div>
            </div>

        </div>
    </section>

    <!-- STEPS -->
    <section class="bg-white py-[70px] tablet:py-[100px]" id="steps">
        <div class="w-[90%] tablet:w-[88%] max-w-[1160px] mx-auto">

            <div class="text-center mb-[50px]">
                <h2 class="font-jakarta font-bold text-[30px] tablet:text-[37px] leading-[1.3] tracking-[-1px] my-[19px]">Tiga Langkah untuk Memulai</h2>
                <p class="text-hp-muted text-[13px] leading-[1.8]">
                    Perjalanan memahami diri bisa dimulai
                    dari langkah sederhana.
                </p>
            </div>

            <div class="grid grid-cols-1 tablet:grid-cols-3 gap-[35px]">

                <div class="relative">
                    <span class="font-jakarta text-[42px] font-extrabold text-hp-sage">01</span>
                    <div class="h-[2px] w-full bg-[#E3EBE4] my-5"></div>
                    <h3 class="font-jakarta font-bold text-base mb-3">Create Your Account</h3>
                    <p class="text-xs leading-[1.9] text-hp-muted">
                        Daftarkan akun mahasiswa menggunakan
                        informasi akademikmu.
                    </p>
                </div>

                <div class="relative">
                    <span class="font-jakarta text-[42px] font-extrabold text-hp-sage">02</span>
                    <div class="h-[2px] w-full bg-[#E3EBE4] my-5"></div>
                    <h3 class="font-jakarta font-bold text-base mb-3">Know Yourself</h3>
                    <p class="text-xs leading-[1.9] text-hp-muted">
                        Isi asesmen untuk mengenali kebutuhan
                        dan kondisi dirimu.
                    </p>
                </div>

                <div class="relative">
                    <span class="font-jakarta text-[42px] font-extrabold text-hp-sage">03</span>
                    <div class="h-[2px] w-full bg-[#E3EBE4] my-5"></div>
                    <h3 class="font-jakarta font-bold text-base mb-3">Meet Your Counselor</h3>
                    <p class="text-xs leading-[1.9] text-hp-muted">
                        Pilih layanan Reguler atau Premium, lalu buat janji
                        daring atau luring dengan konselor.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="bg-cta bg-hp-dark bg-center bg-cover bg-no-repeat py-[85px] text-center">
        <div class="w-[90%] tablet:w-[88%] max-w-[750px] mx-auto">
            <span class="inline-flex items-center gap-[9px] text-[11px] font-bold tracking-[1.8px] text-hp-sage">A SPACE FOR YOU</span>
            <h2 class="font-jakarta font-bold text-[clamp(30px,4vw,44px)] leading-[1.3] text-white my-5">
                You Don't Have to
                Figure It All Out Alone.
            </h2>
            <p class="text-[13px] leading-[1.9] text-[#C5D2C8] mb-7">
                Tidak apa-apa untuk memulai secara perlahan.
                Berikan dirimu kesempatan untuk didengar.
            </p>
            <a href="<?= url('auth', 'register') ?>" class="inline-flex items-center gap-[15px] bg-hp-cream text-hp-dark py-[15px] px-6 rounded-lg text-xs font-bold">
                Ayo Mulai
            </a>
        </div>
    </section>

</main>

<!-- FOOTER -->
<footer class="bg-[#1D3028] text-white pt-[55px]">
    <div class="w-[90%] tablet:w-[88%] max-w-[1160px] mx-auto grid grid-cols-2 tablet:grid-cols-[2fr_1fr_1fr] gap-[35px] tablet:gap-[50px] pb-[45px]">

        <div class="col-span-2 tablet:col-span-1">
            <a href="index.php" class="inline-flex items-center">
                <img src="assets/logo/mindspace-logo-dark.svg" alt="MindSpace" class="h-10 w-auto">
            </a>
            <p class="max-w-[270px] text-[#B9C9BE] text-[11px] leading-[1.9] mt-[18px]">
                A safe space to understand yourself
                and take care of your mental well-being.
            </p>
        </div>

        <div class="flex flex-col gap-[15px]">
            <h4 class="font-jakarta font-bold text-[13px] mb-[5px]">Explore</h4>
            <a href="#home" class="text-[#B9C9BE] text-[11px]">Beranda</a>
            <a href="#about" class="text-[#B9C9BE] text-[11px]">Tentang</a>
            <a href="#services" class="text-[#B9C9BE] text-[11px]">Layanan</a>
        </div>

        <div class="flex flex-col gap-[15px]">
            <h4 class="font-jakarta font-bold text-[13px] mb-[5px]">Account</h4>
            <a href="<?= url('auth', 'login') ?>" class="text-[#B9C9BE] text-[11px]">Login</a>
            <a href="<?= url('auth', 'register') ?>" class="text-[#B9C9BE] text-[11px]">Daftar</a>
        </div>

    </div>

    <div class="w-[90%] tablet:w-[88%] max-w-[1160px] mx-auto flex flex-col tablet:flex-row tablet:justify-between gap-[10px] py-5 border-t border-[#40564A] text-[#B9C9BE] text-[10px]">
        <span>&copy; <?= date('Y') ?> MindSpace. All rights reserved.</span>
    </div>
</footer>

</body>
</html>
