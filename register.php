
<?php
session_start();
include 'koneksi.php';

if (isset($_SESSION['id_user'])) {
    header("Location: index.php");
    exit;
}

$error = "";
$sukses = "";

if (isset($_POST['register'])) {
    $nama    = mysqli_real_escape_string($koneksi, trim($_POST['nama_lengkap']));
    $email   = mysqli_real_escape_string($koneksi, trim($_POST['email']));
    $pass    = mysqli_real_escape_string($koneksi, $_POST['password']);
    $telp    = mysqli_real_escape_string($koneksi, trim($_POST['no_telepon']));
    $alamat  = mysqli_real_escape_string($koneksi, trim($_POST['alamat']));

    $cek = mysqli_query($koneksi, "SELECT id_user FROM users WHERE email = '$email'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "Email sudah terdaftar. Silakan gunakan email lain atau login.";
    } else {
        $query = "INSERT INTO users (nama_lengkap, email, password, no_telepon, alamat)
                  VALUES ('$nama', '$email', '$pass', '$telp', '$alamat')";
        if (mysqli_query($koneksi, $query)) {
            $sukses = "Pendaftaran berhasil! Silakan login.";
        } else {
            $error = "Gagal mendaftar: " . mysqli_error($koneksi);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - TukarBuku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light py-5">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4">
                    <h3 class="fw-bold text-primary text-center mb-1"><i class="bi bi-person-plus"></i> Daftar Akun</h3>
                    <p class="text-muted text-center small mb-4">Buat akun untuk mengunggah dan menukar buku bekas.</p>

                    <?php if ($error != ""): ?>
                        <div class="alert alert-danger py-2"><?= htmlspecialchars($error); ?></div>
                    <?php endif; ?>
                    <?php if ($sukses != ""): ?>
                        <div class="alert alert-success py-2">
                            <?= htmlspecialchars($sukses); ?> <a href="login.php" class="fw-bold">Login sekarang</a>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">No. Telepon / WhatsApp</label>
                            <input type="text" name="no_telepon" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Alamat / Domisili</label>
                            <textarea name="alamat" rows="2" class="form-control" required></textarea>
                        </div>
                        <button type="submit" name="register" class="btn btn-primary w-100 py-2 fw-semibold">Daftar</button>
                    </form>

                    <div class="text-center mt-3 small">
                        Sudah punya akun? <a href="login.php">Login di sini</a> | <a href="index.php" class="text-muted">Katalog</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>