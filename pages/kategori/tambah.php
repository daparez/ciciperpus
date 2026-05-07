<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: ../../auth/login.php"); exit; }
require '../../config/koneksi.php';
include '../../layouts/header.php';
include '../../layouts/sidebar.php';

if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_kategori']);
    mysqli_query($conn, "INSERT INTO kategori (nama_kategori) VALUES ('$nama')");
    header("Location: index.php");
}


?>

<div class="md:ml-64 pt-24 px-8 min-h-screen">
    <div class="max-w-xl bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <h1 class="text-xl font-bold text-gray-800 mb-6">Tambah Kategori Baru</h1>
        
        <form action="" method="POST" class="space-y-6">
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Nama Kategori</label>
                <input type="text" name="nama_kategori" required autofocus
                    class="w-full border-b-2 border-gray-100 focus:border-blue-500 outline-none py-2 transition text-lg bg-transparent">
            </div>
            
            <div class="flex gap-3 pt-4">
                <button type="submit" name="simpan" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-xl font-bold transition">
                    Simpan Data
                </button>
                <a href="index.php" class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-6 py-2 rounded-xl font-bold transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<?php include '../../layouts/footer.php'; ?>