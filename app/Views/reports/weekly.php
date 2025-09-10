<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<!-- Header dengan Gradient dan Stats Cards -->
<div class="animate-fade-in mb-8">
    <!-- Page Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent">
                📈 Laporan Mingguan
            </h1>
            <p class="text-slate-500 text-lg mt-1">
                <span class="inline-flex items-center space-x-2">
                    <span>📅</span>
                    <span><?= $startDate ?> s/d <?= $endDate ?></span>
                </span>
            </p>
        </div>

        <!-- Action Buttons -->
        <div class="flex space-x-3">
            <button class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-6 py-3 rounded-xl hover:from-blue-600 hover:to-indigo-700 transform hover:scale-105 transition-all duration-200 shadow-lg hover:shadow-xl flex items-center space-x-2">
                <span>📄</span>
                <span class="font-medium">Export PDF</span>
            </button>
            <button class="bg-gradient-to-r from-emerald-500 to-green-600 text-white px-6 py-3 rounded-xl hover:from-emerald-600 hover:to-green-700 transform hover:scale-105 transition-all duration-200 shadow-lg hover:shadow-xl flex items-center space-x-2">
                <span>📊</span>
                <span class="font-medium">Export Excel</span>
            </button>
            <button class="bg-gradient-to-r from-purple-500 to-pink-600 text-white px-6 py-3 rounded-xl hover:from-purple-600 hover:to-pink-700 transform hover:scale-105 transition-all duration-200 shadow-lg hover:shadow-xl flex items-center space-x-2">
                <span>📈</span>
                <span class="font-medium">View Chart</span>
            </button>
        </div>
    </div>

    <!-- Weekly Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Transactions -->
        <div class="bg-white/80 backdrop-blur-lg rounded-2xl p-6 shadow-lg border border-white/20 hover:shadow-xl transition-all duration-300 animate-bounce-in">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-500 text-sm font-medium">Total Transaksi</p>
                    <p class="text-2xl font-bold text-slate-800"><?= count($transactions) ?></p>
                    <p class="text-xs text-emerald-600 font-medium mt-1">Minggu ini</p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-indigo-600 rounded-xl flex items-center justify-center">
                    <span class="text-white text-xl">🛒</span>
                </div>
            </div>
        </div>

        <!-- Total Products Sold -->
        <div class="bg-white/80 backdrop-blur-lg rounded-2xl p-6 shadow-lg border border-white/20 hover:shadow-xl transition-all duration-300 animate-bounce-in" style="animation-delay: 0.1s;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-500 text-sm font-medium">Total Item</p>
                    <p class="text-2xl font-bold text-slate-800">
                        <?php
                        $totalItems = 0;
                        foreach ($transactions as $trx) {
                            foreach ($trx['details'] as $d) {
                                $totalItems += $d['quantity'];
                            }
                        }
                        echo $totalItems;
                        ?>
                    </p>
                    <p class="text-xs text-blue-600 font-medium mt-1">Item terjual</p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-emerald-400 to-green-600 rounded-xl flex items-center justify-center">
                    <span class="text-white text-xl">📦</span>
                </div>
            </div>
        </div>

        <!-- Daily Average -->
        <div class="bg-white/80 backdrop-blur-lg rounded-2xl p-6 shadow-lg border border-white/20 hover:shadow-xl transition-all duration-300 animate-bounce-in" style="animation-delay: 0.2s;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-500 text-sm font-medium">Rata-rata Harian</p>
                    <p class="text-2xl font-bold text-slate-800">
                        Rp <?= number_format($totalAll / 7, 0, ',', '.') ?>
                    </p>
                    <p class="text-xs text-amber-600 font-medium mt-1">Per hari</p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-amber-400 to-orange-600 rounded-xl flex items-center justify-center">
                    <span class="text-white text-xl">📊</span>
                </div>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="bg-white/80 backdrop-blur-lg rounded-2xl p-6 shadow-lg border border-white/20 hover:shadow-xl transition-all duration-300 animate-bounce-in" style="animation-delay: 0.3s;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-500 text-sm font-medium">Total Pendapatan</p>
                    <p class="text-2xl font-bold bg-gradient-to-r from-emerald-600 to-green-600 bg-clip-text text-transparent">
                        Rp <?= number_format($totalAll, 0, ',', '.') ?>
                    </p>
                    <p class="text-xs text-purple-600 font-medium mt-1">7 hari</p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-purple-400 to-pink-600 rounded-xl flex items-center justify-center animate-pulse-slow">
                    <span class="text-white text-xl">💎</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Filters -->
    <div class="bg-white/80 backdrop-blur-lg rounded-2xl p-6 shadow-lg border border-white/20 mb-8">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center space-y-4 lg:space-y-0">
            <div>
                <h3 class="text-lg font-semibold text-slate-800 mb-2">Filter Cepat</h3>
                <div class="flex flex-wrap gap-2">
                    <button class="px-4 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition-colors duration-200 text-sm font-medium border-2 border-blue-200" id="filterAll">
                        Semua Hari
                    </button>
                    <button class="px-4 py-2 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition-colors duration-200 text-sm font-medium" id="filterWeekdays">
                        Hari Kerja
                    </button>
                    <button class="px-4 py-2 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition-colors duration-200 text-sm font-medium" id="filterWeekend">
                        Weekend
                    </button>
                    <button class="px-4 py-2 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition-colors duration-200 text-sm font-medium" id="filterHighValue">
                        > Rp 500k
                    </button>
                </div>
            </div>

            <!-- Week Navigation -->
            <div class="flex items-center space-x-3">
                <button class="p-2 bg-slate-100 hover:bg-slate-200 rounded-lg transition-colors duration-200">
                    <span class="text-lg">⬅️</span>
                </button>
                <span class="text-sm font-medium text-slate-600 px-4 py-2 bg-slate-50 rounded-lg">
                    Minggu ini
                </span>
                <button class="p-2 bg-slate-100 hover:bg-slate-200 rounded-lg transition-colors duration-200">
                    <span class="text-lg">➡️</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modern Table with Enhanced Design -->
