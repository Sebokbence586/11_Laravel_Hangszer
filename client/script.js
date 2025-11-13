const API_URL = "http://localhost:8000/api/instrument";

const productList = document.getElementById("product-list");
const searchInput = document.getElementById("search");
const cartItems = document.getElementById("cart-items");
const cartCount = document.getElementById("cart-count");
const cartTotal = document.getElementById("cart-total");

let products = [];
let cart = JSON.parse(localStorage.getItem("cart")) || [];

// 🟢 Termékek betöltése
async function loadProducts() {
  const res = await fetch(API_URL);
  if (!res.ok) {
    console.error("API hiba:", res.status, res.statusText);
    return;
  }

  const json = await res.json();
  console.log("API válasz:", json);
  products = json.data; // ✅ csak a terméktömb
  renderProducts(products);
}

// 🎨 Termékkártyák kirajzolása
function renderProducts(items) {
  productList.innerHTML = "";
  if (!items || items.length === 0) {
    productList.innerHTML = `<p class="text-center text-muted">Nincs találat.</p>`;
    return;
  }

  items.forEach(p => {
    const col = document.createElement("div");
    col.className = "col-md-4 mb-4";
    col.innerHTML = `
      <div class="card h-100 shadow-sm">
        <img src="${p.brand}" class="card-img-top" alt="${p.name}">
        <div class="card-body d-flex flex-column">
          <h5 class="card-title">${p.name}</h5>
          <p class="card-text text-muted">${p.description}</p>
          <p class="fw-bold">${p.price} Ft</p>
          <button class="btn btn-primary mt-auto" onclick="addToCart(${p.id})">Kosárba</button>
        </div>
      </div>
    `;
    productList.appendChild(col);
  });
}

// 🔍 Keresés
searchInput.addEventListener("input", e => {
  const q = e.target.value.toLowerCase();
  const filtered = products.filter(p => p.name.toLowerCase().includes(q));
  renderProducts(filtered);
});

// 🛒 Kosár funkciók
function addToCart(id) {
  const item = products.find(p => p.id === id);
  const existing = cart.find(c => c.id === id);
  if (existing) existing.qty++;
  else cart.push({ ...item, qty: 1 });
  saveCart();
  updateCartDisplay();
}

function removeFromCart(id) {
  cart = cart.filter(c => c.id !== id);
  saveCart();
  updateCartDisplay();
}

function changeQty(id, delta) {
  const item = cart.find(c => c.id === id);
  if (!item) return;
  item.qty += delta;
  if (item.qty <= 0) removeFromCart(id);
  saveCart();
  updateCartDisplay();
}

function saveCart() {
  localStorage.setItem("cart", JSON.stringify(cart));
}

function updateCartDisplay() {
  cartItems.innerHTML = "";
  let total = 0;

  cart.forEach(c => {
    const subtotal = c.qty * c.price;
    total += subtotal;
    const tr = document.createElement("tr");
    tr.innerHTML = `
      <td>${c.name}</td>
      <td>${c.price} Ft</td>
      <td>
        <button class="btn btn-sm btn-outline-secondary" onclick="changeQty(${c.id}, -1)">-</button>
        <span class="mx-2">${c.qty}</span>
        <button class="btn btn-sm btn-outline-secondary" onclick="changeQty(${c.id}, 1)">+</button>
      </td>
      <td>${subtotal} Ft</td>
      <td><button class="btn btn-sm btn-danger" onclick="removeFromCart(${c.id})">❌</button></td>
    `;
    cartItems.appendChild(tr);
  });

  cartTotal.textContent = total;
  cartCount.textContent = cart.reduce((sum, i) => sum + i.qty, 0);
}

// 🧾 Rendelés leadása (csak frontend)
document.getElementById("checkout").addEventListener("click", () => {
  if (cart.length === 0) {
    alert("A kosár üres!");
    return;
  }
  alert("Köszönjük a rendelést! 😊");
  cart = [];
  saveCart();
  updateCartDisplay();
});

// Inicializálás
loadProducts();
updateCartDisplay();
