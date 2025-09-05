function loadOrder() {
    fetch('../actions/load_order.php')
    .then(res => res.json())
    .then(data => {
        let container = document.getElementById("order-cart");
        container.innerHTML = "";

        data.forEach(order => {
            let orderDiv = document.createElement("div");
            orderDiv.className = "flex border-2 border-slate-400 p-4 mb-4 rounded shadow grid-cols-4 flex-col gap-2";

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
            let actionDiv = document.createElement("div");
            actionDiv.className = "flex gap-2 mt-3";

            let acceptBtn = document.createElement("button");
            acceptBtn.innerText = "Terima";
            acceptBtn.className = "bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600";
            acceptBtn.onclick = () => updateOrderStatus(order.id, "confirmed");

            let rejectBtn = document.createElement("button");
            rejectBtn.innerText = "Tolak";
            rejectBtn.className = "bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600";
            rejectBtn.onclick = () => updateOrderStatus(order.id, "rejected");

            actionDiv.appendChild(acceptBtn);
            actionDiv.appendChild(rejectBtn);

            orderDiv.appendChild(actionDiv);

            container.appendChild(orderDiv);
        });
    }); 
}

function updateOrderStatus(orderId, status) {
    fetch("../actions/update_order.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ id: orderId, status: status })
    })
    .then(res => res.json())
    .then(res => {
        alert(res.message || "Status updated!");
        loadOrder(); // refresh setelah update
    });
}

document.querySelectorAll(".filter-btn").forEach(btn => {
    btn.addEventListener("click", () => {
        const status = btn.getAttribute("data-status");
        loadOrders(status);
    });
});

function loadOrders(status = "all") {
    fetch("get_orders.php?status=" + status)
        .then(res => res.json())
        .then(data => {
        const container = document.getElementById("orders-container");
        container.innerHTML = "";
        if (data.length === 0) {
            container.innerHTML = "<p class='text-gray-500'>Tidak ada pesanan.</p>";
            return;
        }
        data.forEach(order => {
            container.innerHTML += `
            <div class="p-4 border rounded shadow-sm bg-white">
                <h3 class="font-bold">Order #${order.id}</h3>
                <p>Status: <span class="font-semibold">${order.status}</span></p>
                <p>Nama: ${order.nama}</p>
                <p>Total: Rp ${order.total}</p>
            </div>
            `;
        });
    })
    [p].catch(err => console.error(err));
}

window.onload = function () {
    loadOrder();
};
