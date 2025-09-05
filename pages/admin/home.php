<body class="bg-gray-100 font-sans flex min-h-screen">

  <!-- Content -->
  <main class="p-6 flex flex-grow flex-col">
    <h2 class="text-2xl font-semibold mb-4">Selamat datang, Admin!</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
      <!-- Card -->
      <a href="?page=product_form" class="bg-white p-6 rounded-xl shadow hover:shadow-md transition">
        <h3 class="font-semibold text-lg mb-2">Tambah Produk</h3>
        <p class="text-sm text-gray-600">Masukkan produk baru ke database.</p>
      </a>

      <a href="?page=product_list" class="bg-white p-6 rounded-xl shadow hover:shadow-md transition">
        <h3 class="font-semibold text-lg mb-2">Daftar Produk</h3>
        <p class="text-sm text-gray-600">Lihat semua produk yang sudah ada.</p>
      </a>

      <a href="?page=order_management" class="bg-white p-6 rounded-xl shadow hover:shadow-md transition">
        <h3 class="font-semibold text-lg mb-2">Kelola Pesanan</h3>
        <p class="text-sm text-gray-600">Konfirmasi atau tolak pesanan.</p>
      </a>
    </div>
  </main>

</body>
</html>
