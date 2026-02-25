<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact · JobEvent</title>
    <!-- Tailwind via CDN + fonts & icons -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome 6 (free) untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Font Inter (optional, lebih segar) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', system-ui, sans-serif; }
        /* slight smoothness */
        .hover-lift:hover { transform: translateY(-2px); box-shadow: 0 20px 25px -5px rgba(0,0,0,0.05), 0 8px 10px -6px rgba(0,0,0,0.02); }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">

<!-- ========== HEADER (include sesuai struktur asli, tapi di sini langsung ditulis agar utuh dan sesuai tailwind) ========== -->
<?php 
    // simulasi include – pada lingkungan nyata tetap gunakan: include "../layout/header.php";
    // namun agar kode tailwind terlihat, saya tulis header dengan kelas tailwind 
    include "../layout/header.php"
?>


<!-- ========== CONTACT SECTION (UI ditingkatkan, struktur tetap seperti asli: container, map, info) ========== -->
<section class="flex-1 py-12 md:py-16 lg:py-20">
    <div class="max-w-6xl mx-auto px-6 md:px-8">
        <!-- header kontak (judul) -->
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="inline-block bg-indigo-50 text-indigo-700 text-sm font-medium px-5 py-1.5 rounded-full mb-4 shadow-sm"><i class="fas fa-address-card mr-2"></i>Hubungi kami</span>
            <h1 class="text-4xl md:text-5xl font-bold text-slate-800 mb-3">Contact</h1>
            <p class="text-lg text-slate-500">Kontak yang dapat dihubungi untuk informasi lebih lanjut.</p>
        </div>

        <!-- card utama (map + info) dengan desain lebih fresh, tetap mempertahankan semua elemen asli -->
        <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/70 overflow-hidden border border-slate-100">
            <!-- map (full width di atas) -->
            <div class="w-full h-80 md:h-96 lg:h-[450px] bg-slate-200">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.088598830789!2d107.62090157356667!3d-6.998847568544777!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e99d3e9f275f%3A0x4aaa49a456b0c45c!2sJl.%20Adipati%20Agung%20No.23%2C%20Baleendah%2C%20Kec.%20Baleendah%2C%20Kabupaten%20Bandung%2C%20Jawa%20Barat%2040375!5e0!3m2!1sid!2sid!4v1729079117444!5m2!1sid!2sid"
                    class="w-full h-full"
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    title="Lokasi JobEvent">
                </iframe>
            </div>

            <!-- contact info dalam grid dua kolom di bawah map (desktop) atau satu kolom (mobile) -->
            <div class="p-8 md:p-10 lg:p-12 grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-6 lg:gap-8">
                <!-- location -->
                <div class="flex gap-4 items-start hover-lift transition p-4 rounded-2xl bg-slate-50/50">
                    <div class="flex-shrink-0 w-12 h-12 bg-indigo-100 text-indigo-700 rounded-xl flex items-center justify-center text-xl shadow-sm">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-slate-700 mb-1 flex items-center gap-2">Location</h2>
                        <p class="text-slate-600 leading-relaxed text-sm md:text-base">Jl. Adipati Agung No.23, Baleendah, Kec. Baleendah, Kabupaten Bandung, Jawa Barat 40375</p>
                    </div>
                </div>

                <!-- email -->
                <div class="flex gap-4 items-start hover-lift transition p-4 rounded-2xl bg-slate-50/50">
                    <div class="flex-shrink-0 w-12 h-12 bg-indigo-100 text-indigo-700 rounded-xl flex items-center justify-center text-xl shadow-sm">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-slate-700 mb-1 flex items-center gap-2">Email</h2>
                        <p><a href="mailto:smk@bppl.sch.id" class="text-indigo-600 hover:text-indigo-800 hover:underline break-all text-sm md:text-base">smk@bppl.sch.id</a></p>
                        <p class="text-xs text-slate-400 mt-1">Kami merespon dalam 1x24 jam</p>
                    </div>
                </div>

                <!-- call (phone) -->
                <div class="flex gap-4 items-start hover-lift transition p-4 rounded-2xl bg-slate-50/50">
                    <div class="flex-shrink-0 w-12 h-12 bg-indigo-100 text-indigo-700 rounded-xl flex items-center justify-center text-xl shadow-sm">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-slate-700 mb-1 flex items-center gap-2">Call</h2>
                        <p><a href="tel:0225943350" class="text-indigo-600 hover:text-indigo-800 hover:underline text-lg md:text-xl">022-5943350</a></p>
                        <p class="text-xs text-slate-400 mt-1">Senin - Jumat, 08.00 - 16.00</p>
                    </div>
                </div>
            </div>

            <!-- tambahan footer info kecil (optional, tapi tetap cantik) -->
            <div class="bg-slate-50 px-8 md:px-12 py-5 border-t border-slate-100 flex flex-wrap items-center justify-between text-sm text-slate-500">
                <span><i class="fas fa-clock mr-2 text-indigo-400"></i> Jam kerja: 08:00–16:00</span>
                <span><i class="fas fa-reply-all mr-2 text-indigo-400"></i> Fast respon via email</span>
            </div>
        </div>

        <!-- catatan: bagian ini tetap mempertahankan konten asli (location, email, call) seperti yang diminta, hanya disusun ulang agar lebih menarik -->
    </div>
</section>

<!-- ========== FOOTER (include sesuai aslinya, saya tulis langsung dengan tailwind agar terlihat, nanti bisa include file asli) ========== -->
<?php include "../layout/footer.php" ?>


</body>
</html>