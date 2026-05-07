<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: ../../auth/login.php"); exit; }
require_once '../../config/koneksi.php';
include '../../layouts/header.php';
include '../../layouts/sidebar.php';

// Query tetap menggunakan ASC sesuai permintaan sebelumnya agar urut dari transaksi pertama
$sql = "SELECT peminjaman.*, anggota.nama_anggota 
        FROM peminjaman 
        JOIN anggota ON peminjaman.id_anggota = anggota.id_anggota 
        ORDER BY peminjaman.id_peminjaman ASC";
$query = mysqli_query($conn, $sql);
?>

<div class="p-4 md:ml-64 mt-16">
    <div class="p-4">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Sirkulasi Peminjaman</h1>
                <p class="text-sm text-gray-500">Daftar buku yang sedang keluar.</p>
            </div>
            <a href="tambah.php" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow-md transition">
                + Pinjam Baru
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden text-sm">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b">
                    <tr class="text-xs font-bold text-gray-400 uppercase tracking-widest">
                        <th class="px-6 py-4 w-20 text-center">No</th>
                        <th class="px-6 py-4">Nama Anggota</th>
                        <th class="px-6 py-4 text-center">Tgl Pinjam</th>
                        <th class="px-6 py-4 text-center">Tgl Kembali</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if(mysqli_num_rows($query) == 0) : ?>
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-400 italic">Belum ada transaksi peminjaman.</td>
                        </tr>
                    <?php endif; ?>

                    <?php $no = 1; while($row = mysqli_fetch_assoc($query)) : ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-center text-gray-400 font-medium"><?= $no++; ?></td>
                        <td class="px-6 py-4 font-bold text-gray-800"><?= $row['nama_anggota']; ?></td>
                        <td class="px-6 py-4 text-center text-gray-600"><?= date('d/m/Y', strtotime($row['tgl_pinjam'])); ?></td>
                        <td class="px-6 py-4 text-center text-gray-600"><?= date('d/m/Y', strtotime($row['tgl_kembali'])); ?></td>
                        <td class="px-6 py-4 text-center">
                            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase border <?= $row['status'] == 'dipinjam' ? 'bg-yellow-50 border-yellow-100 text-yellow-600' : 'bg-green-50 border-green-100 text-green-600' ?>">
                                <?= $row['status']; ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <a href="detail.php?id=<?= $row['id_peminjaman']; ?>" class="text-indigo-600 hover:text-indigo-800 font-bold uppercase text-[10px]">Detail</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    const urlParams = new URLSearchParams(window.location.search);
    const msg = urlParams.get('msg');

    if (msg === 'add_success') {
        Swal.fire({
            title: 'Berhasil!',
            text: 'Transaksi peminjaman buku telah dicatat.',
            icon: 'success',
            confirmButtonColor: '#4f46e5' // Indigo 600
        });
    } else if (msg === 'error') {
        Swal.fire({
            title: 'Gagal!',
            text: 'Terjadi kesalahan sistem saat menyimpan transaksi.',
            icon: 'error',
            confirmButtonColor: '#4f46e5'
        });
    }
</script>

<?php include '../../layouts/footer.php'; ?>