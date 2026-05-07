<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: ../../auth/login.php"); exit; }
require_once '../../config/koneksi.php';

$id = $_GET['id'];

// Ambil data header (Anggota & Tanggal)
$sql_header = "SELECT peminjaman.*, anggota.nama_anggota, users.nama_petugas 
               FROM peminjaman 
               JOIN anggota ON peminjaman.id_anggota = anggota.id_anggota 
               JOIN users ON peminjaman.id_user = users.id_user 
               WHERE peminjaman.id_peminjaman = '$id'";
$res_h = mysqli_query($conn, $sql_header);
$data_h = mysqli_fetch_assoc($res_h);

// Ambil data detail (Buku apa saja & Qty)
$sql_detail = "SELECT detail_peminjaman.*, buku.judul 
               FROM detail_peminjaman 
               JOIN buku ON detail_peminjaman.id_buku = buku.id_buku 
               WHERE detail_peminjaman.id_peminjaman = '$id'";
$query_d = mysqli_query($conn, $sql_detail);

include '../../layouts/header.php';
include '../../layouts/sidebar.php';
?>

<div class="p-4 md:ml-64 mt-16">
    <div class="p-4">
        <div class="max-w-3xl bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="p-8 border-b border-gray-50 bg-gray-50/50">
                <div class="flex justify-between items-start">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800 tracking-tight">Rincian Transaksi</h1>
                        <p class="text-sm text-gray-500 mt-1">Diproses oleh petugas: <span class="font-semibold text-gray-700"><?= $data_h['nama_petugas']; ?></span></p>
                    </div>
                    <span class="px-4 py-1.5 rounded-xl text-[10px] font-black uppercase border shadow-sm <?= $data_h['status'] == 'dipinjam' ? 'bg-yellow-50 border-yellow-100 text-yellow-600' : 'bg-green-50 border-green-100 text-green-600'; ?>">
                        <?= $data_h['status']; ?>
                    </span>
                </div>
            </div>

            <div class="p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10">
                    <div class="p-4 rounded-2xl bg-indigo-50/50 border border-indigo-100">
                        <p class="text-indigo-400 font-bold uppercase tracking-widest text-[10px] mb-1">Nama Peminjam</p>
                        <p class="text-xl font-black text-indigo-900"><?= $data_h['nama_anggota']; ?></p>
                    </div>
                    <div class="flex flex-col justify-center">
                        <div class="flex justify-between text-sm mb-2">
                            <span class="text-gray-400 font-medium">Tanggal Pinjam</span>
                            <span class="text-gray-700 font-bold"><?= date('d M Y', strtotime($data_h['tgl_pinjam'])); ?></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-400 font-medium">Batas Pengembalian</span>
                            <span class="text-red-500 font-bold"><?= date('d M Y', strtotime($data_h['tgl_kembali'])); ?></span>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <h3 class="text-xs font-black text-gray-400 uppercase tracking-[0.2em] mb-4">Daftar Buku Terkait</h3>
                    <div class="border border-gray-100 rounded-2xl overflow-hidden">
                        <table class="w-full">
                            <thead class="bg-gray-50 border-b border-gray-100">
                                <tr class="text-left text-[10px] font-bold text-gray-400 uppercase tracking-widest">
                                    <th class="px-6 py-4">Judul Buku</th>
                                    <th class="px-6 py-4 text-center">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                <?php while($d = mysqli_fetch_assoc($query_d)) : ?>
                                <tr class="hover:bg-gray-50/50 transition">
                                    <td class="px-6 py-4 text-sm text-gray-700 font-semibold"><?= $d['judul']; ?></td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-lg text-xs font-bold">
                                            <?= $d['jumlah']; ?> Eksplar
                                        </span>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="pt-6 mt-8 border-t border-gray-50 flex justify-between items-center">
                    <a href="index.php" class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-8 py-3 rounded-xl font-bold text-sm transition">
                        Kembali ke Daftar
                    </a>
                    <button onclick="window.print()" class="text-indigo-600 font-bold text-sm hover:underline">
                        Cetak Bukti Pinjam
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../layouts/footer.php'; ?>