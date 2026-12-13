<?php
require_once 'fungsi.php';

$jurusan = ambil("SELECT j.kode, j.nama, j.kuota, COUNT(p.id) AS terisi
                  FROM jurusan j
                  LEFT JOIN pendaftar p ON p.jurusan_id = j.id AND p.status <> 'ditolak'
                  GROUP BY j.id ORDER BY j.kode");
$judul = 'Beranda';
include 'header.php';
?>
<section class="hero">
  <div class="wrap">
    <h1>Penerimaan Peserta Didik Baru<br><?= e(NAMA_SEKOLAH) ?></h1>
    <p>Tahun Ajaran <?= e(TAHUN_AJARAN) ?>. Daftar online, unggah pas foto, lalu cetak bukti pendaftaranmu dalam bentuk PDF.</p>
    <div class="actions">
      <a class="btn" href="daftar.php">Daftar Sekarang</a>
      <a class="btn ghost" href="cek_status.php">Cek Status Pendaftaran</a>
    </div>
  </div>
</section>

<main class="wrap section">
  <h2>Program Keahlian</h2>
  <div class="cards">
    <?php foreach ($jurusan as $j):
        $persen = $j['kuota'] > 0 ? min(100, round($j['terisi'] / $j['kuota'] * 100)) : 0; ?>
      <article class="card">
        <span class="chip"><?= e($j['kode']) ?></span>
        <h3><?= e($j['nama']) ?></h3>
        <div class="meter"><span style="width:<?= $persen ?>%"></span></div>
        <small><?= (int)$j['terisi'] ?> pendaftar dari kuota <?= (int)$j['kuota'] ?></small>
      </article>
    <?php endforeach; ?>
  </div>
</main>
<?php include 'footer.php'; ?>
