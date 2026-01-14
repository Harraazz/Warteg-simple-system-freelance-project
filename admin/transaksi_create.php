<?php
include "../config/database.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id_user = intval($_POST['id_user']);
$id_menus = $_POST['id_menu']; // array
$jumlahs = $_POST['jumlah']; // array
$total = 0;
$payment_method = isset($_POST['payment_method']) ? $_POST['payment_method'] : null;
$courier_method = isset($_POST['courier_method']) ? $_POST['courier_method'] : null;

if (!$payment_method || !$courier_method) {
    die("Metode pembayaran atau pengiriman tidak ditemukan.");
}

// mulai transaksi DB
mysqli_begin_transaction($conn);

try {
    // hitung total dari input (juga validasi harga dari DB)
    $stmtMenu = $conn->prepare("SELECT id, h_menu FROM menu WHERE id = ?");
    $items = [];
    for ($i = 0; $i < count($id_menus); $i++) {
        $mid = intval($id_menus[$i]);
        $j = intval($jumlahs[$i]);
        $stmtMenu->bind_param('i', $mid);
        $stmtMenu->execute();
        $res = $stmtMenu->get_result();
        if ($res->num_rows === 0) throw new Exception("Menu tidak ditemukan: $mid");
        $row = $res->fetch_assoc();
        $harga = intval($row['h_menu']);
        $subtotal = $harga * $j;
        $total += $subtotal;
        $items[] = [
            'id_menu' => $mid,
            'jumlah' => $j,
            'harga_satuan' => $harga,
            'subtotal' => $subtotal
        ];
    }

    // insert ke transaksi (hanya untuk total harga, tidak ada metode pembayaran atau pengiriman di sini)
    $stmtTr = $conn->prepare("INSERT INTO transaksi (id_user, total_harga) VALUES (?, ?)");
    $stmtTr->bind_param('ii', $id_user, $total);
    $stmtTr->execute();
    $id_transaksi = $conn->insert_id;

    // insert item ke transaksi_item, menyertakan metode pembayaran dan kurir
    $stmtItem = $conn->prepare("INSERT INTO transaksi_item (id_transaksi, id_menu, jumlah, harga_satuan, subtotal, payment_method, courier_method) VALUES (?, ?, ?, ?, ?, ?, ?)");
    foreach ($items as $it) {
        $stmtItem->bind_param(
            'iiiiiss',
            $id_transaksi,
            $it['id_menu'],
            $it['jumlah'],
            $it['harga_satuan'],
            $it['subtotal'],
            $payment_method,  // Menyimpan metode pembayaran
            $courier_method   // Menyimpan metode pengiriman
        );
        $stmtItem->execute();
    }

    mysqli_commit($conn);
    // redirect atau pesan sukses
    header('Location: index.php');
    exit;
} catch (Exception $e) {
    mysqli_rollback($conn);
    // logging error lebih baik; tampilkan pesan sederhana
    die("Gagal menyimpan: " . $e->getMessage());
}
