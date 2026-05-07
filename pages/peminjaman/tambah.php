<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: ../../auth/login.php"); exit; }
require_once '../../config/koneksi.php';

if (isset($_POST['simpan'])) {
    $id_anggota = $_POST['id_anggota'];
    $id_user    = $_SESSION['id_user'];
    $tgl_pinjam = $_POST['tgl_pinjam'];
    $tgl_kembali= $_POST['tgl_kembali'];
    
    // Ambil data array dari form
    $daftar_buku = $_POST['id_buku']; // Array
    $daftar_qty  = $_POST['qty'];     // Array

    // 1. Simpan Header Peminjaman
    $query_header = "INSERT INTO peminjaman (id_anggota, id_user, tgl_pinjam, tgl_kembali, status) 
                     VALUES ('$id_anggota', '$id_user', '$tgl_pinjam', '$tgl_kembali', 'dipinjam')";
    
    if (mysqli_query($conn, $query_header)) {
        $id_peminjaman = mysqli_insert_id($conn);
        
        // 2. Looping untuk menyimpan detail dan update stok
        foreach ($daftar_buku as $index => $id_buku) {
            $qty = $daftar_qty[$index];
            
            // Simpan detail transaksi
            mysqli_query($conn, "INSERT INTO detail_peminjaman (id_peminjaman, id_buku, jumlah) 
                                 VALUES ('$id_peminjaman', '$id_buku', '$qty')");
            
            // Kurangi stok buku secara otomatis
            mysqli_query($conn, "UPDATE buku SET stok = stok - $qty WHERE id_buku = '$id_buku'");
        }
        
        // Redirect dengan parameter sukses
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
        <div class="max-w-4xl bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
            <h1 class="text-xl font-bold text-gray-800 mb-6 border-b pb-4 text-indigo-600">Transaksi Peminjaman Baru</h1>
            
            <form action="" method="POST">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1 tracking-widest">Anggota</label>
                        <select name="id_anggota" required class="w-full border-b-2 border-gray-100 focus:border-indigo-500 outline-none py-2 bg-transparent cursor-pointer">
                            <option value="">-- Pilih Anggota --</option>
                            <?php
                            $agt = mysqli_query($conn, "SELECT id_anggota, nama_anggota FROM anggota ORDER BY nama_anggota ASC");
                            while($a = mysqli_fetch_assoc($agt)) echo "<option value='{$a['id_anggota']}'>{$a['nama_anggota']}</option>";
                            ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1 tracking-widest">Tgl Pinjam</label>
                        <input type="date" name="tgl_pinjam" value="<?= date('Y-m-d'); ?>" class="w-full border-b-2 border-gray-100 py-2 outline-none focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1 tracking-widest">Batas Kembali</label>
                        <input type="date" name="tgl_kembali" value="<?= date('Y-m-d', strtotime('+7 days')); ?>" class="w-full border-b-2 border-gray-100 py-2 outline-none focus:border-indigo-500">
                    </div>
                </div>

                <div class="mb-4 flex justify-between items-center">
                    <h3 class="font-bold text-gray-700">Daftar Buku</h3>
                    <button type="button" onclick="tambahBaris()" class="text-xs bg-emerald-50 text-emerald-600 border border-emerald-200 px-4 py-2 rounded-xl font-bold hover:bg-emerald-100 transition">
                        + Tambah Buku
                    </button>
                </div>

                <div id="container-buku" class="space-y-4 mb-8">
                    <div class="flex flex-wrap md:flex-nowrap gap-4 items-end border-b border-gray-50 pb-4 baris-buku">
                        <div class="flex-1">
                            <label class="block text-[10px] font-bold text-gray-400 uppercase">Judul Buku</label>
                            <select name="id_buku[]" required class="w-full border-b-2 border-gray-100 focus:border-indigo-500 outline-none py-2 bg-transparent cursor-pointer">
                                <option value="">-- Pilih Buku --</option>
                                <?php
                                $bk = mysqli_query($conn, "SELECT id_buku, judul, stok FROM buku WHERE stok > 0 ORDER BY judul ASC");
                                while($b = mysqli_fetch_assoc($bk)) echo "<option value='{$b['id_buku']}'>{$b['judul']} (Stok: {$b['stok']})</option>";
                                ?>
                            </select>
                        </div>
                        <div class="w-24">
                            <label class="block text-[10px] font-bold text-gray-400 uppercase">Jumlah</label>
                            <input type="number" name="qty[]" value="1" min="1" required class="w-full border-b-2 border-gray-100 py-2 outline-none focus:border-indigo-500 text-center font-bold">
                        </div>
                        <button type="button" onclick="hapusBaris(this)" class="text-red-400 hover:text-red-600 p-2 transition mb-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex gap-4 pt-6 border-t border-gray-100">
                    <button type="submit" name="simpan" class="bg-indigo-600 text-white px-10 py-3 rounded-xl font-bold shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition">
                        Simpan Transaksi
                    </button>
                    <a href="index.php" class="bg-gray-100 text-gray-600 px-10 py-3 rounded-xl font-bold hover:bg-gray-200 transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Fungsi menambah baris buku baru
function tambahBaris() {
    const container = document.getElementById('container-buku');
    const barisBaru = document.querySelector('.baris-buku').cloneNode(true);
    
    // Reset nilai input dan select di baris yang baru dikloning
    barisBaru.querySelector('select').value = "";
    barisBaru.querySelector('input').value = "1";
    
    container.appendChild(barisBaru);
}

// Fungsi menghapus baris dengan konfirmasi cantik
function hapusBaris(btn) {
    const container = document.getElementById('container-buku');
    const jumlahBaris = container.querySelectorAll('.baris-buku').length;

    if (jumlahBaris > 1) {
        btn.closest('.baris-buku').remove();
    } else {
        Swal.fire({
            icon: 'error',
            title: 'Ops!',
            text: 'Minimal harus meminjam 1 judul buku.',
            confirmButtonColor: '#4f46e5'
        });
    }
}
</script>

<?php include '../../layouts/footer.php'; ?>