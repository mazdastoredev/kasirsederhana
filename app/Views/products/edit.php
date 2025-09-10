<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<!-- Page Header -->
<div class="flex items-center justify-between mb-8 animate-fade-in">
    <div>
        <h1 class="text-3xl font-bold bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent">
            Edit Produk
        </h1>
        <p class="text-slate-500 mt-1">Ubah informasi produk dalam sistem kasir</p>
    </div>

    <!-- Back Button -->
    <a href="<?= base_url() ?>products"
        class="flex items-center space-x-2 px-4 py-2 bg-slate-100 text-slate-600 rounded-xl hover:bg-slate-200 transition-all duration-300 hover:scale-105">
        <span>←</span>
        <span>Kembali</span>
    </a>
</div>

<!-- Main Form Container -->
<div class="max-w-4xl mx-auto">
    <div class="bg-white/80 backdrop-blur-lg rounded-2xl shadow-xl overflow-hidden animate-fade-in" style="animation-delay: 0.1s">

        <!-- Form Header -->
        <div class="bg-gradient-to-r from-amber-500 to-orange-600 px-8 py-6 text-white">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                    <span class="text-2xl">✏️</span>
                </div>
                <div>
                    <h2 class="text-xl font-bold">Edit Produk: <?= esc($product['name']) ?></h2>
                    <p class="text-orange-100 text-sm">Perbarui informasi produk dengan lengkap</p>
                </div>
            </div>
        </div>

        <!-- Form Content -->
        <div class="p-8">
            <form action="<?= base_url() ?>products/update/<?= $product['id'] ?>" method="post" id="editProductForm" class="space-y-6">

                <!-- Product Information Section -->
                <div class="space-y-6">
                    <div class="border-b border-slate-200 pb-4">
                        <h3 class="text-lg font-semibold text-slate-800 flex items-center space-x-2">
                            <span>ℹ️</span>
                            <span>Informasi Produk</span>
                        </h3>
                        <p class="text-sm text-slate-500 mt-1">Perbarui data dasar produk</p>
                    </div>

                    <!-- Product Name -->
                    <div class="space-y-2">
                        <label for="name" class="block text-sm font-semibold text-slate-700 flex items-center space-x-2">
                            <span>📝</span>
                            <span>Nama Produk</span>
                            <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="text"
                                id="name"
                                name="name"
                                value="<?= esc($product['name']) ?>"
                                placeholder="Masukkan nama produk..."
                                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all duration-300 hover:bg-white"
                                required>
                            <div class="absolute right-3 top-3 text-slate-400">
                                <span id="nameCounter" class="text-xs">0/50</span>
                            </div>
                        </div>
                        <div id="nameError" class="text-red-500 text-sm hidden flex items-center space-x-1">
                            <span>⚠️</span>
                            <span>Nama produk harus diisi!</span>
                        </div>
                    </div>

                    <!-- SKU Display (Read Only) -->
                    <?php if (isset($product['sku']) && !empty($product['sku'])): ?>
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-slate-700 flex items-center space-x-2">
                                <span>🏷️</span>
                                <span>SKU (Stock Keeping Unit)</span>
                            </label>
                            <div class="relative">
                                <input type="text"
                                    value="<?= esc($product['sku']) ?>"
                                    class="w-full px-4 py-3 bg-slate-100 border border-slate-200 rounded-xl text-slate-600"
                                    readonly>
                                <div class="absolute right-3 top-3 text-slate-400 text-xs">
                                    Read Only
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Pricing Section -->
                <div class="space-y-6">
                    <div class="border-b border-slate-200 pb-4">
                        <h3 class="text-lg font-semibold text-slate-800 flex items-center space-x-2">
                            <span>💰</span>
                            <span>Informasi Harga</span>
                        </h3>
                        <p class="text-sm text-slate-500 mt-1">Perbarui harga jual produk</p>
                    </div>

                    <!-- Price -->
                    <div class="space-y-2">
                        <label for="price" class="block text-sm font-semibold text-slate-700 flex items-center space-x-2">
                            <span>💵</span>
                            <span>Harga Jual</span>
                            <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute left-3 top-3 text-slate-500 font-medium">Rp</div>
                            <input type="number"
                                id="price"
                                name="price"
                                value="<?= $product['price'] ?>"
                                placeholder="0"
                                class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all duration-300 hover:bg-white"
                                required
                                min="0"
                                step="100">
                        </div>
                        <div class="text-sm text-slate-500" id="priceFormatted">
                            <?= number_format($product['price'], 0, ',', '.') ?> IDR
                        </div>
                        <div id="priceError" class="text-red-500 text-sm hidden flex items-center space-x-1">
                            <span>⚠️</span>
                            <span>Harga harus lebih dari 0!</span>
                        </div>
                    </div>
                </div>

                <!-- Stock Section -->
                <div class="space-y-6">
                    <div class="border-b border-slate-200 pb-4">
                        <h3 class="text-lg font-semibold text-slate-800 flex items-center space-x-2">
                            <span>📊</span>
                            <span>Informasi Stok</span>
                        </h3>
                        <p class="text-sm text-slate-500 mt-1">Perbarui jumlah stok produk</p>
                    </div>

                    <!-- Stock -->
                    <div class="space-y-2">
                        <label for="stock" class="block text-sm font-semibold text-slate-700 flex items-center space-x-2">
                            <span>📦</span>
                            <span>Jumlah Stok</span>
                            <span class="text-red-500">*</span>
                        </label>
                        <div class="flex items-center space-x-3">
                            <button type="button" onclick="decreaseStock()" class="w-10 h-10 bg-slate-200 text-slate-600 rounded-lg hover:bg-slate-300 transition-colors flex items-center justify-center font-bold">
                                −
                            </button>
                            <input type="number"
                                id="stock"
                                name="stock"
                                value="<?= $product['stock'] ?>"
                                placeholder="0"
                                class="flex-1 px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all duration-300 hover:bg-white text-center font-bold"
                                required
                                min="0">
                            <button type="button" onclick="increaseStock()" class="w-10 h-10 bg-slate-200 text-slate-600 rounded-lg hover:bg-slate-300 transition-colors flex items-center justify-center font-bold">
                                +
                            </button>
                        </div>

                        <!-- Stock Status Indicator -->
                        <div class="flex items-center space-x-2" id="stockStatus">
                            <div class="w-3 h-3 bg-gray-400 rounded-full"></div>
                            <span class="text-sm text-slate-500">Loading...</span>
                        </div>

                        <!-- Stock Change Info -->
                        <div class="bg-blue-50 border border-blue-200 rounded-xl p-3">
                            <div class="flex items-center space-x-2 text-sm">
                                <span>📈</span>
                                <span class="text-blue-800 font-medium">Stok Sebelumnya: <?= $product['stock'] ?> unit</span>
                            </div>
                        </div>

                        <div id="stockError" class="text-red-500 text-sm hidden flex items-center space-x-1">
                            <span>⚠️</span>
                            <span>Stok tidak boleh kosong!</span>
                        </div>
                    </div>
                </div>

                <!-- Category Section (Optional) -->
                <div class="space-y-6">
                    <div class="border-b border-slate-200 pb-4">
                        <h3 class="text-lg font-semibold text-slate-800 flex items-center space-x-2">
                            <span>📂</span>
                            <span>Kategori Produk</span>
                        </h3>
                        <p class="text-sm text-slate-500 mt-1">Perbarui kategori untuk memudahkan pencarian</p>
                    </div>

                    <div class="space-y-2">
                        <label for="category" class="block text-sm font-semibold text-slate-700 flex items-center space-x-2">
                            <span>🏷️</span>
                            <span>Kategori</span>
                        </label>
                        <select id="category"
                            name="category"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all duration-300 hover:bg-white">
                            <option value="">Pilih Kategori</option>
                            <option value="makanan" <?= (isset($product['category']) && $product['category'] == 'makanan') ? 'selected' : '' ?>>🍽️ Makanan</option>
                            <option value="minuman" <?= (isset($product['category']) && $product['category'] == 'minuman') ? 'selected' : '' ?>>🥤 Minuman</option>
                            <option value="snack" <?= (isset($product['category']) && $product['category'] == 'snack') ? 'selected' : '' ?>>🍿 Snack</option>
                            <option value="perawatan" <?= (isset($product['category']) && $product['category'] == 'perawatan') ? 'selected' : '' ?>>🧴 Perawatan</option>
                            <option value="lainnya" <?= (isset($product['category']) && $product['category'] == 'lainnya') ? 'selected' : '' ?>>📦 Lainnya</option>
                        </select>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex items-center justify-between pt-6 border-t border-slate-200">
                    <div class="text-sm text-slate-500">
                        <span class="text-red-500">*</span> Wajib diisi
                    </div>

                    <div class="flex items-center space-x-3">
                        <a href="<?= base_url() ?>products"
                            class="px-6 py-3 bg-slate-100 text-slate-600 rounded-xl font-semibold hover:bg-slate-200 transition-all duration-300">
                            Batal
                        </a>
                        <button type="submit"
                            id="submitBtn"
                            class="px-8 py-3 bg-gradient-to-r from-amber-500 to-orange-600 text-white rounded-xl font-semibold shadow-lg hover:shadow-xl transform transition-all duration-300 hover:scale-105 hover:-translate-y-1 flex items-center space-x-2">
                            <span>💾</span>
                            <span>Update Produk</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- JavaScript untuk Interaktivitas -->
