<?php
include "../config/database.php";

if (isset($_POST['register'])) {

    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = "user";

    // cek email sudah ada
    $cek = $conn->query("SELECT * FROM user WHERE email='$email'");
    if ($cek->num_rows > 0) {
        echo "<script>alert('Email sudah terdaftar!');</script>";
    } else {
        $conn->query("INSERT INTO user (username, email, password, role)
                      VALUES ('$username', '$email', '$password', '$role')");

        echo "<script>alert('Registrasi berhasil! Silakan login'); 
        window.location='login.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Register</title>
    <link href="../public/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container col-md-4 mt-5">
        <h3 class="text-center mb-4">Register</h3>

        <form method="POST">
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button type="submit" name="register" class="btn btn-primary w-100">
                Register
            </button>

            <p class="mt-3 text-center">
                Sudah punya akun? <a href="login.php">Login</a>
            </p>
        </form>
    </div>
</body>

</html>