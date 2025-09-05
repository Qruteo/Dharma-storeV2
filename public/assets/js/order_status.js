function loadOrder() {
    fetch('../actions/load_order_user.php')
    .then(res => res.json())
    .then(data => {
        let container = document.getElementById("order-cart");
        container.innerHTML = "";

        data.forEach(order => {
            let orderDiv = document.createElement("div");
            orderDiv.className = "flex border-2 border-slate-400 p-4 mb-4 rounded shadow flex-col gap-2";

            let detail = document.createElement("div");
            detail.className = "bg-slate-200 p-4 rounded shadow text-left";
            detail.innerHTML = `
                <p><b>name:</b> ${order.name}</p>
                <p><b>contact:</b> ${order.contact}</p>
                <p><b>metode:</b> ${order.metode}</p>
                <p><b>address:</b> ${order.address}</p>
                <p><b>payment:</b> ${order.payment}</p>
                <p><b>message:</b> ${order.message}</p>
                <p><b>total price:</b> ${order.total_price}</p>
                <p><b>status:</b> ${order.status}</p>
                <p><b>created at:</b> ${order.created_at}</p>
            `;
            orderDiv.appendChild(detail);

            let itemDiv = document.createElement("div");
            itemDiv.className = "bg-slate-200 p-4 rounded shadow";
            itemDiv.innerHTML = `<h3 class="font-bold mb-2">Products:</h3>`;
            order.items.forEach(item => {
                itemDiv.innerHTML += `<p>${item.products} × ${item.qty}</p>`;
            });
            orderDiv.appendChild(itemDiv);

            // === Tombol aksi ===

            container.appendChild(orderDiv);
        });
    }); 
}

window.onload = function () {
    loadOrder();
};