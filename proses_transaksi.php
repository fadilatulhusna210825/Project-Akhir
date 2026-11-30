<?php
session_start();
require_once 'koneksi.php'; // sesuaikan nama file koneksi milikmu

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$id_user_pemohon   = (int)$_SESSION['id_user'];
$id_buku_diminta   = isset($_POST['id_buku_diminta']) ? (int)$_POST['id_buku_diminta'] : 0;
$jenis_transaksi   = $_POST['jenis_transaksi'] ?? 'tukar';

if ($id_buku_diminta <= 0 || !in_array($jenis_transaksi, ['tukar', 'beli'], true)) {
    echo "Data pengajuan tidak valid.";
    exit;
}

if ($jenis_transaksi === 'tukar') {
    $id_buku_ditawarkan = !empty($_POST['id_buku_ditawarkan']) ? (int)$_POST['id_buku_ditawarkan'] : null;
    $nominal_bayar      = 0;

    if ($id_buku_ditawarkan === null) {
        echo "Silakan pilih buku yang ingin ditawarkan untuk ditukar.";
        exit;
    }

    $sql = "INSERT INTO transaksi 
            (id_buku_ditawarkan, id_buku_diminta, id_user_pemohon, jenis_transaksi, nominal_bayar, tanggal_pengajuan, status_transaksi)
            VALUES (?, ?, ?, 'tukar', ?, NOW(), 'Menunggu')";
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, "iiii", $id_buku_ditawarkan, $id_buku_diminta, $id_user_pemohon, $nominal_bayar);
} else {
        $id_buku_ditawarkan = null;
        $nominal_bayar = 0;

        $qHarga = mysqli_prepare($koneksi, "SELECT harga FROM buku WHERE id_buku = ? LIMIT 1");
        if ($qHarga) {
            mysqli_stmt_bind_param($qHarga, "i", $id_buku_diminta);
            mysqli_stmt_execute($qHarga);
            $resHarga = mysqli_stmt_get_result($qHarga);
            if ($rowHarga = mysqli_fetch_assoc($resHarga)) {
                $nominal_bayar = (int)$rowHarga['harga'];
            }
            mysqli_stmt_close($qHarga);
        }

        $sql = "INSERT INTO transaksi
                (id_buku_ditawarkan, id_buku_diminta, id_user_pemohon, jenis_transaksi, nominal_bayar, tanggal_pengajuan, status_transaksi)
                VALUES (NULL, ?, ?, 'beli', ?, NOW(), 'Menunggu')";
        $stmt = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($stmt, "iii", $id_buku_diminta, $id_user_pemohon, $nominal_bayar);
    }
    
if (mysqli_stmt_execute($stmt)) {
    // Arahkan ke halaman riwayat transaksi (sesuaikan nama file halaman riwayatmu)
    header("Location: riwayat_transaksi.php?status=berhasil");
    exit;
} else {
    echo "Gagal menyimpan transaksi: " . mysqli_error($conn);
}