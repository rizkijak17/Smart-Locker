<?php
require 'db.php';

$id = intval($_GET['id'] ?? 0);
$info = $_GET['info'] ?? '';           // jika = 'reset' berarti sudah dalam mode reset
$inResetMode = ($info === 'reset');

// Ambil data loker untuk validasi dasar & judul
$stmt = $conn->prepare("SELECT id, locker_number, status FROM lockers WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$locker = $stmt->get_result()->fetch_assoc();

// Jika loker tidak ada atau tidak terisi, balik ke dashboard
if (!$locker || $locker['status'] !== 'occupied') {
    header("Location: smart-locker.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $q = $conn->prepare("SELECT username, password FROM lockers WHERE id=? AND status='occupied'");
    $q->bind_param("i", $id);
    $q->execute();
    $cred = $q->get_result()->fetch_assoc();

    if ($cred && $cred['username'] === $username && password_verify($password, $cred['password'])) {
        header("Location: open.php?id=" . $id);
        exit;
    } else {
        $error = "Login gagal! Username atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Login Loker</title>
  <link rel="stylesheet" href="style.css?v=3">
</head>
<body class="dash-body">
  <div class="card form-card" style="max-width:520px;margin:60px auto;padding:26px 24px;">
    <h1 class="form-title">Login Loker #<?= htmlspecialchars($locker['locker_number']) ?></h1>

    <?php if (!empty($error)) : ?>
      <p class="alert-danger"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if ($inResetMode): ?>
      <!-- Pesan netral, tanpa membocorkan kredensial reset -->
      <p style="margin:6px 0 12px;color:#cbd5e1;">
        Mode pemulihan telah diaktifkan oleh admin. Silakan masuk untuk melanjutkan.
      </p>
    <?php endif; ?>

    <form method="post" class="form-grid">
      <label class="form-label">Username</label>
      <input class="input" type="text" name="username" placeholder="Masukkan username" required>

      <label class="form-label">Password</label>
      <input class="input" type="password" name="password" placeholder="Masukkan password" required>

      <button class="btn-primary" type="submit">Buka Loker</button>
    </form>

    <div class="form-footer">
      <?php if (!$inResetMode): ?>
        <!-- Link reset disembunyikan ketika sudah dalam mode reset -->
        <a class="link-muted"
           href="reset.php?id=<?= $id ?>"
           onclick="return confirm('Aktifkan mode reset untuk loker ini?')">
          Lupa password? Aktifkan mode reset →
        </a>
      <?php endif; ?>

      <a class="back-link" href="smart-locker.php">⟵ Kembali ke Dashboard</a>
    </div>
  </div>
</body>
</html>

