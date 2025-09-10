<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<!-- Page Header dengan Gradient -->
<div class="flex justify-between items-center mb-8 animate-fade-in">
    <div>
        <h1 class="text-3xl font-bold bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent">
            Daftar Produk
        </h1>
        <p class="text-slate-500 mt-1">Kelola semua produk dalam sistem kasir</p>
    </div>

    <div class="flex items-center space-x-4">
        <!-- Search Bar -->
        <div class="relative">
            <input type="text" placeholder="Cari produk..."
                class="pl-10 pr-4 py-3 bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 w-64 shadow-sm"
                id="searchInput">
            <span class="absolute left-3 top-3.5 text-slate-400">🔍</span>
        </div>

        <!-- Add Product Button -->
        <a href="<?= base_url() ?>products/create"
            class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-3 rounded-xl font-semibold shadow-lg hover:shadow-xl transform transition-all duration-300 hover:scale-105 hover:-translate-y-1 flex items-center space-x-2">
            <span class="text-lg">➕</span>
            <span>Tambah Produk</span>
        </a>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8 animate-fade-in" style="animation-delay: 0.1s">
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-6 rounded-2xl text-white shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-blue-100 text-sm">Total Produk</p>
                <p class="text-2xl font-bold" id="totalProducts"><?= count($products) ?></p>
            </div>
            <div class="text-3xl opacity-80">📦</div>
        </div>
    </div>

    <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 p-6 rounded-2xl text-white shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-emerald-100 text-sm">Stok Tersedia</p>
                <p class="text-2xl font-bold"><?= array_sum(array_column($products, 'stock')) ?></p>
            </div>
            <div class="text-3xl opacity-80">📊</div>
        </div>
    </div>

    <div class="bg-gradient-to-br from-orange-500 to-orange-600 p-6 rounded-2xl text-white shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-orange-100 text-sm">Stok Menipis</p>
                <p class="text-2xl font-bold"><?= count(array_filter($products, function ($p) {
                                                    return $p['stock'] < 10;
                                                })) ?></p>
            </div>
            <div class="text-3xl opacity-80">⚠️</div>
        </div>
    </div>

    <div class="bg-gradient-to-br from-purple-500 to-purple-600 p-6 rounded-2xl text-white shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-purple-100 text-sm">Nilai Total</p>
                <p class="text-2xl font-bold">Rp <?= number_format(array_sum(array_map(function ($p) {
                                                        return $p['price'] * $p['stock'];
                                                    }, $products)), 0, ',', '.') ?></p>
            </div>
            <div class="text-3xl opacity-80">💰</div>
        </div>
    </div>
</div>

