// Dummy Products
const products = [
    {id:1,name:"Nasi Goreng Spesial",category:"Utama",price:25000,image:"https://images.unsplash.com/photo-1604908177521-5fc7ec91eb0a?w=400&h=300&fit=crop"},
    {id:2,name:"Es Teh Manis",category:"Minuman",price:10000,image:"https://images.unsplash.com/photo-1561043433-aaf687c4cf4f?w=400&h=300&fit=crop"},
    {id:3,name:"Martabak Cokelat",category:"Dessert",price:30000,image:"https://images.unsplash.com/photo-1617196030900-0b646f8d9a1d?w=400&h=300&fit=crop"},
    {id:4,name:"Snack Kacang",category:"Snack",price:15000,image:"https://images.unsplash.com/photo-1617196030945-c8c8c7f3b7d4?w=400&h=300&fit=crop"},
];

let cart = [];
let cartCountEl = document.getElementById("cartCount");
let cartTotalEl = document.getElementById("cartTotal");
let productsGrid = document.getElementById("productsGrid");
let toast = document.getElementById("toast");
let toastMessage = document.getElementById("toastMessage");

// Render products
function renderProducts(filteredProducts=products){
    productsGrid.innerHTML = "";
    filteredProducts.forEach(p=>{
        let div = document.createElement("div");
        div.className = "product-card";
        div.innerHTML = `
            <div class="product-image-container"><img src="${p.image}" alt="${p.name}"></div>
            <div class="product-info">
                <div class="product-name">${p.name}</div>
                <div class="product-price"><span class="current-price">Rp ${p.price.toLocaleString()}</span></div>
                <button class="add-to-cart-btn" onclick="addToCart(${p.id})">Add to Cart</button>
            </div>
        `;
        productsGrid.appendChild(div);
    });
}

// Cart functions
function toggleCart(){
    document.getElementById("cartSidebar").classList.toggle("open");
    document.getElementById("cartOverlay").classList.toggle("open");
}

function addToCart(id){
    let product = products.find(p=>p.id===id);
    let existing = cart.find(c=>c.id===id);
    if(existing) existing.qty += 1;
    else cart.push({...product, qty:1});
    updateCart();
    showToast(`${product.name} ditambahkan ke keranjang!`);
}

function updateCart(){
    let cartItemsEl = document.getElementById("cartItems");
    cartItemsEl.innerHTML = "";
    if(cart.length===0){
        cartItemsEl.innerHTML = `<div class="empty-cart"><div class="empty-cart-icon">🛒</div><p>Keranjang Anda kosong</p></div>`;
    } else {
        cart.forEach(item=>{
            let div = document.createElement("div");
            div.className = "cart-item";
            div.innerHTML = `
                <img class="cart-item-image" src="${item.image}" alt="${item.name}">
                <div class="cart-item-info">
                    <div class="cart-item-name">${item.name}</div>
                    <div class="cart-item-price">Rp ${item.price.toLocaleString()}</div>
                    <div class="quantity-controls">
                        <button class="quantity-btn" onclick="changeQty(${item.id}, -1)">-</button>
                        <span class="quantity">${item.qty}</span>
                        <button class="quantity-btn" onclick="changeQty(${item.id}, 1)">+</button>
                    </div>
                </div>
                <button class="remove-item" onclick="removeItem(${item.id})">✕</button>
            `;
            cartItemsEl.appendChild(div);
        });
    }
    updateCartCount();
}

function changeQty(id, delta){
    let item = cart.find(c=>c.id===id);
    if(item){
        item.qty += delta;
        if(item.qty <= 0) removeItem(id);
        updateCart();
    }
}

function removeItem(id){
    cart = cart.filter(c=>c.id!==id);
    updateCart();
}

function updateCartCount(){
    let total = cart.reduce((sum,c)=>sum+c.qty,0);
    cartCountEl.innerText = total;
    let totalPrice = cart.reduce((sum,c)=>sum+c.qty*c.price,0);
    cartTotalEl.innerText = "Rp " + totalPrice.toLocaleString();
}

function checkout(){
    if(cart.length===0){
        showToast("Keranjang kosong!");
        return;
    }
    cart = [];
    updateCart();
    toggleCart();
    showToast("Terima kasih! Pesanan Anda berhasil.");
}

// Toast
function showToast(message){
    toastMessage.innerText = message;
    toast.classList.add("show");
    setTimeout(()=>toast.classList.remove("show"),2000);
}

// Filter products
function filterProducts(category){
    document.querySelectorAll(".filter-tab").forEach(btn=>btn.classList.remove("active"));
    event.target.classList.add("active");
    if(category==="Semua") renderProducts();
    else renderProducts(products.filter(p=>p.category===category));
}

// Load more (dummy)
function loadMoreProducts(){
    showToast("Fitur Muat Lebih Banyak sedang dalam pengembangan!");
}

// Scroll to products
function scrollToProducts(){
    document.getElementById("menu").scrollIntoView({behavior:"smooth"});
}

// Initial render
renderProducts();
