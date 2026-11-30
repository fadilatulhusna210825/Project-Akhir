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
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku - PustakaTukar</title>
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

    .panel-card,
    .book-card {
        background-color: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: 18px;
    }

    .badge-cat {
        background-color: var(--accent-soft);
        color: var(--accent-hover);
        border: 1px solid #99f6e4;
        font-weight: 600;
    .badge-status-tersedia {
    background-color: #0f766e !important;
    color: #ffffff !important;
}
    }
    .badge-tersedia,
    .badge.bg-primary {
    background-color: #0d9488 !important;
    color: #ffffff !important;
    border: none;
}
</style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark topbar sticky-top py-3">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="index.php">
                <i class="bi bi-journal-bookmark-fill" style="color: #818cf8;"></i>
                <span>Pustaka<span style="color: #a78bfa;">Tukar</span></span>
            </a>

            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="index.php" class="btn btn-outline-light btn-sm px-3 py-2" style="border-radius: 11px;">
                    Beranda
                </a>
                <?php if (isset($_SESSION['id_user'])): ?>
</a>
<a href="riwayat_transaksi.php" class="btn btn-outline-light btn-sm px-3 py-2" style="border-radius: 11px;">
    Riwayat Transaksi
</a>
                    </a>
                    <a href="tambahBuku.php" class="btn btn-indigo btn-sm px-3 py-2" style="border-radius: 11px;">
                        <i class="bi bi-plus-lg"></i> Upload Buku
                    </a>
                    <a href="logout.php" class="btn btn-outline-light btn-sm px-3 py-2" style="border-radius: 11px;">
                        Logout
                    </a>
                <?php else: ?>
                    <a href="register.php" class="btn btn-outline-light btn-sm px-3 py-2" style="border-radius: 11px;">Daftar</a>
                    <a href="login.php" class="btn btn-indigo btn-sm px-3 py-2" style="border-radius: 11px;">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main class="container py-4 py-md-5">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h2 class="fw-bold mb-1">Katalog &amp; Pencarian Buku</h2>
                <p class="text-secondary mb-0">Cari buku berdasarkan judul, penulis, atau kondisi fisik lalu ajukan transaksi.</p>
            </div>
            <a href="index.php" class="btn btn-outline-secondary btn-sm px-3 py-2" style="border-radius: 10px;">
                &larr; Kembali ke Beranda
            </a>
        </div>

        <!-- Form Pencarian & Filter -->
        <form method="GET" action="katalog.php" class="panel-card p-3 p-md-4 mb-4 shadow-sm">
            <div class="row g-2 align-items-center">
                <div class="col-md-6">
                    <input type="text"
                           name="cari"
                           class="form-control"
                           placeholder="Cari judul buku atau nama penulis..."
                           value="<?= htmlspecialchars($keyword) ?>">
                </div>
                <div class="col-md-3">
                    <select name="kondisi" class="form-select">
                        <option value="">Semua Kondisi</option>
                        <option value="Sangat Baik" <?= $kondisi_filter === 'Sangat Baik' ? 'selected' : '' ?>>Sangat Baik</option>
                        <option value="Baik" <?= $kondisi_filter === 'Baik' ? 'selected' : '' ?>>Baik</option>
                        <option value="Cukup" <?= $kondisi_filter === 'Cukup' ? 'selected' : '' ?>>Cukup</option>
                    </select>
                </div>
                <div class="col-md-3 d-grid">
                    <button type="submit" class="btn btn-indigo fw-semibold">Cari Buku</button>
                </div>
            </div>
        </form>

        <!-- Daftar Kartu Buku -->
        <?php if ($result && mysqli_num_rows($result) > 0): ?>
            <div class="row g-4">
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="book-card p-4 h-100 d-flex flex-column shadow-sm">
               <?php
$namaFoto = trim($row['foto_buku'] ?? '');
$lokasiFoto = 'uploads/' . $namaFoto;
?>
<?php if ($namaFoto !== ''): ?>
    <img src="<?= htmlspecialchars($lokasiFoto) ?>"
     alt="<?= htmlspecialchars($row['judul_buku']) ?>"
     class="w-100 rounded-3 mb-3"
     style="height: 230px; object-fit: contain; background-color: #f8fafc;">

<?php endif; ?>
                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <span class="badge bg-light text-primary border">
                                    <?= htmlspecialchars($row['nama_kategori'] ?? 'Umum') ?>
                                </span>
                                <span class="badge bg-primary">
                                    <?= htmlspecialchars($row['status_buku'] ?? 'Tersedia') ?>
                                </span>
                            </div>

                            <h5 class="fw-bold mb-1"><?= htmlspecialchars($row['judul_buku']) ?></h5>
                            <div class="text-secondary small mb-3">
                                <?= htmlspecialchars($row['penulis'] ?? '-') ?>
                                <?php if (!empty($row['tahun_terbit'])): ?>
                                    &bull; <?= (int)$row['tahun_terbit'] ?>
                                <?php endif; ?>
                            </div>

                            <p class="text-secondary small flex-grow-1 mb-3">
                                <?= !empty($row['deskripsi'])
                                    ? htmlspecialchars(mb_strimwidth($row['deskripsi'], 0, 115, "..."))
                                    : "Tidak ada catatan kondisi tambahan." ?>
                            </p>

                            <div class="pt-3 mt-auto border-top">
                                <div class="d-flex justify-content-between small text-secondary mb-3">
                                    <span>Kondisi: <strong class="text-dark"><?= htmlspecialchars($row['kondisi_buku'] ?? '-') ?></strong></span>
                                    <span>Oleh: <strong class="text-dark"><?= htmlspecialchars($row['nama_lengkap'] ?? 'Pengguna') ?></strong></span>
                                </div>
                                <?php if (isset($_SESSION['id_user'])): ?>

                                <a href="ajukan_transaksi.php?id=<?= (int)$row['id_buku'] ?>"
                                   class="btn btn-accent btn-sm w-100 mb-2"
                                   style="border-radius: 10px;">
                                    Tukar / Beli
                                    </a>

                                    <div class="d-flex gap-2">
                                        <a href="editBuku.php?id=<?= (int)$row['id_buku'] ?>"
                                           class="btn btn-outline-primary btn-sm flex-fill"
                                           style="border-radius: 10px;">
                                            Edit
                                        </a>
                                        <a href="hapusBuku.php?id=<?= (int)$row['id_buku'] ?>"
                                           class="btn btn-outline-danger btn-sm flex-fill"
                                           style="border-radius: 10px;"
                                           onclick="return confirm('Yakin ingin menghapus buku ini?')">
                                            Hapus
                                        </a>
                                    </div>
                                <?php else: ?>
                                    <a href="login.php"
                                       class="btn btn-outline-secondary btn-sm w-100"
                                       style="border-radius: 10px;">
                                        Login untuk Kelola / Transaksi
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="panel-card p-5 text-center text-secondary shadow-sm">
                <i class="bi bi-journal-x fs-2 d-block mb-2"></i>
                <div class="fw-semibold text-dark">Data buku tidak ditemukan</div>
                <div class="small">Coba ubah kata kunci pencarian atau tambahkan buku baru.</div>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>