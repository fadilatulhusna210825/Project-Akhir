<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$id_user = (int)$_SESSION['id_user'];
$id_buku = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id_buku <= 0) {
    header("Location: katalog.php");
    exit;
}

$sql_buku = "SELECT b.*, u.nama_lengkap
             FROM buku b
             LEFT JOIN users u ON b.id_user = u.id_user
             WHERE b.id_buku = $id_buku
             LIMIT 1";
$res_buku = mysqli_query($koneksi, $sql_buku);
$buku = mysqli_fetch_assoc($res_buku);

if (!$buku) {
    header("Location: katalog.php");
    exit;
}

$sql_milik = "SELECT id_buku, judul_buku
              FROM buku
              WHERE id_user = $id_user AND id_buku != $id_buku
              ORDER BY judul_buku ASC";
$res_milik = mysqli_query($koneksi, $sql_milik);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajukan Transaksi - PustakaTukar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bg-page: #f1f5f9;
            --bg-card: #ffffff;
            --bg-dark: #0f172a;
            --accent: #0d9488;
            --accent-hover: #0f766e;
            --border-subtle: #e2e8f0;
        }
        body {
            background-color: var(--bg-page);
            color: #0f172a;
        }
        .topbar-clean {
            background-color: var(--bg-dark) !important;
        }
        .btn-accent {
            background-color: var(--accent) !important;
            border-color: var(--accent) !important;
            color: #ffffff !important;
            font-weight: 600;
        }
        .btn-accent:hover {
            background-color: var(--accent-hover) !important;
            border-color: var(--accent-hover) !important;
            color: #ffffff !important;
        }
        .form-card {
            background-color: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 18px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark topbar-clean sticky-top py-3">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                Pustaka<span style="color: #2dd4bf;">Tukar</span>
            </a>
            <div class="d-flex align-items-center gap-2">
                <a href="katalog.php" class="btn btn-outline-light btn-sm px-3 py-2" style="border-radius: 11px;">Katalog</a>
                <a href="riwayat_transaksi.php" class="btn btn-outline-light btn-sm px-3 py-2" style="border-radius: 11px;">Riwayat Transaksi</a>
            </div>
        </div>
    </nav>

    <main class="container py-4 py-md-5" style="max-width: 720px;">
        <div class="mb-4">
            <h2 class="fw-bold mb-1">Ajukan Transaksi Buku</h2>
            <p class="text-secondary mb-0">Pilih jenis pengajuan untuk buku <strong><?= htmlspecialchars($buku['judul_buku']) ?></strong>.</p>
        </div>

        <div class="form-card p-4 shadow-sm mb-4">
            <div class="small text-secondary mb-1">Buku yang dipilih</div>
            <h5 class="fw-bold mb-1"><?= htmlspecialchars($buku['judul_buku']) ?></h5>
            <div class="small text-secondary">
                <div>Harga: <strong>Rp <?= number_format((int)($buku['harga'] ?? 0), 0, ',', '.') ?></strong></div>
                Penulis: <?= htmlspecialchars($buku['penulis'] ?? '-') ?> &bull;
                Kondisi: <?= htmlspecialchars($buku['kondisi_buku'] ?? '-') ?> &bull;
                Pemilik: <?= htmlspecialchars($buku['nama_lengkap'] ?? 'Pengguna') ?>
            </div>
        </div>

        <form action="proses_transaksi.php" method="POST" class="form-card p-4 shadow-sm">
            <input type="hidden" name="id_buku_diminta" value="<?= (int)$buku['id_buku'] ?>">

            <div class="mb-3">
                <label class="form-label fw-semibold">Jenis Transaksi</label>
                <select name="jenis_transaksi" id="jenis_transaksi" class="form-select" required>
                    <option value="tukar">Tukar Buku</option>
                    <option value="beli">Beli Buku</option>
                </select>
            </div>

            <div class="mb-3" id="field_tukar">
                <label class="form-label fw-semibold">Pilih Buku Milikmu yang Ditawarkan</label>
                <select name="id_buku_ditawarkan" class="form-select">
                    <option value="">-- Pilih buku --</option>
                    <?php while ($m = mysqli_fetch_assoc($res_milik)): ?>
                        <option value="<?= (int)$m['id_buku'] ?>"><?= htmlspecialchars($m['judul_buku']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-4 d-none" id="field_beli">
                <label class="form-label fw-semibold">Nominal Bayar (Rp)</label>
                <input type="number" name="nominal_bayar" id="nominal_bayar" class="form-control" min="0" value="<?= (int)($buku['harga'] ?? 0) ?>" readonly>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-accent px-4 py-2 rounded-3">Kirim Pengajuan</button>
                <a href="katalog.php" class="btn btn-outline-secondary px-4 py-2 rounded-3">Batal</a>
            </div>
        </form>
    </main>

        <script>
        const jenisSelect = document.getElementById('jenis_transaksi');
        const fieldTukar = document.getElementById('field_tukar');
        const fieldBeli = document.getElementById('field_beli');
        const nominalInput = document.getElementById('nominal_bayar');
        const hargaBuku = <?= (int)($buku['harga'] ?? 0) ?>;

        function toggleField() {
        if (jenisSelect.value === 'beli') {
        fieldTukar.classList.add('d-none');
        fieldBeli.classList.remove('d-none');
        if (nominalInput) nominalInput.value = hargaBuku;
        } else {
        fieldTukar.classList.remove('d-none');
        fieldBeli.classList.add('d-none');
        if (nominalInput) nominalInput.value = 0;
    }

jenisSelect.addEventListener('change', toggleField);
toggleField();
</script>
</body>
</html>