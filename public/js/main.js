// public/js/main.js
document.addEventListener('DOMContentLoaded', function() {
  // tombol tambah ke keranjang
  document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const id = btn.dataset.id;
      fetch('/actions/add_to_cart.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'id=' + encodeURIComponent(id)
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          showToast(data.message || 'Berhasil ditambahkan!');
          document.getElementById('cartCount').textContent = data.count;
          updateCartSidebar(data.cart_html || null);
        } else {
          showToast(data.message || 'Gagal menambahkan');
        }
      })
      .catch(err => {
        console.error(err);
        showToast('Terjadi kesalahan');
      });
    });
  });

  // buka/tutup cart
  const cartBtn = document.getElementById('cartBtn');
  const cartSidebar = document.getElementById('cartSidebar');
  const cartOverlay = document.getElementById('cartOverlay');
  const closeCart = document.getElementById('closeCart');

  if (cartBtn) cartBtn.addEventListener('click', () => {
    cartSidebar.classList.add('open'); cartOverlay.classList.add('open');
  });
  if (closeCart) closeCart.addEventListener('click', () => {
    cartSidebar.classList.remove('open'); cartOverlay.classList.remove('open');
  });
  if (cartOverlay) cartOverlay.addEventListener('click', () => {
    cartSidebar.classList.remove('open'); cartOverlay.classList.remove('open');
  });

  // toast helper
  window.showToast = function(msg) {
    const toast = document.getElementById('toast');
    const toastMessage = document.getElementById('toastMessage');
    toastMessage.textContent = msg;
    toast.classList.add('show');
    setTimeout(() => toast.classList.remove('show'), 2500);
  };

  // optional: update cart sidebar html
  window.updateCartSidebar = function(html) {
    if (!html) return;
    const container = document.getElementById('cartItems');
    if (container) container.innerHTML = html;
  };
});
