<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: ../../auth/login.php"); exit; }
require_once '../../config/koneksi.php';

// Logika Hapus
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $delete = mysqli_query($conn, "DELETE FROM anggota WHERE id_anggota = '$id'");
    
    if($delete) {
        header("Location: index.php?msg=delete_success");
    } else {
        header("Location: index.php?msg=error");
    }
    exit;
}

include '../../layouts/header.php';
include '../../layouts/sidebar.php';

$query = mysqli_query($conn, "SELECT * FROM anggota ORDER BY id_anggota ASC");
?>

<div class="p-4 md:ml-64 mt-16">
    <div class="p-4">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Data Anggota</h1>
                <p class="text-sm text-gray-500">Daftar pengunjung tetap perpustakaan.</p>
            </div>
            <a href="tambah.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow-md transition">
                + Tambah Anggota
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden text-sm">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b">
                    <tr class="text-xs font-bold text-gray-400 uppercase tracking-widest">
                        <th class="px-6 py-4 w-20 text-center">No</th>
                        <th class="px-6 py-4">Nama Lengkap</th>
                        <th class="px-6 py-4">Gender</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php $no = 1; while($row = mysqli_fetch_assoc($query)) : ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-center text-gray-400 font-medium"><?= $no++; ?></td>
                        <td class="px-6 py-4 font-bold text-gray-800"><?= $row['nama_anggota']; ?></td>
                        <td class="px-6 py-4 text-gray-600"><?= $row['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?></td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center gap-4">
                                <a href="edit.php?id=<?= $row['id_anggota']; ?>" class="text-blue-600 hover:text-blue-800 font-bold uppercase text-[10px]">Edit</a>
                                <button onclick="konfirmasiHapus(<?= $row['id_anggota']; ?>)" class="text-red-600 hover:text-red-800 font-bold uppercase text-[10px]">Hapus</button>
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
    // 1. Notifikasi Setelah Aksi (Tambah, Edit, Hapus)
    const urlParams = new URLSearchParams(window.location.search);
    const msg = urlParams.get('msg');

    if (msg) {
        let title, text, icon;
        
        switch (msg) {
            case 'add_success':
                title = 'Berhasil!';
                text = 'Data anggota baru telah ditambahkan.';
                icon = 'success';
                break;
            case 'edit_success':
                title = 'Diperbarui!';
                text = 'Data anggota berhasil diubah.';
                icon = 'success';
                break;
            case 'delete_success':
                title = 'Terhapus!';
                text = 'Data anggota telah dihapus dari sistem.';
                icon = 'success';
                break;
            case 'error':
                title = 'Oops...';
                text = 'Terjadi kesalahan saat memproses data.';
                icon = 'error';
                break;
        }

        if (title) {
            Swal.fire({
                title: title,
                text: text,
                icon: icon,
                confirmButtonColor: '#3b82f6'
            });
        }
    }

    // 2. Fungsi Konfirmasi Hapus Modern
    function konfirmasiHapus(id) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data anggota ini akan dihapus secara permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444', // Warna Merah (Tailwind red-500)
            cancelButtonColor: '#6b7280',  // Warna Abu-abu (Tailwind gray-500)
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Jika user klik Ya, arahkan ke URL hapus
                window.location.href = "index.php?hapus=" + id;
            }
        })
    }
</script>

<?php include '../../layouts/footer.php'; ?>