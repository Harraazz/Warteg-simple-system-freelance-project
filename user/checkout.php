<?php
session_start();
require_once '../config/database.php'; // pastikan path benar

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Metode request tidak valid']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
file_put_contents("checkout_log.txt", print_r($input, true));

error_log("Data diterima: " . print_r($input, true));

if (!isset($_SESSION['id_user'])) {
    echo json_encode(['success' => false, 'message' => 'Silakan login terlebih dahulu']);
    exit;
}

$id_user = intval($_SESSION['id_user']);
$cart = $input['cart'];
$payment_method = $input['payment_method'] ?? '';
$courier_method = $input['courier_method'] ?? '';

if (!is_array($cart) || count($cart) === 0) {
    echo json_encode(['success' => false, 'message' => 'Keranjang kosong']);
    exit;
}

if (empty($payment_method) || empty($courier_method)) {
    echo json_encode(['success' => false, 'message' => 'Metode pembayaran atau kurir belum dipilih']);
    exit;
}

// begin transaction
$conn->begin_transaction();

try {
    // hitung total (pastikan cast ke numeric)
    $total_harga = 0;
    foreach ($cart as $idx => $item) {
        $price = isset($item['price']) ? floatval($item['price']) : 0;
        $qty = isset($item['quantity']) ? intval($item['quantity']) : 0;
        $total_harga += $price * $qty;
    }

    $tanggal = date('Y-m-d H:i:s');
    // Sesuaikan dengan struktur tabel transaksi: id_user, total_harga, tanggal
    $stmt = $conn->prepare("INSERT INTO transaksi (id_user, total_harga, tanggal) VALUES (?, ?, ?)");
    if (!$stmt) {
        throw new Exception("Prepare failed transaksi: " . $conn->error);
    }

    // total_harga kolom VARCHAR di DB, maka bind sebagai string
    $total_harga_str = strval($total_harga);
    if (!$stmt->bind_param("iss", $id_user, $total_harga_str, $tanggal)) {
        throw new Exception("bind_param failed transaksi: " . $stmt->error);
    }
    if (!$stmt->execute()) {
        throw new Exception("Execute failed transaksi: " . $stmt->error);
    }
    $id_transaksi = $conn->insert_id;
    $stmt->close();

    // prepare insert transaksi_item
    $stmt_item = $conn->prepare("INSERT INTO transaksi_item (id_transaksi, id_menu, jumlah, harga_satuan, subtotal, payment_method, courier_method) VALUES (?, ?, ?, ?, ?, ?, ?)");
    if (!$stmt_item) {
        throw new Exception("Prepare failed transaksi_item: " . $conn->error);
    }

    foreach ($cart as $item) {
        $id_menu = isset($item['id']) ? intval($item['id']) : 0;
        $qty = isset($item['quantity']) ? intval($item['quantity']) : 0;
        $price = isset($item['price']) ? floatval($item['price']) : 0.0;
        $subtotal = $price * $qty;

        // convert numeric to string if DB expects varchar for numbers (but kalau DB column numeric, tetap ok)
        $harga_satuan = $price;
        $subtotal_val = $subtotal;

        if (!$stmt_item->bind_param(
            "iiiddss",
            $id_transaksi,
            $id_menu,
            $qty,
            $harga_satuan,
            $subtotal_val,
            $payment_method,
            $courier_method
        )) {
            throw new Exception("bind_param failed transaksi_item: " . $stmt_item->error);
        }

        if (!$stmt_item->execute()) {
            throw new Exception("Execute failed transaksi_item: " . $stmt_item->error);
        }
    }

    $stmt_item->close();
    $conn->commit();

    echo json_encode(['success' => true, 'message' => 'Transaksi berhasil dibuat', 'id_transaksi' => $id_transaksi]);
    exit;
} catch (Exception $e) {
    $conn->rollback();
    error_log("Checkout error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    exit;
}
