<!-- Category Modal -->
<div id="categoryModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4 transform transition-all duration-300 scale-95 opacity-0" id="categoryModalContent">
        <div class="bg-gradient-to-r from-emerald-500 to-emerald-600 p-6 rounded-t-2xl">
            <h3 class="text-xl font-bold text-white flex items-center space-x-2">
                <span>🏷️</span>
                <span>Tambah Kategori Baru</span>
            </h3>
            <p class="text-emerald-100 mt-1 text-sm">Buat kategori baru untuk mengorganisir produk</p>
        </div>

        <form id="categoryForm" class="p-6 space-y-4">
            <!-- Category Name -->
            <div>
                <label for="categoryName" class="block text-sm font-medium text-slate-700 mb-2">
                    📝 Nama Kategori *
                </label>
                <input type="text" id="categoryName" name="name"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-300"
                    placeholder="Masukkan nama kategori..." required>
                <div id="categoryNameError" class="text-red-500 text-sm mt-1 hidden"></div>
            </div>

            <!-- Category Description -->
            <div>
                <label for="categoryDescription" class="block text-sm font-medium text-slate-700 mb-2">
                    📄 Deskripsi (Opsional)
                </label>
                <textarea id="categoryDescription" name="description" rows="3"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-300 resize-none"
                    placeholder="Deskripsi kategori..."></textarea>
            </div>

            <!-- Buttons -->
            <div class="flex items-center space-x-3 pt-4">
                <button type="button" onclick="closeCategoryModal()"
                    class="flex-1 px-4 py-3 bg-slate-100 text-slate-700 rounded-xl font-semibold hover:bg-slate-200 transition-all duration-300">
                    Batal
                </button>
                <button type="submit" id="submitCategoryBtn"
                    class="flex-1 px-4 py-3 bg-gradient-to-r from-emerald-500 to-emerald-600 text-white rounded-xl font-semibold hover:shadow-lg transform transition-all duration-300 hover:scale-105 flex items-center justify-center space-x-2">
                    <span id="submitCategoryText">💾 Simpan</span>
                    <div id="submitCategoryLoader" class="hidden animate-spin w-4 h-4 border-2 border-white border-t-transparent rounded-full"></div>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Category Modal Functions
    function openCategoryModal() {
        const modal = document.getElementById('categoryModal');
        const modalContent = document.getElementById('categoryModalContent');

        modal.classList.remove('hidden');
        setTimeout(() => {
            modalContent.classList.remove('scale-95', 'opacity-0');
            modalContent.classList.add('scale-100', 'opacity-100');
        }, 10);

        // Reset form
        document.getElementById('categoryForm').reset();
        document.getElementById('categoryNameError').classList.add('hidden');
    }

    function closeCategoryModal() {
        const modal = document.getElementById('categoryModal');
        const modalContent = document.getElementById('categoryModalContent');

        modalContent.classList.remove('scale-100', 'opacity-100');
        modalContent.classList.add('scale-95', 'opacity-0');

        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }

    // Close modal when clicking outside
    document.getElementById('categoryModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeCategoryModal();
        }
    });

    // Handle category form submission
    document.getElementById('categoryForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const submitBtn = document.getElementById('submitCategoryBtn');
        const submitText = document.getElementById('submitCategoryText');
        const submitLoader = document.getElementById('submitCategoryLoader');
        const nameError = document.getElementById('categoryNameError');

        // Show loading state
        submitBtn.disabled = true;
        submitText.classList.add('hidden');
        submitLoader.classList.remove('hidden');
        nameError.classList.add('hidden');

        const formData = new FormData(this);

        try {
            const response = await fetch('<?= base_url() ?>categories/store', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const result = await response.json();

            if (result.status) {
                // Success
                closeCategoryModal();

                // Add new category to select dropdown
                const categorySelect = document.getElementById('category_id');
                const option = document.createElement('option');
                option.value = result.data.id;
                option.textContent = result.data.name;
                option.selected = true;
                categorySelect.appendChild(option);

                // Show success message
                showNotification('Kategori berhasil ditambahkan dan dipilih!', 'success');

            } else {
                // Error
                if (result.errors && result.errors.name) {
                    nameError.textContent = result.errors.name;
                    nameError.classList.remove('hidden');
                } else {
                    showNotification(result.message || 'Gagal menambahkan kategori', 'error');
                }
            }
        } catch (error) {
            showNotification('Terjadi kesalahan saat menambahkan kategori', 'error');
        }

        // Hide loading state
        submitBtn.disabled = false;
        submitText.classList.remove('hidden');
        submitLoader.classList.add('hidden');
    });

    // Notification function
    function showNotification(message, type = 'success') {
        const notification = document.createElement('div');
        const bgColor = type === 'success' ? 'bg-green-500' : 'bg-red-500';
        const icon = type === 'success' ? '✅' : '❌';

        notification.className = `fixed top-4 right-4 px-6 py-3 rounded-xl text-white font-semibold transform transition-all duration-300 translate-x-full z-50 shadow-lg ${bgColor}`;
        notification.innerHTML = `
            <div class="flex items-center space-x-2">
                <span>${icon}</span>
                <span>${message}</span>
            </div>
        `;

        document.body.appendChild(notification);

        setTimeout(() => {
            notification.classList.remove('translate-x-full');
        }, 100);

        setTimeout(() => {
            notification.classList.add('translate-x-full');
            setTimeout(() => {
                if (document.body.contains(notification)) {
                    document.body.removeChild(notification);
                }
            }, 300);
        }, 3000);
    }
</script>