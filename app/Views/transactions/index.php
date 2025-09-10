<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<!-- Page Header -->
<div class="flex items-center justify-between mb-8 animate-fade-in">
    <div>
        <h1 class="text-3xl font-bold bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent">
            Transaksi Penjualan
        </h1>
        <p class="text-slate-500 mt-1">Kelola penjualan dan pembayaran dengan mudah</p>
    </div>

    <!-- Action Buttons -->
    <div class="flex items-center space-x-3">
        <button onclick="clearCart()" class="flex items-center space-x-2 px-4 py-2 bg-red-100 text-red-600 rounded-xl hover:bg-red-200 transition-all duration-300 hover:scale-105">
            <span>🗑️</span>
            <span>Kosongkan</span>
        </button>
        <button onclick="printReceipt()" class="flex items-center space-x-2 px-4 py-2 bg-blue-100 text-blue-600 rounded-xl hover:bg-blue-200 transition-all duration-300 hover:scale-105">
            <span>🖨️</span>
            <span>Print</span>
        </button>
    </div>
</div>

<!-- Flash Messages -->
<?php if (session()->getFlashdata('success')): ?>
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-xl mb-6 animate-fade-in flex items-center space-x-3">
        <span class="text-2xl">✅</span>
        <div>
            <p class="font-semibold">Berhasil!</p>
            <p><?= session()->getFlashdata('success') ?></p>
        </div>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="bg-red-50 border border-red-200 text-red-800 p-4 rounded-xl mb-6 animate-fade-in flex items-center space-x-3">
        <span class="text-2xl">❌</span>
        <div>
            <p class="font-semibold">Error!</p>
            <p><?= session()->getFlashdata('error') ?></p>
        </div>
    </div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

    <!-- Left Side - Products Section -->
    <div class="lg:col-span-2 space-y-6">

        <!-- Search and Filter -->
        <div class="bg-white/80 backdrop-blur-lg rounded-2xl shadow-lg p-6 animate-fade-in">
            <div class="flex items-center space-x-4 mb-4">
                <div class="flex items-center space-x-2">
                    <span class="text-xl">🔍</span>
                    <h3 class="text-lg font-semibold text-slate-800">Cari Produk</h3>
                </div>
            </div>

            <div class="flex items-center space-x-4">
                <div class="flex-1 relative">
                    <input type="text"
                        id="searchProduct"
                        placeholder="Cari nama produk..."
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300">
                    <div class="absolute right-3 top-3 text-slate-400">
                        <span class="text-xl">🔍</span>
                    </div>
                </div>
                <select id="categoryFilter" class="px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Kategori</option>
                    <option value="makanan">🍽️ Makanan</option>
                    <option value="minuman">🥤 Minuman</option>
                    <option value="snack">🍿 Snack</option>
                    <option value="perawatan">🧴 Perawatan</option>
                    <option value="lainnya">📦 Lainnya</option>
                </select>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="bg-white/80 backdrop-blur-lg rounded-2xl shadow-lg overflow-hidden animate-fade-in" style="animation-delay: 0.1s">
            <div class="bg-gradient-to-r from-blue-500 to-indigo-600 px-6 py-4 text-white">
                <div class="flex items-center space-x-3">
                    <span class="text-2xl">📦</span>
                    <div>
                        <h2 class="text-xl font-bold">Daftar Produk</h2>
                        <p class="text-blue-100 text-sm">Pilih produk untuk ditambahkan ke keranjang</p>
                    </div>
                </div>
            </div>

            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4" id="productsGrid">
                    <?php foreach ($products as $p): ?>
                        <div class="product-card bg-slate-50 border border-slate-200 rounded-xl p-4 hover:shadow-lg transition-all duration-300 hover:-translate-y-1" data-category="<?= $p['category'] ?? '' ?>" data-name="<?= strtolower($p['name']) ?>">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center space-x-3">
                                    <div class="w-12 h-12 bg-gradient-to-br from-blue-100 to-indigo-200 rounded-xl flex items-center justify-center">
                                        <span class="text-2xl">
                                            <?php
                                            $category = $p['category'] ?? 'lainnya';
                                            $icons = [
                                                'makanan' => '🍽️',
                                                'minuman' => '🥤',
                                                'snack' => '🍿',
                                                'perawatan' => '🧴',
                                                'lainnya' => '📦'
                                            ];
                                            echo $icons[$category] ?? '📦';
                                            ?>
                                        </span>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-semibold text-slate-800"><?= esc($p['name']) ?></h4>
                                        <p class="text-sm text-slate-500">Stok: <?= $p['stock'] ?></p>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between">
                                <div class="text-lg font-bold text-blue-600">
                                    Rp <?= number_format($p['price'], 0, ',', '.') ?>
                                </div>

                                <?php if ($p['stock'] > 0): ?>
                                    <button onclick="addToCart(<?= $p['id'] ?>)"
                                        class="px-4 py-2 bg-gradient-to-r from-emerald-500 to-emerald-600 text-white rounded-lg hover:shadow-lg transform transition-all duration-300 hover:scale-105 flex items-center space-x-2">
                                        <span>🛒</span>
                                        <span class="font-semibold">Tambah</span>
                                    </button>
                                <?php else: ?>
                                    <button disabled
                                        class="px-4 py-2 bg-slate-300 text-slate-500 rounded-lg cursor-not-allowed flex items-center space-x-2">
                                        <span>❌</span>
                                        <span>Habis</span>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Side - Cart Section -->
    <div class="space-y-6">

        <!-- Cart Header -->
        <div class="bg-white/80 backdrop-blur-lg rounded-2xl shadow-lg overflow-hidden animate-fade-in" style="animation-delay: 0.2s">
            <div class="bg-gradient-to-r from-emerald-500 to-green-600 px-6 py-4 text-white">
                <div class="flex items-center space-x-3">
                    <span class="text-2xl">🛒</span>
                    <div>
                        <h2 class="text-xl font-bold">Keranjang Belanja</h2>
                        <p class="text-emerald-100 text-sm">
                            <?= empty($cart) ? 'Keranjang kosong' : count($cart) . ' item' ?>
                        </p>
                    </div>
                </div>
            </div>

            <div class="p-6">
                <?php if (empty($cart)): ?>
                    <!-- Empty Cart -->
                    <div class="text-center py-8">
                        <div class="w-20 h-20 bg-slate-100 rounded-full mx-auto mb-4 flex items-center justify-center">
                            <span class="text-3xl">🛒</span>
                        </div>
                        <p class="text-slate-500 mb-2">Keranjang belanja kosong</p>
                        <p class="text-sm text-slate-400">Pilih produk untuk mulai berbelanja</p>
                    </div>
                <?php else: ?>
                    <!-- Cart Items -->
                    <form action="<?= base_url() ?>transactions/checkout" method="post" id="checkoutForm">
                        <div class="space-y-3 mb-6 max-h-96 overflow-y-auto">
                            <?php
                            $total = 0;
                            foreach ($cart as $item):
                                $subtotal = $item['price'] * $item['quantity'];
                                $total += $subtotal;
                            ?>
                                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
                                    <div class="flex items-center justify-between mb-2">
                                        <h4 class="font-semibold text-slate-800 text-sm"><?= esc($item['name']) ?></h4>
                                        <button type="button" onclick="removeFromCart(<?= $item['id'] ?>)"
                                            class="text-red-500 hover:bg-red-100 rounded-lg p-1 transition-colors">
                                            <span class="text-lg">🗑️</span>
                                        </button>
                                    </div>

                                    <div class="flex items-center justify-between text-sm">
                                        <span class="text-slate-600">
                                            Rp <?= number_format($item['price'], 0, ',', '.') ?> × <?= $item['quantity'] ?>
                                        </span>
                                        <span class="font-bold text-blue-600">
                                            Rp <?= number_format($subtotal, 0, ',', '.') ?>
                                        </span>
                                    </div>

                                    <!-- Quantity Controls -->
                                    <div class="flex items-center justify-center mt-3 space-x-3">
                                        <button type="button" onclick="updateQuantity(<?= $item['id'] ?>, -1)"
                                            class="w-8 h-8 bg-slate-200 text-slate-600 rounded-lg hover:bg-slate-300 transition-colors flex items-center justify-center font-bold">
                                            −
                                        </button>
                                        <span class="font-bold text-lg min-w-[2rem] text-center"><?= $item['quantity'] ?></span>
                                        <button type="button" onclick="updateQuantity(<?= $item['id'] ?>, 1)"
                                            class="w-8 h-8 bg-slate-200 text-slate-600 rounded-lg hover:bg-slate-300 transition-colors flex items-center justify-center font-bold">
                                            +
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Total Section -->
                        <div class="border-t border-slate-200 pt-4 mb-6">
                            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-4">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-slate-600">Subtotal:</span>
                                    <span class="font-bold">Rp <?= number_format($total, 0, ',', '.') ?></span>
                                </div>
                                <div class="flex items-center justify-between text-lg font-bold text-blue-600">
                                    <span>Total:</span>
                                    <span>Rp <?= number_format($total, 0, ',', '.') ?></span>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Method -->
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-slate-700 mb-3">Metode Pembayaran</label>
                            <div class="space-y-2">
                                <label class="flex items-center space-x-3 p-3 bg-slate-50 rounded-xl cursor-pointer hover:bg-slate-100 transition-colors">
                                    <input type="radio" name="payment_method" value="cash" class="text-blue-600" checked>
                                    <span class="text-xl">💵</span>
                                    <span class="font-medium">Tunai</span>
                                </label>
                                <label class="flex items-center space-x-3 p-3 bg-slate-50 rounded-xl cursor-pointer hover:bg-slate-100 transition-colors">
                                    <input type="radio" name="payment_method" value="card" class="text-blue-600">
                                    <span class="text-xl">💳</span>
                                    <span class="font-medium">Kartu</span>
                                </label>
                                <label class="flex items-center space-x-3 p-3 bg-slate-50 rounded-xl cursor-pointer hover:bg-slate-100 transition-colors">
                                    <input type="radio" name="payment_method" value="digital" class="text-blue-600">
                                    <span class="text-xl">📱</span>
                                    <span class="font-medium">Digital</span>
                                </label>
                            </div>
                        </div>

                        <!-- Checkout Button -->
                        <button type="submit"
                            id="checkoutBtn"
                            class="w-full px-6 py-4 bg-gradient-to-r from-emerald-500 to-green-600 text-white rounded-xl font-bold shadow-lg hover:shadow-xl transform transition-all duration-300 hover:scale-105 hover:-translate-y-1 flex items-center justify-center space-x-2">
                            <span class="text-2xl">💰</span>
                            <span>Bayar Sekarang</span>
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="bg-white/80 backdrop-blur-lg rounded-2xl shadow-lg p-6 animate-fade-in" style="animation-delay: 0.3s">
            <h3 class="text-lg font-semibold text-slate-800 mb-4 flex items-center space-x-2">
                <span>📊</span>
                <span>Statistik Hari Ini</span>
            </h3>

            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-slate-600">Transaksi:</span>
                    <span class="font-bold text-blue-600">0</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-600">Pendapatan:</span>
                    <span class="font-bold text-green-600">Rp 0</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-600">Item Terjual:</span>
                    <span class="font-bold text-orange-600">0</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript untuk Interaktivitas -->
