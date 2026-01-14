<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Warteg Bahari</title>

    <!-- CSS custom (tetap harus persis seperti style yang kamu kirim) -->
    <link rel="stylesheet" href="/public/css/style.css">

    <!-- Bootstrap (setelah CSS custom agar style custom tetap menang) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

    <?php /* header markup — kamu bisa pakai markup header yang sudah ada, contoh ringkas: */ ?>
    <header>
        <div class="header-container container">
            <div class="logo"><span class="orange">Warteg</span> <span class="yellow">Bahari</span></div>

            <div class="search-bar">
                <span class="search-icon">🔍</span>
                <input type="text" placeholder="Cari makanan favorit Anda...">
            </div>

            <nav>
                <a href="/">Beranda</a>
                <a href="/pages/menu.php">Menu</a>
                <a href="#tentang">Tentang</a>

                <div class="user-menu d-inline-block">
                    <button class="user-icon" id="userMenuBtn">👤</button>
                    <div class="user-dropdown" id="userDropdown">
                        <?php if (isset($_SESSION['user'])): ?>
                            <div class="user-dropdown-header">
                                <h4><?= htmlspecialchars($_SESSION['user']['username']) ?></h4>
                                <p><?= htmlspecialchars($_SESSION['user']['email']) ?></p>
                            </div>
                            <div class="user-dropdown-menu">
                                <a href="#" class="user-dropdown-item">Profil Saya</a>
                                <a href="/actions/logout.php" class="user-dropdown-item">Keluar</a>
                            </div>
                        <?php else: ?>
                            <div class="user-dropdown-menu">
                                <a href="#" class="user-dropdown-item" id="openLogin">Masuk / Daftar</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <button class="cart-button" id="cartBtn">🛒 <span class="cart-count" id="cartCount">0</span></button>
            </nav>
        </div>
    </header>