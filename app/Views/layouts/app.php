<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Aplikasi Kasir' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'slide-in': 'slideIn 0.3s ease-out',
                        'bounce-in': 'bounceIn 0.6s ease-out',
                        'pulse-slow': 'pulse 3s infinite',
                        'float': 'float 6s ease-in-out infinite',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': {
                                opacity: '0',
                                transform: 'translateY(10px)'
                            },
                            '100%': {
                                opacity: '1',
                                transform: 'translateY(0)'
                            }
                        },
                        slideIn: {
                            '0%': {
                                transform: 'translateX(-100%)'
                            },
                            '100%': {
                                transform: 'translateX(0)'
                            }
                        },
                        bounceIn: {
                            '0%': {
                                transform: 'scale(0.3)',
                                opacity: '0'
                            },
                            '50%': {
                                transform: 'scale(1.1)'
                            },
                            '70%': {
                                transform: 'scale(0.9)'
                            },
                            '100%': {
                                transform: 'scale(1)',
                                opacity: '1'
                            }
                        },
                        float: {
                            '0%, 100%': {
                                transform: 'translateY(0px)'
                            },
                            '50%': {
                                transform: 'translateY(-10px)'
                            }
                        }
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 font-sans">

    <div class="flex h-screen">

        <!-- Modern Sidebar dengan Gradient dan Animasi -->
        <aside class="w-72 bg-gradient-to-b from-slate-900 via-slate-800 to-slate-900 text-white flex flex-col shadow-2xl relative overflow-hidden animate-slide-in">

            <!-- Decorative Background Pattern -->
            <div class="absolute inset-0 opacity-10 pointer-events-none">
                <div class="absolute top-0 left-0 w-32 h-32 bg-blue-500 rounded-full -translate-x-16 -translate-y-16 animate-pulse-slow"></div>
                <div class="absolute bottom-0 right-0 w-40 h-40 bg-indigo-500 rounded-full translate-x-20 translate-y-20 animate-pulse-slow"></div>
            </div>

            <!-- Header dengan Logo Modern -->
            <div class="relative p-6 border-b border-slate-700/50 z-10">
                <div class="flex items-center space-x-3 animate-bounce-in">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-indigo-600 rounded-xl flex items-center justify-center shadow-lg animate-float">
                        <span class="text-2xl">💰</span>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold bg-gradient-to-r from-blue-400 to-indigo-400 bg-clip-text text-transparent">
                            Kasir Pro
                        </h1>
                        <p class="text-xs text-slate-400">Modern POS System</p>
                    </div>
                </div>
            </div>

            <!-- Navigation dengan Hover Effects -->
            <nav class="flex-1 p-6 space-y-3 relative z-10">
                <!-- Dashboard/Home -->
                <a href="<?= base_url() ?>"
                    class="group flex items-center space-x-3 px-4 py-3 rounded-xl <?= (uri_string() == '' || uri_string() == 'dashboard') ? 'bg-gradient-to-r from-blue-600 to-indigo-600 shadow-lg' : 'hover:bg-slate-700/50' ?> transition-all duration-300 hover:scale-105 hover:translate-x-1 cursor-pointer">
                    <span class="text-xl group-hover:animate-bounce">🏠</span>
                    <span class="font-semibold">Dashboard</span>
                    <?php if (uri_string() == '' || uri_string() == 'dashboard'): ?>
                        <div class="ml-auto w-2 h-2 bg-white rounded-full opacity-60"></div>
                    <?php endif; ?>
                </a>

                <!-- Products Menu -->
                <a href="<?= base_url() ?>products"
                    class="group flex items-center space-x-3 px-4 py-3 rounded-xl <?= (strpos(uri_string(), 'products') !== false) ? 'bg-gradient-to-r from-blue-600 to-indigo-600 shadow-lg' : 'hover:bg-slate-700/50' ?> transition-all duration-300 hover:scale-105 hover:translate-x-1 cursor-pointer">
                    <span class="text-xl group-hover:animate-bounce">📦</span>
                    <span class="font-semibold">Produk</span>
                    <?php if (strpos(uri_string(), 'products') !== false): ?>
                        <div class="ml-auto w-2 h-2 bg-white rounded-full opacity-60"></div>
                    <?php endif; ?>
                </a>

                <!-- categories Menu -->
                <a href="<?= base_url() ?>categories"
                    class="group flex items-center space-x-3 px-4 py-3 rounded-xl <?= (strpos(uri_string(), 'categories') !== false) ? 'bg-gradient-to-r from-blue-600 to-indigo-600 shadow-lg' : 'hover:bg-slate-700/50' ?> transition-all duration-300 hover:scale-105 hover:translate-x-1 cursor-pointer">
                    <span class="text-xl group-hover:animate-bounce">📦</span>
                    <span class="font-semibold">Kategori</span>
                    <?php if (strpos(uri_string(), 'categories') !== false): ?>
                        <div class="ml-auto w-2 h-2 bg-white rounded-full opacity-60"></div>
                    <?php endif; ?>
                </a>


                <!-- Transactions Menu -->
                <a href="<?= base_url() ?>transactions"
                    class="group flex items-center space-x-3 px-4 py-3 rounded-xl <?= (strpos(uri_string(), 'transactions') !== false) ? 'bg-gradient-to-r from-blue-600 to-indigo-600 shadow-lg' : 'hover:bg-slate-700/50' ?> transition-all duration-300 hover:scale-105 hover:translate-x-1 cursor-pointer">
                    <span class="text-xl group-hover:animate-bounce">🛒</span>
                    <span class="font-medium">Transaksi</span>
                    <?php if (strpos(uri_string(), 'transactions') !== false): ?>
                        <div class="ml-auto w-2 h-2 bg-white rounded-full opacity-60"></div>
                    <?php endif; ?>
                </a>

                <!-- Reports Submenu -->
                <div class="space-y-1">
                    <!-- Reports Header -->
                    <div class="flex items-center space-x-3 px-4 py-2 text-slate-400 text-sm font-medium">
                        <span class="text-lg">📊</span>
                        <span>Laporan</span>
                    </div>

                    <!-- Daily Reports -->
                    <a href="<?= base_url() ?>reports/daily"
                        class="group flex items-center space-x-3 px-4 py-3 ml-6 rounded-xl <?= (uri_string() == 'reports/daily') ? 'bg-gradient-to-r from-blue-600 to-indigo-600 shadow-lg' : 'hover:bg-slate-700/50' ?> transition-all duration-300 hover:scale-105 hover:translate-x-1 cursor-pointer">
                        <span class="text-lg group-hover:animate-bounce">📅</span>
                        <span class="font-medium">Harian</span>
                        <?php if (uri_string() == 'reports/daily'): ?>
                            <div class="ml-auto w-2 h-2 bg-white rounded-full opacity-60"></div>
                        <?php endif; ?>
                    </a>

                    <!-- Weekly Reports -->
                    <a href="<?= base_url() ?>reports/weekly"
                        class="group flex items-center space-x-3 px-4 py-3 ml-6 rounded-xl <?= (uri_string() == 'reports/weekly') ? 'bg-gradient-to-r from-blue-600 to-indigo-600 shadow-lg' : 'hover:bg-slate-700/50' ?> transition-all duration-300 hover:scale-105 hover:translate-x-1 cursor-pointer">
                        <span class="text-lg group-hover:animate-bounce">📈</span>
                        <span class="font-medium">Mingguan</span>
                        <?php if (uri_string() == 'reports/weekly'): ?>
                            <div class="ml-auto w-2 h-2 bg-white rounded-full opacity-60"></div>
                        <?php endif; ?>
                    </a>

                    <!-- Monthly Reports -->
                    <a href="<?= base_url() ?>reports/monthly"
                        class="group flex items-center space-x-3 px-4 py-3 ml-6 rounded-xl <?= (uri_string() == 'reports/monthly') ? 'bg-gradient-to-r from-blue-600 to-indigo-600 shadow-lg' : 'hover:bg-slate-700/50' ?> transition-all duration-300 hover:scale-105 hover:translate-x-1 cursor-pointer">
                        <span class="text-lg group-hover:animate-bounce">📊</span>
                        <span class="font-medium">Bulanan</span>
                        <?php if (uri_string() == 'reports/monthly'): ?>
                            <div class="ml-auto w-2 h-2 bg-white rounded-full opacity-60"></div>
                        <?php endif; ?>
                    </a>
                </div>

                <!-- Divider -->
                <div class="my-6 border-t border-slate-700/50"></div>

                <!-- Settings -->
                <a href="<?= base_url() ?>settings"
                    class="group flex items-center space-x-3 px-4 py-3 rounded-xl <?= (strpos(uri_string(), 'settings') !== false) ? 'bg-gradient-to-r from-blue-600 to-indigo-600 shadow-lg' : 'hover:bg-slate-700/50' ?> transition-all duration-300 hover:scale-105 hover:translate-x-1 cursor-pointer">
                    <span class="text-xl group-hover:animate-bounce">⚙️</span>
                    <span class="font-medium">Pengaturan</span>
                    <?php if (strpos(uri_string(), 'settings') !== false): ?>
                        <div class="ml-auto w-2 h-2 bg-white rounded-full opacity-60"></div>
                    <?php endif; ?>
                </a>

                <!-- Profile -->
                <a href="<?= base_url() ?>profile"
                    class="group flex items-center space-x-3 px-4 py-3 rounded-xl <?= (strpos(uri_string(), 'profile') !== false) ? 'bg-gradient-to-r from-blue-600 to-indigo-600 shadow-lg' : 'hover:bg-slate-700/50' ?> transition-all duration-300 hover:scale-105 hover:translate-x-1 cursor-pointer">
                    <span class="text-xl group-hover:animate-bounce">👤</span>
                    <span class="font-medium">Profil</span>
                    <?php if (strpos(uri_string(), 'profile') !== false): ?>
                        <div class="ml-auto w-2 h-2 bg-white rounded-full opacity-60"></div>
                    <?php endif; ?>
                </a>
            </nav>

            <!-- Footer dengan Status Online -->
            <div class="relative p-6 border-t border-slate-700/50 z-10">
                <div class="text-center">
                    <div class="w-12 h-12 bg-gradient-to-br from-green-400 to-emerald-600 rounded-full mx-auto mb-2 flex items-center justify-center animate-pulse-slow">
                        <span class="text-white font-bold">✓</span>
                    </div>
                    <p class="text-xs text-slate-400">© <?= date('Y') ?> Kasir Pro</p>
                    <p class="text-xs text-emerald-400">Status: Online</p>
                </div>
            </div>
        </aside>

        <!-- Main Content dengan Background Modern -->
        <main class="flex-1 flex flex-col overflow-hidden bg-gradient-to-br from-white/50 to-blue-50/30 backdrop-blur-sm">

            <!-- Top Header Bar -->
            <header class="bg-white/80 backdrop-blur-lg border-b border-slate-200/50 px-8 py-4 shadow-sm animate-fade-in">
                <div class="flex justify-between items-center">
                    <div class="flex items-center space-x-4">
                        <div class="flex items-center space-x-2 text-sm text-slate-500">
                            <span>🏠</span>
                            <span>Dashboard</span>
                            <span>/</span>
                            <span class="text-blue-600 font-medium">
                                <?php
                                $segments = explode('/', uri_string());
                                echo ucfirst(end($segments)) ?: 'Home';
                                ?>
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center space-x-4">
                        <!-- Notification Bell -->
                        <div class="relative">
                            <button class="p-2 bg-slate-100 rounded-xl hover:bg-slate-200 transition-colors duration-200">
                                <span class="text-xl">🔔</span>
                            </button>
                            <div class="absolute -top-1 -right-1 w-3 h-3 bg-red-500 rounded-full animate-pulse"></div>
                        </div>

                        <!-- User Profile -->
                        <div class="flex items-center space-x-2 bg-slate-100 px-4 py-2 rounded-xl">
                            <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-lg flex items-center justify-center">
                                <span class="text-white text-sm font-bold">A</span>
                            </div>
                            <span class="text-sm font-medium text-slate-700">Admin</span>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content Area dengan Padding -->
            <div class="flex-1 p-8 overflow-y-auto animate-fade-in">
                <?= $this->renderSection('content') ?>
            </div>
        </main>
    </div>

    <!-- JavaScript untuk Interaktivitas -->
    <script>
        // Add smooth scroll behavior
        document.documentElement.style.scrollBehavior = 'smooth';

        // Add loading animation
        window.addEventListener('load', function() {
            document.body.classList.add('animate-fade-in');
        });

        // Modified click effects - exclude navigation links
        document.addEventListener('click', function(e) {
            // Skip navigation links to prevent interference
            if (e.target.closest('nav a')) {
                return;
            }

            if (e.target.tagName === 'BUTTON') {
                e.target.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    e.target.style.transform = '';
                }, 100);
            }
        });

        // Debug function to test links
        function testNavigation() {
            console.log('Navigation test:');
            document.querySelectorAll('nav a').forEach((link, index) => {
                console.log(`Link ${index}: ${link.href} - ${link.textContent.trim()}`);
            });
        }

        // Call debug function
        document.addEventListener('DOMContentLoaded', testNavigation);
    </script>

</body>

</html>