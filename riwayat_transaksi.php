<?php
session_start();
require_once 'koneksi.php'; // sesuaikan nama file koneksi milikmu

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$sql = "SELECT 
            t.id_transaksi,
            t.jenis_transaksi,
            t.nominal_bayar,
            t.tanggal_pengajuan,
            t.status_transaksi,
            b_diminta.judul_buku AS judul_diminta,
            b_ditawarkan.judul_buku AS judul_ditawarkan,
            u.nama_lengkap AS nama_pemohon
        FROM transaksi t
        JOIN buku b_diminta ON t.id_buku_diminta = b_diminta.id_buku
        LEFT JOIN buku b_ditawarkan ON t.id_buku_ditawarkan = b_ditawarkan.id_buku
        JOIN users u ON t.id_user_pemohon = u.id_user
        ORDER BY t.id_transaksi DESC";

$result = mysqli_query($koneksi, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - PustakaTukar</title>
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

        .panel-card {
            background-color: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 18px;
        }

        .badge-soft-teal {
            background-color: var(--accent-soft);
            color: var(--accent-hover);
            border: 1px solid #99f6e4;
            font-weight: 600;
        }

        .topbar-clean,
        .navbar.topbar,
        .navbar .btn,
        .navbar a {
            position: relative;
            z-index: 10;
            pointer-events: auto !important;
        }

        .table thead th {
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.03em;
    color: var(--text-soft);
    border-bottom-width: 1px;
    white-space: nowrap;
}

.table tbody td {
    padding-top: 0.9rem;
    padding-bottom: 0.9rem;
    border-color: var(--border-subtle);
}

.badge-jenis {
    background-color: var(--accent-soft);
    color: var(--accent-hover);
    border: 1px solid #99f6e4;
    font-weight: 600;
    padding: 0.35em 0.65em;
    border-radius: 8px;
}

.badge-status {
    background-color: #f1f5f9;
    color: #334155;
    border: 1px solid #cbd5e1;
    font-weight: 600;
    padding: 0.35em 0.65em;
    border-radius: 8px;
}

    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark topbar sticky-top py-3">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="index.php">
            <i class="bi bi-journal-bookmark-fill" style="color: #2dd4bf;"></i>
            <span>Pustaka<span style="color: #2dd4bf;">Tukar</span></span>
        </a>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="index.php" class="btn btn-outline-light btn-sm px-3 py-2" style="border-radius: 11px;">Beranda</a>
            <a href="katalog.php" class="btn btn-outline-light btn-sm px-3 py-2" style="border-radius: 11px;">Katalog</a>
            <a href="tambahBuku.php" class="btn btn-accent btn-sm px-3 py-2" style="border-radius: 11px;">
                <i class="bi bi-plus-lg"></i> Upload Buku
            </a>
            <a href="logout.php" class="btn btn-outline-light btn-sm px-3 py-2" style="border-radius: 11px;">Logout</a>
        </div>
    </div>
</nav>

<main class="container py-4 py-md-5">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h2 class="fw-bold mb-1">Riwayat Transaksi</h2>
            <p class="text-secondary mb-0">Pantau status pengajuan tukar atau pembelian buku.</p>
        </div>
        <a href="ajukan_transaksi.php" class="btn btn-accent btn-sm px-3 py-2" style="border-radius: 10px;">
            + Ajukan Transaksi Baru
        </a>
    </div>

    <div class="panel-card p-3 p-md-4 shadow-sm">
    <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead>
            <tr>
                <th>No</th>
                <th>Pemohon</th>
                <th>Buku Diminta</th>
                <th>Jenis</th>
                <th>Buku Ditawarkan / Nominal</th>
                <th>Tanggal</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && mysqli_num_rows($result) > 0) : ?>
                <?php $no = 1; ?>
                <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nama_pemohon']) ?></td>
                        <td><?= htmlspecialchars($row['judul_diminta']) ?></td>
                        <td><?= strtoupper(htmlspecialchars($row['jenis_transaksi'])) ?></td>
                        <td>
                            <?php if ($row['jenis_transaksi'] === 'tukar') : ?>
                                Tukar: <?= htmlspecialchars($row['judul_ditawarkan'] ?? '-') ?>
                            <?php else : ?>
                                Rp <?= number_format((int)$row['nominal_bayar'], 0, ',', '.') ?>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($row['tanggal_pengajuan']) ?></td>
                        <td><?= htmlspecialchars($row['status_transaksi']) ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else : ?>
                <tr>
                    <td colspan="7">Belum ada data transaksi.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>