<?php
$conn = mysqli_connect("localhost", "root", "", "tiket") or die('Database tidak terhubung');
$error = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ticketType = $_POST['ticket_type'] ?? '';
    $name = $_POST['name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $email = $_POST['email'] ?? '';
    $address = $_POST['address'] ?? '';
    $paymentMethod = $_POST['paymentMethod'] ?? '';
    $relatedField = '';

    if ($paymentMethod === 'jobfair') {
        $relatedField = $_POST['company'] ?? '';
    } elseif ($paymentMethod === 'expo') {
        $relatedField = $_POST['campus'] ?? '';
    }

    $status = 'proses';

    $checkDuplicateQuery = "SELECT COUNT(*) AS count, 
                            SUM(CASE WHEN payment_method = 'jobfair' THEN 1 ELSE 0 END) AS jobfair_count,
                            SUM(CASE WHEN payment_method = 'expo' THEN 1 ELSE 0 END) AS expo_count
                            FROM tiket 
                            WHERE name = ? OR email = ? OR phone = ?";
    $stmtCheckDuplicate = $conn->prepare($checkDuplicateQuery);
    $stmtCheckDuplicate->bind_param("sss", $name, $email, $phone);
    $stmtCheckDuplicate->execute();
    $stmtCheckDuplicate->bind_result($duplicateCount, $jobfairCount, $expoCount);
    $stmtCheckDuplicate->fetch();
    $stmtCheckDuplicate->close();

    if ($duplicateCount >= 2) {
        $error = "Anda sudah membeli maksimum jumlah tiket yang diizinkan (2 tiket).";
    } elseif ($paymentMethod === 'jobfair' && $jobfairCount > 0) {
        $error = "Anda sudah membeli tiket job fair sebelumnya. Anda hanya bisa membeli satu tiket job fair.";
    } elseif ($paymentMethod === 'expo' && $expoCount > 0) {
        $error = "Anda sudah membeli tiket expo sebelumnya. Anda hanya bisa membeli satu tiket expo.";
    } else {
        $sql = "INSERT INTO tiket (ticket_type, name, phone, email, address, payment_method, related_field, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("ssssssss", $ticketType, $name, $phone, $email, $address, $paymentMethod, $relatedField, $status);

            if ($stmt->execute()) {
                $success = true;
            } else {
                $error = "Terjadi kesalahan saat menyimpan data: " . $stmt->error;
            }

            $stmt->close();
        } else {
            $error = "Terjadi kesalahan dalam persiapan pernyataan: " . $conn->error;
        }
    }

    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        echo json_encode(['success' => $success, 'error' => $error]);
        exit;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Tiket · FutureX 2024</title>
    <!-- Tailwind + Font Awesome -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Font Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8fafc; }
        .hover-lift:hover { transform: translateY(-2px); box-shadow: 0 20px 25px -5px rgba(0,0,0,0.05); }
        .notification {
            position: fixed; top: 1.5rem; right: 1.5rem; z-index: 1000;
            padding: 1rem 1.5rem; border-radius: 1rem; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);
            font-weight: 500; max-width: 350px; backdrop-filter: blur(8px);
        }
        .notification.success { background: #e6f7e6; border-left: 5px solid #10b981; color: #065f46; }
        .notification.error { background: #fee9e7; border-left: 5px solid #ef4444; color: #991b1b; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 flex flex-col min-h-screen">

<!-- ========== HEADER (include) ========== -->
<?php include '../layout/header.php'; ?>

<!-- ========== MAIN CONTENT ========== -->
<main class="flex-1 py-12 md:py-16 lg:py-20">
    <div class="max-w-4xl mx-auto px-6 md:px-8">
        <!-- header judul dengan ikon -->
        <div class="text-center mb-12">
            <span class="inline-block bg-indigo-50 text-indigo-700 text-sm font-medium px-5 py-1.5 rounded-full mb-4 shadow-sm">
                <i class="fas fa-ticket-alt mr-2"></i>Future X 2024 - Registrasi Tiket
            </span>
            <h1 class="text-4xl md:text-5xl font-bold text-slate-800 mb-3">Registrasi Tiket</h1>
            <p class="text-lg text-slate-500">Isi data dengan benar untuk mendapatkan tiket job fair / expo.</p>
        </div>

        <!-- notifikasi floating -->
        <div id="notification" class="notification hidden"></div>

        <!-- FORM SECTION -->
        <div id="formSection">
            <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/70 border border-slate-100 p-8 md:p-10">
                <h2 class="text-2xl font-bold text-slate-800 mb-6 flex items-center gap-3"><i class="fas fa-pen-alt text-indigo-500 bg-indigo-50 p-3 rounded-xl"></i> Form Pemesanan</h2>
                <form id="paidTicketForm" method="POST" class="space-y-6" onsubmit="return validateForm()">
                    <input type="hidden" name="ticket_type" value="paid">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="space-y-1">
                            <label class="text-sm font-medium text-slate-600 flex items-center gap-1"><i class="fas fa-user text-indigo-400 text-xs"></i> Nama lengkap</label>
                            <input type="text" name="name" placeholder="contoh: Andi Susanto" required
                                class="w-full px-5 py-3 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 outline-none transition bg-slate-50/50">
                        </div>
                        <div class="space-y-1">
                            <label class="text-sm font-medium text-slate-600 flex items-center gap-1"><i class="fas fa-phone-alt text-indigo-400 text-xs"></i> Nomor HP</label>
                            <input type="tel" name="phone" placeholder="08xxxxxxxx" required pattern="08[0-9]{8,}"
                                title="Nomor HP harus dimulai dengan 08 dan minimal 10 digit"
                                class="w-full px-5 py-3 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 outline-none transition bg-slate-50/50">
                        </div>
                        <div class="space-y-1">
                            <label class="text-sm font-medium text-slate-600 flex items-center gap-1"><i class="fas fa-envelope text-indigo-400 text-xs"></i> Email</label>
                            <input type="email" name="email" placeholder="email@contoh.com" required
                                class="w-full px-5 py-3 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 outline-none transition bg-slate-50/50">
                        </div>
                        <div class="space-y-1">
                            <label class="text-sm font-medium text-slate-600 flex items-center gap-1"><i class="fas fa-map-marker-alt text-indigo-400 text-xs"></i> Alamat</label>
                            <input type="text" name="address" placeholder="Jl. contoh no.1, kota" required
                                class="w-full px-5 py-3 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 outline-none transition bg-slate-50/50">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-2">
                        <div class="space-y-1">
                            <label class="text-sm font-medium text-slate-600 flex items-center gap-1"><i class="fas fa-tag text-indigo-400 text-xs"></i> Pilih tiket</label>
                            <select name="paymentMethod" required onchange="updateDynamicFields()"
                                class="w-full px-5 py-3 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 outline-none transition bg-slate-50/50 appearance-none">
                                <option value="" disabled selected>-- Pilih tiket --</option>
                                <option value="jobfair">Job Fair</option>
                                <option value="expo">Expo Kampus</option>
                            </select>
                        </div>
                        <!-- dynamic fields akan diisi lewat js, diletakkan di sini tapi diatur oleh js -->
                    </div>
                    <div id="dynamicFields" class="md:col-span-2"></div>

                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-4 px-6 rounded-2xl shadow-lg shadow-indigo-200 transition flex items-center justify-center gap-3 text-lg">
                        <i class="fas fa-paper-plane"></i> Pesan Tiket Sekarang
                    </button>
                </form>
            </div>
        </div>

        <!-- KONFIRMASI SECTION (muncul setelah sukses) -->
        <div id="confirmationSection" class="hidden confirmation-page mt-8">
            <div class="bg-white rounded-3xl shadow-xl border border-slate-100 p-8 md:p-10 text-center">
                <div class="w-20 h-20 bg-green-100 text-green-600 rounded-full flex items-center justify-center text-4xl mx-auto mb-6">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h2 class="text-3xl font-bold text-slate-800 mb-2">Pesanan Diterima!</h2>
                <p class="text-slate-500 mb-8">Silakan screenshot ringkasan di bawah dan kirim ke admin.</p>
                <div id="summaryData" class="bg-slate-50 p-6 rounded-2xl text-left max-w-xl mx-auto"></div>
                <button onclick="redirectToWhatsApp()" class="mt-8 bg-green-500 hover:bg-green-600 text-white font-semibold py-4 px-8 rounded-full shadow-md transition flex items-center gap-3 justify-center mx-auto text-lg">
                    <i class="fab fa-whatsapp"></i> Lanjut ke WhatsApp
                </button>
                <p class="text-xs text-slate-400 mt-5">Admin akan memverifikasi data kamu.</p>
            </div>
        </div>
    </div>
</main>

<!-- ========== FOOTER (include) ========== -->
<?php include '../layout/footer.php'; ?>

<!-- JavaScript (sama seperti asli, hanya UI disesuaikan) -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const notification = document.getElementById('notification');
        <?php if ($success): ?>
            showNotification('Data berhasil disimpan!', 'success');
        <?php elseif ($error): ?>
            showNotification('<?php echo addslashes($error); ?>', 'error');
        <?php endif; ?>
    });

    function showNotification(message, type) {
        const notification = document.getElementById('notification');
        notification.textContent = message;
        notification.className = `notification ${type}`;
        notification.classList.remove('hidden');
        setTimeout(() => {
            notification.classList.add('hidden');
        }, 5000);
    }

    function updateDynamicFields() {
        const paymentMethod = document.querySelector('select[name="paymentMethod"]').value;
        const dynamicFields = document.getElementById('dynamicFields');
        dynamicFields.innerHTML = '';

        if (paymentMethod === 'jobfair') {
            dynamicFields.innerHTML = `
                <div class="space-y-1 md:col-span-2 mt-3">
                    <label class="text-sm font-medium text-slate-600 flex items-center gap-1"><i class="fas fa-building text-indigo-400 text-xs"></i> Pilih Perusahaan</label>
                    <select name="company" required class="w-full px-5 py-3 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 outline-none transition bg-slate-50/50">
                        <option value="" disabled selected>-- Pilih Perusahaan --</option>
                        <option value="Disnaker Kabupaten Bandung">Disnaker Kabupaten Bandung</option>
                        <option value="LPK Sekai Mustika">LPK Sekai Mustika</option>
                        <option value="Pegadaian">Pegadaian</option>
                        <option value="PT. Citra Jelajah Informatika">PT. Citra Jelajah Informatika</option>
                        <option value="PT. Valbury Asia Futures">PT. Valbury Asia Futures</option>
                    </select>
                </div>
            `;
        } else if (paymentMethod === 'expo') {
            dynamicFields.innerHTML = `
                <div class="space-y-1 md:col-span-2 mt-3">
                    <label class="text-sm font-medium text-slate-600 flex items-center gap-1"><i class="fas fa-university text-indigo-400 text-xs"></i> Pilih Kampus</label>
                    <select name="campus" required class="w-full px-5 py-3 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 outline-none transition bg-slate-50/50">
                        <option value="" disabled selected>-- Pilih Kampus --</option>
                        <option value="UPI">Universitas Pendidikan Indonesia (UPI)</option>
                        <option value="UNWIM">Universitas Winaya Mukti</option>
                        <option value="UNLA">Universitas Langlangbuana</option>
                        <option value="UNIBI">Universitas Informatika dan Bisnis Indonesia (UNIBI)</option>
                        <option value="UNISA">Universitas Aisyiyah Bandung (UNISA)</option>
                        <option value="UIN">Universitas Islam Negeri (UIN)</option>
                        <option value="POLPAD">Politeknik Padjajaran</option>
                        <option value="MA'SOEM">MA'SOEM University</option>
                        <option value="INABA">Universitas INABA</option>
                        <option value="ITB">Institut Teknologi Bandung (ITB)</option>
                        <option value="IWU">IWU</option>
                    </select>
                </div>
            `;
        }
    }

    function validateForm() {
        const phoneInput = document.querySelector('input[name="phone"]');
        const phoneNumber = phoneInput.value;

        if (!phoneNumber.startsWith('08') || phoneNumber.length < 10) {
            showNotification('Nomor HP harus dimulai dengan 08 dan minimal 10 digit', 'error');
            return false;
        }
        return true;
    }

    document.getElementById('paidTicketForm').addEventListener('submit', function (e) {
        e.preventDefault();
        if (validateForm()) {
            const formData = new FormData(this);

            fetch('', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('formSection').classList.add('hidden');
                    showConfirmation(formData);
                    showNotification('Pemesanan tiket berhasil!', 'success');
                } else {
                    showNotification(data.error, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Terjadi kesalahan. Silakan coba lagi.', 'error');
            });
        }
    });

    function showConfirmation(formData) {
        const name = formData.get('name');
        const phone = formData.get('phone');
        const email = formData.get('email');
        const address = formData.get('address');
        const paymentMethod = formData.get('paymentMethod');
        const company = formData.get('company') || formData.get('campus');

        const summaryData = document.getElementById('summaryData');
        summaryData.innerHTML = `
            <div class="space-y-3 text-slate-700">
                <p><i class="fas fa-user w-6 text-indigo-500"></i> <strong>Nama:</strong> ${name}</p>
                <p><i class="fas fa-phone-alt w-6 text-indigo-500"></i> <strong>No. HP:</strong> ${phone}</p>
                <p><i class="fas fa-envelope w-6 text-indigo-500"></i> <strong>Email:</strong> ${email}</p>
                <p><i class="fas fa-map-marker-alt w-6 text-indigo-500"></i> <strong>Alamat:</strong> ${address}</p>
                <p><i class="fas fa-tag w-6 text-indigo-500"></i> <strong>${paymentMethod === 'jobfair' ? 'Perusahaan' : 'Kampus'}:</strong> ${company}</p>
                <hr class="border-slate-200 my-4">
                <p class="text-sm bg-indigo-50 p-4 rounded-xl text-indigo-800"><i class="fas fa-info-circle mr-2"></i> Nomor Admin: <span class="font-mono">6282301518623</span> — Silakan screenshot dan kirim ke admin.</p>
            </div>
        `;

        document.getElementById('confirmationSection').classList.remove('hidden');
    }

    function redirectToWhatsApp() {
        const form = document.getElementById('paidTicketForm');
        const formData = new FormData(form);
        const name = formData.get('name');
        const address = formData.get('address');

        const phoneNumber = "6283142940714";
        const whatsappUrl = `https://api.whatsapp.com/send?phone=${phoneNumber}&text=Hallo%20Admin%0A%0ABerikut%20informasi%20registrasi%20untuk%20*FUTUREX%202025*%0A%0ANama%20%3A%20${encodeURIComponent(name)}%0AAlamat%20%3A%20${encodeURIComponent(address)}%0A%0A`;
        window.open(whatsappUrl, '_blank');
    }
</script>
</body>
</html>