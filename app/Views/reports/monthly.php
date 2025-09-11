<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<!-- Header dengan Gradient dan Stats Cards -->
<div class="animate-fade-in mb-8">
    <!-- Page Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent">
                📊 Laporan Bulanan
            </h1>
            <p class="text-slate-500 text-lg mt-1">
                <span class="inline-flex items-center space-x-2">
                    <span>🗓️</span>
                    <span><?= $month ?> <?= $year ?></span>
                </span>
            </p>
        </div>

        <!-- Action Buttons -->
        <div class="flex space-x-3">
            <button class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-6 py-3 rounded-xl hover:from-blue-600 hover:to-indigo-700 transform hover:scale-105 transition-all duration-200 shadow-lg hover:shadow-xl flex items-center space-x-2" onclick="exportPDF()">
                <span>📄</span>
                <span class="font-medium">Export PDF</span>
            </button>
            <button class="bg-gradient-to-r from-emerald-500 to-green-600 text-white px-6 py-3 rounded-xl hover:from-emerald-600 hover:to-green-700 transform hover:scale-105 transition-all duration-200 shadow-lg hover:shadow-xl flex items-center space-x-2" onclick="exportExcel()">
                <span>📊</span>
                <span class="font-medium">Export Excel</span>
            </button>
            <button class="bg-gradient-to-r from-purple-500 to-pink-600 text-white px-6 py-3 rounded-xl hover:from-purple-600 hover:to-pink-700 transform hover:scale-105 transition-all duration-200 shadow-lg hover:shadow-xl flex items-center space-x-2" onclick="showAnalytics()">
                <span>📈</span>
                <span class="font-medium">Analytics</span>
            </button>
            <button class="bg-gradient-to-r from-amber-500 to-orange-600 text-white px-6 py-3 rounded-xl hover:from-amber-600 hover:to-orange-700 transform hover:scale-105 transition-all duration-200 shadow-lg hover:shadow-xl flex items-center space-x-2" onclick="compareData()">
                <span>🔄</span>
                <span class="font-medium">Compare</span>
            </button>
        </div>
    </div>

    <!-- Monthly Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
        <!-- Total Transactions -->
        <div class="bg-white/80 backdrop-blur-lg rounded-2xl p-6 shadow-lg border border-white/20 hover:shadow-xl transition-all duration-300 animate-bounce-in">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-500 text-sm font-medium">Total Transaksi</p>
                    <p class="text-2xl font-bold text-slate-800"><?= count($transactions) ?></p>
                    <p class="text-xs text-emerald-600 font-medium mt-1">Bulan ini</p>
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
                        echo number_format($totalItems);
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
                        <?php
                        $daysInMonth = date('t', strtotime($year . '-' . date('m', strtotime($month)) . '-01'));
                        echo 'Rp ' . number_format($totalAll / $daysInMonth, 0, ',', '.');
                        ?>
                    </p>
                    <p class="text-xs text-amber-600 font-medium mt-1">Per hari</p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-amber-400 to-orange-600 rounded-xl flex items-center justify-center">
                    <span class="text-white text-xl">📊</span>
                </div>
            </div>
        </div>

        <!-- Average Transaction Value -->
        <div class="bg-white/80 backdrop-blur-lg rounded-2xl p-6 shadow-lg border border-white/20 hover:shadow-xl transition-all duration-300 animate-bounce-in" style="animation-delay: 0.3s;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-500 text-sm font-medium">Rata-rata Transaksi</p>
                    <p class="text-2xl font-bold text-slate-800">
                        Rp <?= number_format(count($transactions) > 0 ? $totalAll / count($transactions) : 0, 0, ',', '.') ?>
                    </p>
                    <p class="text-xs text-cyan-600 font-medium mt-1">Per transaksi</p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-cyan-400 to-blue-600 rounded-xl flex items-center justify-center">
                    <span class="text-white text-xl">📋</span>
                </div>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="bg-white/80 backdrop-blur-lg rounded-2xl p-6 shadow-lg border border-white/20 hover:shadow-xl transition-all duration-300 animate-bounce-in" style="animation-delay: 0.4s;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-500 text-sm font-medium">Total Pendapatan</p>
                    <p class="text-2xl font-bold bg-gradient-to-r from-emerald-600 to-green-600 bg-clip-text text-transparent">
                        Rp <?= number_format($totalAll, 0, ',', '.') ?>
                    </p>
                    <p class="text-xs text-purple-600 font-medium mt-1">Bulan ini</p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-purple-400 to-pink-600 rounded-xl flex items-center justify-center animate-pulse-slow">
                    <span class="text-white text-xl">💎</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Advanced Analytics & Filters -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Quick Filters -->
        <div class="bg-white/80 backdrop-blur-lg rounded-2xl p-6 shadow-lg border border-white/20">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-slate-800">Filter Periode</h3>
                <div class="flex items-center space-x-2">
                    <button class="p-2 bg-slate-100 hover:bg-slate-200 rounded-lg transition-colors duration-200" onclick="changeMonth(-1)">
                        <span class="text-lg">⬅️</span>
                    </button>
                    <span class="text-sm font-medium text-slate-600 px-3 py-1 bg-slate-50 rounded-lg">
                        <?= $month ?> <?= $year ?>
                    </span>
                    <button class="p-2 bg-slate-100 hover:bg-slate-200 rounded-lg transition-colors duration-200" onclick="changeMonth(1)">
                        <span class="text-lg">➡️</span>
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <button class="px-4 py-3 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition-colors duration-200 text-sm font-medium border-2 border-blue-200" id="filterAll" onclick="applyFilter('all')">
                    📅 Semua Tanggal
                </button>
                <button class="px-4 py-3 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition-colors duration-200 text-sm font-medium" id="filterWeekdays" onclick="applyFilter('weekdays')">
                    🏢 Hari Kerja
                </button>
                <button class="px-4 py-3 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition-colors duration-200 text-sm font-medium" id="filterWeekend" onclick="applyFilter('weekend')">
                    🏖️ Weekend
                </button>
                <button class="px-4 py-3 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition-colors duration-200 text-sm font-medium" id="filterHighValue" onclick="applyFilter('highValue')">
                    💰 > Rp 1jt
                </button>
            </div>
        </div>

        <!-- Performance Insights -->
        <div class="bg-white/80 backdrop-blur-lg rounded-2xl p-6 shadow-lg border border-white/20">
            <h3 class="text-lg font-semibold text-slate-800 mb-4">Insights Bulanan</h3>

            <div class="space-y-4">
                <!-- Best Day -->
                <div class="flex items-center justify-between p-3 bg-emerald-50 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-emerald-500 rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold">🏆</span>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-800">Hari Terbaik</p>
                            <p class="text-xs text-slate-500">Penjualan tertinggi</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-emerald-600"><?= $bestDay['date'] ?? 'Belum dihitung' ?></p>
                        <p class="text-xs text-slate-500">Rp <?= isset($bestDay['total']) ? number_format($bestDay['total'], 0, ',', '.') : '-' ?></p>
                    </div>
                </div>

                <!-- Growth Rate -->
                <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold">📈</span>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-800">Growth Rate</p>
                            <p class="text-xs text-slate-500">Vs bulan lalu</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-bold <?= ($growthRate ?? 0) >= 0 ? 'text-emerald-600' : 'text-red-600' ?>"><?= ($growthRate ?? 0) >= 0 ? '+' : '' ?><?= number_format($growthRate ?? 0, 1) ?>%</p>
                        <p class="text-xs text-slate-500"><?= $prevMonth ?? 'Bulan sebelumnya' ?></p>
                    </div>
                </div>

                <!-- Items per Transaction -->
                <div class="flex items-center justify-between p-3 bg-amber-50 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-amber-500 rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold">📦</span>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-800">Rata-rata Item</p>
                            <p class="text-xs text-slate-500">Per transaksi</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-amber-600">
                            <?= count($transactions) > 0 ? round($totalItems / count($transactions), 1) : 0 ?> pcs
                        </p>
                        <p class="text-xs text-slate-500">Per order</p>
                    </div>
                </div>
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
                <span>Detail Transaksi Bulanan</span>
            </h3>

            <!-- Sort Options -->
            <div class="flex items-center space-x-4">
                <div class="flex items-center space-x-2">
                    <span class="text-sm text-slate-500">Urutkan:</span>
                    <select class="text-sm bg-white border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" id="sortSelect" onchange="sortTable()">
                        <option value="date">📅 Tanggal</option>
                        <option value="amount">💰 Nilai Transaksi</option>
                        <option value="quantity">🔢 Jumlah Item</option>
                        <option value="id">🆔 ID Transaksi</option>
                    </select>
                </div>

                <div class="flex items-center space-x-2">
                    <span class="text-sm text-slate-500">Tampilkan:</span>
                    <select class="text-sm bg-white border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" id="limitSelect" onchange="limitRows()">
                        <option value="50">50</option>
                        <option value="100">100</option>
                        <option value="all" selected>Semua</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced Search and Filter Bar -->
    <div class="px-6 py-4 bg-slate-50/50 border-b border-slate-200/50">
        <div class="flex flex-col lg:flex-row justify-between items-center space-y-3 lg:space-y-0 lg:space-x-4">
            <!-- Search Input -->
            <div class="relative flex-1 max-w-md">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <span class="text-slate-400">🔍</span>
                </div>
                <input type="text" id="searchTable"
                    class="block w-full pl-10 pr-3 py-3 border border-slate-200 rounded-xl bg-white/70 backdrop-blur-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
                    placeholder="Cari berdasarkan tanggal, ID, atau produk..." onkeyup="searchTable()">
            </div>

            <!-- Advanced Filters -->
            <div class="flex items-center space-x-3 text-sm">
                <!-- Date Range -->
                <div class="flex items-center space-x-2">
                    <span class="text-slate-500">📅</span>
                    <input type="date" class="border border-slate-200 rounded-lg px-3 py-2 text-sm" id="startDateFilter" onchange="filterByDate()">
                    <span class="text-slate-400">-</span>
                    <input type="date" class="border border-slate-200 rounded-lg px-3 py-2 text-sm" id="endDateFilter" onchange="filterByDate()">
                </div>

                <!-- Amount Range -->
                <div class="flex items-center space-x-2">
                    <span class="text-slate-500">💰</span>
                    <select class="border border-slate-200 rounded-lg px-3 py-2 text-sm" id="amountFilter" onchange="filterByAmount()">
                        <option value="">Semua Nilai</option>
                        <option value="low">
                            < Rp 100k</option>
                        <option value="medium">Rp 100k - 1jt</option>
                        <option value="high">> Rp 1jt</option>
                    </select>
                </div>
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
            <tbody class="bg-white divide-y divide-slate-200" id="tableBody">
                <?php $no = 1; ?>
                <?php foreach ($transactions as $trx): ?>
                    <?php foreach ($trx['details'] as $d): ?>
                        <tr class="hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 transition-all duration-200 group"
                            data-date="<?= date('Y-m-d', strtotime($trx['transaction']['created_at'])) ?>"
                            data-amount="<?= $d['subtotal'] ?>"
                            data-quantity="<?= $d['quantity'] ?>"
                            data-id="<?= $trx['transaction']['id'] ?>"
                            data-product="<?= strtolower($d['product_name']) ?>">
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
                                        <?= date('l', strtotime($trx['transaction']['created_at'])) ?> •
                                        <?= date('H:i', strtotime($trx['transaction']['created_at'])) ?>
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <div class="bg-gradient-to-r from-blue-100 to-indigo-100 text-blue-800 px-3 py-2 rounded-lg font-mono text-xs inline-block">
                                    #<?= str_pad($trx['transaction']['id'], 6, '0', STR_PAD_LEFT) ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-gradient-to-br from-emerald-100 to-green-100 rounded-xl flex items-center justify-center">
                                        <span class="text-emerald-600 text-lg">📦</span>
                                    </div>
                                    <div>
                                        <p class="font-medium text-slate-800"><?= $d['product_name'] ?></p>
                                        <p class="text-xs text-slate-500">Produk Item</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-center">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium <?= $d['quantity'] >= 20 ? 'bg-emerald-100 text-emerald-800' : ($d['quantity'] >= 10 ? 'bg-amber-100 text-amber-800' : ($d['quantity'] >= 5 ? 'bg-blue-100 text-blue-800' : 'bg-slate-100 text-slate-800')) ?>">
                                    <?= $d['quantity'] ?> pcs
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-right">
                                <div class="flex flex-col items-end">
                                    <span class="font-semibold text-slate-800">
                                        Rp <?= number_format($d['subtotal'], 0, ',', '.') ?>
                                    </span>
                                    <?php if ($d['subtotal'] >= 1000000): ?>
                                        <span class="text-xs text-purple-600 font-medium flex items-center space-x-1">
                                            <span>💎</span>
                                            <span>Premium</span>
                                        </span>
                                    <?php elseif ($d['subtotal'] >= 500000): ?>
                                        <span class="text-xs text-amber-600 font-medium flex items-center space-x-1">
                                            <span>⭐</span>
                                            <span>High Value</span>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Enhanced Footer with Monthly Summary -->
    <div class="bg-gradient-to-r from-slate-50 to-blue-50 px-6 py-8 border-t border-slate-200">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
            <!-- Summary Info -->
            <div class="text-sm text-slate-600 flex flex-col space-y-2">
                <div class="flex items-center space-x-2">
                    <span>📊</span>
                    <span>Total <strong><?= $no - 1 ?></strong> item transaksi</span>
                </div>
                <div class="flex items-center space-x-2">
                    <span>🛒</span>
                    <span><strong><?= count($transactions) ?></strong> transaksi berhasil</span>
                </div>
            </div>

            <!-- Monthly KPIs -->
            <div class="text-center">
                <p class="text-sm text-slate-500 font-medium mb-3">KPI Bulanan</p>
                <div class="grid grid-cols-2 gap-2">
                    <div class="text-center p-2 bg-white/50 rounded-lg">
                        <p class="text-lg font-bold text-blue-600"><?= round($totalItems / max(count($transactions), 1), 1) ?></p>
                        <p class="text-xs text-slate-500">Item/Transaksi</p>
                    </div>
                    <div class="text-center p-2 bg-white/50 rounded-lg">
                        <p class="text-lg font-bold text-emerald-600">
                            <?php
                            $daysInMonth = date('t', strtotime($year . '-' . date('m', strtotime($month)) . '-01'));
                            echo round(count($transactions) / $daysInMonth, 1);
                            ?>
                        </p>
                        <p class="text-xs text-slate-500">Transaksi/Hari</p>
                    </div>
                </div>
            </div>

            <!-- Performance Metrics -->
            <div class="text-center">
                <p class="text-sm text-slate-500 font-medium mb-3">Performa</p>
                <div class="space-y-2">
                    <div class="flex justify-between text-xs">
                        <span class="text-slate-500">Best Day:</span>
                        <span class="font-medium"><?= $bestDay['date'] ?? 'TBD' ?></span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-slate-500">Avg/Day:</span>
                        <span class="font-medium">Rp <?= number_format($totalAll / $daysInMonth, 0, ',', '.') ?></span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-slate-500">Growth:</span>
                        <span class="font-medium <?= ($growthRate ?? 0) >= 0 ? 'text-emerald-600' : 'text-red-600' ?>"><?= ($growthRate ?? 0) >= 0 ? '+' : '' ?><?= number_format($growthRate ?? 0, 1) ?>%</span>
                    </div>
                </div>
            </div>

            <!-- Total Revenue -->
            <div class="flex items-center justify-end space-x-4">
                <div class="text-right">
                    <p class="text-sm text-slate-500 font-medium">Total Pendapatan</p>
                    <p class="text-xs text-slate-400 mb-1"><?= $month ?> <?= $year ?></p>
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

