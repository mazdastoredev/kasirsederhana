<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="mb-8 animate-fade-in">
        <div class="flex items-center space-x-4 mb-4">
            <a href="<?= base_url() ?>products" class="p-2 bg-slate-100 hover:bg-slate-200 rounded-xl transition-all duration-200 transform hover:scale-110">
                ←
            </a>
            <div>
                <h1 class="text-3xl font-bold bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent">
                    <?= isset($product) ? 'Edit Produk' : 'Tambah Produk Baru' ?>
                </h1>
                <p class="text-slate-500 mt-1">
                    <?= isset($product) ? 'Perbarui informasi produk' : 'Isi informasi produk dengan lengkap' ?>
                </p>
            </div>
        </div>
    </div>

    <!-- Form Card -->
    <div class="bg-white/80 backdrop-blur-lg rounded-2xl shadow-xl overflow-hidden animate-fade-in" style="animation-delay: 0.1s">
        <!-- Form Header -->
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 p-6">
            <h3 class="text-xl font-bold text-white flex items-center space-x-2">
                <span><?= isset($product) ? '✏️' : '➕' ?></span>
                <span>Formulir Produk</span>
            </h3>
            <p class="text-blue-100 mt-1">Isi semua informasi produk dengan benar</p>
        </div>

        <!-- Form Content -->
        <div class="p-8">
            <?php if (session()->getFlashdata('errors')): ?>
                <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
                    <div class="flex items-center space-x-2 text-red-800 font-semibold mb-2">
                        <span>⚠️</span>
                        <span>Terdapat kesalahan input:</span>
                    </div>
                    <ul class="text-red-700 text-sm space-y-1">
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li>• <?= $error ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= isset($product) ? base_url('products/update/' . $product['id']) : base_url('products/store') ?>" method="POST" class="space-y-6">
                <?= csrf_field() ?>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Left Column -->
                    <div class="space-y-6">
                        <!-- Product Name -->
                        <div class="group">
                            <label for="name" class="block text-sm font-medium text-slate-700 mb-2 flex items-center space-x-2">
                                <span>📦</span>
                                <span>Nama Produk *</span>
                            </label>
                            <input type="text" id="name" name="name" value="<?= old('name', $product['name'] ?? '') ?>"
                                class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 group-hover:border-slate-300"
                                placeholder="Masukkan nama produk..." required>
                        </div>

                        <!-- SKU -->
                        <div class="group">
                            <label for="sku" class="block text-sm font-medium text-slate-700 mb-2 flex items-center space-x-2">
                                <span>🏷️</span>
                                <span>SKU (Stock Keeping Unit)</span>
                            </label>
                            <div class="flex items-center space-x-2">
                                <input type="text" id="sku" name="sku" value="<?= old('sku', $product['sku'] ?? '') ?>"
                                    class="flex-1 px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                                    placeholder="Akan dibuat otomatis jika kosong">
                                <button type="button" onclick="generateSKU()"
                                    class="px-4 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl transition-all duration-200 font-medium">
                                    Generate
                                </button>
                            </div>
                            <p class="text-xs text-slate-500 mt-1">Kosongkan untuk generate otomatis</p>
                        </div>

                        <!-- Category -->
                        <div class="group">
                            <label for="category_id" class="block text-sm font-medium text-slate-700 mb-2 flex items-center space-x-2">
                                <span>📁</span>
                                <span>Kategori</span>
                            </label>
                            <div class="flex items-center space-x-2">
                                <select id="category_id" name="category_id"
                                    class="flex-1 px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300">
                                    <option value="">Pilih Kategori</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?= $category['id'] ?>"
                                            <?= (old('category_id', $product['category_id'] ?? '') == $category['id']) ? 'selected' : '' ?>>
                                            <?= $category['name'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="button" onclick="openCategoryModal()"
                                    class="px-4 py-3 bg-gradient-to-r from-emerald-500 to-emerald-600 text-white rounded-xl hover:shadow-lg transform transition-all duration-300 hover:scale-105 font-medium">
                                    ➕
                                </button>
                            </div>
                        </div>

                        <!-- Price -->
                        <div class="group">
                            <label for="price" class="block text-sm font-medium text-slate-700 mb-2 flex items-center space-x-2">
                                <span>💰</span>
                                <span>Harga Jual *</span>
                            </label>
                            <div class="relative">
                                <span class="absolute left-3 top-3 text-slate-500">Rp</span>
                                <input type="number" id="price" name="price" value="<?= old('price', $product['price'] ?? '') ?>"
                                    class="w-full pl-12 pr-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                                    placeholder="0" required min="0" step="100">
                            </div>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="space-y-6">
                        <!-- Stock -->
                        <div class="group">
                            <label for="stock" class="block text-sm font-medium text-slate-700 mb-2 flex items-center space-x-2">
                                <span>📊</span>
                                <span>Jumlah Stok *</span>
                            </label>
                            <div class="flex items-center space-x-2">
                                <button type="button" onclick="adjustStock(-1)" class="p-3 bg-slate-100 hover:bg-slate-200 rounded-xl transition-all duration-200">
                                    ➖
                                </button>
                                <input type="number" id="stock" name="stock" value="<?= old('stock', $product['stock'] ?? '0') ?>"
                                    class="flex-1 px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 text-center font-bold text-lg"
                                    required min="0">
                                <button type="button" onclick="adjustStock(1)" class="p-3 bg-slate-100 hover:bg-slate-200 rounded-xl transition-all duration-200">
                                    ➕
                                </button>
                            </div>
                            <div class="mt-2">
                                <div class="flex items-center justify-between text-sm text-slate-500 mb-1">
                                    <span>Status Stok</span>
                                    <span id="stockStatus">Normal</span>
                                </div>
                                <div class="w-full bg-slate-200 rounded-full h-2">
                                    <div id="stockBar" class="bg-green-500 h-2 rounded-full transition-all duration-300" style="width: 100%"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="group">
                            <label for="description" class="block text-sm font-medium text-slate-700 mb-2 flex items-center space-x-2">
                                <span>📝</span>
                                <span>Deskripsi Produk</span>
                            </label>
                            <textarea id="description" name="description" rows="4"
                                class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 resize-none"
                                placeholder="Deskripsi produk..."><?= old('description', $product['description'] ?? '') ?></textarea>
                            <div class="flex justify-between text-xs text-slate-500 mt-1">
                                <span>Opsional - Deskripsi singkat tentang produk</span>
                                <span id="descCount">0/500</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex items-center justify-between pt-6 border-t border-slate-200">
                    <a href="<?= base_url() ?>products"
                        class="px-6 py-3 bg-slate-100 text-slate-700 rounded-xl font-semibold hover:bg-slate-200 transition-all duration-300 flex items-center space-x-2">
                        <span>↩️</span>
                        <span>Kembali</span>
                    </a>

                    <div class="flex items-center space-x-3">
                        <button type="reset"
                            class="px-6 py-3 bg-orange-100 text-orange-700 rounded-xl font-semibold hover:bg-orange-200 transition-all duration-300 flex items-center space-x-2">
                            <span>🔄</span>
                            <span>Reset</span>
                        </button>

                        <button type="submit"
                            class="px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl font-semibold shadow-lg hover:shadow-xl transform transition-all duration-300 hover:scale-105 flex items-center space-x-2">
                            <span><?= isset($product) ? '💾' : '➕' ?></span>
                            <span><?= isset($product) ? 'Update Produk' : 'Simpan Produk' ?></span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Include Category Modal -->
<?= $this->include('products/category_modal') ?>

<script>
    // Stock adjustment
    function adjustStock(change) {
        const stockInput = document.getElementById('stock');
        let currentValue = parseInt(stockInput.value) || 0;
        let newValue = Math.max(0, currentValue + change);
        stockInput.value = newValue;
        updateStockStatus(newValue);
    }

    // Update stock status
    function updateStockStatus(stock) {
        const stockStatus = document.getElementById('stockStatus');
        const stockBar = document.getElementById('stockBar');

        if (stock === 0) {
            stockStatus.textContent = 'Habis';
            stockStatus.className = 'text-red-600 font-medium';
            stockBar.className = 'bg-red-500 h-2 rounded-full transition-all duration-300';
            stockBar.style.width = '0%';
        } else if (stock < 10) {
            stockStatus.textContent = 'Menipis';
            stockStatus.className = 'text-orange-600 font-medium';
            stockBar.className = 'bg-orange-500 h-2 rounded-full transition-all duration-300';
            stockBar.style.width = '30%';
        } else if (stock < 50) {
            stockStatus.textContent = 'Normal';
            stockStatus.className = 'text-blue-600 font-medium';
            stockBar.className = 'bg-blue-500 h-2 rounded-full transition-all duration-300';
            stockBar.style.width = '70%';
        } else {
            stockStatus.textContent = 'Banyak';
            stockStatus.className = 'text-green-600 font-medium';
            stockBar.className = 'bg-green-500 h-2 rounded-full transition-all duration-300';
            stockBar.style.width = '100%';
        }
    }

    // Generate SKU
    function generateSKU() {
        const nameInput = document.getElementById('name');
        const skuInput = document.getElementById('sku');

        if (!nameInput.value) {
            alert('Masukkan nama produk terlebih dahulu');
            nameInput.focus();
            return;
        }

        const name = nameInput.value;
        const prefix = name.replace(/[^A-Za-z]/g, '').substring(0, 3).toUpperCase();
        const timestamp = new Date().toISOString().slice(2, 10).replace(/-/g, '');
        const random = Math.floor(Math.random() * 1000).toString().padStart(3, '0');

        skuInput.value = prefix + timestamp + random;
    }

    // Description counter
    document.getElementById('description').addEventListener('input', function() {
        const count = this.value.length;
        document.getElementById('descCount').textContent = `${count}/500`;
    });

    // Stock input listener
    document.getElementById('stock').addEventListener('input', function() {
        updateStockStatus(parseInt(this.value) || 0);
    });

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        const stock = parseInt(document.getElementById('stock').value) || 0;
        updateStockStatus(stock);

        const description = document.getElementById('description').value;
        document.getElementById('descCount').textContent = `${description.length}/500`;
    });
</script>

<?= $this->endSection() ?>