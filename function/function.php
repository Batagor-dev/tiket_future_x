<?php
$conn = mysqli_connect("localhost", "root", "", "tiket") or die('Database tidak terhubung');


//login
// Menggunakan hashing saat menyimpan password
function registerAdmin($conn, $username, $email, $password)
{
    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Simpan ke database
    $sql = "INSERT INTO admin (username, email, password) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $username, $email, $hashedPassword);

    return $stmt->execute();
}

// Fungsi untuk login admin
function loginAdmin($conn, $username, $password)
{
    $query = "SELECT * FROM admin WHERE username = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();
        // Verifikasi password
        if (password_verify($password, $admin['password'])) {
            return $admin; // Kembalikan data admin
        }
    }
    return false; // Kembalikan false jika login gagal
}

function getData($searchTerm = "", $statusFilter = "")
{
    global $conn;
    $sql = "SELECT * FROM tiket";
    $conditions = [];
    $params = [];
    $types = "";

    if (!empty($searchTerm)) {
        $conditions[] = "(name LIKE ? OR email LIKE ? OR related_field LIKE ?)";
        $searchTerm = "%" . $searchTerm . "%";
        $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm]);
        $types .= "sss";
    }

    if (!empty($statusFilter)) {
        $conditions[] = "status = ?";
        $params[] = $statusFilter;
        $types .= "s";
    }

    if (!empty($conditions)) {
        $sql .= " WHERE " . implode(" AND ", $conditions);
    }

    $sql .= " ORDER BY id DESC";
    $stmt = $conn->prepare($sql);

    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
    return $result;
}

// Function to update payment status
function updatePaymentStatus($id)
{
    global $conn;
    $sql = "UPDATE tiket SET status = 'selesai' WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $result = $stmt->execute();
    $stmt->close();
    return $result;
}

// Function to delete record
function deleteRecord($id)
{
    global $conn;
    $sql = "DELETE FROM tiket WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $result = $stmt->execute();
    $stmt->close();
    return $result;
}

//expor to excel
function getExportData($searchTerm = "")
{
    global $conn;
    $sql = "SELECT * FROM tiket WHERE status = 'selesai'";
    $params = [];
    $types = "";

    if (!empty($searchTerm)) {
        $sql .= " AND (name LIKE ? OR email LIKE ? OR related_field LIKE ?)";
        $searchTerm = "%" . $searchTerm . "%";
        $params = [$searchTerm, $searchTerm, $searchTerm];
        $types = "sss";
    }

    $sql .= " ORDER BY id DESC";
    $stmt = $conn->prepare($sql);

    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
    return $result;
}


// Function to validate and sanitize input
function validateInput($data)
{
    return htmlspecialchars(trim($data));
}

?>