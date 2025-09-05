<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link href="../../public/assets/css/output.css" rel="stylesheet">
</head>
<div class="max-w-xl mx-auto bg-white p-6 rounded-2xl shadow-md">
  <h2 class="text-2xl font-bold mb-6">Tambah Produk</h2>
  <form action="../actions/add_product_process.php" method="POST" enctype="multipart/form-data" class="space-y-4">
    <div>
      <label class="block text-sm font-medium mb-1">Nama Produk</label>
      <input type="text" name="name" required class="w-full border rounded-xl p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>

    <div>
      <label class="block text-sm font-medium mb-1">Harga</label>
      <input type="number" name="price" required class="w-full border rounded-xl p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>

    <div>
      <label class="block text-sm font-medium mb-1">Stok</label>
      <input type="number" name="stock" required class="w-full border rounded-xl p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>

    <div>
      <label class="block text-sm font-medium mb-1">Gambar Produk</label>
      <input type="file" name="image" accept="image/*" class="w-full border rounded-xl p-2">
    </div>

    <div>
      <label class="block text-sm font-medium mb-1">Deskripsi</label>
      <textarea name="deskripsi" rows="4" class="w-full border rounded-xl p-2 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
    </div>

    <div>
      <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-xl">Simpan</button>
    </div>
  </form>
</div>
