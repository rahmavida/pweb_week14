<?php
require_once 'fungsi.php';

$jurusan = ambil('SELECT id, kode, nama FROM jurusan ORDER BY nama');
$isi = ['nama_lengkap' => '', 'nisn' => '', 'email' => '', 'no_hp' => '', 'alamat' => '',
        'tanggal_lahir' => '', 'jenis_kelamin' => '', 'asal_sekolah' => '', 'jurusan_id' => ''];
$galat = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($isi as $k => $_) {
        $isi[$k] = trim($_POST[$k] ?? '');
    }

    if (!csrf_valid()) $galat[] = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
    if (mb_strlen($isi['nama_lengkap']) < 3) $galat[] = 'Nama lengkap minimal 3 karakter.';
    if (!preg_match('/^\d{10}$/', $isi['nisn'])) $galat[] = 'NISN harus 10 digit angka.';
    if (!filter_var($isi['email'], FILTER_VALIDATE_EMAIL)) $galat[] = 'Format email tidak valid.';
    if (!preg_match('/^[0-9]{8,15}$/', $isi['no_hp'])) $galat[] = 'No. HP harus 8-15 digit angka.';
    if ($isi['alamat'] === '') $galat[] = 'Alamat wajib diisi.';
    if ($isi['asal_sekolah'] === '') $galat[] = 'Asal sekolah wajib diisi.';
    if (!in_array($isi['jenis_kelamin'], ['Laki-laki', 'Perempuan'], true)) $galat[] = 'Pilih jenis kelamin.';

    $lahir = DateTime::createFromFormat('Y-m-d', $isi['tanggal_lahir']);
    if (!$lahir || $lahir->format('Y-m-d') !== $isi['tanggal_lahir']) {
        $galat[] = 'Tanggal lahir tidak valid.';
    } else {
        $umur = $lahir->diff(new DateTime('today'))->y;
        if ($umur < 12 || $umur > 20) $galat[] = 'Usia pendaftar harus antara 12 dan 20 tahun.';
    }

    $idJurusan = (int)$isi['jurusan_id'];
    if (!array_filter($jurusan, fn($j) => (int)$j['id'] === $idJurusan)) $galat[] = 'Pilih program keahlian.';

    $foto = $_FILES['foto'] ?? null;
    $ekstensi = null;
    if (!$foto || $foto['error'] !== UPLOAD_ERR_OK) {
        $galat[] = 'Pas foto wajib diunggah.';
    } elseif ($foto['size'] > 2 * 1024 * 1024) {
        $galat[] = 'Ukuran pas foto maksimal 2 MB.';
    } else {
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($foto['tmp_name']);
        $ekstensi = ['image/jpeg' => 'jpg', 'image/png' => 'png'][$mime] ?? null;
        if (!$ekstensi || !@getimagesize($foto['tmp_name'])) {
            $ekstensi = null;
            $galat[] = 'Pas foto harus berformat JPG atau PNG.';
        }
    }

    if (!$galat && ambil('SELECT id FROM pendaftar WHERE nisn = ?', 's', [$isi['nisn']])) {
        $galat[] = 'NISN ini sudah terdaftar.';
    }

    if (!$galat) {
        $namaFoto = bin2hex(random_bytes(8)) . '.' . $ekstensi;
        if (!move_uploaded_file($foto['tmp_name'], __DIR__ . '/uploads/' . $namaFoto)) {
            $galat[] = 'Gagal menyimpan pas foto. Periksa izin folder uploads.';
        }
    }

    if (!$galat) {
        $sementara = 'TMP-' . bin2hex(random_bytes(6));
        jalankan(
            'INSERT INTO pendaftar (nomor_pendaftaran, nama_lengkap, nisn, email, no_hp, alamat, tanggal_lahir, jenis_kelamin, asal_sekolah, jurusan_id, foto)
             VALUES (?,?,?,?,?,?,?,?,?,?,?)',
            'sssssssssis',
            [$sementara, $isi['nama_lengkap'], $isi['nisn'], $isi['email'], $isi['no_hp'], $isi['alamat'],
             $isi['tanggal_lahir'], $isi['jenis_kelamin'], $isi['asal_sekolah'], $idJurusan, $namaFoto]
        );
        $nomor = sprintf('PPDB-%s-%04d', date('Y'), mysqli_insert_id($connect));
        jalankan('UPDATE pendaftar SET nomor_pendaftaran = ? WHERE nomor_pendaftaran = ?', 'ss', [$nomor, $sementara]);
        header('Location: cek_status.php?' . http_build_query(['no' => $nomor, 'nisn' => $isi['nisn'], 'baru' => 1]));
        exit;
    }
}

$judul = 'Formulir Pendaftaran';
include 'header.php';
?>
<main class="wrap narrow section">
  <h2>Formulir Pendaftaran</h2>

  <?php if ($galat): ?>
    <div class="alert error"><ul><?php foreach ($galat as $g): ?><li><?= e($g) ?></li><?php endforeach; ?></ul></div>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data" class="form panel">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

    <label>Nama lengkap
      <input type="text" name="nama_lengkap" value="<?= e($isi['nama_lengkap']) ?>" required>
    </label>
    <div class="two">
      <label>NISN
        <input type="text" name="nisn" value="<?= e($isi['nisn']) ?>" maxlength="10" inputmode="numeric" required>
      </label>
      <label>Jenis kelamin
        <select name="jenis_kelamin" required>
          <option value="">Pilih</option>
          <?php foreach (['Laki-laki', 'Perempuan'] as $jk): ?>
            <option <?= $isi['jenis_kelamin'] === $jk ? 'selected' : '' ?>><?= $jk ?></option>
          <?php endforeach; ?>
        </select>
      </label>
    </div>
    <div class="two">
      <label>Email
        <input type="email" name="email" value="<?= e($isi['email']) ?>" required>
      </label>
      <label>No. HP
        <input type="tel" name="no_hp" value="<?= e($isi['no_hp']) ?>" inputmode="numeric" required>
      </label>
    </div>
    <div class="two">
      <label>Tanggal lahir
        <input type="date" name="tanggal_lahir" value="<?= e($isi['tanggal_lahir']) ?>" required>
      </label>
      <label>Asal sekolah
        <input type="text" name="asal_sekolah" value="<?= e($isi['asal_sekolah']) ?>" required>
      </label>
    </div>
    <label>Alamat
      <textarea name="alamat" rows="3" required><?= e($isi['alamat']) ?></textarea>
    </label>
    <label>Program keahlian
      <select name="jurusan_id" required>
        <option value="">Pilih program keahlian</option>
        <?php foreach ($jurusan as $j): ?>
          <option value="<?= (int)$j['id'] ?>" <?= (string)$isi['jurusan_id'] === (string)$j['id'] ? 'selected' : '' ?>>
            <?= e($j['kode'] . ' - ' . $j['nama']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Pas foto (JPG atau PNG, maks. 2 MB)
      <input type="file" name="foto" accept="image/jpeg,image/png" required>
    </label>
    <button type="submit" class="btn">Kirim Pendaftaran</button>
  </form>
</main>
<?php include 'footer.php'; ?>
