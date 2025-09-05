<form action="../actions/checkout.php" method="POST" enctype="multipart/form-data" class="space-y-2 px-2 min-w-full text-center">
    <div id="insert-items"></div>
    <div class="text-left pl-2">
        <label class="block text-sm text-left font-medium ml-1">Nama</label>
        <input type="text" name="name" required class="w-4/5 border-2 rounded-xl p-2 mb-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>
    <div class="text-left pl-2">
        <label class="block text-sm text-left font-medium ml-1">Kontak (No. Hp)</label>
        <input type="tel" name="contact" required class="w-4/5 border-2 rounded-xl p-2 mb-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>
    <div x-data="{ metode: '' }">
        <div class="text-left pl-2 mb-2">
            <label class="block text-sm text-left font-medium ml-1">Metode pengiriman</label>
            <select name="metode" x-model="metode" required class="w-4/5 border-2 rounded-xl p-2 mb-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="" selected disabled>Pilih metode</option>
                <option value="ambil">Ambil di tempat</option>
                <option value="antar">Antar ke tempat</option>
            </select>
        </div>
        <div x-show="metode === 'ambil'" class="text-left pl-2">
            <label class="block text-sm text-left font-medium ml-1">Tempat pengambilan</label>
            <select name="take_address" :required="metode === 'ambil'" class="w-4/5 border-2 rounded-xl p-2 mb-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="" selected disabled>Pilih tempat</option>
                <option value="sekolah">Sekolah</option>
                <option value="perumnas_tokojo">Perumnas tokojo</option>
            </select>
        </div>
        <div x-show="metode === 'antar'" class="text-left pl-2">
            <label class="block text-sm text-left font-medium ml-1">Alamat pengantaran</label>
            <input type="text" name="send_address" :required="metode === 'antar'" placeholder="Alamat yang terlalu jauh berkemungkinan ditolak" required class="w-4/5 border-2 rounded-xl p-2 mb-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
    </div>
    <div class="text-left pl-2">
        <label class="block text-sm text-left ml-1 font-medium">Metode pembayaran</label>
        <select name="payment" required class="w-4/5 border-2 rounded-xl p-2 mb-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="cash">Cash/Bayar ditempat</option>
            <option value="e-wallet">E-wallet</option>
        </select>
    </div>
    <div class="text-left pl-2">
        <label class="block text-sm text-left font-medium ml-1">Pesan</label>
        <input type="text" name="message" placeholder="Tambahkan apa yang ingin anda sampaikan" required class="w-4/5 border-2 rounded-xl p-2 mb-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>
    <h2 class="text-2xl text-left font-medium border-t-black border-t-2 pl-2 mt-2 mb-6">Daftar produk</h2>
    <div class="" id="cart-items"></div>
    <div class="" id="cart-total"></div>
    <input name="total" class="hidden" id="input-total">
    <button class="bg-blue-500 hover:bg-blue-600 transition duration-300 text-white px-2 rounded-lg text-lg shadow-sm" type="submit">Pesan</button>
</form>