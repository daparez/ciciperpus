<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: ../../auth/login.php"); exit; }
require '../../config/koneksi.php';

if (isset($_POST['simpan'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $penulis = mysqli_real_escape_string($conn, $_POST['penulis']);
    $penerbit = mysqli_real_escape_string($conn, $_POST['penerbit']);
    $tahun = $_POST['tahun_terbit'];
    $stok = $_POST['stok'];
    $id_kategori = $_POST['id_kategori'];

    $query = "INSERT INTO buku (judul, penulis, penerbit, tahun_terbit, stok, id_kategori) 
              VALUES ('$judul', '$penulis', '$penerbit', '$tahun', '$stok', '$id_kategori')";
    
    if (mysqli_query($conn, $query)) {
        // PERBAIKAN: Mengirim parameter msg untuk memicu SweetAlert di index.php
        header("Location: index.php?msg=add_success");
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
        <div class="max-w-2xl bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
            <h1 class="text-xl font-bold text-gray-800 mb-6 border-b pb-4">Tambah Koleksi Buku</h1>
            
            <form action="" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1 tracking-widest">Judul Buku</label>
                    <input type="text" name="judul" required autofocus
                        class="w-full border-b-2 border-gray-100 focus:border-blue-500 outline-none py-2 transition bg-transparent text-lg font-medium">
                </div>
                
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1 tracking-widest">Penulis</label>
                    <input type="text" name="penulis" required 
                        class="w-full border-b-2 border-gray-100 focus:border-blue-500 outline-none py-2 transition bg-transparent">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1 tracking-widest">Penerbit</label>
                    <input type="text" name="penerbit" required 
                        class="w-full border-b-2 border-gray-100 focus:border-blue-500 outline-none py-2 transition bg-transparent">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1 tracking-widest">Kategori</label>
                    <select name="id_kategori" required 
                        class="w-full border-b-2 border-gray-100 focus:border-blue-500 outline-none py-2 transition bg-transparent cursor-pointer">
                        <option value="">-- Pilih Kategori --</option>
                        <?php
                        $kategori = mysqli_query($conn, "SELECT * FROM kategori");
                        while($k = mysqli_fetch_assoc($kategori)) :
                        ?>
                            <option value="<?= $k['id_kategori']; ?>"><?= $k['nama_kategori']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1 tracking-widest">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" placeholder="Contoh: 2024" required 
                        class="w-full border-b-2 border-gray-100 focus:border-blue-500 outline-none py-2 transition bg-transparent">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1 tracking-widest">Stok Buku</label>
                    <input type="number" name="stok" value="1" min="0" required 
                        class="w-full border-b-2 border-gray-100 focus:border-blue-500 outline-none py-2 transition bg-transparent font-bold text-blue-600">
                </div>

                <div class="md:col-span-2 flex gap-4 pt-6">
                    <button type="submit" name="simpan" class="bg-blue-600 hover:bg-blue-700 text-white px-10 py-3 rounded-xl font-bold transition shadow-lg">Simpan Buku</button>
                    <a href="index.php" class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-10 py-3 rounded-xl font-bold transition text-center">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../../layouts/footer.php'; ?>