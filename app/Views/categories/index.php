<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<!-- Page Header -->
<div class="flex justify-between items-center mb-8 animate-fade-in">
    <div>
        <h1 class="text-3xl font-bold bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent">
            Kelola Kategori
        </h1>
        <p class="text-slate-500 mt-1">Organisasi kategori produk dalam sistem kasir</p>
    </div>

    <div class="flex items-center space-x-4">
        <!-- Search Bar -->
        <div class="relative">
            <input type="text" placeholder="Cari kategori..."
                class="pl-10 pr-4 py-3 bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 w-64 shadow-sm"
                id="searchInput">
            <span class="absolute left-3 top-3.5 text-slate-400">🔍</span>
        </div>

        <!-- Add Category Button -->

    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 animate-fade-in" style="animation-delay: 0.1s">
    <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 p-6 rounded-2xl text-white shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-emerald-100 text-sm">Total Kategori</p>
                <p class="text-2xl font-bold"><?= count($categories) ?></p>
            </div>
            <div class="text-3xl opacity-80">🏷️</div>
        </div>
    </div>

    <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-6 rounded-2xl text-white shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-blue-100 text-sm">Total Produk</p>
                <p class="text-2xl font-bold"><?= array_sum(array_column($categories, 'product_count')) ?></p>
            </div>
            <div class="text-3xl opacity-80">📦</div>
        </div>
    </div>

    <div class="bg-gradient-to-br from-purple-500 to-purple-600 p-6 rounded-2xl text-white shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-purple-100 text-sm">Kategori Kosong</p>
                <p class="text-2xl font-bold"><?= count(array_filter($categories, function ($c) {
                                                    return $c['product_count'] == 0;
                                                })) ?></p>
            </div>
            <div class="text-3xl opacity-80">🈳</div>
        </div>
    </div>
</div>

