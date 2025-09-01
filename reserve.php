<?php
require 'db.php';
$id = intval($_GET['id'] ?? 0);

// Ambil nomor loker
$fetch = $conn->prepare("SELECT locker_number FROM lockers WHERE id=?");
$fetch->bind_param("i", $id);
$fetch->execute();
$info = $fetch->get_result()->fetch_assoc();
$lockerNumber = $info ? intval($info['locker_number']) : $id;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $upd = $conn->prepare("UPDATE lockers SET username=?, password=?, status='occupied' WHERE id=?");
    $upd->bind_param("ssi", $username, $password, $id);
    $upd->execute();

    header("Location: smart-locker.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Isi Loker</title>
  <link rel="stylesheet" href="style.css?v=3">
  <style>
    .form-card {
      max-width: 420px;
      margin: 80px auto;
      padding: 28px;
      background: rgba(255,255,255,0.05);
      border-radius: 12px;
      box-shadow: 0 6px 24px rgba(0,0,0,0.25);
      backdrop-filter: blur(8px);
      text-align: center;
    }
    .form-card h2 {
      margin-bottom: 20px;
    }
    .form-input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border-radius: 6px;
      border: 1px solid rgba(255,255,255,0.2);
      background: rgba(255,255,255,0.1);
      color: #fff;
      font-size: 14px;
      outline: none;
      transition: border 0.2s;
    }
    .form-input:focus {
      border-color: #3b82f6;
    }
    .btn-primary {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 6px;
      background: #3b82f6;
      color: white;
      font-size: 15px;
      cursor: pointer;
      transition: background 0.2s;
    }
    .btn-primary:hover {
      background: #2563eb;
    }
    .back-link {
      display: inline-block;
      margin-top: 14px;
      font-size: 14px;
      color: #9ca3af;
      text-decoration: none;
    }
    .back-link:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body class="dash-body">

  <div class="form-card">
    <h2>Isi Loker #<?= htmlspecialchars($lockerNumber) ?></h2>
    <form method="post">
      <input type="text" name="username" placeholder="Username" class="form-input" required>
      <input type="password" name="password" placeholder="Password" class="form-input" required>
      <button type="submit" class="btn-primary">Simpan Barang</button>
    </form>
    <a href="smart-locker.php" class="back-link">⟵ Kembali ke Dashboard</a>
  </div>

</body>
</html>

