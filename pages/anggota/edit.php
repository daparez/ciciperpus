<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: ../../auth/login.php"); exit; }
require_once '../../config/koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM anggota WHERE id_anggota = '$id'");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_anggota']);
    $jk = $_POST['jenis_kelamin'];
    $telp = mysqli_real_escape_string($conn, $_POST['no_telp']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

    $sql = "UPDATE anggota SET 
            nama_anggota = '$nama', 
            jenis_kelamin = '$jk', 
            no_telp = '$telp', 
            alamat = '$alamat' 
            WHERE id_anggota = '$id'";
    
    if (mysqli_query($conn, $sql)) {
        // PERBAIKAN: Menambahkan parameter msg agar notifikasi "Diperbarui!" muncul di index
        header("Location: index.php?msg=edit_success");
        exit;
    } else {
        header("Location: index.php?msg=error");
        exit;
    }
}

include '../../layouts/header.php';
include '../../layouts/sidebar.php';
?>

<div class="p-4 md:ml-64 mt-16">
    <div class="p-4">
        <div class="max-w-xl bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
            <h1 class="text-xl font-bold text-gray-800 mb-6 border-b pb-4 text-indigo-600">Edit Profil Anggota</h1>
            
            <form action="" method="POST" class="space-y-6">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1 tracking-widest">Nama Lengkap</label>
                    <input type="text" name="nama_anggota" value="<?= $row['nama_anggota']; ?>" required
                        class="w-full border-b-2 border-gray-100 focus:border-indigo-500 outline-none py-2 transition bg-transparent text-lg font-semibold text-gray-700">
                </div>
                
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1 tracking-widest">Jenis Kelamin</label>
                        <select name="jenis_kelamin" required 
                            class="w-full border-b-2 border-gray-100 focus:border-indigo-500 outline-none py-2 transition bg-transparent cursor-pointer">
                            <option value="L" <?= $row['jenis_kelamin'] == 'L' ? 'selected' : ''; ?>>Laki-laki</option>
                            <option value="P" <?= $row['jenis_kelamin'] == 'P' ? 'selected' : ''; ?>>Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1 tracking-widest">No. Telepon</label>
                        <input type="text" name="no_telp" value="<?= $row['no_telp']; ?>"
                            class="w-full border-b-2 border-gray-100 focus:border-indigo-500 outline-none py-2 transition bg-transparent">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1 tracking-widest">Alamat</label>
                    <textarea name="alamat" rows="2" 
                        class="w-full border-b-2 border-gray-100 focus:border-indigo-500 outline-none py-2 transition bg-transparent"><?= $row['alamat']; ?></textarea>
                </div>
                
                <div class="flex gap-4 pt-4">
                    <button type="submit" name="update" class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3 rounded-xl font-bold transition shadow-lg">Simpan Perubahan</button>
                    <a href="index.php" class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-8 py-3 rounded-xl font-bold transition text-center">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../../layouts/footer.php'; ?>