<!-- Categories Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 animate-fade-in" style="animation-delay: 0.2s">
    <?php foreach ($categories as $index => $category): ?>
        <div class="bg-white/80 backdrop-blur-lg rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-2 group animate-fade-in" style="animation-delay: <?= $index * 0.05 ?>s">
            <!-- Category Header -->
            <div class="bg-gradient-to-r from-<?= ['emerald', 'blue', 'purple', 'orange', 'pink'][array_rand(['emerald', 'blue', 'purple', 'orange', 'pink'])] ?>-500 to-<?= ['teal', 'indigo', 'violet', 'red', 'rose'][array_rand(['teal', 'indigo', 'violet', 'red', 'rose'])] ?>-600 p-6 rounded-t-2xl">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center text-white font-bold text-xl">
                            <?= strtoupper(substr($category['name'], 0, 1)) ?>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-white group-hover:scale-105 transition-transform duration-200">
                                <?= esc($category['name']) ?>
                            </h3>
                            <p class="text-white/80 text-sm">
                                <?= $category['product_count'] ?> produk
                            </p>
                        </div>
                    </div>
                    <div class="text-2xl opacity-80">🏷️</div>
                </div>
            </div>

            <!-- Category Body -->
            <div class="p-6">
                <!-- Description -->
                <?php if (!empty($category['description'])): ?>
                    <div class="mb-4">
                        <p class="text-slate-600 text-sm leading-relaxed">
                            <?= esc($category['description']) ?>
                        </p>
                    </div>
                <?php endif; ?>

                <!-- Stats -->
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center space-x-4 text-sm">
                        <div class="flex items-center space-x-2">
                            <span class="text-slate-400">📦</span>
                            <span class="text-slate-600"><?= $category['product_count'] ?> produk</span>
                        </div>
                    </div>

                    <!-- Product Count Badge -->
                    <span class="px-3 py-1 text-sm font-medium rounded-full <?= $category['product_count'] > 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' ?>">
                        <?= $category['product_count'] > 0 ? 'Aktif' : 'Kosong' ?>
                    </span>
                </div>

                <!-- Actions -->
                <div class="flex items-center space-x-2">
                    <!-- View Products Button -->
                    <a href="<?= base_url() ?>products?category=<?= $category['id'] ?>"
                        class="flex-1 p-2 bg-blue-100 text-blue-600 rounded-lg hover:bg-blue-200 transition-all duration-200 transform hover:scale-105 text-center font-medium"
                        title="Lihat Produk">
                        👁️ Lihat
                    </a>

                    <!-- Edit Button -->
                    <a href="<?= base_url() ?>categories/edit/<?= $category['id'] ?>"
                        class="p-2 bg-emerald-100 text-emerald-600 rounded-lg hover:bg-emerald-200 transition-all duration-200 transform hover:scale-110"
                        title="Edit Kategori">
                        ✏️
                    </a>

                    <!-- Delete Button -->
                    <button onclick="deleteCategory(<?= $category['id'] ?>, '<?= esc($category['name']) ?>', <?= $category['product_count'] ?>)"
                        class="p-2 bg-red-100 text-red-600 rounded-lg hover:bg-red-200 transition-all duration-200 transform hover:scale-110"
                        title="Hapus Kategori">
                        🗑️
                    </button>
                </div>
            </div>

            <!-- Category Footer -->
            <div class="bg-slate-50 px-6 py-3 rounded-b-2xl border-t border-slate-100">
                <div class="flex items-center justify-between text-xs text-slate-500">
                    <span>Dibuat: <?= date('d M Y', strtotime($category['created_at'])) ?></span>
                    <?php if ($category['updated_at'] !== $category['created_at']): ?>
                        <span>Edit: <?= date('d M Y', strtotime($category['updated_at'])) ?></span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>

    <?php if (empty($categories)): ?>
        <!-- Empty State -->
        <div class="col-span-full">
            <div class="bg-white/80 backdrop-blur-lg rounded-2xl shadow-lg p-12 text-center">
                <div class="text-6xl opacity-50 mb-4">🏷️</div>
                <h3 class="text-xl font-bold text-slate-800 mb-2">Belum ada kategori</h3>
                <p class="text-slate-600 mb-6">Mulai dengan membuat kategori pertama untuk mengorganisir produk Anda</p>
                <a href="<?= base_url() ?>categories/create"
                    class="bg-gradient-to-r from-emerald-600 to-teal-600 text-white px-6 py-3 rounded-xl font-semibold shadow-lg hover:shadow-xl transform transition-all duration-300 hover:scale-105">
                    Buat Kategori Pertama
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- JavaScript -->
<script>
    // Search functionality
    document.getElementById('searchInput').addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const categoryCards = document.querySelectorAll('.grid > div:not(.col-span-full)');

        categoryCards.forEach(card => {
            const categoryName = card.querySelector('h3')?.textContent.toLowerCase() || '';
            const categoryDesc = card.querySelector('p.text-slate-600')?.textContent.toLowerCase() || '';

            if (categoryName.includes(searchTerm) || categoryDesc.includes(searchTerm)) {
                card.style.display = '';
                card.classList.add('animate-fade-in');
            } else {
                card.style.display = 'none';
            }
        });
    });

    // Delete Category with Confirmation
    function deleteCategory(id, name, productCount) {
        let message = `Apakah Anda yakin ingin menghapus kategori "${name}"?`;

        if (productCount > 0) {
            message += `\n\nPerhatian: Kategori ini memiliki ${productCount} produk. Produk-produk tersebut akan menjadi tanpa kategori.`;
        }

        if (confirm(message)) {
            // Add loading animation to button
            const deleteBtn = event.target;
            deleteBtn.innerHTML = '⏳';
            deleteBtn.disabled = true;

            // Redirect to delete URL
            window.location.href = `<?= base_url() ?>categories/delete/${id}`;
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

    // Initialize animations
    document.addEventListener('DOMContentLoaded', function() {
        const elements = document.querySelectorAll('.animate-fade-in');
        elements.forEach((el, index) => {
            el.style.animationDelay = `${index * 0.1}s`;
        });
    });
</script>

<!-- CSS Animations -->
<style>
    .animate-fade-in {
        animation: fadeIn 0.6s ease-out forwards;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Hover effects */
    .group:hover .group-hover\:scale-105 {
        transform: scale(1.05);
    }
</style>

<?= $this->endSection() ?>