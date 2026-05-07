<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: ../../auth/login.php"); exit; }
require_once '../../config/koneksi.php';

$limit = 10; 
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$offset = ($halaman > 1) ? ($halaman * $limit) - $limit : 0;

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

$query_base = "FROM peminjaman 
               JOIN anggota ON peminjaman.id_anggota = anggota.id_anggota 
               WHERE anggota.nama_anggota LIKE '%$search%' 
               OR peminjaman.status LIKE '%$search%'";

$total_data_query = mysqli_query($conn, "SELECT COUNT(*) as total $query_base");
$total_data = mysqli_fetch_assoc($total_data_query)['total'];
$total_halaman = ceil($total_data / $limit);

$sql = "SELECT peminjaman.*, anggota.nama_anggota 
        $query_base 
        ORDER BY peminjaman.id_peminjaman ASC 
        LIMIT $limit OFFSET $offset";
$query = mysqli_query($conn, $sql);

include '../../layouts/header.php';
include '../../layouts/sidebar.php';
?>

<div class="p-4 md:ml-64 mt-16 text-sm">
    <div class="p-4">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Laporan Sirkulasi</h1>
            <a href="print.php?search=<?= $search ?>" target="_blank" class="bg-gray-800 text-white px-6 py-2 rounded-xl font-bold text-xs uppercase tracking-widest shadow-lg transition hover:bg-black">
                Cetak Laporan
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b">
                    <tr class="text-xs font-bold text-gray-400 uppercase tracking-widest">
                        <th class="px-6 py-4 w-20 text-center">No</th>
                        <th class="px-6 py-4">Nama Peminjam</th>
                        <th class="px-6 py-4 text-center">Tgl Pinjam</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-right">Denda</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php $no = $offset + 1; while($row = mysqli_fetch_assoc($query)) : ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-center text-gray-400 font-medium"><?= $no++; ?></td>
                        <td class="px-6 py-4 font-bold text-gray-800"><?= $row['nama_anggota'] ?></td>
                        <td class="px-6 py-4 text-center text-gray-600"><?= date('d/m/Y', strtotime($row['tgl_pinjam'])) ?></td>
                        <td class="px-6 py-4 text-center">
                            <span class="px-2 py-1 rounded text-[10px] font-black uppercase border <?= $row['status'] == 'dipinjam' ? 'bg-orange-50 border-orange-100 text-orange-600' : 'bg-green-50 border-green-100 text-green-600' ?>">
                                <?= $row['status'] ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right font-black <?= $row['denda'] > 0 ? 'text-red-600' : 'text-gray-300' ?>">
                            Rp <?= number_format($row['denda']) ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../../layouts/footer.php'; ?>