<!-- Modern Table Card -->
<div class="bg-white/80 backdrop-blur-lg rounded-2xl shadow-xl overflow-hidden animate-fade-in" style="animation-delay: 0.2s">
    <!-- Table Header -->
    <div class="bg-gradient-to-r from-slate-50 to-blue-50 px-6 py-4 border-b border-slate-200">
        <div class="flex justify-between items-center">
            <h3 class="text-lg font-semibold text-slate-800 flex items-center space-x-2">
                <span>📋</span>
                <span>Daftar Produk</span>
            </h3>
            <div class="flex items-center space-x-4">
                <!-- Filter Options -->
                <select class="px-3 py-2 bg-white border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option>Semua Kategori</option>
                    <option>Makanan</option>
                    <option>Minuman</option>
                    <option>Lainnya</option>
                </select>

                <div class="flex items-center space-x-2 text-sm text-slate-500">
                    <span><?= count($products) ?> items</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Content -->
    <div class="overflow-x-auto">
        <table class="w-full" id="productsTable">
            <thead class="bg-slate-50/50">
                <tr class="text-left">
                    <th class="px-6 py-4 text-sm font-semibold text-slate-700">
                        <div class="flex items-center space-x-2">
                            <span>📦</span>
                            <span>Nama Produk</span>
                        </div>
                    </th>
                    <th class="px-6 py-4 text-sm font-semibold text-slate-700">
                        <div class="flex items-center space-x-2">
                            <span>💰</span>
                            <span>Harga</span>
                        </div>
                    </th>
                    <th class="px-6 py-4 text-sm font-semibold text-slate-700">
                        <div class="flex items-center space-x-2">
                            <span>📊</span>
                            <span>Stok</span>
                        </div>
                    </th>
                    <th class="px-6 py-4 text-sm font-semibold text-slate-700">
                        <div class="flex items-center space-x-2">
                            <span>⚡</span>
                            <span>Aksi</span>
                        </div>
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php foreach ($products as $index => $p): ?>
                    <tr class="hover:bg-blue-50/50 transition-all duration-300 group animate-fade-in" style="animation-delay: <?= $index * 0.05 ?>s">
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-3">
                                <!-- Product Avatar -->
                                <div class="w-12 h-12 bg-gradient-to-br from-<?= ['blue', 'emerald', 'orange', 'purple', 'pink'][array_rand(['blue', 'emerald', 'orange', 'purple', 'pink'])] ?>-500 to-<?= ['indigo', 'teal', 'red', 'violet', 'rose'][array_rand(['indigo', 'teal', 'red', 'violet', 'rose'])] ?>-600 rounded-xl flex items-center justify-center text-white font-bold shadow-lg">
                                    <?= strtoupper(substr($p['name'], 0, 1)) ?>
                                </div>
                                <div>
                                    <div class="font-semibold text-slate-800 group-hover:text-blue-600 transition-colors duration-200">
                                        <?= esc($p['name']) ?>
                                    </div>
                                    <div class="text-sm text-slate-500">
                                        SKU: <?= str_pad($p['id'], 3, '0', STR_PAD_LEFT) ?>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-800 text-lg">
                                Rp <?= number_format($p['price'], 0, ',', '.') ?>
                            </div>
                            <div class="text-sm text-slate-500">
                                per unit
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-3">
                                <!-- Stock Badge -->
                                <span class="px-3 py-1 text-sm font-medium rounded-full <?= $p['stock'] > 20 ? 'bg-emerald-100 text-emerald-800' : ($p['stock'] > 5 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') ?>">
                                    <?= $p['stock'] ?> pcs
                                </span>

                                <!-- Stock Progress Bar -->
                                <div class="w-20 bg-slate-200 rounded-full h-2">
                                    <div class="<?= $p['stock'] > 20 ? 'bg-emerald-500' : ($p['stock'] > 5 ? 'bg-yellow-500' : 'bg-red-500') ?> h-2 rounded-full transition-all duration-500"
                                        style="width: <?= min(($p['stock'] / 50) * 100, 100) ?>%"></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-2">
                                <!-- View Button -->
                                <button onclick="viewProduct(<?= $p['id'] ?>)"
                                    class="p-2 bg-emerald-100 text-emerald-600 rounded-lg hover:bg-emerald-200 transition-all duration-200 transform hover:scale-110 group-hover:shadow-lg"
                                    title="Lihat Detail">
                                    👁️
                                </button>

                                <!-- Edit Button -->
                                <a href="<?= base_url() ?>products/edit/<?= $p['id'] ?>"
                                    class="p-2 bg-blue-100 text-blue-600 rounded-lg hover:bg-blue-200 transition-all duration-200 transform hover:scale-110 group-hover:shadow-lg"
                                    title="Edit Produk">
                                    ✏️
                                </a>

                                <!-- Delete Button -->
                                <button onclick="deleteProduct(<?= $p['id'] ?>, '<?= esc($p['name']) ?>')"
                                    class="p-2 bg-red-100 text-red-600 rounded-lg hover:bg-red-200 transition-all duration-200 transform hover:scale-110 group-hover:shadow-lg"
                                    title="Hapus Produk">
                                    🗑️
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (empty($products)): ?>
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center space-y-3 text-slate-500">
                                <div class="text-6xl opacity-50">📦</div>
                                <p class="text-lg font-medium">Belum ada produk</p>
                                <p class="text-sm">Mulai tambahkan produk pertama Anda</p>
                                <a href="<?= base_url() ?>products/create"
                                    class="mt-4 bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-2 rounded-lg hover:shadow-lg transform transition-all duration-300 hover:scale-105">
                                    Tambah Produk Sekarang
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- JavaScript untuk Interaktivitas -->
<script>
    // Search functionality
    document.getElementById('searchInput').addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const rows = document.querySelectorAll('#productsTable tbody tr');

        rows.forEach(row => {
            const productName = row.querySelector('td:first-child .font-semibold')?.textContent.toLowerCase() || '';
            if (productName.includes(searchTerm)) {
                row.style.display = '';
                row.classList.add('animate-fade-in');
            } else {
                row.style.display = 'none';
            }
        });
    });

    // View Product Modal (placeholder)
    function viewProduct(id) {
        // You can implement a modal or redirect to detail page
        alert(`Viewing product with ID: ${id}`);
    }

    // Delete Product with Confirmation
    function deleteProduct(id, name) {
        if (confirm(`Apakah Anda yakin ingin menghapus produk "${name}"?`)) {
            // Add loading animation to button
            const deleteBtn = event.target;
            deleteBtn.innerHTML = '⏳';
            deleteBtn.disabled = true;

            // Redirect to delete URL (you can also use AJAX here)
            window.location.href = `<?= base_url() ?>products/delete/${id}`;
        }
    }

    // Add loading states for buttons
    document.addEventListener('click', function(e) {
        if (e.target.tagName === 'BUTTON' && !e.target.onclick) {
            e.target.style.transform = 'scale(0.95)';
            setTimeout(() => {
                e.target.style.transform = '';
            }, 150);
        }
    });

    // Initialize tooltips and animations
    document.addEventListener('DOMContentLoaded', function() {
        // Add smooth reveal animations
        const elements = document.querySelectorAll('.animate-fade-in');
        elements.forEach((el, index) => {
            el.style.animationDelay = `${index * 0.1}s`;
        });
    });
</script>

<?= $this->endSection() ?>