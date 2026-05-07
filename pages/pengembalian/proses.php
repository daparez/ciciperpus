<?php
session_start();
if (!isset($_SESSION['login'])) { exit; }
require_once '../../config/koneksi.php';

if (isset($_GET['id'])) {
    $id_peminjaman = $_GET['id'];
    
    // Ambil nominal denda dari URL yang dikirim oleh SweetAlert di index.php
    // Jika tidak ada di URL (misal ditembak manual), baru kita hitung ulang.
    if (isset($_GET['denda'])) {
        $denda = $_GET['denda'];
    } else {
        $tgl_sekarang = date('Y-m-d');
        $tarif_denda = 2000; // Disamakan Rp 2.000 per hari

        $query_peminjaman = mysqli_query($conn, "SELECT tgl_kembali FROM peminjaman WHERE id_peminjaman = '$id_peminjaman'");
        $data_p = mysqli_fetch_assoc($query_peminjaman);

        $tgl_kembali_seharusnya = strtotime($data_p['tgl_kembali']);
        $tgl_kembali_asli = strtotime($tgl_sekarang);
        
        $denda = 0;
        if ($tgl_kembali_asli > $tgl_kembali_seharusnya) {
            $selisih_hari = floor(($tgl_kembali_asli - $tgl_kembali_seharusnya) / (60 * 60 * 24));
            $denda = $selisih_hari * $tarif_denda;
        }
    }

    // 1. Kembalikan Stok Buku (Looping Multi-Buku)
    $query_detail = mysqli_query($conn, "SELECT id_buku, jumlah FROM detail_peminjaman WHERE id_peminjaman = '$id_peminjaman'");
    while ($row = mysqli_fetch_assoc($query_detail)) {
        $id_buku = $row['id_buku'];
        $qty     = $row['jumlah'];
        mysqli_query($conn, "UPDATE buku SET stok = stok + $qty WHERE id_buku = '$id_buku'");
    }

    // 2. Update status jadi 'kembali' dan simpan nominal denda ke database
    $update = mysqli_query($conn, "UPDATE peminjaman SET 
                                   status = 'kembali', 
                                   denda = '$denda' 
                                   WHERE id_peminjaman = '$id_peminjaman'");

    if ($update) {
        // Redirect kembali ke index dengan sinyal sukses untuk SweetAlert
        header("Location: index.php?msg=return_success");
        exit;
    } else {
        header("Location: index.php?msg=error");
        exit;
    }
}