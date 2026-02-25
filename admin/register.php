<?php
include '../function/function.php';



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Cek apakah username atau email sudah terdaftar
    $query = "SELECT * FROM admin WHERE username = ? OR email = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $error = "Username atau email sudah terdaftar!";
    } else {
        // Jika username dan email belum terdaftar, lakukan pendaftaran
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $query = "INSERT INTO admin (username, email, password) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sss", $username, $email, $hashedPassword);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            echo "Registrasi berhasil!";
            // Redirect ke halaman login atau halaman lain
            header('Location: admin.php');
            exit();
        } else {
            $error = "Terjadi kesalahan saat mendaftar: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Registrasi Admin</title>
    <link rel="stylesheet" href="../asset/css/register.css">
</head>

<body>
    <h2>Registrasi Admin</h2>
    <form method="POST" action="">
        <label for="username">Username:</label><br>
        <input type="text" id="username" name="username" required><br><br>

        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" required><br><br>

        <label for="password">Password:</label><br>
        <input type="password" id="password" name="password" required><br><br>

        <input type="checkbox" onclick="togglePassword()"> Tampilkan Password<br><br>

        <button type="submit">Register</button>
    </form>

    <?php if (!empty($error))
        echo "<p style='color:red;'>$error</p>"; ?>

    <script>
        function togglePassword() {
            var passwordField = document.getElementById('password');
            if (passwordField.type === "password") {
                passwordField.type = "text";
            } else {
                passwordField.type = "password";
            }
        }
    </script>
</body>

</html>