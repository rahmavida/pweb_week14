<?php
require_once 'fungsi.php';

$no = trim($_GET['no'] ?? '');
$nisn = trim($_GET['nisn'] ?? '');
$baru = isset($_GET['baru']);
$data = null;

if ($no !== '' && $nisn !== '') {
    $hasil = ambil('SELECT p.*, j.nama AS jurusan FROM pendaftar p JOIN jurusan j ON j.id = p.jurusan_id
                    WHERE p.nomor_pendaftaran = ? AND p.nisn = ?', 'ss', [$no, $nisn]);
    $data = $hasil[0] ?? null;
}

$judul = 'Cek Status';
include 'header.php';
?>
<main class="wrap narrow section">
  <h2>Cek Status Pendaftaran</h2>

  <?php if ($baru && $data): ?>
    <div class="alert ok">Pendaftaran berhasil. Simpan nomor pendaftaran dan NISN kamu untuk mencetak bukti.</div>
  <?php endif; ?>

  <form method="get" class="form panel">
    <div class="two">
      <label>Nomor pendaftaran
        <input type="text" name="no" value="<?= e($no) ?>" placeholder="PPDB-2026-0001" required>
      </label>
      <label>NISN
        <input type="text" name="nisn" value="<?= e($nisn) ?>" maxlength="10" required>
      </label>
    </div>
    <button type="submit" class="btn">Cek</button>
  </form>

  <?php if ($no !== '' && $nisn !== '' && !$data): ?>
    <div class="alert error">Data tidak ditemukan. Periksa kembali nomor pendaftaran dan NISN.</div>
  <?php endif; ?>

  <?php if ($data): ?>
    <section class="panel result">
      <?php if ($data['foto']): ?>
        <img class="foto" src="uploads/<?= e($data['foto']) ?>" alt="Pas foto">
      <?php endif; ?>
      <dl>
        <dt>Nomor pendaftaran</dt><dd><?= e($data['nomor_pendaftaran']) ?></dd>
        <dt>Nama lengkap</dt><dd><?= e($data['nama_lengkap']) ?></dd>
        <dt>Program keahlian</dt><dd><?= e($data['jurusan']) ?></dd>
        <dt>Status</dt><dd><span class="badge <?= e($data['status']) ?>"><?= e(STATUS_LABEL[$data['status']]) ?></span></dd>
      </dl>
      <a class="btn" target="_blank" href="cetak_bukti.php?<?= e(http_build_query(['no' => $data['nomor_pendaftaran'], 'nisn' => $data['nisn']])) ?>">Cetak Bukti Pendaftaran</a>
    </section>
  <?php endif; ?>
</main>
<?php include 'footer.php'; ?>
