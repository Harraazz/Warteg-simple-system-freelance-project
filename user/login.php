<?php
session_start();
include "../config/database.php";

if (isset($_POST['login'])) {

    $email    = $_POST['email'];
    $password = $_POST['password'];

    $cek = $conn->query("SELECT * FROM user WHERE email='$email'");

    if ($cek->num_rows > 0) {

        $data = $cek->fetch_assoc();

        if (password_verify($password, $data['password'])) {

            // simpan session
            $_SESSION['id_user'] = $data['id'];
            $_SESSION['username'] = $data['username'];
            $_SESSION['role'] = $data['role'];

            // Arahkan sesuai role
            if ($data['role'] == "admin") {
                header("Location: ../admin/index.php");
            } else {
                header("Location: index.php");
            }
            exit;
        } else {
            echo "<script>alert('Password salah!');</script>";
        }
    } else {
        echo "<script>alert('Email tidak ditemukan!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Login</title>
    <link href="../public/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container col-md-4 mt-5">
        <h3 class="text-center mb-4">Login</h3>

        <form method="POST">
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button type="submit" name="login" class="btn btn-success w-100">
                Login
            </button>

            <p class="mt-3 text-center">
                Belum punya akun? <a href="register.php">Register</a>
            </p>
        </form>
    </div>
</body>

</html>