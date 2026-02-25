<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Future X BPPI · Temukan Impianmu</title>
    <!-- Tailwind via CDN + gradient/ring support -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- extra font & icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <style>
        body { font-family: 'Inter', system-ui, sans-serif; }
        /* subtle slide animation for cards (optional) */
        .hover-glow:hover { box-shadow: 0 20px 30px -10px rgba(79, 70, 229, 0.15); }
        .partner-scroll {
            mask-image: linear-gradient(to right, transparent, black 10%, black 90%, transparent);
        }
    </style>
</head>
<body class="bg-gradient-to-b from-slate-50 to-white text-slate-800 antialiased">

    <!-- ===== HEADER (simulasi include, langsung diletakkan agar utuh) ===== -->
    <?php include "../layout/header.php" ?>

    <!-- ===== HERO SECTION ===== -->
    <section class="max-w-7xl mx-auto px-6 md:px-8 pt-8 pb-12 md:pt-12 md:pb-20 flex flex-col md:flex-row items-center gap-10 lg:gap-16">
        <div class="flex-1 text-center md:text-left">
            <div class="inline-block bg-indigo-50 text-indigo-700 text-sm font-medium px-4 py-1.5 rounded-full mb-6 shadow-sm">✨ #1 JobFair 2024</div>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight tracking-tight text-slate-800">
                Temukan Job <span class="text-indigo-600 relative">Impian<span class="absolute -bottom-2 left-0 w-full h-1 bg-indigo-200 rounded-full"></span></span><br>Kamu di Event Kami
            </h1>
            <p class="text-lg text-slate-600 mt-6 max-w-2xl mx-auto md:mx-0">Ikuti event kami untuk mendapatkan akses ke berbagai lowongan pekerjaan dari perusahaan terkemuka dan wujudkan karir impianmu.</p>
            <div class="mt-8 flex flex-wrap gap-4 justify-center md:justify-start">
                <a href="tiket.php" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-7 py-3.5 rounded-full shadow-lg shadow-indigo-200 transition flex items-center gap-2 text-base">
                    <i class="ph ph-ticket"></i> Registrasi sekarang
                </a>
            </div>
            <!-- angka kecil (stats) -->
            <div class="flex items-center justify-center md:justify-start gap-6 mt-10 text-slate-500">
                <div><span class="font-bold text-2xl text-slate-800">200+</span> <span class="text-sm">perusahaan</span></div>
                <div class="w-px h-6 bg-slate-300"></div>
                <div><span class="font-bold text-2xl text-slate-800">15k</span> <span class="text-sm">alumni</span></div>
                <div class="w-px h-6 bg-slate-300"></div>
                <div><span class="font-bold text-2xl text-slate-800">40+</span> <span class="text-sm">kampus</span></div>
            </div>
        </div>
        <div class="flex-1 flex justify-center">
            <div class="relative w-72 md:w-80 lg:w-96">
                <div class="absolute inset-0 bg-indigo-200 rounded-full blur-3xl opacity-30 -z-10"></div>
                <img src="img/people.png" alt="people 3d abstract" class="w-full drop-shadow-2xl">
                <!-- fallback: gambar 3D orang (anda bisa ganti dengan png) -->
            </div>
        </div>
    </section>

    <!-- ===== SERVICE SECTION (Kenapa Memilih Kami) ===== -->
    <section class="bg-white py-20">
        <div class="max-w-7xl mx-auto px-6 md:px-8">
            <div class="text-center max-w-3xl mx-auto">
                <h3 class="text-3xl md:text-4xl font-bold text-slate-800 mb-3">Kenapa Harus <span class="text-indigo-600">Memilih Kami</span></h3>
                <p class="text-slate-500 text-lg">Kami membantu ribuan talenta mendapatkan pekerjaan impian melalui event eksklusif.</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mt-16">
                <!-- card 1 -->
                <div class="bg-slate-50/80 rounded-3xl p-8 border border-slate-200 hover:border-indigo-200 transition hover-glow group">
                    <div class="w-14 h-14 bg-indigo-100 rounded-2xl flex items-center justify-center text-indigo-700 text-3xl mb-6 group-hover:scale-110 transition"><i class="ph ph-star"></i></div>
                    <h4 class="text-xl font-bold mb-2">Lowongan Terbaik</h4>
                    <p class="text-slate-500">Kami menyediakan lowongan terseleksi dari perusahaan terpercaya di berbagai industri.</p>
                </div>
                <!-- card 2 -->
                <div class="bg-slate-50/80 rounded-3xl p-8 border border-slate-200 hover:border-indigo-200 transition hover-glow group">
                    <div class="w-14 h-14 bg-indigo-100 rounded-2xl flex items-center justify-center text-indigo-700 text-3xl mb-6 group-hover:scale-110 transition"><i class="ph ph-briefcase"></i></div>
                    <h4 class="text-xl font-bold mb-2">Peluang Karir</h4>
                    <p class="text-slate-500">Sesuai minat dan keahlianmu, kami jembatani dengan employer terbaik.</p>
                </div>
                <!-- card 3 -->
                <div class="bg-slate-50/80 rounded-3xl p-8 border border-slate-200 hover:border-indigo-200 transition hover-glow group">
                    <div class="w-14 h-14 bg-indigo-100 rounded-2xl flex items-center justify-center text-indigo-700 text-3xl mb-6 group-hover:scale-110 transition"><i class="ph ph-network"></i></div>
                    <h4 class="text-xl font-bold mb-2">Jaringan Luas</h4>
                    <p class="text-slate-500">Bangun koneksi dengan perusahaan terkemuka melalui jaringan profesional kami.</p>
                </div>
                <!-- card 4 -->
                <div class="bg-slate-50/80 rounded-3xl p-8 border border-slate-200 hover:border-indigo-200 transition hover-glow group">
                    <div class="w-14 h-14 bg-indigo-100 rounded-2xl flex items-center justify-center text-indigo-700 text-3xl mb-6 group-hover:scale-110 transition"><i class="ph ph-handshake"></i></div>
                    <h4 class="text-xl font-bold mb-2">Dukungan Karir</h4>
                    <p class="text-slate-500">Bimbingan dan mentoring untuk membantumu sukses dalam perjalanan karir.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== PERUSAHAAN (slider/logo bar) ===== -->
    <section class="py-16 bg-white border-y border-slate-100">
        <div class="max-w-7xl mx-auto px-6 md:px-8">
            <h3 class="text-2xl md:text-3xl font-bold text-center text-slate-800 mb-2">Mitra Perusahaan <span class="text-indigo-600">Ternama</span></h3>
            <p class="text-center text-slate-500 mb-10">Bergabung dengan 200+ perusahaan terkemuka</p>
            <div class="partner-scroll overflow-hidden">
                <div class="flex flex-wrap justify-center items-center gap-8 md:gap-12 grayscale hover:grayscale-0 transition">
                    <img src="img/perusahaan/LPKSekaiMustika.jpeg" alt="LPKSekai" class="h-24 w-auto object-contain">
                    <img src="img/perusahaan/PT.CitraJelajahInformatika.jpg" alt="Citra Jelajah" class="h-24 w-auto object-contain">
                    <img src="img/perusahaan/PT.ValburyAsiaFutures.jpeg" alt="Valbury" class="h-24 w-auto object-contain">
                    <img src="img/perusahaan/Pegadaian.png" alt="Pegadaian" class="h-24 w-auto object-contain">
                </div>
            </div>
        </div>
    </section>

    <!-- ===== KAMPUS + MEDIA PARTNER (gabung) ===== -->
    <section class="py-16 bg-slate-50">
        <div class="max-w-7xl mx-auto px-6 md:px-8">
            <!-- Kampus -->
            <h3 class="text-2xl md:text-3xl font-bold text-slate-800 mb-2 text-center">Kampus <span class="text-indigo-600">Mitra</span></h3>
            <p class="text-center text-slate-500 mb-8">Lebih dari 40 universitas dan politeknik</p>
            <div class="grid grid-cols-3 md:grid-cols-6 gap-5 items-center justify-items-center">
                <img src="img/kampus/iwu.png" class="h-20 w-auto object-contain bg-white rounded-xl p-2 shadow-sm">
                <img src="img/kampus/LogoITB.png" class="h-20 w-auto object-contain bg-white rounded-xl p-2 shadow-sm">
                <img src="img/kampus/LogoUniversitasInaba.png" class="h-20 w-auto object-contain bg-white rounded-xl p-2 shadow-sm">
                <img src="img/kampus/LOGOUNPASFEB.png" class="h-20 w-auto object-contain bg-white rounded-xl p-2 shadow-sm">
                <img src="img/kampus/Ma_soemUniversity.png" class="h-20 w-auto object-contain bg-white rounded-xl p-2 shadow-sm">
                <img src="img/kampus/Politeknikpadjajaran.jpg" class="h-20 w-auto object-contain bg-white rounded-xl p-2 shadow-sm">
                <img src="img/kampus/UINSunanGunungDjati.png" class="h-20 w-auto object-contain bg-white rounded-xl p-2 shadow-sm">
                <img src="img/kampus/UniversitasAisyiyahBandung.png" class="h-20 w-auto object-contain bg-white rounded-xl p-2 shadow-sm">
                <img src="img/kampus/UniversitasInformatikadanBisnisIndonesia.jpg" class="h-20 w-auto object-contain bg-white rounded-xl p-2 shadow-sm">
                <img src="img/kampus/UniversitasInformatikadanBisnisIndonesiaLandscape.jpg" class="h-20 w-auto object-contain bg-white rounded-xl p-2 shadow-sm">
                <img src="img/kampus/UniversitasLanglangbuana.png" class="h-20 w-auto object-contain bg-white rounded-xl p-2 shadow-sm">
                <img src="img/kampus/UniversitasPendidikanIndonesia.JPG" class="h-20 w-auto object-contain bg-white rounded-xl p-2 shadow-sm">
                <img src="img/kampus/UniversitasWinayaMukti.png" class="h-20 w-auto object-contain bg-white rounded-xl p-2 shadow-sm">
                <!-- lebih banyak bisa ditambah -->
            </div>

            <!-- Media Partner -->
            <div class="mt-20">
                <h3 class="text-2xl md:text-3xl font-bold text-slate-800 mb-2 text-center">Media <span class="text-indigo-600">Partner</span></h3>
                <p class="text-center text-slate-500 mb-8">Didukung oleh media dan portal karier</p>
                <div class="flex flex-wrap justify-center items-center gap-6">
                    <img src="img/partnership/disnaker.png" class="h-24">
                    <img src="img/partnership/eventcenter.png" class="h-24">
                    <img src="img/partnership/eventList.png" class="h-24">
                    <img src="img/partnership/eventTik.png" class="h-24">
                    <img src="img/partnership/infoKuyy.png" class="h-24">
                </div>
            </div>
        </div>
    </section>

    <!-- ===== CTA / FOOTER (opsional) ===== -->
    <?php include "../layout/footer.php" ?>
</body>
</html>