<script>
    // Fungsi untuk mengubah bulan
    function changeMonth(direction) {
        const currentMonth = "<?= date('m', strtotime($month)) ?>";
        const currentYear = "<?= $year ?>";

        // Hitung bulan baru
        const newDate = new Date(currentYear, currentMonth - 1 + direction, 1);
        const newMonth = newDate.toLocaleString('id-ID', {
            month: 'long'
        });
        const newYear = newDate.getFullYear();

        // Redirect ke halaman dengan bulan baru
        window.location.href = `<?= base_url('laporan/bulanan') ?>?month=${newMonth}&year=${newYear}`;
    }

    // Fungsi untuk menerapkan filter
    function applyFilter(type) {
        // Reset semua button ke state normal
        document.querySelectorAll('#filterAll, #filterWeekdays, #filterWeekend, #filterHighValue').forEach(btn => {
            btn.classList.remove('bg-blue-100', 'text-blue-700', 'border-2', 'border-blue-200');
            btn.classList.add('bg-slate-100', 'text-slate-700');
        });

        // Set button yang aktif
        document.getElementById(`filter${type.charAt(0).toUpperCase() + type.slice(1)}`).classList.add('bg-blue-100', 'text-blue-700', 'border-2', 'border-blue-200');
        document.getElementById(`filter${type.charAt(0).toUpperCase() + type.slice(1)}`).classList.remove('bg-slate-100', 'text-slate-700');

        // Implementasi filter
        const rows = document.querySelectorAll('#tableBody tr');
        rows.forEach(row => {
            const date = new Date(row.getAttribute('data-date'));
            const dayOfWeek = date.getDay(); // 0 = Minggu, 1-6 = Senin-Sabtu
            const amount = parseFloat(row.getAttribute('data-amount'));

            let show = true;

            switch (type) {
                case 'weekdays':
                    show = dayOfWeek >= 1 && dayOfWeek <= 5;
                    break;
                case 'weekend':
                    show = dayOfWeek === 0 || dayOfWeek === 6;
                    break;
                case 'highValue':
                    show = amount > 1000000;
                    break;
                default: // 'all'
                    show = true;
            }

            row.style.display = show ? '' : 'none';
        });
    }

    // Fungsi untuk mencari di tabel
    function searchTable() {
        const input = document.getElementById('searchTable');
        const filter = input.value.toLowerCase();
        const rows = document.querySelectorAll('#tableBody tr');

        rows.forEach(row => {
            const id = row.getAttribute('data-id').toString();
            const product = row.getAttribute('data-product');
            const date = row.querySelector('td:nth-child(2)').textContent.toLowerCase();

            if (id.includes(filter) || product.includes(filter) || date.includes(filter)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    // Fungsi untuk mengurutkan tabel
    function sortTable() {
        const sortBy = document.getElementById('sortSelect').value;
        const tbody = document.getElementById('tableBody');
        const rows = Array.from(tbody.querySelectorAll('tr'));

        rows.sort((a, b) => {
            let aValue, bValue;

            switch (sortBy) {
                case 'date':
                    aValue = new Date(a.getAttribute('data-date'));
                    bValue = new Date(b.getAttribute('data-date'));
                    return aValue - bValue;
                case 'amount':
                    aValue = parseFloat(a.getAttribute('data-amount'));
                    bValue = parseFloat(b.getAttribute('data-amount'));
                    return bValue - aValue; // Descending untuk amount
                case 'quantity':
                    aValue = parseInt(a.getAttribute('data-quantity'));
                    bValue = parseInt(b.getAttribute('data-quantity'));
                    return bValue - aValue; // Descending untuk quantity
                case 'id':
                    aValue = parseInt(a.getAttribute('data-id'));
                    bValue = parseInt(b.getAttribute('data-id'));
                    return aValue - bValue;
                default:
                    return 0;
            }
        });

        // Hapus semua baris dan tambahkan kembali yang sudah diurutkan
        while (tbody.firstChild) {
            tbody.removeChild(tbody.firstChild);
        }

        rows.forEach((row, index) => {
            // Update nomor urut
            row.querySelector('td:first-child .flex.items-center div').textContent = index + 1;
            tbody.appendChild(row);
        });
    }

    // Fungsi untuk membatasi jumlah baris
    function limitRows() {
        const limit = document.getElementById('limitSelect').value;
        const rows = document.querySelectorAll('#tableBody tr');

        if (limit === 'all') {
            rows.forEach(row => row.style.display = '');
        } else {
            const limitNum = parseInt(limit);
            rows.forEach((row, index) => {
                row.style.display = index < limitNum ? '' : 'none';
            });
        }
    }

    // Fungsi untuk filter berdasarkan rentang tanggal
    function filterByDate() {
        const startDate = document.getElementById('startDateFilter').value;
        const endDate = document.getElementById('endDateFilter').value;
        const rows = document.querySelectorAll('#tableBody tr');

        if (!startDate && !endDate) {
            rows.forEach(row => row.style.display = '');
            return;
        }

        const start = startDate ? new Date(startDate) : null;
        const end = endDate ? new Date(endDate) : null;

        rows.forEach(row => {
            const rowDate = new Date(row.getAttribute('data-date'));

            let show = true;
            if (start && rowDate < start) show = false;
            if (end && rowDate > end) show = false;

            row.style.display = show ? '' : 'none';
        });
    }

    // Fungsi untuk filter berdasarkan jumlah
    function filterByAmount() {
        const amountFilter = document.getElementById('amountFilter').value;
        const rows = document.querySelectorAll('#tableBody tr');

        rows.forEach(row => {
            const amount = parseFloat(row.getAttribute('data-amount'));
            let show = true;

            switch (amountFilter) {
                case 'low':
                    show = amount < 100000;
                    break;
                case 'medium':
                    show = amount >= 100000 && amount <= 1000000;
                    break;
                case 'high':
                    show = amount > 1000000;
                    break;
                default:
                    show = true;
            }

            row.style.display = show ? '' : 'none';
        });
    }

    // Fungsi untuk export (placeholder)
    function exportPDF() {
        alert('Fitur export PDF akan segera tersedia!');
    }

    function exportExcel() {
        alert('Fitur export Excel akan segera tersedia!');
    }

    function showAnalytics() {
        alert('Fitur analytics akan segera tersedia!');
    }

    function compareData() {
        alert('Fitur compare data akan segera tersedia!');
    }

    // Inisialisasi date filter dengan bulan saat ini
    document.addEventListener('DOMContentLoaded', function() {
        const currentMonth = "<?= date('m', strtotime($month)) ?>";
        const currentYear = "<?= $year ?>";

        const firstDay = `${currentYear}-${currentMonth.padStart(2, '0')}-01`;
        const lastDay = `${currentYear}-${currentMonth.padStart(2, '0')}-${new Date(currentYear, currentMonth, 0).getDate()}`;

        document.getElementById('startDateFilter').value = firstDay;
        document.getElementById('endDateFilter').value = lastDay;

        // Set filter all sebagai aktif
        document.getElementById('filterAll').classList.add('bg-blue-100', 'text-blue-700', 'border-2', 'border-blue-200');
        document.getElementById('filterAll').classList.remove('bg-slate-100', 'text-slate-700');
    });
</script>

<?= $this->endSection() ?>