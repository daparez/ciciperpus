<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: ../../auth/login.php"); exit; }
require '../../config/koneksi.php';

// Logika Hapus dengan Notifikasi
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $delete = mysqli_query($conn, "DELETE FROM buku WHERE id_buku = '$id'");
    if($delete) {
        header("Location: index.php?msg=delete_success");
    } else {
        header("Location: index.php?msg=error");
    }
    exit;
}

include '../../layouts/header.php';
include '../../layouts/sidebar.php';

// Perbaikan: Order by ASC agar buku pertama di atas
$sql = "SELECT buku.*, kategori.nama_kategori 
        FROM buku 
        LEFT JOIN kategori ON buku.id_kategori = kategori.id_kategori 
        ORDER BY buku.id_buku ASC";
$query = mysqli_query($conn, $sql);
?>

<div class="p-4 md:ml-64 mt-16">
    <div class="p-4">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Koleksi Buku</h1>
                <p class="text-sm text-gray-500">Kelola daftar buku dan informasi penerbit.</p>
            </div>
            <a href="tambah.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow-md transition">
                + Tambah Buku
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b">
                    <tr class="text-xs font-bold text-gray-400 uppercase tracking-widest">
                        <th class="px-6 py-4 w-16 text-center">No</th>
                        <th class="px-6 py-4">Judul & Penulis</th>
                        <th class="px-6 py-4">Penerbit</th>
                        <th class="px-6 py-4 text-center">Tahun</th>
                        <th class="px-6 py-4">Kategori</th>
                        <th class="px-6 py-4 text-center">Stok</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php $no = 1; while($row = mysqli_fetch_assoc($query)) : ?>
                    <tr class="hover:bg-gray-50 transition text-sm">
                        <td class="px-6 py-4 text-center text-gray-400 font-medium"><?= $no++; ?></td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-800"><?= $row['judul']; ?></div>
                            <div class="text-[11px] text-gray-500 italic"><?= $row['penulis']; ?></div>
                        </td>
                        <td class="px-6 py-4 text-gray-600"><?= $row['penerbit']; ?></td>
                        <td class="px-6 py-4 text-center text-gray-600"><?= $row['tahun_terbit']; ?></td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 bg-blue-50 text-blue-600 text-[10px] font-bold rounded-md uppercase border border-blue-100">
                                <?= $row['nama_kategori'] ?? 'Umum'; ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center font-bold"><?= $row['stok']; ?></td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center gap-3">
                                <a href="edit.php?id=<?= $row['id_buku']; ?>" class="text-blue-600 hover:text-blue-800 font-bold uppercase text-[10px]">Edit</a>
                                <button onclick="konfirmasiHapus(<?= $row['id_buku']; ?>)" class="text-red-600 hover:text-red-800 font-bold uppercase text-[10px]">Hapus</button>
                            </div>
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

    if (msg) {
        let title, text, icon;
        switch (msg) {
            case 'add_success': title = 'Berhasil!'; text = 'Buku baru telah ditambahkan.'; icon = 'success'; break;
            case 'edit_success': title = 'Diperbarui!'; text = 'Data buku berhasil diubah.'; icon = 'success'; break;
            case 'delete_success': title = 'Terhapus!'; text = 'Buku telah dihapus dari koleksi.'; icon = 'success'; break;
            case 'error': title = 'Oops...'; text = 'Terjadi kesalahan sistem.'; icon = 'error'; break;
        }
        if (title) {
            Swal.fire({ title: title, text: text, icon: icon, confirmButtonColor: '#3b82f6' });
        }
    }

    function konfirmasiHapus(id) {
        Swal.fire({
            title: 'Hapus Buku?',
            text: "Data buku ini akan hilang selamanya dari database!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "index.php?hapus=" + id;
            }
        })
    }
</script>

<?php include '../../layouts/footer.php'; ?>