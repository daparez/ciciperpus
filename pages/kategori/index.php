<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: ../../auth/login.php"); exit; }
require '../../config/koneksi.php';
include '../../layouts/header.php';
include '../../layouts/sidebar.php';

$query = mysqli_query($conn, "SELECT * FROM kategori ORDER BY id_kategori DESC");
?>

<div class="md:ml-64 pt-24 px-8 min-h-screen">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Data Kategori</h1>
        <a href="tambah.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition shadow-md">
            + Tambah Kategori
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase w-20">No</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase">Nama Kategori</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase text-center w-40">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php $no = 1; while($row = mysqli_fetch_assoc($query)) : ?>
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-sm text-gray-600"><?= $no++; ?></td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-800"><?= $row['nama_kategori']; ?></td>
                    <td class="px-6 py-4 text-sm text-center">
                        <div class="flex justify-center gap-4">
                            <a href="edit.php?id=<?= $row['id_kategori']; ?>" class="text-indigo-600 hover:text-indigo-900 font-bold">Edit</a>
                            <a href="index.php?hapus=<?= $row['id_kategori']; ?>" onclick="return confirm('Yakin ingin menghapus?')" class="text-red-600 hover:text-red-900 font-bold">Hapus</a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
// Logika Hapus diletakkan di sini agar simpel
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM kategori WHERE id_kategori = '$id'");
    echo "<script>window.location='index.php';</script>";
}
include '../../layouts/footer.php';
?>