<div class="bg-white/80 backdrop-blur-lg rounded-2xl shadow-xl border border-white/20 overflow-hidden animate-fade-in">
    <!-- Table Header -->
    <div class="bg-gradient-to-r from-slate-50 to-blue-50 px-6 py-4 border-b border-slate-200/50">
        <div class="flex justify-between items-center">
            <h3 class="text-lg font-semibold text-slate-800 flex items-center space-x-2">
                <span>📋</span>
                <span>Detail Transaksi Mingguan</span>
            </h3>

            <!-- Sort Options -->
            <div class="flex items-center space-x-2">
                <span class="text-sm text-slate-500">Urutkan:</span>
                <select class="text-sm bg-white border border-slate-200 rounded-lg px-3 py-1 focus:outline-none focus:ring-2 focus:ring-blue-500" id="sortSelect">
                    <option value="date">Tanggal</option>
                    <option value="amount">Nilai Transaksi</option>
                    <option value="quantity">Jumlah Item</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Search and Filter Bar -->
    <div class="px-6 py-4 bg-slate-50/50 border-b border-slate-200/50">
        <div class="flex flex-col sm:flex-row justify-between items-center space-y-3 sm:space-y-0 sm:space-x-4">
            <!-- Search Input -->
            <div class="relative flex-1 max-w-md">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <span class="text-slate-400">🔍</span>
                </div>
                <input type="text" id="searchTable"
                    class="block w-full pl-10 pr-3 py-3 border border-slate-200 rounded-xl bg-white/70 backdrop-blur-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
                    placeholder="Cari berdasarkan tanggal, ID, atau produk...">
            </div>

            <!-- Date Range Picker -->
            <div class="flex items-center space-x-2 text-sm">
                <span class="text-slate-500">📅</span>
                <input type="date" class="border border-slate-200 rounded-lg px-3 py-2 text-sm" id="startDateFilter">
                <span class="text-slate-400">-</span>
                <input type="date" class="border border-slate-200 rounded-lg px-3 py-2 text-sm" id="endDateFilter">
            </div>
        </div>
    </div>

    <!-- Table Content -->
    <div class="overflow-x-auto">
        <table class="w-full" id="transactionTable">
            <thead class="bg-gradient-to-r from-slate-100 to-blue-100 border-b border-slate-200">
                <tr>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-slate-700 uppercase tracking-wider">
                        <div class="flex items-center space-x-2">
                            <span>#</span>
                            <span>No</span>
                        </div>
                    </th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-slate-700 uppercase tracking-wider">
                        <div class="flex items-center space-x-2">
                            <span>📅</span>
                            <span>Tanggal</span>
                        </div>
                    </th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-slate-700 uppercase tracking-wider">
                        <div class="flex items-center space-x-2">
                            <span>🆔</span>
                            <span>ID Transaksi</span>
                        </div>
                    </th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-slate-700 uppercase tracking-wider">
                        <div class="flex items-center space-x-2">
                            <span>📦</span>
                            <span>Produk</span>
                        </div>
                    </th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-slate-700 uppercase tracking-wider text-center">
                        <div class="flex items-center justify-center space-x-2">
                            <span>🔢</span>
                            <span>Qty</span>
                        </div>
                    </th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-slate-700 uppercase tracking-wider text-right">
                        <div class="flex items-center justify-end space-x-2">
                            <span>💰</span>
                            <span>Subtotal</span>
                        </div>
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-slate-200">
                <?php $no = 1; ?>
                <?php foreach ($transactions as $trx): ?>
                    <?php foreach ($trx['details'] as $d): ?>
                        <tr class="hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 transition-all duration-200 group" data-date="<?= date('Y-m-d', strtotime($trx['transaction']['created_at'])) ?>" data-amount="<?= $d['subtotal'] ?>" data-quantity="<?= $d['quantity'] ?>">
                            <td class="px-6 py-4 text-sm text-slate-600">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-gradient-to-br from-slate-100 to-slate-200 rounded-lg flex items-center justify-center text-xs font-medium text-slate-600 group-hover:from-blue-100 group-hover:to-indigo-100 group-hover:text-blue-700 transition-all duration-200">
                                        <?= $no++ ?>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <div class="flex flex-col">
                                    <span class="font-medium text-slate-800">
                                        <?= date('d M Y', strtotime($trx['transaction']['created_at'])) ?>
                                    </span>
                                    <span class="text-xs text-slate-500">
                                        <?= date('l', strtotime($trx['transaction']['created_at'])) ?>
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <div class="bg-gradient-to-r from-blue-100 to-indigo-100 text-blue-800 px-3 py-1 rounded-lg font-mono text-xs inline-block">
                                    #<?= $trx['transaction']['id'] ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-gradient-to-br from-emerald-100 to-green-100 rounded-xl flex items-center justify-center">
                                        <span class="text-emerald-600 text-lg">📦</span>
                                    </div>
                                    <div>
                                        <p class="font-medium text-slate-800"><?= $d['name'] ?></p>
                                        <p class="text-xs text-slate-500">Produk Item</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-center">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium <?= $d['quantity'] >= 10 ? 'bg-emerald-100 text-emerald-800' : ($d['quantity'] >= 5 ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-800') ?>">
                                    <?= $d['quantity'] ?> pcs
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-right">
                                <div class="flex flex-col items-end">
                                    <span class="font-semibold text-slate-800">
                                        Rp <?= number_format($d['subtotal'], 0, ',', '.') ?>
                                    </span>
                                    <?php if ($d['subtotal'] >= 500000): ?>
                                        <span class="text-xs text-purple-600 font-medium">High Value</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Table Footer with Enhanced Weekly Summary -->
    <div class="bg-gradient-to-r from-slate-50 to-blue-50 px-6 py-6 border-t border-slate-200">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Summary Info -->
            <div class="text-sm text-slate-600 flex items-center space-x-2">
                <span>📊</span>
                <span>Menampilkan <strong><?= $no - 1 ?></strong> item dari <strong><?= count($transactions) ?></strong> transaksi</span>
            </div>

            <!-- Weekly Performance -->
            <div class="text-center">
                <p class="text-sm text-slate-500 font-medium">Performa Mingguan</p>
                <div class="flex items-center justify-center space-x-4 mt-2">
                    <div class="text-center">
                        <p class="text-lg font-bold text-blue-600"><?= count($transactions) ?></p>
                        <p class="text-xs text-slate-500">Transaksi</p>
                    </div>
                    <div class="w-px h-8 bg-slate-300"></div>
                    <div class="text-center">
                        <p class="text-lg font-bold text-emerald-600"><?= $totalItems ?></p>
                        <p class="text-xs text-slate-500">Item</p>
                    </div>
                </div>
            </div>

            <!-- Total Revenue -->
            <div class="flex items-center justify-end space-x-4">
                <div class="text-right">
                    <p class="text-sm text-slate-500 font-medium">Total Pendapatan Mingguan</p>
                    <p class="text-2xl font-bold bg-gradient-to-r from-emerald-600 to-green-600 bg-clip-text text-transparent">
                        Rp <?= number_format($totalAll, 0, ',', '.') ?>
                    </p>
                </div>
                <div class="w-16 h-16 bg-gradient-to-br from-emerald-400 to-green-600 rounded-2xl flex items-center justify-center animate-pulse-slow shadow-lg">
                    <span class="text-white text-2xl">💰</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Interactive JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Search functionality
        const searchInput = document.getElementById('searchTable');
        const table = document.getElementById('transactionTable');
        const tbody = table.querySelector('tbody');

        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = tbody.querySelectorAll('tr');

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    row.style.display = '';
                    row.classList.add('animate-fade-in');
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Filter functionality
        const filterButtons = {
            filterAll: document.getElementById('filterAll'),
            filterWeekdays: document.getElementById('filterWeekdays'),
            filterWeekend: document.getElementById('filterWeekend'),
            filterHighValue: document.getElementById('filterHighValue')
        };

        function setActiveFilter(activeButton) {
            Object.values(filterButtons).forEach(btn => {
                btn.classList.remove('bg-blue-100', 'text-blue-700', 'border-blue-200');
                btn.classList.add('bg-slate-100', 'text-slate-700');
            });
            activeButton.classList.add('bg-blue-100', 'text-blue-700', 'border-2', 'border-blue-200');
            activeButton.classList.remove('bg-slate-100', 'text-slate-700');
        }

        filterButtons.filterAll.addEventListener('click', function() {
            setActiveFilter(this);
            const rows = tbody.querySelectorAll('tr');
            rows.forEach(row => row.style.display = '');
        });

        filterButtons.filterWeekdays.addEventListener('click', function() {
            setActiveFilter(this);
            const rows = tbody.querySelectorAll('tr');
            rows.forEach(row => {
                const dateStr = row.dataset.date;
                const date = new Date(dateStr);
                const dayOfWeek = date.getDay();
                row.style.display = (dayOfWeek >= 1 && dayOfWeek <= 5) ? '' : 'none';
            });
        });

        filterButtons.filterWeekend.addEventListener('click', function() {
            setActiveFilter(this);
            const rows = tbody.querySelectorAll('tr');
            rows.forEach(row => {
                const dateStr = row.dataset.date;
                const date = new Date(dateStr);
                const dayOfWeek = date.getDay();
                row.style.display = (dayOfWeek === 0 || dayOfWeek === 6) ? '' : 'none';
            });
        });

        filterButtons.filterHighValue.addEventListener('click', function() {
            setActiveFilter(this);
            const rows = tbody.querySelectorAll('tr');
            rows.forEach(row => {
                const amount = parseInt(row.dataset.amount);
                row.style.display = amount >= 500000 ? '' : 'none';
            });
        });

        // Sort functionality
        const sortSelect = document.getElementById('sortSelect');
        sortSelect.addEventListener('change', function() {
            const sortBy = this.value;
            const rows = Array.from(tbody.querySelectorAll('tr'));

            rows.sort((a, b) => {
                switch (sortBy) {
                    case 'date':
                        return new Date(b.dataset.date) - new Date(a.dataset.date);
                    case 'amount':
                        return parseInt(b.dataset.amount) - parseInt(a.dataset.amount);
                    case 'quantity':
                        return parseInt(b.dataset.quantity) - parseInt(a.dataset.quantity);
                    default:
                        return 0;
                }
            });

            tbody.innerHTML = '';
            rows.forEach(row => tbody.appendChild(row));
        });

        // Add hover effects to stats cards
        document.querySelectorAll('.bg-white\\/80').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
            });

            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });

        // Add click animation to buttons
        document.querySelectorAll('button').forEach(button => {
            button.addEventListener('click', function() {
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 100);
            });
        });

        // Animate number counting effect for stats
        function animateNumber(element, target) {
            const increment = target / 50;
            let current = 0;
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                element.textContent = Math.floor(current).toLocaleString();
            }, 20);
        }

        // Initialize number animations on load
        const statsNumbers = document.querySelectorAll('.text-2xl.font-bold');
        statsNumbers.forEach((el, index) => {
            if (index < 3) { // Skip the currency formatted ones
                const target = parseInt(el.textContent.replace(/[^\d]/g, ''));
                if (target && !isNaN(target)) {
                    el.textContent = '0';
                    setTimeout(() => animateNumber(el, target), 500 + (index * 200));
                }
            }
        });

        // Date range filter
        const startDateFilter = document.getElementById('startDateFilter');
        const endDateFilter = document.getElementById('endDateFilter');

        function filterByDateRange() {
            const startDate = new Date(startDateFilter.value);
            const endDate = new Date(endDateFilter.value);

            if (startDateFilter.value && endDateFilter.value) {
                const rows = tbody.querySelectorAll('tr');
                rows.forEach(row => {
                    const rowDate = new Date(row.dataset.date);
                    row.style.display = (rowDate >= startDate && rowDate <= endDate) ? '' : 'none';
                });
            }
        }

        startDateFilter.addEventListener('change', filterByDateRange);
        endDateFilter.addEventListener('change', filterByDateRange);
    });
</script>

<?= $this->endSection() ?>