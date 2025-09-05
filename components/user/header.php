<!-- /components/user/header.php -->
<header class="bg-blue-600 w-full text-white shadow-md">
  <div class="px-4 py-3 gap-6 flex flex-col justify-between items-center sm:flex-grow">
    <!-- Logo / Brand -->
    <a href="/" class="text-2xl font-semibold">Dharma Store</a>

    <!-- Navigation -->
    <nav class="flex gap-6">
      <?php
        // Contoh variabel halaman saat ini
        $currentPage = $_GET['page'] ?? 'home';
        $logged = isset($_SESSION['user_id']);

        if ($currentPage !== 'home' && $logged) {
          echo '<a href="?page=home" class="hover:underline">Beranda</a>';
        }
        if ($currentPage !== 'product' && $logged) {
          echo '<a href="?page=product" class="hover:underline">Produk</a>';
        }
        if ($currentPage !== 'cart' && $logged) {
          echo '<a href="?page=cart" class="hover:underline">Keranjang</a>';
        }
        if ($currentPage !== 'order_status' && $logged) {
          echo '<a href="?page=order_status" class="hover:underline">Status Pesanan</a>';
        }
      ?>
    </nav>

    <!-- Optional User Info / Auth -->
    <div class="flex items-center gap-3">
      <span class="text-sm hidden sm:inline">Hi, Dharma!</span>
    </div>
  </div>
</header>
