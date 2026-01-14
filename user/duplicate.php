<?php
include "../config/database.php";

$q = "SELECT*FROM menu";
$result = mysqli_query($conn, $q);

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../public/css/css_stylesheet.css">
    <title>Warteg Bahari - Makanan Lezat Siap Antar</title>

    <div class="login-modal" id="loginModal">
        <div class="login-content">
            <button class="login-close" onclick="closeLoginModal()">×</button>

            <div class="login-header">
                <h2>Selamat Datang!</h2>
                <p>Masuk atau daftar untuk melanjutkan</p>
            </div>

            <div class="login-tabs">
                <button class="login-tab active" onclick="switchTab('login')">Masuk</button>
                <button class="login-tab" onclick="switchTab('register')">Daftar</button>
            </div>

            <!-- Login Form -->
            <form class="login-form active" onsubmit="handleLogin(event)">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" id="loginEmail" placeholder="nama@email.com" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" id="loginPassword" placeholder="Masukkan password" required>
                </div>

                <div class="forgot-password">
                    <a href="#" onclick="showToast('Fitur reset password akan segera hadir!')">Lupa password?</a>
                </div>

                <button type="submit" class="btn-login">Masuk</button>

                <div class="divider">atau</div>

                <div class="social-login">
                    <button type="button" class="btn-social btn-google" onclick="socialLogin('Google')">
                        <span>🔍</span> Google
                    </button>
                    <button type="button" class="btn-social btn-facebook" onclick="socialLogin('Facebook')">
                        <span>f</span> Facebook
                    </button>
                </div>
            </form>

            <!-- Register Form -->
            <form class="register-form" onsubmit="handleRegister(event)">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" id="registerName" placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" id="registerEmail" placeholder="nama@email.com" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" id="registerPassword" placeholder="Min. 6 karakter" minlength="6" required>
                </div>

                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" id="registerConfirmPassword" placeholder="Ketik ulang password" required>
                </div>

                <button type="submit" class="btn-login">Daftar Sekarang</button>

                <div class="divider">atau</div>

                <div class="social-login">
                    <button type="button" class="btn-social btn-google" onclick="socialLogin('Google')">
                        <span>🔍</span> Google
                    </button>
                    <button type="button" class="btn-social btn-facebook" onclick="socialLogin('Facebook')">
                        <span>f</span> Facebook
                    </button>
                </div>
            </form>
        </div>
    </div>
</head>

