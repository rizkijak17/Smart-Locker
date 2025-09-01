<?php
require 'db.php';

// Ambil semua loker
$q = $conn->query("SELECT id, locker_number, username, status FROM lockers ORDER BY locker_number ASC");
$lockers = [];
$occupied = [];
while ($row = $q->fetch_assoc()) {
  $lockers[] = $row;
  if ($row['status'] === 'occupied') $occupied[] = $row;
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8" />
  <title>Smart Locker Dashboard</title>
  <link rel="stylesheet" href="style.css?v=2" />
</head>
<body class="dash-body">
  <header class="topbar">
    <h1>Smart Locker Dashboard</h1>
    <div class="legend">
      <span class="dot dot-green"></span> Kosong
      <span class="dot dot-red"></span> Terisi
    </div>
  </header>

  <main class="container">
    <!-- GRID LOKER -->
    <section class="board card">
      <div class="grid">
        <?php foreach ($lockers as $r): ?>
          <?php if ($r['status'] === 'empty'): ?>
            <a class="locker empty" href="reserve.php?id=<?= $r['id'] ?>">
              <div class="locker-label">Loker <?= $r['locker_number'] ?></div>
              <div class="locker-status">Kosong</div>
            </a>
          <?php else: ?>
            <a class="locker occupied" href="login.php?id=<?= $r['id'] ?>">
              <div class="locker-label">Loker <?= $r['locker_number'] ?></div>
              <div class="locker-status">Terisi</div>
            </a>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- PANEL LOKER TERISI -->
    <aside class="panel card">
      <div class="panel-header">
        <h2>Loker Terisi</h2>
        <span class="badge"><?= count($occupied) ?></span>
      </div>

      <?php if (count($occupied) === 0): ?>
        <div class="empty-state">Belum ada loker terisi.</div>
      <?php else: ?>
        <ul class="occupied-list">
          <?php foreach ($occupied as $o): ?>
            <li class="occupied-item">
              <span class="tag">Loker <?= $o['locker_number'] ?></span>
              <span class="name"><?= htmlspecialchars($o['username']) ?></span>
              <a class="btn-reset" href="reset.php?id=<?= $o['id'] ?>"
                 onclick="return confirm('Reset paksa akan mengosongkan Loker <?= $o['locker_number'] ?>. Lanjutkan?')">
                 Reset
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

      <a class="back-link" href="index.html">⟵ Kembali ke Home</a>
    </aside>
  </main>
</body>
</html>

