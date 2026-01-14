<?php
include "../config/database.php";

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM user WHERE id = $id");

header("Location: user.php");
