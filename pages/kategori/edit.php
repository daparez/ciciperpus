<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: ../../auth/login.php"); exit; }
require '../../config/koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM kategori WHERE id_kategori = '$id'");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_kategori']);
    mysqli_query($conn, "UPDATE kategori SET nama_kategori = '$nama' WHERE id_kategori = '$id'");
    header("Location: index.php");
}

include '../../layouts/header.php';
include '../../layouts/sidebar.php';
?>

<div class="md:ml-64 pt-24 px-8 min-h-screen">
    <div class="max-w-xl bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <h1 class="text-xl font-bold text-gray-800 mb-6">Edit Kategori</h1>
        
        <form action="" method="POST" class="space-y-6">
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Nama Kategori</label>
                <input type="text" name="nama_kategori" value="<?= $row['nama_kategori']; ?>" required
                    class="w-full border-b-2 border-gray-100 focus:border-blue-500 outline-none py-2 transition text-lg bg-transparent">
            </div>
            
            <div class="flex gap-3 pt-4">
                <button type="submit" name="update" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-xl font-bold transition">
                    Simpan Perubahan
                </button>
                <a href="index.php" class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-6 py-2 rounded-xl font-bold transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<?php include '../../layouts/footer.php'; ?>