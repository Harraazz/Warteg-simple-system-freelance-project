<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../public/css/css_stylesheet.css">
    <title>Document</title>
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
                <?php if (!isset($_SESSION['id_user'])): ?>
                    <a href="login.php">Login</a>
                    <a href="register.php">Register</a>
                <?php else: ?>
                    <span>Hi, <?= $_SESSION['username'] ?></span>
                    <a href="logout.php">Logout</a>
                <?php endif; ?>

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

    <!-- Products Section -->
    <section class="products-section" id="menu">
        <h2 class="section-title">Menu Terpilih</h2>
        <p class="section-subtitle">Pilihan terbaik dari berbagai kategori makanan lezat</p>

        <div class="filter-tabs">
            <div class="filter-tab active" onclick="filterProducts('Semua', this)">Semua</div>
            <div class="filter-tab" onclick="filterProducts('makanan', this)">Makanan</div>
            <div class="filter-tab" onclick="filterProducts('minuman', this)">Minuman</div>
            <div class="filter-tab" onclick="filterProducts('snack', this)">Snack</div>
            <div class="filter-tab" onclick="filterProducts('desert', this)">Dessert</div>

        </div>

        <div class="products-grid" id="productsGrid">
            <!-- Products will be dynamically inserted here -->
        </div>

        <div class="load-more-container">
            <button class="load-more-btn">Muat Lebih Banyak</button>
        </div>
    </section>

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

            <!-- Payment Methods -->
            <div class="payment-methods">
                <label for="payment-method">Pilih Metode Pembayaran:</label>
                <select id="payment-method">
                    <option value="dana">Dana</option>
                    <option value="ovo">OVO</option>
                    <option value="gopay">GOPAY</option>
                </select>
            </div>

            <!-- Courier Methods -->
            <div class="courier-methods">
                <label for="courier-method">Pilih Kurir Pengiriman:</label>
                <select id="courier-method">
                    <option value="gojek">GOJEK</option>
                    <option value="grab">GRAB</option>
                </select>
            </div>
            <button class="checkout-btn" onclick="checkout()">Checkout</button>
        </div>
    </div>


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
        let products = [];

        fetch("get_menu.php")
            .then(res => res.json())
            .then(data => {
                products = data;
                renderProducts(products);
            })
            .catch(err => console.error("Gagal mengambil menu:", err));

        const productsGrid = document.getElementById("productsGrid");
        const cartSidebar = document.getElementById("cartSidebar");
        const cartOverlay = document.getElementById("cartOverlay");
        const cartItemsContainer = document.getElementById("cartItems");
        const cartCount = document.getElementById("cartCount");
        const cartTotal = document.getElementById("cartTotal");
        const toast = document.getElementById("toast");
        const toastMessage = document.getElementById("toastMessage");


        let cart = JSON.parse(localStorage.getItem("cart")) || [];


        // Render Products
        function renderProducts(filteredProducts = products) {
            productsGrid.innerHTML = "";
            filteredProducts.forEach(product => {
                const productCard = document.createElement("div");
                productCard.className = "product-card";

                productCard.innerHTML = `
                    <div class="product-image-container">
                        <img src="../uploads/${product.image}" alt="${product.name}">
                        ${product.badge ? `<div class="badge">${product.badge}</div>` : ""}
                    </div>
                    <div class="product-info">
                        <div class="product-category">${product.categori}</div>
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
        function filterProducts(categori, el) {
            const tabs = document.querySelectorAll(".filter-tab");
            tabs.forEach(tab => tab.classList.remove("active"));
            el.classList.add("active");

            if (categori === "Semua") {
                renderProducts(products);
            } else if (categori === "makanan") {
                renderProducts(products.filter(p => p.categori === "makanan"));
            } else if (categori === "minuman") {
                renderProducts(products.filter(p => p.categori === "minuman"));
            } else if (categori === "snack") {
                renderProducts(products.filter(p => p.categori === "snack"));
            } else if (categori === "dessert") {
                renderProducts(products.filter(p => p.categori === "dessert"));
            } else {
                renderProducts(products.filter(p => p.categori === categori));
            }
        }


        function filterByCategory(categori) {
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



        function addToCart(id) {
            if (!isLoggedIn) {
                window.location.href = "login.php";
                return;
            }
            if (!cart[id]) {
                cart[id] = {
                    qty: 1
                };
            } else {
                cart[id].qty++;
            }
            saveCart();
            updateCart();
        }

        function removeFromCart(id) {
            delete cart[id];
            saveCart();
            updateCart();
        }

        function changeQuantity(id, delta) {
            if (!cart[id]) return;

            cart[id].qty += delta;

            if (cart[id].qty <= 0) delete cart[id];

            saveCart();
            updateCart();
        }

        function saveCart() {
            localStorage.setItem("cart", JSON.stringify(cart));
        }

        function updateCart() {
            cartItemsContainer.innerHTML = "";

            let items = Object.entries(cart); // convert object → array

            if (items.length === 0) {
                cartItemsContainer.innerHTML = `
            <div class="empty-cart">
                <div class="empty-cart-icon">🛒</div>
                <p>Keranjang Anda kosong</p>
            </div>
        `;
                cartCount.textContent = 0;
                cartTotal.textContent = "Rp 0";
                return;
            }

            let totalQty = 0;
            let totalPrice = 0;

            items.forEach(([id, item]) => {
                const product = products.find(p => p.id == id);
                if (!product) return;

                totalQty += item.qty;
                totalPrice += product.price * item.qty;

                const cartItem = document.createElement("div");
                cartItem.className = "cart-item";

                cartItem.innerHTML = `
            <img src="../uploads/${product.image}" class="cart-item-image" alt="${product.name}">
            <div class="cart-item-info">
                <div class="cart-item-name">${product.name}</div>
                <div class="cart-item-price">Rp ${product.price.toLocaleString()}</div>
                <div class="quantity-controls">
                    <button class="quantity-btn" onclick="changeQuantity(${id}, -1)">-</button>
                    <span class="quantity">${item.qty}</span>
                    <button class="quantity-btn" onclick="changeQuantity(${id}, 1)">+</button>
                </div>
            </div>
            <button class="remove-item" onclick="removeFromCart(${id})">✕</button>
        `;

                cartItemsContainer.appendChild(cartItem);
            });

            cartCount.textContent = totalQty;
            cartTotal.textContent = "Rp " + totalPrice.toLocaleString();
        }
        console.log("cart raw:", cart);


        function checkout() {
            if (Object.keys(cart).length === 0) {
                showToast("Keranjang kosong!");
                return;
            }

            const paymentMethod = document.getElementById("payment-method").value;
            const courierMethod = document.getElementById("courier-method").value;

            if (!paymentMethod || !courierMethod) {
                showToast("Harap pilih metode pembayaran dan kurir pengiriman.");
                return;
            }

            // Build cartItems consistent keys: id, quantity, price
            const cartItems = [];
            Object.entries(cart).forEach(([id, item]) => {
                const product = products.find(p => p.id == id);
                if (product) {
                    cartItems.push({
                        id: parseInt(id),
                        quantity: item.qty,
                        price: product.price
                    });
                }
            });
            console.log("cartItems before send:", cartItems);

            const payload = {
                cart: cartItems,
                payment_method: paymentMethod,
                courier_method: courierMethod
            };

            // Debug: lihat payload di console & network
            console.log("Checkout payload:", payload);

            fetch("checkout.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify(payload)
                })
                .then(res => res.json())
                .then(data => {
                    console.log("Checkout response:", data);
                    if (data.success) {
                        cart = {};
                        saveCart();
                        updateCart();
                        toggleCart();
                        showToast("Checkout berhasil!");
                    } else {
                        showToast(data.message || "Checkout gagal");
                    }
                })
                .catch(err => {
                    console.error("Fetch error:", err);
                    showToast("Terjadi kesalahan jaringan");
                });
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

    <script>
        const isLoggedIn = <?= isset($_SESSION['id_user']) ? 'true' : 'false' ?>;
    </script>

</body>

</html>