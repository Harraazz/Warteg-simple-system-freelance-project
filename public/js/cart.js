let cart = {};
let total = 0;

// Tambah ke keranjang
document.querySelectorAll('.add-to-cart').forEach(btn => {
    btn.addEventListener('click', () => {
        let id = btn.dataset.id;
        let name = btn.dataset.name;
        let price = parseInt(btn.dataset.price);

        if (!cart[id]) {
            cart[id] = { name, price, qty: 1 };
        } else {
            cart[id].qty++;
        }

        updateCart();
        new bootstrap.Modal(document.getElementById('keranjangModal')).show();
    });
});

// Update tampilan keranjang
function updateCart() {
    let tbody = document.querySelector("#cartTable tbody");
    tbody.innerHTML = "";
    total = 0;

    Object.values(cart).forEach(item => {
        let subtotal = item.price * item.qty;
        total += subtotal;

        tbody.innerHTML += `
            <tr>
                <td>${item.name}</td>
                <td>Rp ${item.price}</td>
                <td>${item.qty}</td>
                <td>Rp ${subtotal}</td>
            </tr>
        `;
    });

    document.getElementById("totalHarga").innerText = total;

    // kirim ke backend (pesan.php)
    document.getElementById("dataTransaksi").value = JSON.stringify(cart);
}