<body>
    <!-- Header -->
    <header>
        <div class="header-container">
            <div class="logo">
                <span class="orange">Wakteg Kharisma</span> <span class="yellow">WKB</span>
            </div>

            <div class="search-bar">
                <span class="search-icon">🔍</span>
                <input type="text" placeholder="Cari makanan favorit Anda...">
            </div>

            <nav>
                <a href="#beranda">Beranda</a>
                <a href="#menu">Menu</a>
                <button class="cart-button" onclick="toggleCart()">
                    🛒
                    <span class="cart-count" id="cartCount">0</span>
                </button>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="beranda">
        <div class="hero-content">
            <h1>
                Makanan Lezat<br>
                <span class="orange-text">Siap Antar</span>
            </h1>
            <p>
                Nikmati berbagai pilihan makanan terbaik dari restoran favorit Anda.
                Pesan sekarang dan dapatkan pengiriman cepat ke rumah Anda.
            </p>
            <div class="hero-buttons">
                <button class="btn-primary" onclick="scrollToProducts()">Pesan Sekarang</button>
                <button class="btn-secondary">Lihat Menu</button>
            </div>
            <div class="hero-stats">
                <div class="stat">
                    <div class="stat-number">500+</div>
                    <div class="stat-label">Menu Tersedia</div>
                </div>
                <div class="stat">
                    <div class="stat-number">1000+</div>
                    <div class="stat-label">Pelanggan Senang</div>
                </div>
                <div class="stat">
                    <div class="stat-number">30min</div>
                    <div class="stat-label">Pengiriman Cepat</div>
                </div>
            </div>
        </div>
        <div class="hero-image">
            <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=600&h=400&fit=crop" alt="Delicious Food">
        </div>
    </section>

    <!-- Categories Section -->
    <section class="categories-section">
        <h2 class="section-title">Kategori Populer</h2>
        <p class="section-subtitle">Pilih kategori makanan sesuai selera Anda</p>

        <div class="categories-grid">
            <div class="category-card" onclick="filterByCategory('Makanan Utama')">
                <img src="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=300&h=200&fit=crop" alt="Makanan Utama">
                <h3>Makanan Utama</h3>
                <p>120+ Menu</p>
            </div>
            <div class="category-card" onclick="filterByCategory('Minuman')">
                <img src="https://images.unsplash.com/photo-1544145945-f90425340c7e?w=300&h=200&fit=crop" alt="Minuman">
                <h3>Minuman</h3>
                <p>80+ Menu</p>
            </div>
            <div class="category-card" onclick="filterByCategory('Dessert')">
                <img src="https://images.unsplash.com/photo-1563805042-7684c019e1cb?w=300&h=200&fit=crop" alt="Dessert">
                <h3>Dessert</h3>
                <p>60+ Menu</p>
            </div>
            <div class="category-card" onclick="filterByCategory('Snack')">
                <img src="https://images.unsplash.com/photo-1621939514649-280e2ee25f60?w=300&h=200&fit=crop" alt="Snack">
                <h3>Snack</h3>
                <p>90+ Menu</p>
            </div>
            <div class="category-card" onclick="filterByCategory('Makanan Sehat')">
                <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=300&h=200&fit=crop" alt="Makanan Sehat">
                <h3>Makanan Sehat</h3>
                <p>45+ Menu</p>
            </div>
            <div class="category-card" onclick="filterByCategory('Fast Food')">
                <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=300&h=200&fit=crop" alt="Fast Food">
                <h3>Fast Food</h3>
                <p>75+ Menu</p>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section class="products-section" id="menu">
        <h2 class="section-title">Menu Terpilih</h2>
        <p class="section-subtitle">Pilihan terbaik dari berbagai kategori makanan lezat</p>

        <div class="filter-tabs">
            <button class="filter-tab active" onclick="filterProducts('Semua')">Semua</button>
            <button class="filter-tab" onclick="filterProducts('Populer')">Populer</button>
            <button class="filter-tab" onclick="filterProducts('Utama')">Utama</button>
            <button class="filter-tab" onclick="filterProducts('Minuman')">Minuman</button>
        </div>

        <div class="products-grid" id="productsGrid">
            <!-- Products will be dynamically inserted here -->
        </div>

        <div class="load-more-container">
            <button class="load-more-btn">Muat Lebih Banyak</button>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <div class="footer-section">
                <h3>Warteg Kharisma Bahari</h3>
                <p>Platform e-commerce makanan terpercaya yang menghadirkan cita rasa autentik dari berbagai daerah langsung ke rumah Anda.</p>
                <div class="social-links">
                    <a href="#" class="social-link">f</a>
                    <a href="#" class="social-link">📷</a>
                    <a href="#" class="social-link">🐦</a>
                </div>
            </div>

            <div class="footer-section">
                <h3>Menu Cepat</h3>
                <ul>
                    <li><a href="#beranda">Beranda</a></li>
                    <li><a href="#menu">Semua Menu</a></li>
                    <li><a href="#">Kategori</a></li>
                    <li><a href="#">Promo Spesial</a></li>
                    <li><a href="#">Tentang Kami</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h3>Layanan Pelanggan</h3>
                <ul>
                    <li><a href="#">FAQ</a></li>
                    <li><a href="#">Cara Pemesanan</a></li>
                    <li><a href="#">Kebijakan Pengiriman</a></li>
                    <li><a href="#">Pengembalian & Refund</a></li>
                    <li><a href="#">Kontak Support</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h3>Hubungi Kami</h3>
                <div class="contact-info">
                    <div class="contact-item">
                        <span>📍</span>
                        <span>BOGOR<br>Jl. Dadi Kusmayadi Cibinong Jawa Barat</span>
                    </div>
                    <div class="contact-item">
                        <span>📞</span>
                        <span>+60 17 328 4225</span>
                    </div>
                    <div class="contact-item">
                        <span>✉️</span>
                        <span>farrelshalesha05@gmail.com</span>
                    </div>
                    <div class="contact-item">
                        <span>🕐</span>
                        <span>Senin - Jumat<br>07:00 - 17:00 WITA</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            © 2025 Warteg Kharisma Bahari. Seluruh hak cipta dilindungi undang-undang.
        </div>
    </footer>

    <!-- Cart Sidebar -->
    <div class="cart-overlay" id="cartOverlay" onclick="toggleCart()"></div>
    <div class="cart-sidebar" id="cartSidebar">
        <div class="cart-header">
            <h2>Keranjang Belanja</h2>
            <button class="close-cart" onclick="toggleCart()">✕</button>
        </div>
        <div class="cart-items" id="cartItems">
            <div class="empty-cart">
                <div class="empty-cart-icon">🛒</div>
                <p>Keranjang Anda kosong</p>
            </div>
        </div>
        <div class="cart-footer">
            <div class="cart-total">
                <span>Total:</span>
                <span id="cartTotal">Rp 0</span>
            </div>
            <button class="checkout-btn" onclick="checkout()">Checkout</button>
        </div>
    </div>

    <!-- Toast Notification -->
    <div class="toast" id="toast">
        <span class="toast-icon">✓</span>
        <span id="toastMessage">Item ditambahkan ke keranjang!</span>
        <!-- Login Modal - TAMBAHKAN INI -->
        <div class="login-modal" id="loginModal">
            <div class="login-content">
                <button class="login-close" onclick="closeLoginModal()">×</button>

                <div class="login-header">
                    <h2>Selamat Datang!</h2>
                    <p>Masuk atau daftar untuk melanjutkan</p>
                </div>

                <div class="login-tabs">
                    <button class="login-tab active" onclick="switchTab('login')">Masuk</button>
                    <button class="login-tab" onclick="switchTab('register')">Daftar</button>
                </div>

                <!-- Login Form -->
                <form class="login-form active" onsubmit="handleLogin(event)">
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" id="loginEmail" placeholder="nama@email.com" required>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" id="loginPassword" placeholder="Masukkan password" required>
                    </div>

                    <div class="forgot-password">
                        <a href="#" onclick="event.preventDefault(); showToast('Fitur reset password akan segera hadir!')">Lupa password?</a>
                    </div>

                    <button type="submit" class="btn-login">Masuk</button>

                    <div class="divider">atau</div>

                    <div class="social-login">
                        <button type="button" class="btn-social btn-google" onclick="socialLogin('Google')">
                            <span>🔍</span> Google
                        </button>
                        <button type="button" class="btn-social btn-facebook" onclick="socialLogin('Facebook')">
                            <span>f</span> Facebook
                        </button>
                    </div>
                </form>

                <!-- Register Form -->
                <form class="register-form" onsubmit="handleRegister(event)">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" id="registerName" placeholder="Masukkan nama lengkap" required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" id="registerEmail" placeholder="nama@email.com" required>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" id="registerPassword" placeholder="Min. 6 karakter" minlength="6" required>
                    </div>

                    <div class="form-group">
                        <label>Konfirmasi Password</label>
                        <input type="password" id="registerConfirmPassword" placeholder="Ketik ulang password" required>
                    </div>

                    <button type="submit" class="btn-login">Daftar Sekarang</button>

                    <div class="divider">atau</div>

                    <div class="social-login">
                        <button type="button" class="btn-social btn-google" onclick="socialLogin('Google')">
                            <span>🔍</span> Google
                        </button>
                        <button type="button" class="btn-social btn-facebook" onclick="socialLogin('Facebook')">
                            <span>f</span> Facebook
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Script -->
    <script>
        // Sample Products Data
        const products = [{
                id: 1,
                name: "Nasi Goreng Spesial",
                category: "Utama",
                price: 25000,
                image: "https://images.unsplash.com/photo-1604908177529-0e7d25f530b6?w=400&h=300&fit=crop",
                rating: 4.5,
                ratingCount: 120,
                badge: "Populer"
            },
            {
                id: 2,
                name: "Es Teh Manis",
                category: "Minuman",
                price: 8000,
                image: "https://images.unsplash.com/photo-1572331160906-31ef091f4f33?w=400&h=300&fit=crop",
                rating: 4.0,
                ratingCount: 90,
                badge: "Populer"
            },
            {
                id: 3,
                name: "Martabak Cokelat",
                category: "Dessert",
                price: 30000,
                image: "https://images.unsplash.com/photo-1627308595229-7830a5c91f9f?w=400&h=300&fit=crop",
                rating: 4.8,
                ratingCount: 75
            },
            {
                id: 4,
                name: "Burger Keju",
                category: "Fast Food",
                price: 35000,
                image: "https://images.unsplash.com/photo-1550547660-d9450f859349?w=400&h=300&fit=crop",
                rating: 4.3,
                ratingCount: 60
            },
            {
                id: 5,
                name: "Salad Buah Segar",
                category: "Makanan Sehat",
                price: 20000,
                image: "https://images.unsplash.com/photo-1604908177560-8f6595b0a6f8?w=400&h=300&fit=crop",
                rating: 4.6,
                ratingCount: 50
            },
        ];

        const productsGrid = document.getElementById("productsGrid");
        const cartSidebar = document.getElementById("cartSidebar");
        const cartOverlay = document.getElementById("cartOverlay");
        const cartItemsContainer = document.getElementById("cartItems");
        const cartCount = document.getElementById("cartCount");
        const cartTotal = document.getElementById("cartTotal");
        const toast = document.getElementById("toast");
        const toastMessage = document.getElementById("toastMessage");

        let cart = [];

        // Render Products
        function renderProducts(filteredProducts = products) {
            productsGrid.innerHTML = "";
            filteredProducts.forEach(product => {
                const productCard = document.createElement("div");
                productCard.className = "product-card";

                productCard.innerHTML = `
                    <div class="product-image-container">
                        <img src="${product.image}" alt="${product.name}">
                        ${product.badge ? `<div class="badge">${product.badge}</div>` : ""}
                    </div>
                    <div class="product-info">
                        <div class="product-category">${product.category}</div>
                        <div class="product-name">${product.name}</div>
                        <div class="product-rating">
                            <div class="stars">${"★".repeat(Math.floor(product.rating))}</div>
                            <div class="rating-count">(${product.ratingCount})</div>
                        </div>
                        <div class="product-footer">
                            <div class="product-price">
                                <span class="current-price">Rp ${product.price.toLocaleString()}</span>
                            </div>
                            <button class="add-to-cart-btn" onclick="addToCart(${product.id})">Tambah</button>
                        </div>
                    </div>
                `;
                productsGrid.appendChild(productCard);
            });
        }

        renderProducts();

        // Filter Products
        function filterProducts(category) {
            const tabs = document.querySelectorAll(".filter-tab");
            tabs.forEach(tab => tab.classList.remove("active"));
            event.target.classList.add("active");

            if (category === "Semua") {
                renderProducts();
            } else if (category === "Populer") {
                renderProducts(products.filter(p => p.badge === "Populer"));
            } else {
                renderProducts(products.filter(p => p.category === category));
            }
        }

        function filterByCategory(category) {
            const tabs = document.querySelectorAll(".filter-tab");
            tabs.forEach(tab => tab.classList.remove("active"));
            document.querySelector(".filter-tab").classList.add("active"); // reset active tab
            renderProducts(products.filter(p => p.category === category));
        }

        // Scroll to Products
        function scrollToProducts() {
            document.getElementById("menu").scrollIntoView({
                behavior: "smooth"
            });
        }

        // Cart Functions
        function toggleCart() {
            cartSidebar.classList.toggle("open");
            cartOverlay.classList.toggle("open");
        }

        function addToCart(productId) {
            const product = products.find(p => p.id === productId);
            const existingItem = cart.find(item => item.id === productId);
            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                cart.push({
                    ...product,
                    quantity: 1
                });
            }
            updateCart();
            showToast(`${product.name} ditambahkan ke keranjang!`);
        }

        function removeFromCart(productId) {
            cart = cart.filter(item => item.id !== productId);
            updateCart();
        }

        function changeQuantity(productId, delta) {
            const item = cart.find(i => i.id === productId);
            if (!item) return;
            item.quantity += delta;
            if (item.quantity <= 0) removeFromCart(productId);
            updateCart();
        }

        function updateCart() {
            cartItemsContainer.innerHTML = "";
            if (cart.length === 0) {
                cartItemsContainer.innerHTML = `
                    <div class="empty-cart">
                        <div class="empty-cart-icon">🛒</div>
                        <p>Keranjang Anda kosong</p>
                    </div>
                `;
            } else {
                cart.forEach(item => {
                    const cartItem = document.createElement("div");
                    cartItem.className = "cart-item";
                    cartItem.innerHTML = `
                        <img src="${item.image}" class="cart-item-image" alt="${item.name}">
                        <div class="cart-item-info">
                            <div class="cart-item-name">${item.name}</div>
                            <div class="cart-item-price">Rp ${item.price.toLocaleString()}</div>
                            <div class="quantity-controls">
                                <button class="quantity-btn" onclick="changeQuantity(${item.id}, -1)">-</button>
                                <span class="quantity">${item.quantity}</span>
                                <button class="quantity-btn" onclick="changeQuantity(${item.id}, 1)">+</button>
                            </div>
                        </div>
                        <button class="remove-item" onclick="removeFromCart(${item.id})">✕</button>
                    `;
                    cartItemsContainer.appendChild(cartItem);
                });
            }
            cartCount.textContent = cart.reduce((sum, item) => sum + item.quantity, 0);
            cartTotal.textContent = "Rp " + cart.reduce((sum, item) => sum + item.price * item.quantity, 0).toLocaleString();
        }

        function checkout() {
            if (cart.length === 0) {
                showToast("Keranjang kosong!");
                return;
            }
            cart = [];
            updateCart();
            toggleCart();
            showToast("Checkout berhasil! Terima kasih telah berbelanja.");
        }

        // Toast Notification
        function showToast(message) {
            toastMessage.textContent = message;
            toast.classList.add("show");
            setTimeout(() => {
                toast.classList.remove("show");
            }, 2500);
        }
    </script>
</body>

</html>