  <header class="bg-blue-800 text-white p-4">
    <div class="container mx-auto flex justify-between">
      <h1 class="text-xl font-bold">DharmaStore Admin</h1>
      <nav class="flex gap-6">
        <?php
          // Contoh variabel halaman saat ini
          $currentPage = $_GET['page'] ?? 'home';
  
          if ($currentPage !== 'home') {
            echo '<a href="?page=home" class="hover:underline">Beranda</a>';
          }
          if ($currentPage !== 'product_form') {
            echo '<a href="?page=product_form" class="hover:underline">Tambah produk</a>';
          }
          if ($currentPage !== 'product_list') {
            echo '<a href="?page=product_list" class="hover:underline">List produk</a>';
          }
          if ($currentPage !== 'order_management') {
            echo '<a href="?page=order_management" class="hover:underline">Kelola pesanan</a>';
          }
        ?>
      </nav>
      <a href="../pages/auth/logout.php" class="hover:underline">Logout</a>
    </div>
  </header>