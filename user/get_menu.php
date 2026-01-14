<?php
header('Content-Type: application/json');
require '../config/database.php';

$query = $conn->query("SELECT * FROM menu ORDER BY id DESC");
$menus = [];

while ($row = $query->fetch_assoc()) {
    $menus[] = [
        "id" => (int)$row["id"],
        "name" => $row["n_menu"],
        "price" => (int)$row["h_menu"] ?? 0,
        "image" => $row["image"],
        "categori" => $row["categori"],
        "rating" => 5,
        "ratingCount" => 10,
        "badge" => "Populer"
    ];
}

echo json_encode($menus);
