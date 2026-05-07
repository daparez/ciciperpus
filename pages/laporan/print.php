<?php
session_start();
if (!isset($_SESSION['login'])) { exit; }
require_once '../../config/koneksi.php';

// Ambil parameter search jika ada
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// Query data sesuai pencarian (sama dengan index laporan)
$sql = "SELECT peminjaman.*, anggota.nama_anggota 
        FROM peminjaman 
        JOIN anggota ON peminjaman.id_anggota = anggota.id_anggota 
        WHERE anggota.nama_anggota LIKE '%$search%' 
        OR peminjaman.status LIKE '%$search%'
        ORDER BY peminjaman.id_peminjaman DESC";
$query = mysqli_query($conn, $sql);

// Hitung total denda untuk ditampilkan di bawah tabel
$total_denda_query = mysqli_query($conn, "SELECT SUM(denda) as total_semua 
                                          FROM peminjaman 
                                          JOIN anggota ON peminjaman.id_anggota = anggota.id_anggota 
                                          WHERE anggota.nama_anggota LIKE '%$search%' 
                                          OR peminjaman.status LIKE '%$search%'");
$total_seluruh_denda = mysqli_fetch_assoc($total_denda_query)['total_semua'] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Peminjaman - PerpusApp</title>
    <style>
        body { font-family: 'Arial', sans-serif; color: #333; line-height: 1.6; }
        .container { width: 90%; margin: auto; }
        .header { text-align: center; border-bottom: 3px double #333; padding-bottom: 10px; margin-bottom: 20px; }
        .header h1 { margin: 0; text-transform: uppercase; font-size: 24px; }
        .header p { margin: 5px 0 0; font-size: 14px; color: #666; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #999; padding: 8px 12px; text-align: left; font-size: 12px; }
        th { background-color: #f2f2f2; text-transform: uppercase; font-weight: bold; }
        
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
        
        .footer-sign { margin-top: 40px; float: right; width: 200px; text-align: center; font-size: 14px; }
        .footer-sign .space { height: 80px; }
        
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
            .container { width: 100%; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="container">
        <div class="header">
            <h1>Laporan Peminjaman Buku</h1>
            <p>Sistem Informasi Perpustakaan Digital - PerpusApp</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th class="text-center">No</th>
                    <th>ID TRX</th>
                    <th>Nama Anggota</th>
                    <th class="text-center">Tgl Pinjam</th>
                    <th class="text-center">Tgl Kembali</th>
                    <th class="text-center">Status</th>
                    <th class="text-right">Denda</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                while($row = mysqli_fetch_assoc($query)) : 
                ?>
                <tr>
                    <td class="text-center"><?= $no++; ?></td>
                    <td class="font-bold">#<?= $row['id_peminjaman']; ?></td>
                    <td><?= $row['nama_anggota']; ?></td>
                    <td class="text-center"><?= date('d/m/Y', strtotime($row['tgl_pinjam'])); ?></td>
                    <td class="text-center"><?= date('d/m/Y', strtotime($row['tgl_kembali'])); ?></td>
                    <td class="text-center"><?= strtoupper($row['status']); ?></td>
                    <td class="text-right">
                        <?= ($row['denda'] > 0) ? 'Rp ' . number_format($row['denda']) : '-'; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot>
                <tr style="background-color: #f9f9f9;">
                    <td colspan="6" class="text-right font-bold">TOTAL PENDAPATAN DENDA :</td>
                    <td class="text-right font-bold" style="color: #d32f2f;">
                        Rp <?= number_format($total_seluruh_denda); ?>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>

</body>
</html>