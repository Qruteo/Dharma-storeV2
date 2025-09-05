function getCart() {
  return JSON.parse(localStorage.getItem('cart')) || [];
}

function renderCart() {
  let cart = getCart();
  let container = document.getElementById('cart-items');
  container.innerHTML = '';
  cart.forEach(item => {
    container.innerHTML += `
    <div data-id="${item.id}" class="product bg-white flex items-center mb-2 p-2 gap-2 border-b rounded-lg shadow-md">
      <img class="h-24 w-24 rounded-lg" src="${item.image}">
      <div class="flex-1 text-left">
        <h2 class="font-semibold text-lg">${item.name}</h2>
        <p class="text-sm text-gray-500">Rp: ${item.price}</p>
      </div>
      <div class="flex-2 gap-2">
        <div class="flex items-center">
          <button type="button" data-id="${item.id}" class="qty-decrease bg-blue-500 hover:bg-blue-600 transition duration-300 text-white px-2 rounded-lg text-sm">-</button>
          <input data-id="${item.id}" type="number" value="${item.qty}" min="1" class="product-qty rounded-lg w-8">
          <button type="button" data-id="${item.id}" class="qty-increase bg-blue-500 hover:bg-blue-600 transition duration-300 text-white px-2 rounded-lg text-sm">+</button>
        </div>
        <button type="button" class="text-red-500" onclick="removeItem(${item.id})">Remove</button>
      </div>
    </div>    
    `;
  });

  updateTotal();
}

function renderCart2() {
  let cart = getCart();
  let container = document.getElementById('insert-items');
  container.innerHTML = '';
  cart.forEach(item => {
    container.innerHTML += `
    <input type="hidden" name="product_name[]" value="${item.name}">
    <input type="hidden" name="product_price[]" value="${item.price}">
    <input type="hidden" name="product_qty[]" value="${item.qty}">
    `;
  });
}

function updateTotal() {
  let cart = getCart();
  let total = cart.reduce((sum, item) => sum + item.price * item.qty, 0);
  document.getElementById('cart-total').innerText = `Total: Rp ${total}`;
  document.getElementById('input-total').value = total;
}

function removeItem(id) {
  let cart = getCart().filter(item => item.id != id);
  localStorage.setItem('cart', JSON.stringify(cart));
  renderCart();
  renderCart2();
  updateTotal();
}

function updateQty(id, change, btn) {
  let cart = getCart();

  const index = cart.findIndex(item => item.id == id);
  if (index > -1) {
    cart[index].qty += change;
    if (cart[index].qty < 1) cart[index].qty = 1;

    const parent = btn.closest(".product");
    parent.querySelector(".product-qty").value = cart[index].qty;

    localStorage.setItem('cart', JSON.stringify(cart));

    updateTotal();
  }
}

function updateQty2(id, change, input) {
  let cart = getCart();

  const index = cart.findIndex(item => item.id == id);
  if (index > -1) {
    cart[index].qty = change;
    if (cart[index].qty < 1) cart[index].qty = 1;

    input.value = cart[index].qty;

    localStorage.setItem('cart', JSON.stringify(cart));

    updateTotal();
  }
}

document.addEventListener("click", (e) => {
  if (e.target.classList.contains("qty-increase")) {
    updateQty(e.target.dataset.id, 1, e.target);
  }
  if (e.target.classList.contains("qty-decrease")) {
    updateQty(e.target.dataset.id, -1, e.target);
  }
});

document.addEventListener("input", (e) => {
  if (e.target.classList.contains("product-qty")) {
    updateQty2(e.target.dataset.id, e.target.value, e.target);
  }
});

document.addEventListener('DOMContentLoaded', function () {
  renderCart();
  renderCart2();
});

Window.onload = function () {
  renderCart();
  renderCart2();
}