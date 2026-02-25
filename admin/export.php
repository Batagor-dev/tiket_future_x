<?php
session_start();
require '../function/function.php';

// Check admin login
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "tiket") or die('Database connection failed');



if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['export'])) {
    $searchTerm = isset($_POST['searchTerm']) ? htmlspecialchars(trim($_POST['searchTerm'])) : "";

    $data = getExportData($searchTerm);

    // Set headers for Excel file download
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="exported_data.xls"');
    header('Cache-Control: max-age=0');

    // Output Excel content
    echo "Nama\tNomor HP\tEmail\tAlamat\tPerusahaan/Kampus\tMetode Pembayaran\n";

    while ($row = $data->fetch_assoc()) {
        echo implode("\t", array_map('htmlspecialchars', [
            $row['name'],
            $row['phone'],
            $row['email'],
            $row['address'],
            $row['related_field'],
            $row['payment_method'],
        ])) . "\n";
    }

    exit();
}

// If not exporting, redirect back to the main page
header("Location: index.php");
exit();
?>