<?php
// includes/footer.php
?>
<!-- Toast -->
<div class="toast" id="toast" role="status" aria-live="polite" aria-atomic="true">
    <span class="toast-icon">✓</span>
    <span id="toastMessage"></span>
</div>

<!-- Cart Sidebar (HTML minimal — kamu bisa pakai markup lengkap kamu) -->
<div class="cart-overlay" id="cartOverlay"></div>
<div class="cart-sidebar" id="cartSidebar">
    <div class="cart-header">
        <h2>Keranjang Belanja</h2>
        <button class="close-cart" id="closeCart">✕</button>
    </div>
    <div class="cart-items" id="cartItems">
        <div class="empty-cart">
            <div class="empty-cart-icon">🛒</div>
            <p>Keranjang Anda kosong</p>
        </div>
    </div>
    <div class="cart-footer">
        <div class="cart-total"><span>Total:</span> <span id="cartTotal">Rp 0</span></div>
        <button class="checkout-btn" id="checkoutBtn">Checkout</button>
    </div>
</div>

<!-- Bootstrap JS (bundle includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- JS custom -->
<script src="/public/js/main.js"></script>
</body>

</html>