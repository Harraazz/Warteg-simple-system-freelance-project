<?php
include "../config/database.php";

$id = intval($_POST['id']);
$n_menu = mysqli_real_escape_string($conn, $_POST['n_menu']);
$h_menu = intval($_POST['h_menu']);
$categori = mysqli_real_escape_string($conn, $_POST['categori']);

// --- HANDLE UPDATE GAMBAR ---
$old_image = isset($_POST['old_image']) ? $_POST['old_image'] : ''; // nama file lama
$image = $old_image; // default pakai gambar lama

if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $img_tmp = $_FILES['image']['tmp_name'];
    $img_name = $_FILES['image']['name'];

    // Validasi ekstensi sederhana
    $ext = strtolower(pathinfo($img_name, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
    if (in_array($ext, $allowed)) {
        $new_name = "menu_" . time() . "_" . rand(100, 999) . "." . $ext;
        $dest = "../uploads/" . $new_name;

        if (move_uploaded_file($img_tmp, $dest)) {
            if (!empty($old_image) && file_exists("../uploads/" . $old_image)) {
                unlink("../uploads/" . $old_image);
            }
            $image = $new_name;
        } else {
            // gagal upload, tetap pakai $old_image
        }
    } else {
        // ekstensi tidak diizinkan — bisa set error handling di sini
    }
}

// --- UPDATE KE DATABASE ---
// pastikan nama kolom kategori di DB memang 'categori' — kalau beda, ganti sesuai DB
$query = "
    UPDATE menu SET 
        n_menu = '$n_menu',
        h_menu = $h_menu,
        image = '$image',
        categori = '$categori'
    WHERE id = $id
";

if (!mysqli_query($conn, $query)) {
    // debug: tampilkan error (jangan tampilkan ini di produksi)
    die("Query error: " . mysqli_error($conn));
}

// Redirect balik ke halaman daftar menu
header("Location: menu.php");
exit;
