<?php
session_start();
require '../function/function.php';

// Check admin login
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$admin = $_SESSION['admin'];

// Database connection
$conn = mysqli_connect("localhost", "root", "", "tiket") or die('Database connection failed');

// Handle form submission
$searchTerm = "";
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['search'])) {
        $searchTerm = htmlspecialchars(trim($_POST['searchTerm']));
    } else {
        $id = $_POST['id'];
        try {
            if (isset($_POST['update_status'])) {
                $message = updatePaymentStatus($id) ? "Status Pembayaran berhasil diubah" : "Gagal mengubah status pembayaran";
            } elseif (isset($_POST['delete_record'])) {
                $message = deleteRecord($id) ? "Data berhasil dihapus" : "Gagal menghapus data";
            }
        } catch (mysqli_sql_exception $e) {
            $message = "Error: " . $e->getMessage();
        }
    }
}

$data = getData($searchTerm);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <script src="https://unpkg.com/feather-icons"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../asset/css/admin.css">
</head>

<body>
    <nav>
        <div class="menu-grid">
            <!-- <img src="../asset/img/logo.png" alt="Logo"> -->
            <h3><?php echo htmlspecialchars($admin['username']); ?></h3>
            <h3><?php echo htmlspecialchars($admin['email']); ?></h3>
        </div>
    </nav>

    <div class="admin-container">
        <h1>Data Pembayaran Tiket</h1>

        <!-- SweetAlert2 Notification -->
        <?php if (!empty($message)): ?>
                <script>
                    document.addEventListener("DOMContentLoaded", () => {
                        Swal.fire({
                            title: "<?php echo (strpos($message, 'berhasil') !== false) ? 'Berhasil!' : 'Gagal!'; ?>",
                            text: "<?php echo htmlspecialchars($message); ?>",
                            icon: "<?php echo (strpos($message, 'berhasil') !== false) ? 'success' : 'error'; ?>",
                            confirmButtonText: 'OK'
                        });
                    });
                </script>
        <?php endif; ?>

        <form method="POST" class="search-form">
            <input type="text" name="searchTerm" placeholder="Cari nama atau email"
                value="<?php echo htmlspecialchars($searchTerm); ?>" class="search-input">
            <button type="submit" name="search" class="search-button">Cari</button>
        </form>
        <form method="POST" action="export.php" class="export-form">
            <input type="hidden" name="searchTerm" value="<?php echo htmlspecialchars($searchTerm); ?>">
            <button type="submit" name="export" class="search-button">Ekspor ke Excel</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Nomor HP</th>
                    <th>Email</th>
                    <th>Alamat</th>
                    <th>Perusahaan/Kampus</th>
                    <th>Metode Pembayaran</th>
                    <th>Status Pembayaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($data->num_rows > 0): ?>
                        <?php while ($row = $data->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row["name"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["phone"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["email"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["address"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["related_field"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["payment_method"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["status"]); ?></td>
                                    <td>
                                        <form method="POST" class="action-form">
                                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($row["id"]); ?>">
                                            <?php if ($row["status"] != "selesai"): ?>
                                                    <button type="submit" name="update_status" class="action-btn update-btn">Confirm</button>
                                            <?php else: ?>
                                                    <button type="submit" name="delete_record" class="action-btn delete-btn">Delete</button>
                                            <?php endif; ?>
                                        </form>
                                    </td>
                                </tr>
                        <?php endwhile; ?>
                <?php else: ?>
                        <tr>
                            <td colspan="8" style="text-align: center;">Tidak ada data</td>
                        </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <script>
        feather.replace();

        // SweetAlert2 Confirmation Dialog
        document.querySelectorAll(".action-form").forEach(form => {
            form.addEventListener("submit", function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Aksi ini tidak dapat dibatalkan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, lanjutkan!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.submit();
                    }
                });
            });
        });
    </script>
</body>

</html>
