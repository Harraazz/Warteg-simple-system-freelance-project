<?php
include "../config/database.php";

$username = $_POST['username'];
$email    = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Encrypt!
$role     = $_POST['role'];

// query insert
$query = "INSERT INTO user (username, email, password, role) 
          VALUES ('$username', '$email', '$password', '$role')";

mysqli_query($conn, $query);

header("Location: user.php");
exit;
