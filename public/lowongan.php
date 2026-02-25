<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lowongan Kerja · JobEvent</title>
    
    <!-- Tailwind + Font Awesome (untuk ikon pendukung) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <!-- Google Font Inter (lebih modern) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    
    <!-- Phosphor Icons (tetap sesuai aslinya) -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <!-- CSS header (dari file asli, tidak diubah) -->
    <link rel="stylesheet" href="../asset/css/header.css">

    <style>
        body { font-family: 'Inter', system-ui, sans-serif; background-color: #f8fafc; }
        /* kecilkan sedikit icon map biar pas */
        .ph-map-pin { font-size: 1rem; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

<!-- HEADER (include file asli) -->
<?php include '../layout/header.php'; ?>

<!-- MAIN CONTENT -->
<main class="py-12 md:py-16 lg:py-20">
    <div class="max-w-7xl mx-auto px-6 md:px-8">
        <!-- Judul Halaman -->
        <div class="text-center mb-12">
            <span class="inline-block bg-indigo-50 text-indigo-700 text-sm font-medium px-5 py-1.5 rounded-full mb-4 shadow-sm">
                <i class="fas fa-briefcase mr-2"></i>500+ lowongan tersedia
            </span>
            <h1 class="text-4xl md:text-5xl font-bold text-slate-800 mb-3">Lowongan Kerja</h1>
            <p class="text-lg text-slate-500">Temukan pekerjaan impianmu dari perusahaan terbaik.</p>
        </div>

        <!-- Search Container (dibungkus card putih) -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 md:p-8 mb-12">
            <div class="flex flex-col md:flex-row gap-4">
                <div class="flex-1 relative">
                    <i class="ph ph-building-office absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xl"></i>
                    <input type="text" id="namaPerusahaan" placeholder="Cari berdasarkan nama perusahaan..." 
                           class="w-full pl-12 pr-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 outline-none transition bg-slate-50/50">
                </div>
                <div class="flex-1 relative">
                    <i class="ph ph-tag absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xl"></i>
                    <input type="text" id="bidang" placeholder="Cari berdasarkan bidang..." 
                           class="w-full pl-12 pr-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 outline-none transition bg-slate-50/50">
                </div>
                <button onclick="cariLowongan()" 
                        class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-8 py-3 rounded-xl shadow-md shadow-indigo-200 transition flex items-center justify-center gap-2 md:w-auto">
                    <i class="ph ph-magnifying-glass text-xl"></i> Cari
                </button>
            </div>
        </div>

        <!-- Card Container (grid 3 kolom, responsive) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="cardContainer">
            
            <!-- Card 1 - Disnaker -->
            <div class="card bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition-shadow cursor-pointer" onclick="showModal('Disnaker Kabupaten Bandung', 'Teknologi', 'Jl. Mawar No. 5', 'img/partnership/disnaker.png')">
                <div class="flex gap-4">
                    <img src="img/partnership/disnaker.png" alt="Disnaker" class="w-16 h-16 rounded-full object-cover border-2 border-slate-100 kotak">
                    <div class="flex-1">
                        <h2 class="font-bold text-slate-800 text-base mb-1 line-clamp-2">Disnaker Kabupaten Bandung</h2>
                        <p class="text-sm text-slate-500 flex items-center gap-1"><i class="ph ph-briefcase text-indigo-400"></i> Berjalan di bidang: Teknologi</p>
                        <p class="text-sm text-slate-500 flex items-center gap-1 mt-1"><i class="ph ph-map-pin text-indigo-400"></i> Jl. Mawar No. 5</p>
                    </div>
                </div>
            </div>

            <!-- Card 2 - LPK Sekai Mustika -->
            <div class="card bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition-shadow cursor-pointer" onclick="showModal('LPK Sekai Mustika', 'Keuangan', 'Jl. Melati No. 8', 'img/perusahaan/LPKSekaiMustika.jpeg')">
                <div class="flex gap-4">
                    <img src="img/perusahaan/LPKSekaiMustika.jpeg" alt="LPK Sekai Mustika" class="w-16 h-16 rounded-full object-cover border-2 border-slate-100">
                    <div class="flex-1">
                        <h2 class="font-bold text-slate-800 text-base mb-1 line-clamp-2">LPK Sekai Mustika</h2>
                        <p class="text-sm text-slate-500 flex items-center gap-1"><i class="ph ph-briefcase text-indigo-400"></i> Berjalan di bidang: Keuangan</p>
                        <p class="text-sm text-slate-500 flex items-center gap-1 mt-1"><i class="ph ph-map-pin text-indigo-400"></i> Jl. Melati No. 8</p>
                    </div>
                </div>
            </div>

            <!-- Card 3 - PT Citra Jelajah Informatika -->
            <div class="card bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition-shadow cursor-pointer" onclick="showModal('PT Citra Jelajah Informatika', 'Pendidikan', 'Jl. Anggrek No. 10', 'img/perusahaan/PT.CitraJelajahInformatika.jpg')">
                <div class="flex gap-4">
                    <img src="img/perusahaan/PT.CitraJelajahInformatika.jpg" alt="PT.CitraJ elajah Informatika" class="w-16 h-16 rounded-full object-cover border-2 border-slate-100">
                    <div class="flex-1">
                        <h2 class="font-bold text-slate-800 text-base mb-1 line-clamp-2">PT Citra Jelajah Informatika</h2>
                        <p class="text-sm text-slate-500 flex items-center gap-1"><i class="ph ph-briefcase text-indigo-400"></i> Berjalan di bidang: Pendidikan</p>
                        <p class="text-sm text-slate-500 flex items-center gap-1 mt-1"><i class="ph ph-map-pin text-indigo-400"></i> Jl. Anggrek No. 10</p>
                    </div>
                </div>
            </div>

            <!-- Card 4 - PT Valbury Asia Futures -->
            <div class="card bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition-shadow cursor-pointer" onclick="showModal('PT Valbury Asia Futures', 'Pendidikan', 'Jl. Anggrek No. 10', 'img/perusahaan/PT.ValburyAsiaFutures.jpeg')">
                <div class="flex gap-4">
                    <img src="img/perusahaan/PT.ValburyAsiaFutures.jpeg" alt="PT.Valbury Asia Futures" class="w-16 h-16 rounded-full object-cover border-2 border-slate-100">
                    <div class="flex-1">
                        <h2 class="font-bold text-slate-800 text-base mb-1 line-clamp-2">PT Valbury Asia Futures</h2>
                        <p class="text-sm text-slate-500 flex items-center gap-1"><i class="ph ph-briefcase text-indigo-400"></i> Berjalan di bidang: Pendidikan</p>
                        <p class="text-sm text-slate-500 flex items-center gap-1 mt-1"><i class="ph ph-map-pin text-indigo-400"></i> Jl. Anggrek No. 10</p>
                    </div>
                </div>
            </div>

            <!-- Card placeholder (bisa ditambah) - optional agar grid lebih hidup -->
            <!-- <div class="card"> ... </div> -->
        </div>

        <!-- Informasi tambahan (optional) -->
        <div class="text-center mt-12 text-slate-400 text-sm">
            <i class="ph ph-cursor-click mr-1"></i> Klik kartu untuk melihat detail lowongan
        </div>
    </div>
</main>

<!-- MODAL DETAIL (dari CSS asli, tapi kita buat lebih menarik dengan tailwind) -->
<div id="modal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50" style="display: none;">
    <div class="bg-white rounded-3xl max-w-lg w-full mx-4 p-8 shadow-2xl relative animate-fade-in">
        <!-- tombol close -->
        <button onclick="closeModal()" class="absolute top-5 right-5 text-slate-400 hover:text-slate-600 transition">
            <i class="ph ph-x text-2xl"></i>
        </button>
        
        <div class="flex items-center gap-5 mb-6">
            <img id="modalLogo" src="" alt="logo" class="w-20 h-20 rounded-full object-cover border-4 border-indigo-50">
            <div>
                <h3 id="modalTitle" class="text-2xl font-bold text-slate-800"></h3>
                <p class="text-indigo-600 font-medium mt-1"><i class="ph ph-briefcase mr-1"></i> <span id="modalBidang"></span></p>
            </div>
        </div>
        
        <div class="space-y-4 bg-slate-50 p-5 rounded-2xl">
            <p class="flex items-start gap-3 text-slate-700">
                <i class="ph ph-map-pin text-indigo-500 text-xl mt-0.5"></i>
                <span id="modalAlamat" class="flex-1"></span>
            </p>
            <p class="flex items-start gap-3 text-slate-700">
                <i class="ph ph-building-office text-indigo-500 text-xl mt-0.5"></i>
                <span class="flex-1">Informasi lebih lanjut hubungi admin melalui halaman kontak.</span>
            </p>
        </div>

        <div class="mt-8 flex gap-3 justify-end">
            <button onclick="closeModal()" class="px-6 py-2.5 border border-slate-300 rounded-xl text-slate-600 hover:bg-slate-50 transition font-medium">Tutup</button>
            <a href="../contact.php" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl transition font-medium flex items-center gap-2">
                <i class="ph ph-whatsapp-logo"></i> Hubungi
            </a>
        </div>
    </div>
</div>

<!-- FOOTER (optional, bisa include jika ada) -->
<?php include '../layout/footer.php'; ?>

<!-- SCRIPT (fungsi pencarian dan modal) -->
<script>
    // Fungsi pencarian (sama seperti asli, hanya menyesuaikan selector)
    function cariLowongan() {
        const namaInput = document.getElementById('namaPerusahaan').value.toLowerCase();
        const bidangInput = document.getElementById('bidang').value.toLowerCase();
        const cards = document.querySelectorAll('.card');

        cards.forEach(card => {
            // Ambil teks dari elemen h2 dan p (bidang)
            const nama = card.querySelector('h2').textContent.toLowerCase();
            // Bidang ada di p yang berisi "Berjalan di bidang:"
            const bidangEl = card.querySelector('p:nth-of-type(1)')?.textContent.toLowerCase() || '';
            
            if (nama.includes(namaInput) && bidangEl.includes(bidangInput)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    }

    // Modal functions
    const modal = document.getElementById('modal');
    const modalTitle = document.getElementById('modalTitle');
    const modalBidang = document.getElementById('modalBidang');
    const modalAlamat = document.getElementById('modalAlamat');
    const modalLogo = document.getElementById('modalLogo');

    function showModal(title, bidang, alamat, logoUrl) {
        modalTitle.textContent = title;
        modalBidang.textContent = bidang;
        modalAlamat.textContent = alamat;
        modalLogo.src = logoUrl;
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden'; // prevent scroll
    }

    function closeModal() {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }

    // Tutup modal jika klik di luar konten
    window.addEventListener('click', (e) => {
        if (e.target === modal) {
            closeModal();
        }
    });

    // Inisialisasi: pastikan modal hidden
    document.addEventListener('DOMContentLoaded', function() {
        modal.style.display = 'none';
    });
</script>

<!-- CSS tambahan untuk animasi modal -->
<style>
    .animate-fade-in {
        animation: fadeIn 0.2s ease-out;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }
    /* Pastikan modal tampil flex saat aktif */
    #modal {
        display: none;
        align-items: center;
        justify-content: center;
    }
    /* Untuk menghilangkan garis biru di gambar */
    .kotak {
        border-radius: 50%;
        object-fit: cover;
    }
    /* line-clamp untuk judul panjang */
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>

</body>
</html>