<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../config/koneksi.php';

// --- Ambil Data Statistik ---
// 1. Total Buku
$resBuku = mysqli_query($conn, "SELECT SUM(stok) as total FROM buku");
$totalBuku = mysqli_fetch_assoc($resBuku)['total'] ?? 0;

// 2. Total Anggota
$resAnggota = mysqli_query($conn, "SELECT COUNT(*) as total FROM anggota");
$totalAnggota = mysqli_fetch_assoc($resAnggota)['total'] ?? 0;

// 3. Buku yang sedang dipinjam (Status 'dipinjam')
$resPinjam = mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE status = 'dipinjam'");
$sedangDipinjam = mysqli_fetch_assoc($resPinjam)['total'] ?? 0;

// 4. Data untuk Grafik (Peminjaman 7 hari terakhir)
$grafikLabel = [];
$grafikData = [];
for ($i = 6; $i >= 0; $i--) {
    $tgl = date('Y-m-d', strtotime("-$i days"));
    $resG = mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE tgl_pinjam = '$tgl'");
    $countG = mysqli_fetch_assoc($resG)['total'];
    
    $grafikLabel[] = date('d M', strtotime($tgl));
    $grafikData[] = $countG;
}

// Query di bagian atas file dashboard.php
$resDenda = mysqli_query($conn, "SELECT SUM(denda) as total FROM peminjaman");
$totalDenda = mysqli_fetch_assoc($resDenda)['total'] ?? 0;

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>

<div class="md:ml-64 pt-24 px-8 min-h-screen pb-12">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-gray-800">Dashboard</h1>
        <p class="text-gray-500">Ringkasan aktivitas sistem perpustakaan Anda hari ini.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center">
            <div class="p-4 bg-blue-50 rounded-xl text-2xl mr-4">📚</div>
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Total Koleksi</p>
                <h3 class="text-2xl font-black text-gray-800"><?= number_format($totalBuku); ?> <span class="text-sm font-normal text-gray-400">Buku</span></h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center">
            <div class="p-4 bg-purple-50 rounded-xl text-2xl mr-4">👥</div>
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Anggota Aktif</p>
                <h3 class="text-2xl font-black text-gray-800"><?= number_format($totalAnggota); ?> <span class="text-sm font-normal text-gray-400">Orang</span></h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center">
            <div class="p-4 bg-orange-50 rounded-xl text-2xl mr-4">📤</div>
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Sedang Dipinjam</p>
                <h3 class="text-2xl font-black text-gray-800"><?= $sedangDipinjam; ?> <span class="text-sm font-normal text-gray-400">Transaksi</span></h3>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center">
    <div class="p-4 bg-red-50 rounded-xl text-2xl mr-4">💰</div>
    <div>
        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Total Kas Denda</p>
        <h3 class="text-2xl font-black text-gray-800">Rp <?= number_format($totalDenda); ?></h3>
    </div>
</div>

    <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
        <h3 class="text-lg font-bold text-gray-800 mb-6">Statistik Peminjaman (7 Hari Terakhir)</h3>
        <div class="h-64">
            <canvas id="peminjamanChart"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('peminjamanChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode($grafikLabel); ?>,
        datasets: [{
            label: 'Jumlah Peminjaman',
            data: <?= json_encode($grafikData); ?>,
            borderColor: '#4f46e5',
            backgroundColor: 'rgba(79, 70, 229, 0.1)',
            fill: true,
            tension: 0.4,
            borderWidth: 3,
            pointRadius: 5,
            pointBackgroundColor: '#4f46e5'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { stepSize: 1 }
            }
        }
    }
});
</script>

<?php if(isset($_GET['msg']) && $_GET['msg'] == 'login_success') : ?>
<script>
    Swal.fire({
        icon: 'success',
        title: 'Selamat Datang!',
        text: 'Halo <?= $_SESSION['nama']; ?>, Anda berhasil login.',
        showConfirmButton: false,
        timer: 2000,
        timerProgressBar: true,
    });
</script>
<?php endif; ?>

<?php include '../layouts/footer.php'; ?>