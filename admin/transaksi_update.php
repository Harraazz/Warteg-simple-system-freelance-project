<?php
include "../config/database.php";

$id_transaksi = intval($_POST['id_transaksi']);
$id_menus = $_POST['id_menu'];
$jumlahs = $_POST['jumlah'];

mysqli_begin_transaction($conn);

try {

    // Hapus item lama
    mysqli_query($conn, "DELETE FROM transaksi_item WHERE id_transaksi = $id_transaksi");

    $total = 0;

    // Insert item baru
    foreach ($id_menus as $i => $id_menu) {
        $jml = intval($jumlahs[$i]);

        $q = mysqli_query($conn, "SELECT h_menu FROM menu WHERE id = $id_menu");
        $menu = mysqli_fetch_assoc($q);
        $harga = $menu["h_menu"];
        $subtotal = $harga * $jml;

        $total += $subtotal;

        mysqli_query(
            $conn,
            "INSERT INTO transaksi_item (id_transaksi, id_menu, jumlah, subtotal)
             VALUES ($id_transaksi, $id_menu, $jml, $subtotal)"
        );
    }

    // Update total harga transaksi
    mysqli_query(
        $conn,
        "UPDATE transaksi SET total_harga = $total WHERE id = $id_transaksi"
    );

    mysqli_commit($conn);
    header("Location: index.php");
    exit;
} catch (Exception $e) {
    mysqli_rollback($conn);
    die("Gagal update: " . $e->getMessage());
}
