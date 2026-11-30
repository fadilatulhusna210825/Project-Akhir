<?php
session_start();
include 'koneksi.php';

$keyword = "";
$kondisi_filter = "";

$where = [];
if (isset($_GET['cari']) && trim($_GET['cari']) !== "") {
    $keyword = mysqli_real_escape_string($koneksi, trim($_GET['cari']));
    $where[] = "(b.judul_buku LIKE '%$keyword%' OR b.penulis LIKE '%$keyword%')";
}
if (isset($_GET['kondisi']) && in_array($_GET['kondisi'], ['Sangat Baik', 'Baik', 'Cukup'], true)) {
    $kondisi_filter = $_GET['kondisi'];
    $where[] = "b.kondisi_buku = '$kondisi_filter'";
}

$sql_where = count($where) > 0 ? "WHERE " . implode(" AND ", $where) : "";

$query = "SELECT b.*, u.nama_lengkap, k.nama_kategori
          FROM buku b
          LEFT JOIN users u ON b.id_user = u.id_user
          LEFT JOIN kategori k ON b.id_kategori = k.id_kategori
          $sql_where
          ORDER BY b.id_buku DESC";
$result = mysqli_query($koneksi, $query);

$total_buku     = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_buku FROM buku"));
$total_tersedia = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_buku FROM buku WHERE status_buku = 'Tersedia'"));
$total_tukar    = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_transaksi FROM transaksi"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PustakaTukar - Katalog &amp; Penukaran Buku Bekas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
   <style>
    :root {
        --bg-page: #f1f5f9;
        --bg-card: #ffffff;
        --bg-dark: #0f172a;
        --text-main: #0f172a;
        --text-soft: #64748b;
        --accent: #0d9488;
        --accent-hover: #0f766e;
        --accent-soft: #f0fdfa;
        --border-subtle: #e2e8f0;
    }

    body {
        background-color: var(--bg-page);
        color: var(--text-main);
        font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
    }

    .topbar-clean,
    .navbar.topbar {
        background-color: var(--bg-dark) !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }

    .topbar-clean .nav-link,
    .topbar-clean .navbar-brand,
    .navbar.topbar .navbar-brand {
        color: #ffffff !important;
    }

    .topbar-clean .text-white-50,
    .navbar.topbar .text-white-50 {
        color: rgba(255, 255, 255, 0.78) !important;
    }

    .btn-accent,
    .btn-indigo {
        background-color: var(--accent) !important;
        border-color: var(--accent) !important;
        color: #ffffff !important;
        font-weight: 600;
    }

    .btn-accent:hover,
    .btn-indigo:hover {
        background-color: var(--accent-hover) !important;
        border-color: var(--accent-hover) !important;
        color: #ffffff !important;
    }

    .hero-editorial {
        background: linear-gradient(130deg, #0f172a 0%, #1e293b 65%, #134e4a 100%);
        color: #ffffff;
        border-radius: 22px;
        position: relative;
        overflow: hidden;
    }

    .hero-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background-color: rgba(255, 255, 255, 0.12);
        color: #ccfbf1;
        font-size: 0.8rem;
        font-weight: 500;
        padding: 6px 14px;
        border-radius: 999px;
    }

    .stat-box,
    .step-card,
    .panel-card,
    .book-card {
        background-color: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: 18px;
    }

    .stat-box,
    .step-card {
        padding: 20px 22px;
        height: 100%;
    }

    .stat-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background-color: var(--accent-soft);
        color: var(--accent);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
    }

    .step-num {
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        color: var(--accent);
        text-transform: uppercase;
    }
        .topbar-clean,
        .navbar.topbar,
        .navbar .btn,
        .navbar a {
        position: relative;
        z-index: 10;
       pointer-events: auto !important;
    }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark topbar topbar-clean sticky-top py-3">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="index.php">
            <i class="bi bi-journal-bookmark-fill" style="color: #818cf8;"></i>
            <span>Pustaka<span style="color: #a78bfa;">Tukar</span></span>
        </a>

        <div class="d-flex align-items-center gap-2">
            <?php if (isset($_SESSION['id_user'])): ?>
                <span class="text-white-50 small d-none d-md-inline me-1">
                    Halo, <strong class="text-white"><?= htmlspecialchars($_SESSION['nama_lengkap']); ?></strong>
                </span>
                <a href="riwayat_transaksi.php" class="btn btn-outline-light btn-sm px-3 py-2" style="border-radius: 11px;">
                   Riwayat Transaksi
                </a>
                <a href="tambahBuku.php" class="btn btn-indigo btn-sm px-3 py-2">
                    <i class="bi bi-plus-lg"></i> Upload Buku
                </a>
                <a href="logout.php" class="btn btn-outline-light btn-sm px-3 py-2" style="border-radius: 11px;">
                    Logout
                </a>
            <?php else: ?>
                <a href="register.php" class="btn btn-outline-light btn-sm px-3 py-2" style="border-radius: 11px;">
                    Daftar
                </a>
                <a href="login.php" class="btn btn-indigo btn-sm px-3 py-2">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                </a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<main class="container py-4 py-md-5">
    <!-- Hero Banner -->
    <section class="hero-editorial p-4 p-md-5 mb-4 shadow-sm">
        <div class="row align-items-center g-4 position-relative" style="z-index: 1;">
            <div class="col-lg-8">
                <span class="hero-pill mb-3">
                    <i class="bi bi-book-half"></i> Ruang Tukar &amp; Jual-Beli Buku Bekas
                </span>
                <h1 class="display-6 fw-bold mb-3" style="line-height: 1.2;">
                    Sistem Penukaran dan Pembelian Buku Bekas Berbasis Web
                </h1>
                <p class="mb-0" style="color: rgba(255, 255, 255, 0.78); max-width: 580px;">
                    Jelajahi koleksi buku yang tersedia di katalog, ajukan penukaran atau pembelian dengan alur yang jelas, lalu pantau statusnya di riwayat transaksi.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="katalog.php" class="btn btn-accent px-4 py-3 rounded-3 w-100 w-lg-auto">
                    Jelajahi Katalog Buku <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Ringkasan Statistik -->
    <section class="row g-3 g-md-4 mb-4">
        <div class="col-md-4">
            <div class="stat-box">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="text-secondary small fw-medium">Total Koleksi Buku</span>
                    <span class="stat-icon"><i class="bi bi-journals"></i></span>
                </div>
                <div class="fs-2 fw-bold mb-1"><?= (int)$total_buku; ?></div>
                <div class="small text-secondary">Seluruh buku yang terdaftar di sistem</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-box">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="text-secondary small fw-medium">Siap Ditukar / Tersedia</span>
                    <span class="stat-icon"><i class="bi bi-check2-circle"></i></span>
                </div>
                <div class="fs-2 fw-bold mb-1" style="color: var(--accent);"><?= (int)$total_tersedia; ?></div>
                <div class="small text-secondary">Buku aktif yang bisa langsung dipilih</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-box">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="text-secondary small fw-medium">Riwayat Transaksi</span>
                    <span class="stat-icon"><i class="bi bi-arrow-left-right"></i></span>
                </div>
                <div class="fs-2 fw-bold mb-1"><?= (int)$total_tukar; ?></div>
                <div class="small text-secondary">Pengajuan tukar maupun beli tercatat</div>
            </div>
        </div>
    </section>

    <!-- Alur Singkat -->
    <section class="row g-3 g-md-4">
        <div class="col-md-4">
            <div class="step-card">
                <div class="step-num mb-2">Langkah 01</div>
                <h2 class="h6 fw-bold mb-2">Telusuri Katalog</h2>
                <p class="small text-secondary mb-0">
                    Cari buku berdasarkan judul, penulis, atau kondisi fisik pada halaman katalog khusus.
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="step-card">
                <div class="step-num mb-2">Langkah 02</div>
                <h2 class="h6 fw-bold mb-2">Ajukan Tukar atau Beli</h2>
                <p class="small text-secondary mb-0">
                    Pilih buku tujuan lalu tentukan apakah ingin menukar dengan koleksi milikmu atau membelinya.
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="step-card">
                <div class="step-num mb-2">Langkah 03</div>
                <h2 class="h6 fw-bold mb-2">Pantau Riwayat</h2>
                <p class="small text-secondary mb-0">
                    Cek status setiap transaksi yang sudah diajukan langsung dari menu Riwayat Transaksi.
                </p>
            </div>
        </div>
    </section>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<!-- tes edit -->