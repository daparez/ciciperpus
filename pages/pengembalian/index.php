<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: ../../auth/login.php"); exit; }
require_once '../../config/koneksi.php';
include '../../layouts/header.php';
include '../../layouts/sidebar.php';

// Ambil transaksi yang statusnya masih dipinjam
$sql = "SELECT peminjaman.*, anggota.nama_anggota 
        FROM peminjaman 
        JOIN anggota ON peminjaman.id_anggota = anggota.id_anggota 
        WHERE peminjaman.status = 'dipinjam'
        ORDER BY peminjaman.tgl_kembali ASC";
$query = mysqli_query($conn, $sql);
?>

<div class="p-4 md:ml-64 mt-16">
    <div class="p-4">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Manajemen Pengembalian</h1>
            <p class="text-sm text-gray-500">Daftar buku yang sedang dipinjam dan hitung denda otomatis.</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr class="text-xs font-bold text-gray-400 uppercase tracking-wider">
                        <th class="px-6 py-4 w-16 text-center">No</th>
                        <th class="px-6 py-4">Peminjam</th>
                        <th class="px-6 py-4 text-center">Tgl Pinjam</th>
                        <th class="px-6 py-4 text-center">Batas Kembali</th>
                        <th class="px-6 py-4 text-center">Terlambat</th>
                        <th class="px-6 py-4 text-right">Estimasi Denda</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if(mysqli_num_rows($query) == 0) : ?>
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-400 italic font-medium">
                                Tidak ada buku yang sedang dipinjam saat ini.
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php 
                    $no = 1;
                    while($row = mysqli_fetch_assoc($query)) : 
                        // --- Logika Hitung Denda Otomatis ---
                        $tgl_sekarang = time(); 
                        $tgl_kembali = strtotime($row['tgl_kembali']); 
                        
                        $selisih = $tgl_sekarang - $tgl_kembali;
                        $hari_terlambat = floor($selisih / (60 * 60 * 24)); 
                        
                        $total_denda = 0;
                        if ($hari_terlambat > 0) {
                            $total_denda = $hari_terlambat * 2000; 
                        } else {
                            $hari_terlambat = 0;
                        }
                    ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-center text-gray-400 font-medium"><?= $no++; ?></td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-bold text-gray-800"><?= $row['nama_anggota']; ?></div>
                            <div class="text-[10px] text-indigo-500 font-mono font-bold uppercase tracking-tighter">TRX-<?= $row['id_peminjaman']; ?></div>
                        </td>
                        <td class="px-6 py-4 text-center text-sm text-gray-600">
                            <?= date('d/m/Y', strtotime($row['tgl_pinjam'])); ?>
                        </td>
                        <td class="px-6 py-4 text-center text-sm text-gray-600">
                            <?= date('d/m/Y', strtotime($row['tgl_kembali'])); ?>
                        </td>
                        <td class="px-6 py-4 text-center text-sm">
                            <?php if($hari_terlambat > 0) : ?>
                                <span class="bg-red-100 text-red-600 px-2 py-1 rounded-lg font-bold text-[10px] uppercase"><?= $hari_terlambat; ?> Hari</span>
                            <?php else : ?>
                                <span class="bg-emerald-100 text-emerald-600 px-2 py-1 rounded-lg font-bold text-[10px] uppercase">Tepat Waktu</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 text-right text-sm">
                            <?php if($total_denda > 0) : ?>
                                <span class="text-red-600 font-black">
                                    Rp <?= number_format($total_denda); ?>
                                </span>
                            <?php else : ?>
                                <span class="text-gray-300">Rp 0</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <button onclick="konfirmasiKembali(<?= $row['id_peminjaman']; ?>, '<?= $row['nama_anggota']; ?>', <?= $total_denda; ?>)" 
                               class="bg-emerald-500 hover:bg-emerald-600 text-white px-5 py-2 rounded-xl text-[10px] font-black uppercase transition shadow-md shadow-emerald-100">
                                Selesai
                            </button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    // 1. Notifikasi Sukses Setelah Proses
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('msg') === 'return_success') {
        Swal.fire({
            icon: 'success',
            title: 'Buku Kembali!',
            text: 'Transaksi telah selesai dan stok buku diperbarui.',
            confirmButtonColor: '#10b981'
        });
    }

    // 2. Fungsi Konfirmasi Pengembalian dengan Detail Denda
    function konfirmasiKembali(id, nama, denda) {
        let dendaTeks = denda > 0 ? `Denda yang harus dibayar: Rp ${denda.toLocaleString()}` : "Tidak ada denda (Tepat waktu).";
        
        Swal.fire({
            title: 'Proses Pengembalian?',
            text: `Anggota: ${nama}. ${dendaTeks}`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#10b981',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Selesaikan!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Arahkan ke proses.php dengan parameter denda
                window.location.href = `proses.php?id=${id}&denda=${denda}`;
            }
        })
    }
</script>

<?php include '../../layouts/footer.php'; ?>