<script>
    // Search functionality
    document.getElementById('searchProduct').addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        filterProducts();
    });

    // Category filter
    document.getElementById('categoryFilter').addEventListener('change', function(e) {
        filterProducts();
    });

    function filterProducts() {
        const searchTerm = document.getElementById('searchProduct').value.toLowerCase();
        const category = document.getElementById('categoryFilter').value;
        const products = document.querySelectorAll('.product-card');

        products.forEach(product => {
            const productName = product.dataset.name;
            const productCategory = product.dataset.category;

            const matchesSearch = productName.includes(searchTerm);
            const matchesCategory = !category || productCategory === category;

            if (matchesSearch && matchesCategory) {
                product.style.display = 'block';
                product.classList.add('animate-fade-in');
            } else {
                product.style.display = 'none';
            }
        });
    }

    // Cart functions
    function addToCart(productId) {
        window.location.href = `<?= base_url() ?>transactions/add/${productId}`;
    }

    function removeFromCart(productId) {
        if (confirm('Hapus item dari keranjang?')) {
            window.location.href = `<?= base_url() ?>transactions/remove/${productId}`;
        }
    }

    function updateQuantity(productId, change) {
        window.location.href = `<?= base_url() ?>transactions/update/${productId}/${change}`;
    }

    function clearCart() {
        if (confirm('Kosongkan seluruh keranjang?')) {
            window.location.href = `<?= base_url() ?>transactions/clear`;
        }
    }

    function printReceipt() {
        // Implement print functionality
        alert('Fitur print akan segera tersedia');
    }

    // Checkout form handling
    document.getElementById('checkoutForm')?.addEventListener('submit', function(e) {
        const checkoutBtn = document.getElementById('checkoutBtn');
        checkoutBtn.innerHTML = '<span class="text-2xl">⏳</span><span>Memproses...</span>';
        checkoutBtn.disabled = true;
    });

    // Auto refresh every 30 seconds to update stock
    setInterval(function() {
        // Optional: Add auto-refresh for stock updates
        // location.reload();
    }, 30000);
</script>

<?= $this->endSection() ?>