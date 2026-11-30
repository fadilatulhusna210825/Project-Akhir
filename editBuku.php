<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$result = mysqli_query($koneksi, "SELECT * FROM buku WHERE id_buku = $id");
$data = mysqli_fetch_assoc($result);

if (!$data) {
    header("Location: index.php");
    exit;
}

$kategori_q = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori ASC");

if (isset($_POST['update'])) {
    $id_kategori = (int)$_POST['id_kategori'];
    $judul       = mysqli_real_escape_string($koneksi, trim($_POST['judul_buku']));
    $penulis     = mysqli_real_escape_string($koneksi, trim($_POST['penulis']));
    $penerbit    = mysqli_real_escape_string($koneksi, trim($_POST['penerbit']));
    $tahun_sql   = !empty($_POST['tahun_terbit']) ? (int)$_POST['tahun_terbit'] : "NULL";
    $kondisi     = mysqli_real_escape_string($koneksi, $_POST['kondisi_buku']);
    $status      = mysqli_real_escape_string($koneksi, $_POST['status_buku']);
    $deskripsi   = mysqli_real_escape_string($koneksi, trim($_POST['deskripsi']));

    $query = "UPDATE buku
              SET id_kategori = $id_kategori,
                  judul_buku = '$judul',
                  penulis = '$penulis',
                  penerbit = '$penerbit',
                  tahun_terbit = $tahun_sql,
                  kondisi_buku = '$kondisi',
                  status_buku = '$status',
                  deskripsi = '$deskripsi'
              WHERE id_buku = $id";

    if (mysqli_query($koneksi, $query)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal memperbarui data: " . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku - TukarBuku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-4">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4">
                    <h3 class="fw-bold mb-3">Edit Data Buku</h3>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Judul Buku</label>
                            <input type="text" name="judul_buku" class="form-control" value="<?= htmlspecialchars($data['judul_buku']); ?>" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Penulis</label>
                                <input type="text" name="penulis" class="form-control" value="<?= htmlspecialchars($data['penulis']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Kategori</label>
                                <select name="id_kategori" class="form-select" required>
                                    <?php while ($kat = mysqli_fetch_assoc($kategori_q)): ?>
                                        <option value="<?= (int)$kat['id_kategori']; ?>" <?= ($data['id_kategori'] == $kat['id_kategori']) ? 'selected' : ''; ?>>
                                            <?= htmlspecialchars($kat['nama_kategori']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Penerbit</label>
                                <input type="text" name="penerbit" class="form-control" value="<?= htmlspecialchars($data['penerbit'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Tahun Terbit</label>
                                <input type="number" name="tahun_terbit" class="form-control" value="<?= htmlspecialchars($data['tahun_terbit'] ?? ''); ?>" min="1900" max="2026">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Kondisi Buku</label>
                                <select name="kondisi_buku" class="form-select">
                                    <option value="Sangat Baik" <?= ($data['kondisi_buku'] == 'Sangat Baik') ? 'selected' : ''; ?>>Sangat Baik</option>
                                    <option value="Baik" <?= ($data['kondisi_buku'] == 'Baik') ? 'selected' : ''; ?>>Baik</option>
                                    <option value="Cukup" <?= ($data['kondisi_buku'] == 'Cukup') ? 'selected' : ''; ?>>Cukup</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Status Buku</label>
                                <select name="status_buku" class="form-select">
                                    <option value="Tersedia" <?= ($data['status_buku'] == 'Tersedia') ? 'selected' : ''; ?>>Tersedia</option>
                                    <option value="Sedang Ditukar" <?= ($data['status_buku'] == 'Sedang Ditukar') ? 'selected' : ''; ?>>Sedang Ditukar</option>
                                    <option value="Habis" <?= ($data['status_buku'] == 'Habis') ? 'selected' : ''; ?>>Habis</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Deskripsi</label>
                            <textarea name="deskripsi" rows="3" class="form-control"><?= htmlspecialchars($data['deskripsi'] ?? ''); ?></textarea>
                        </div>
                        <button type="submit" name="update" class="btn btn-primary px-4">Perbarui Data</button>
                        <a href="index.php" class="btn btn-outline-secondary ms-2">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>