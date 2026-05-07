<?php
$current_page = basename($_SERVER['PHP_SELF']);
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
?>

<aside class="fixed left-0 top-0 z-40 w-64 h-screen transition-transform -translate-x-full md:translate-x-0 bg-white border-r border-gray-200">
    <div class="h-16 flex items-center px-6 border-b border-gray-100">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-white shadow-lg shadow-blue-200">📚</div>
            <span class="text-xl font-black tracking-tighter">Perpus<span class="text-blue-600">App</span></span>
        </div>
    </div>

    <div class="h-[calc(100vh-4rem)] overflow-y-auto py-4 px-3">
        <ul class="space-y-1 font-medium">
            <li class="px-3 py-2 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Utama</li>
            <li>
                <a href="/perpuscici/pages/dashboard.php" class="flex items-center p-3 rounded-xl transition <?= ($current_page == 'dashboard.php') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50' ?>">
                    <span class="mr-3">🏠</span> Dashboard
                </a>
            </li>

            <li class="px-3 py-2 mt-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-gray-400">Master Data</li>
            <li>
                <a href="/perpuscici/pages/kategori/index.php" class="flex items-center p-3 rounded-xl transition <?= ($current_dir == 'kategori') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50' ?>">
                    <span class="mr-3">📁</span> Kategori
                </a>
            </li>
            <li>
                <a href="/perpuscici/pages/buku/index.php" class="flex items-center p-3 rounded-xl transition <?= ($current_dir == 'buku') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50' ?>">
                    <span class="mr-3">📚</span> Koleksi Buku
                </a>
            </li>
            <li>
                <a href="/perpuscici/pages/anggota/index.php" class="flex items-center p-3 rounded-xl transition <?= ($current_dir == 'anggota') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50' ?>">
                    <span class="mr-3">👥</span> Data Anggota
                </a>
            </li>

            <li class="px-3 py-2 mt-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-gray-400">Sirkulasi</li>
            <li>
                <a href="/perpuscici/pages/peminjaman/index.php" class="flex items-center p-3 rounded-xl transition <?= ($current_dir == 'peminjaman') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50' ?>">
                    <span class="mr-3">📤</span> Peminjaman
                </a>
            </li>
            <li>
                <a href="/perpuscici/pages/pengembalian/index.php" class="flex items-center p-3 rounded-xl transition <?= ($current_dir == 'pengembalian') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50' ?>">
                    <span class="mr-3">📥</span> Pengembalian
                </a>
            </li>

            <li class="px-3 py-2 mt-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-gray-400">Analitik</li>
            <li>
                <a href="/perpuscici/pages/laporan/index.php" class="flex items-center p-3 rounded-xl transition <?= ($current_dir == 'laporan') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50' ?>">
                    <span class="mr-3">📊</span> Laporan
                </a>
            </li>
        </ul>
    </div>
</aside>