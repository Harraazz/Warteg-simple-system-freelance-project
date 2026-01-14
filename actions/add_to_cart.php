<?php
// actions/add_to_cart.php
session_start();
require __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if (!$id) {
    echo json_encode(['success' => false, 'message' => 'ID tidak valid']);
    exit;
}

// ambil data menu untuk mendapatkan harga & nama
$stmt = $conn->prepare("SELECT id, n_menu, h_menu, image FROM menu WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Menu tidak ditemukan']);
    exit;
}
$menu = $res->fetch_assoc();

// init cart
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

// jika ada, tambah jumlah
if (isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id]['qty'] += 1;
} else {
    $_SESSION['cart'][$id] = [
        'id' => $menu['id'],
        'name' => $menu['n_menu'],
        'price' => $menu['h_menu'],
        'image' => $menu['image'],
        'qty' => 1
    ];
}

// hitung jumlah total item
$count = array_reduce($_SESSION['cart'], function ($s, $i) {
    return $s + $i['qty'];
}, 0);

// (opsional) buat html ringkasan cart untuk sidebar — sederhana:
$cart_html = '';
foreach ($_SESSION['cart'] as $item) {
    $cart_html .= "<div class=\"cart-item\">
        <img src=\"/public/img/" . htmlspecialchars($item['image']) . "\" class=\"cart-item-image\">
        <div class=\"cart-item-info\">
            <div class=\"cart-item-name\">" . htmlspecialchars($item['name']) . "</div>
            <div class=\"cart-item-price\">Rp " . number_format($item['price'], 0, ',', '.') . "</div>
            <div class=\"quantity\">Qty: " . (int)$item['qty'] . "</div>
        </div>
    </div>";
}

echo json_encode(['success' => true, 'message' => 'Ditambahkan ke keranjang', 'count' => $count, 'cart_html' => $cart_html]);
