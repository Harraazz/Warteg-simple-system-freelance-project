<?php
// actions/process_checkout.php
session_start();
require __DIR__ . '/../config/database.php';

if (!isset($_SESSION['user'])) {
    die('Harus login');
}
$user_id = (int)$_SESSION['user']['id'];

if (empty($_SESSION['cart'])) {
    die('Keranjang kosong');
}

// hitung total
$total = 0;
foreach ($_SESSION['cart'] as $it) {
    $total += $it['price'] * $it['qty'];
}

// insert ke transaksi
$stmt = $conn->prepare("INSERT INTO transaksi (id_user, total_harga, tanggal) VALUES (?, ?, NOW())");
$stmt->bind_param("id", $user_id, $total);
$stmt->execute();
$trans_id = $stmt->insert_id;

// insert ke transaksi_item
$ins = $conn->prepare("INSERT INTO transaksi_item (id_transaksi, id_menu, jumlah, harga_satuan, subtotal) VALUES (?, ?, ?, ?, ?)");
foreach ($_SESSION['cart'] as $it) {
    $subtotal = $it['price'] * $it['qty'];
    $ins->bind_param("iiidd", $trans_id, $it['id'], $it['qty'], $it['price'], $subtotal);
    $ins->execute();
}

// kosongkan keranjang
unset($_SESSION['cart']);

// redirect ke halaman sukses
header("Location: /pages/order_success.php?tid=" . $trans_id);
exit;