<script>
    // Format price display
    document.getElementById('price').addEventListener('input', function(e) {
        const price = parseInt(e.target.value) || 0;
        const formatted = new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(price);
        document.getElementById('priceFormatted').textContent = formatted;
    });

    // Stock controls
    function increaseStock() {
        const stockInput = document.getElementById('stock');
        stockInput.value = parseInt(stockInput.value || 0) + 1;
        updateStockStatus();
    }

    function decreaseStock() {
        const stockInput = document.getElementById('stock');
        const currentValue = parseInt(stockInput.value || 0);
        if (currentValue > 0) {
            stockInput.value = currentValue - 1;
            updateStockStatus();
        }
    }

    // Update stock status indicator
    function updateStockStatus() {
        const stock = parseInt(document.getElementById('stock').value || 0);
        const statusElement = document.getElementById('stockStatus');

        if (stock === 0) {
            statusElement.innerHTML = '<div class="w-3 h-3 bg-gray-400 rounded-full"></div><span class="text-sm text-slate-500">Stok kosong</span>';
        } else if (stock < 10) {
            statusElement.innerHTML = '<div class="w-3 h-3 bg-red-500 rounded-full animate-pulse"></div><span class="text-sm text-red-600">Stok rendah</span>';
        } else if (stock < 50) {
            statusElement.innerHTML = '<div class="w-3 h-3 bg-yellow-500 rounded-full"></div><span class="text-sm text-yellow-600">Stok sedang</span>';
        } else {
            statusElement.innerHTML = '<div class="w-3 h-3 bg-green-500 rounded-full"></div><span class="text-sm text-green-600">Stok baik</span>';
        }
    }

    // Character counter for product name
    document.getElementById('name').addEventListener('input', function(e) {
        const counter = document.getElementById('nameCounter');
        const length = e.target.value.length;
        counter.textContent = `${length}/50`;

        if (length > 40) {
            counter.classList.add('text-red-500');
        } else {
            counter.classList.remove('text-red-500');
        }
    });

    // Form validation
    document.getElementById('editProductForm').addEventListener('submit', function(e) {
        let isValid = true;

        // Validate name
        const name = document.getElementById('name').value.trim();
        if (!name) {
            document.getElementById('nameError').classList.remove('hidden');
            isValid = false;
        } else {
            document.getElementById('nameError').classList.add('hidden');
        }

        // Validate price
        const price = parseInt(document.getElementById('price').value);
        if (!price || price <= 0) {
            document.getElementById('priceError').classList.remove('hidden');
            isValid = false;
        } else {
            document.getElementById('priceError').classList.add('hidden');
        }

        // Validate stock
        const stock = parseInt(document.getElementById('stock').value);
        if (stock < 0) {
            document.getElementById('stockError').classList.remove('hidden');
            isValid = false;
        } else {
            document.getElementById('stockError').classList.add('hidden');
        }

        if (!isValid) {
            e.preventDefault();
            // Scroll to first error
            document.querySelector('.text-red-500').scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        } else {
            // Show loading state
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.innerHTML = '<span>⏳</span><span>Mengupdate...</span>';
            submitBtn.disabled = true;
        }
    });

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        updateStockStatus();
        document.getElementById('stock').addEventListener('input', updateStockStatus);

        // Update character counter on load
        const nameInput = document.getElementById('name');
        const counter = document.getElementById('nameCounter');
        const length = nameInput.value.length;
        counter.textContent = `${length}/50`;

        // Update price format on load
        const priceInput = document.getElementById('price');
        const price = parseInt(priceInput.value) || 0;
        const formatted = new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(price);
        document.getElementById('priceFormatted').textContent = formatted;
    });
</script>

<?= $this->endSection() ?>