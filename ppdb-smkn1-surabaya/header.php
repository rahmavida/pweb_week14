<?php $akun = pengguna(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul ?? 'PPDB') ?> - PPDB <?= e(NAMA_SEKOLAH) ?></title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header class="nav">
  <div class="wrap nav-in">
    <a class="brand" href="index.php"><span>PPDB <b><?= e(NAMA_SEKOLAH) ?></b></span></a>
    <nav>
      <a href="index.php">Beranda</a>
      <a href="daftar.php">Daftar</a>
      <a href="cek_status.php">Cek Status</a>
      <?php if ($akun): ?>
        <a href="dashboard.php">Dasbor</a>
        <a href="logout.php">Keluar</a>
      <?php else: ?>
        <a href="login.php">Login Staf</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
