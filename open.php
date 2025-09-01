<?php
require 'db.php';

$id = intval($_GET['id'] ?? 0);

// Ambil nomor loker dulu (buat ditampilkan)
$fetch = $conn->prepare("SELECT locker_number FROM lockers WHERE id=?");
$fetch->bind_param("i", $id);
$fetch->execute();
$info = $fetch->get_result()->fetch_assoc();
$lockerNumber = $info ? intval($info['locker_number']) : $id;

// Kosongkan loker (hapus kredensial + set empty)
$upd = $conn->prepare("UPDATE lockers SET username=NULL, password=NULL, status='empty' WHERE id=?");
$upd->bind_param("i", $id);
$upd->execute();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Loker Dibuka</title>
  <link rel="stylesheet" href="style.css?v=3">
  <style>
    .success-card{
      max-width:560px; margin:80px auto; padding:26px 24px; text-align:center;
    }
    .check{
      width:64px; height:64px; margin:6px auto 12px; display:block;
      filter: drop-shadow(0 6px 18px rgba(34,197,94,.35));
    }
    .countdown{ color: var(--muted); margin-top: 8px; font-size: 14px; }
  </style>
</head>
<body class="dash-body">
  <div class="card success-card">
    <!-- Ikon cek (SVG) -->
    <svg class="check" viewBox="0 0 24 24" fill="none">
      <circle cx="12" cy="12" r="11" stroke="#22c55e" stroke-width="2"/>
      <path d="M7 12.5l3.2 3.2L17.5 8.5" stroke="#22c55e" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>

    <h2 style="margin:0 0 6px;">Loker #<?= htmlspecialchars($lockerNumber) ?> dibuka!</h2>
    <p>Barang sudah diambil. Status kembali <strong>kosong</strong>.</p>

    <a class="back-link" href="smart-locker.php">⟵ Kembali ke Dashboard</a>
    <div class="countdown">Mengalihkan ke Dashboard dalam <span id="sec">3</span> detik…</div>
  </div>

  <script>
    // Auto redirect balik ke dashboard
    let s = 3, el = document.getElementById('sec');
    const t = setInterval(() => {
      s--; el.textContent = s;
      if (s <= 0) { clearInterval(t); location.href = 'smart-locker.php'; }
    }, 1000);
  </script>
</body>
</html>

