<?php
include "../config/database.php";

// Ambil data dari form
$id       = intval($_POST['id']);
$username = mysqli_real_escape_string($conn, $_POST['username']);
$email    = mysqli_real_escape_string($conn, $_POST['email']);
$role     = mysqli_real_escape_string($conn, $_POST['role']);
$password = $_POST['password']; // plain text (nanti dicek)

// Ambil data user lama
$query = "SELECT * FROM user WHERE id = $id";
$result = mysqli_query($conn, $query);
$userOld = mysqli_fetch_assoc($result);

if (!$userOld) {
    die("User tidak ditemukan!");
}

// Jika password baru diisi → hash password baru
if (!empty($password)) {
    $passwordHashed = password_hash($password, PASSWORD_DEFAULT);
} else {
    // Jika tidak diisi → tetap pakai password lama
    $passwordHashed = $userOld['password'];
}

// Query update
$update = "
    UPDATE user SET
        username = '$username',
        email = '$email',
        role = '$role',
        password = '$passwordHashed'
    WHERE id = $id
";

// Eksekusi query
if (mysqli_query($conn, $update)) {
    header("Location: user.php?status=updated");
    exit;
} else {
    echo "Gagal update user: " . mysqli_error($conn);
}
