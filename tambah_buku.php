<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$kategori_q = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
$error = "";

if (isset($_POST['submit'])) {
    $id_user     = (int)$_SESSION['id_user'];
    $id_kategori = (int)$_POST['id_kategori'];
    $judul       = mysqli_real_escape_string($koneksi, trim($_POST['judul_buku']));
    $penulis     = mysqli_real_escape_string($koneksi, trim($_POST['penulis']));
    $penerbit    = mysqli_real_escape_string($koneksi, trim($_POST['penerbit']));
    $tahun_sql   = !empty($_POST['tahun_terbit']) ? (int)$_POST['tahun_terbit'] : "NULL";
    $kondisi     = mysqli_real_escape_string($koneksi, $_POST['kondisi_buku']);
    $deskripsi   = mysqli_real_escape_string($koneksi, trim($_POST['deskripsi']));

    $query = "INSERT INTO buku (id_user, id_kategori, judul_buku, penulis, penerbit, tahun_terbit, kondisi_buku, deskripsi, status_buku)
              VALUES ($id_user, $id_kategori, '$judul', '$penulis', '$penerbit', $tahun_sql, '$kondisi', '$deskripsi', 'Tersedia')";

    if (mysqli_query($koneksi, $query)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal menyimpan buku: " . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Buku - PustakaTukar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f1f5f9;
            color: #0f172a;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        .form-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
        }
        .form-control, .form-select {
            border-radius: 11px;
            border-color: #cbd5e1;
        }
        .form-control:focus, .form-select:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.16);
        }
        .btn-indigo {
            background-color: #4f46e5;
            border-color: #4f46e5;
            color: #fff;
            font-weight: 600;
            border-radius: 11px;
        }
        .btn-indigo:hover {
            background-color: #3730a3;
            border-color: #3730a3;
            color: #fff;
        }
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
}

.form-control:focus,
.form-select:focus {
    border-color: var(--accent);
    box-shadow: 0 0 0 0.2rem rgba(13, 148, 136, 0.18);
}

.btn-primary,
.btn-indigo,
.btn-accent,
button[type="submit"] {
    background-color: var(--accent) !important;
    border-color: var(--accent) !important;
    color: #ffffff !important;
    font-weight: 600;
}

.btn-primary:hover,
.btn-indigo:hover,
.btn-accent:hover,
button[type="submit"]:hover {
    background-color: var(--accent-hover) !important;
    border-color: var(--accent-hover) !important;
    color: #ffffff !important;
}
    </style>
</head>
<body class="py-4 py-md-5">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">
            <div class="form-card p-4 p-md-5 shadow-sm">
                <h3 class="fw-bold mb-1">Upload Buku Bekas</h3>
                <p class="text-secondary small mb-4">Tambahkan informasi buku yang ingin kamu tampilkan di katalog.</p>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger rounded-3"><?= htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Judul Buku</label>
                        <input type="text" name="judul_buku" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold small">Penulis</label>
                            <input type="text" name="penulis" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold small">Kategori</label>
                            <select name="id_kategori" class="form-select" required>
                                <?php while ($kat = mysqli_fetch_assoc($kategori_q)): ?>
                                    <option value="<?= (int)$kat['id_kategori']; ?>"><?= htmlspecialchars($kat['nama_kategori']); ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold small">Penerbit</label>
                            <input type="text" name="penerbit" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold small">Tahun Terbit</label>
                            <input type="number" name="tahun_terbit" class="form-control" min="1900" max="2026">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Kondisi Buku</label>
                        <select name="kondisi_buku" class="form-select">
                            <option value="Sangat Baik">Sangat Baik</option>
                            <option value="Baik">Baik</option>
                            <option value="Cukup">Cukup</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Deskripsi / Catatan Kondisi</label>
                        <textarea name="deskripsi" rows="3" class="form-control"></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" name="submit" class="btn btn-indigo px-4 py-2">Simpan Buku</button>
                        <a href="index.php" class="btn btn-outline-secondary px-4 py-2" style="border-radius: 11px;">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>