<?php
include 'koneksi.php';

$q        = trim($_GET['q'] ?? '');
$prodi    = $_GET['prodi'] ?? '';
$angkatan = $_GET['angkatan'] ?? '';
$page     = max(1, (int)($_GET['page'] ?? 1));
$perPage  = 7;

$where = []; $types = ''; $vals = [];
if ($q !== '')        { $where[] = '(nama_lengkap LIKE ? OR nim LIKE ?)'; $types .= 'ss'; $vals[] = "%$q%"; $vals[] = "%$q%"; }
if ($prodi !== '')    { $where[] = 'prodi = ?';    $types .= 's'; $vals[] = $prodi; }
if ($angkatan !== '') { $where[] = 'angkatan = ?'; $types .= 'i'; $vals[] = (int)$angkatan; }
$sqlWhere = $where ? ' WHERE ' . implode(' AND ', $where) : '';

function ambil($connect, $sql, $types = '', $vals = []) {
    $st = mysqli_prepare($connect, $sql);
    if ($types !== '') mysqli_stmt_bind_param($st, $types, ...$vals);
    mysqli_stmt_execute($st);
    return mysqli_fetch_all(mysqli_stmt_get_result($st), MYSQLI_ASSOC);
}

$totalAll   = ambil($connect, 'SELECT COUNT(*) c FROM mahasiswa')[0]['c'];
$total      = ambil($connect, "SELECT COUNT(*) c FROM mahasiswa $sqlWhere", $types, $vals)[0]['c'];
$totalPages = max(1, (int)ceil($total / $perPage));
$page       = min($page, $totalPages);
$offset     = ($page - 1) * $perPage;
$rows       = ambil($connect, "SELECT * FROM mahasiswa $sqlWhere ORDER BY nim LIMIT $perPage OFFSET $offset", $types, $vals);

$listProdi = ambil($connect, 'SELECT DISTINCT prodi FROM mahasiswa ORDER BY prodi');
$listAngk  = ambil($connect, 'SELECT DISTINCT angkatan FROM mahasiswa ORDER BY angkatan DESC');

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function url($extra = []) {
    $p = array_merge($_GET, $extra);
    return '?' . http_build_query(array_filter($p, fn($v) => $v !== '' && $v !== null));
}
$filterAktif = array_filter(['q' => $q, 'prodi' => $prodi, 'angkatan' => $angkatan], fn($v) => $v !== '');
$linkPdf = 'cetak_laporan.php' . ($filterAktif ? '?' . http_build_query($filterAktif) : '');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>RuangLapor - Laporan Mahasiswa</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header class="top">
  <div class="wrap">
    <h1>Ruang<span>Lapor</span></h1>
    <p>Saring data mahasiswa, lalu jadikan dokumen PDF.</p>
  </div>
</header>

<main class="wrap grid">
  <section class="panel">
    <div class="stats">
      <div class="stat"><b><?= $totalAll ?></b><small>Total mahasiswa</small></div>
      <div class="stat"><b><?= $total ?></b><small>Hasil filter</small></div>
      <div class="stat"><b><?= count($listProdi) ?></b><small>Program studi</small></div>
    </div>

    <form method="get" class="filter">
      <input type="search" name="q" value="<?= e($q) ?>" placeholder="Cari nama atau NIM...">
      <select name="prodi">
        <option value="">Semua prodi</option>
        <?php foreach ($listProdi as $p): ?>
          <option <?= $prodi === $p['prodi'] ? 'selected' : '' ?>><?= e($p['prodi']) ?></option>
        <?php endforeach; ?>
      </select>
      <select name="angkatan">
        <option value="">Semua angkatan</option>
        <?php foreach ($listAngk as $a): ?>
          <option <?= (string)$angkatan === (string)$a['angkatan'] ? 'selected' : '' ?>><?= e($a['angkatan']) ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit">Terapkan</button>
      <a class="reset" href="index.php">Reset</a>
    </form>

    <div class="scroll">
      <table>
        <thead><tr><th>NIM</th><th>Nama</th><th>Program Studi</th><th>Angkatan</th><th>No HP</th></tr></thead>
        <tbody>
        <?php if (!$rows): ?>
          <tr><td colspan="5" class="kosong">Data tidak ditemukan.</td></tr>
        <?php endif; ?>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td><?= e($r['nim']) ?></td>
            <td><?= e($r['nama_lengkap']) ?></td>
            <td><?= e($r['prodi']) ?></td>
            <td><?= e($r['angkatan']) ?></td>
            <td><?= e($r['no_hp']) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <nav class="pager">
      <?php if ($page > 1): ?><a href="<?= e(url(['page' => $page - 1])) ?>">&laquo; Sebelumnya</a><?php endif; ?>
      <span>Halaman <?= $page ?> dari <?= $totalPages ?></span>
      <?php if ($page < $totalPages): ?><a href="<?= e(url(['page' => $page + 1])) ?>">Berikutnya &raquo;</a><?php endif; ?>
    </nav>
  </section>

  <aside class="panel">
    <h2>Cuplikan PDF</h2>
    <div class="paper">
      <h3>DAFTAR MAHASISWA</h3>
      <small>
        <?= $filterAktif
            ? e(implode(' · ', array_map(fn($k, $v) => ucfirst($k) . ': ' . $v, array_keys($filterAktif), $filterAktif)))
            : 'Semua data' ?>
      </small>
      <div class="line"></div>
      <?php for ($i = 0; $i < 6; $i++): ?><div class="bar"></div><?php endfor; ?>
      <p><?= $total ?> data akan dicetak</p>
    </div>
    <a class="btn" href="<?= e($linkPdf) ?>" target="_blank">Buka PDF</a>
    <a class="btn ghost" href="<?= e($linkPdf . ($filterAktif ? '&' : '?') . 'unduh=1') ?>">Unduh PDF</a>
  </aside>
</main>
</body>
</html>
