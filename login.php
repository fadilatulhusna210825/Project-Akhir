<?php
session_start();
include 'koneksi.php';

if (isset($_SESSION['id_user'])) {
    header("Location: index.php");
    exit;
}

$error = "";
if (isset($_POST['login'])) {
    $email    = mysqli_real_escape_string($koneksi, trim($_POST['email']));$password = mysqli_real_escape_string($koneksi,$_POST['password']);

    $query  = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";
    $result = mysqli_query($koneksi,$query);

    if (mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['id_user']      =$user['id_user'];
        $_SESSION['nama_lengkap'] =$user['nama_lengkap'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Email atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - PustakaTukar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --bg-cream: #faf7f2;
            --surface: #ffffff;
            --ink: #1e293b;
            --muted: #64748b;
            --accent: #c85a32;
            --accent-hover: #a94724;
            --border-soft: #eadfd3;
        }
        body {
            min-height: 100vh;
            background-color: var(--bg-cream);
            background-image: radial-gradient(circle at 15% 15%, rgba(200, 90, 50, 0.08), transparent 40%),
                              radial-gradient(circle at 85% 85%, rgba(30, 41, 59, 0.06), transparent 45%);
            color: var(--ink);
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            display: flex;
            align-items: center;
            padding: 24px 0;
        }
        .auth-card {
            background: var(--surface);
            border: 1px solid var(--border-soft);
            border-radius: 24px;
            box-shadow: 0 20px 45px rgba(30, 41, 59, 0.07);
        }
        .brand-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #fff1eb;
            color: var(--accent);
            font-weight: 700;
            font-size: 0.85rem;
            padding: 6px 14px;
            border-radius: 999px;
            border: 1px solid #fbd5c5;
        }
        .form-control {
            border-radius: 12px;
            border-color: #decab7;
            padding: 11px 14px;
        }
        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 0.2rem rgba(200, 90, 50, 0.16);
        }
        .btn-terracotta {
            background-color: var(--accent);
            border-color: var(--accent);
            color: #fff;
            border-radius: 12px;
            padding: 11px 16px;
            font-weight: 600;
        }
        .btn-terracotta:hover {
            background-color: var(--accent-hover);
            border-color: var(--accent-hover);
            color: #fff;
        }
        a.link-accent {
            color: var(--accent);
            text-decoration: none;
            font-weight: 600;
        }
        a.link-accent:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="auth-card p-4 p-sm-5">
                <div class="mb-4">
                    <span class="brand-pill">
                        <i class="bi bi-book"></i> PustakaTukar
                    </span>
                    <h2 class="fw-bold mt-3 mb-1">Masuk ke akunmu</h2>
                    <p class="text-secondary small mb-0">
                        Kelola koleksi buku bekas dan ajukan pertukaran dengan pembaca lain.
                    </p>
                </div>

                <?php if ($error !== ""): ?>
                    <div class="alert alert-danger py-2 px-3 rounded-3 small"><?= htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Alamat Email</label>
                        <input type="email" name="email" class="form-control" placeholder="contoh@email.com" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Kata Sandi</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <button type="submit" name="login" class="btn btn-terracotta w-100">
                        Masuk <i class="bi bi-arrow-right-short fs-5 align-middle"></i>
                    </button>
                </form>

                <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top small" style="border-color: #efe4d8 !important;">
                    <span class="text-secondary">Belum punya akun? <a href="register.php" class="link-accent">Daftar</a></span>
                    <a href="index.php" class="text-secondary text-decoration-none"><i class="bi bi-grid"></i> Katalog</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>