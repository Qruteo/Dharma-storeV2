function loadProducts() {
  fetch('../actions/load_product.php')
    .then(res => res.json())
    .then(data => {
      const container = document.getElementById("product-card");
      container.innerHTML = '';

      if(!data || data.length === 0) {
        container.innerHTML = '<p>Tidak ada produk.</p>';
        return;
      }

      data.forEach(product => {
        container.innerHTML += `
        <div class="product max-w-xs rounded-2xl overflow-hidden shadow-md bg-white">
          <img src="${product.image}" alt="Product Image" class="w-full h-40 sm:h-48 md:h-60 lg:h-84 object-cover">
          <div class="p-4">
            <h3 class="text-lg font-semibold text-gray-800">${product.name}</h3>
            <p class="text-sm text-gray-600 mt-1">stock= ${product.stock}</p>
            <p class="text-blue-600 font-bold text-lg">Rp.${product.price}</p>
            <div class="display:inline-block">
              <button class="qty-decrease bg-blue-500 hover:bg-blue-600 transition duration-300 text-white px-2 rounded-lg text-sm">-</button>
              <input type="number" value="1" min="1" class="product-qty w-8">
              <button class="qty-increase bg-blue-500 hover:bg-blue-600 transition duration-300 text-white px-2 rounded-lg text-sm">+</button>
            </div>
            <button class="add-to-cart bg-blue-500 hover:bg-blue-600 transition duration-300 text-white px-4 py-1 rounded-lg text-sm" data-id="${product.id}" data-image="${product.image}" data-name="${product.name}" data-price="${product.price}">
              Tambah
            </button>
          </div>
        </div>
        `;
      });
    })
  .catch(error => console.error('gagal memuat produk: ', error));
}

function getCart() {
  return JSON.parse(localStorage.getItem('cart')) || [];
}

function saveCart(cart) {
  localStorage.setItem('cart', JSON.stringify(cart));
}

function addToCart(product) {
  let cart = getCart();
  let existing = cart.find(item => item.id === product.id);

  if(existing) {
    existing.qty += product.qty;
  } else {
    cart.push({
      id: product.id,
      image: product.image,
      name: product.name,
      price: product.price,
      qty: product.qty
    });
  }

  saveCart(cart);
  alert(`${product.name} berhasil ditambahkan ke keranjang!`);
}

document.getElementById('product-card').addEventListener('click', (e) => {
  if (e.target.classList.contains('qty-increase')) {
    const container = e.target.closest('.product');
    const qtyInput = container.querySelector('.product-qty');
    qtyInput.value = parseInt(qtyInput.value) + 1;
    return;
  }
  
  if (e.target.classList.contains('qty-decrease')) {
    const container = e.target.closest('.product');
    const qtyInput = container.querySelector('.product-qty');
    const currentVal = parseInt(qtyInput.value);
    if (currentVal > 1) qtyInput.value = currentVal - 1;
    return;
  }

  if (e.target.classList.contains('add-to-cart')) {
    const container = e.target.closest('.product');
    const productQty = container.querySelector('.product-qty');

    let product = {
      id: e.target.dataset.id,
      image: e.target.dataset.image,
      name: e.target.dataset.name,
      price: parseInt(e.target.dataset.price),
      qty: parseInt(productQty.value)
    };

    addToCart(product);
  }
});

window.onload = function () {
  loadProducts();
};