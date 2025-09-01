<?php
require 'db.php';
$id = intval($_GET['id'] ?? 0);

// Ambil loker
$stmt = $conn->prepare("SELECT id, locker_number, status FROM lockers WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$locker = $stmt->get_result()->fetch_assoc();

if (!$locker) { die("Loker tidak ditemukan."); }

// Hanya bisa reset jika terisi
if ($locker['status'] !== 'occupied') {
  header("Location: smart-locker.php");
  exit;
}

/*
  Reset MODE:
  - Set username menjadi 'reset'
  - Set password menjadi 'reset' (di-hash)
  - Status tetap 'occupied'
  - User HARUS login lagi dengan reset/reset untuk membuka (open.php)
*/
$newUser = 'reset';
$newPassHash = password_hash('reset', PASSWORD_DEFAULT);

$upd = $conn->prepare("UPDATE lockers SET username=?, password=?, status='occupied' WHERE id=?");
$upd->bind_param("ssi", $newUser, $newPassHash, $id);
$upd->execute();

// Arahkan ke halaman login dengan notifikasi
header("Location: login.php?id={$id}&info=reset");
exit;

