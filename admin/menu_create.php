<?php
include "../config/database.php";

$n_menu = $_POST['n_menu'];
$h_menu = $_POST['h_menu'];
$categori = $_POST['categori'];

// upload image
$filename = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

$folder = "../uploads/" . $filename;
move_uploaded_file($tmp, $folder);

// query insert
$query = "INSERT INTO menu (n_menu, h_menu, image, categori) VALUES ('$n_menu', '$h_menu', '$filename', $categori)";

mysqli_query($conn, $query);

header("Location: menu.php");
exit;
