<?php
require_once 'fungsi.php';

$akun = wajib_peran(['admin', 'pengurus', 'pegawai']);
$bolehUbah = in_array($akun['role'], ['admin', 'pengurus'], true);

$q = trim($_GET['q'] ?? '');
$jurusan = $_GET['jurusan'] ?? '';
$status = isset(STATUS_LABEL[$_GET['status'] ?? '']) ? $_GET['status'] : '';
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 8;

$where = []; $types = ''; $vals = [];
if ($q !== '') {
    $where[] = '(p.nama_lengkap LIKE ? OR p.nisn LIKE ? OR p.nomor_pendaftaran LIKE ?)';
    $types .= 'sss';
    array_push($vals, "%$q%", "%$q%", "%$q%");
}
if ($jurusan !== '') { $where[] = 'p.jurusan_id = ?'; $types .= 'i'; $vals[] = (int)$jurusan; }
if ($status !== '')  { $where[] = 'p.status = ?';     $types .= 's'; $vals[] = $status; }
$sqlWhere = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$total = ambil("SELECT COUNT(*) AS c FROM pendaftar p $sqlWhere", $types, $vals)[0]['c'];
$totalPages = max(1, (int)ceil($total / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;
$baris = ambil("SELECT p.*, j.kode FROM pendaftar p JOIN jurusan j ON j.id = p.jurusan_id
                $sqlWhere ORDER BY p.nomor_pendaftaran LIMIT $perPage OFFSET $offset", $types, $vals);

$rekap = array_column(ambil('SELECT status, COUNT(*) AS c FROM pendaftar GROUP BY status'), 'c', 'status');
$semua = array_sum($rekap);
$daftarJurusan = ambil('SELECT id, kode, nama FROM jurusan ORDER BY kode');
$okupansi = ambil("SELECT j.kode, j.kuota, COUNT(p.id) AS terisi
                   FROM jurusan j
                   LEFT JOIN pendaftar p ON p.jurusan_id = j.id AND p.status <> 'ditolak'
                   GROUP BY j.id ORDER BY j.kode");

function url($extra = []) {
    $p = array_merge($_GET, $extra);
    return '?' . http_build_query(array_filter($p, fn($v) => $v !== '' && $v !== null));
}

$filterAktif = array_filter(['q' => $q, 'jurusan' => $jurusan, 'status' => $status], fn($v) => $v !== '');
$linkPdf = 'cetak_laporan.php' . ($filterAktif ? '?' . http_build_query($filterAktif) : '');
$ringkasFilter = [];
if ($q !== '') $ringkasFilter[] = 'Pencarian: ' . $q;
if ($jurusan !== '') {
    foreach ($daftarJurusan as $j) if ((string)$j['id'] === (string)$jurusan) $ringkasFilter[] = 'Jurusan: ' . $j['kode'];
}
if ($status !== '') $ringkasFilter[] = 'Status: ' . STATUS_LABEL[$status];

$judul = 'Dasbor Staf';
include 'header.php';
?>
<main class="wrap section">
  <div class="bar-atas">
    <div>
      <h2>Dasbor Pendaftaran</h2>
      <p class="muted">Masuk sebagai <?= e($akun['nama_lengkap']) ?> (<?= e(label_peran($akun['role'])) ?>)</p>
    </div>
  </div>

  <div class="stats four">
    <div class="stat"><b><?= $semua ?></b><small>Total pendaftar</small></div>
    <div class="stat"><b><?= (int)($rekap['menunggu'] ?? 0) ?></b><small>Menunggu verifikasi</small></div>
    <div class="stat"><b><?= (int)($rekap['terverifikasi'] ?? 0) ?></b><small>Terverifikasi</small></div>
    <div class="stat"><b><?= (int)($rekap['ditolak'] ?? 0) ?></b><small>Ditolak</small></div>
  </div>

  <div class="grid">
    <section class="panel">
      <form method="get" class="filter">
        <input type="search" name="q" value="<?= e($q) ?>" placeholder="Cari nama, NISN, atau nomor...">
        <select name="jurusan">
          <option value="">Semua jurusan</option>
          <?php foreach ($daftarJurusan as $j): ?>
            <option value="<?= (int)$j['id'] ?>" <?= (string)$jurusan === (string)$j['id'] ? 'selected' : '' ?>><?= e($j['kode']) ?></option>
          <?php endforeach; ?>
        </select>
        <select name="status">
          <option value="">Semua status</option>
          <?php foreach (STATUS_LABEL as $k => $v): ?>
            <option value="<?= $k ?>" <?= $status === $k ? 'selected' : '' ?>><?= e($v) ?></option>
          <?php endforeach; ?>
        </select>
        <button type="submit">Terapkan</button>
        <a class="reset" href="dashboard.php">Reset</a>
      </form>

      <div class="scroll">
        <table>
          <thead><tr><th>No. Pendaftaran</th><th>Nama</th><th>NISN</th><th>Jurusan</th><th>Status</th><th>Aksi</th></tr></thead>
          <tbody>
          <?php if (!$baris): ?>
            <tr><td colspan="6" class="kosong">Data tidak ditemukan.</td></tr>
          <?php endif; ?>
          <?php foreach ($baris as $r): ?>
            <tr>
              <td><?= e($r['nomor_pendaftaran']) ?></td>
              <td><?= e($r['nama_lengkap']) ?></td>
              <td><?= e($r['nisn']) ?></td>
              <td><?= e($r['kode']) ?></td>
              <td><span class="badge <?= e($r['status']) ?>"><?= e(STATUS_LABEL[$r['status']]) ?></span></td>
              <td class="aksi">
                <a class="mini" target="_blank" href="cetak_bukti.php?id=<?= (int)$r['id'] ?>">Bukti</a>
                <?php if ($bolehUbah): ?>
                  <form method="post" action="ubah_status.php" class="inline">
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                    <input type="hidden" name="kembali" value="<?= e($_SERVER['REQUEST_URI']) ?>">
                    <?php if ($r['status'] !== 'terverifikasi'): ?><button class="mini ok" name="status" value="terverifikasi">Verifikasi</button><?php endif; ?>
                    <?php if ($r['status'] !== 'ditolak'): ?><button class="mini no" name="status" value="ditolak">Tolak</button><?php endif; ?>
                  </form>
                <?php endif; ?>
              </td>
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

    <aside>
      <div class="panel">
        <h3>Cuplikan PDF</h3>
        <div class="paper">
          <h4>REKAPITULASI PENDAFTARAN</h4>
          <small><?= $ringkasFilter ? e(implode(' · ', $ringkasFilter)) : 'Semua data' ?></small>
          <div class="line"></div>
          <?php for ($i = 0; $i < 6; $i++): ?><div class="bar"></div><?php endfor; ?>
          <p><?= $total ?> data akan dicetak</p>
        </div>
        <a class="btn" href="<?= e($linkPdf) ?>" target="_blank">Buka PDF</a>
        <a class="btn ghost" href="<?= e($linkPdf . ($filterAktif ? '&' : '?') . 'unduh=1') ?>">Unduh PDF</a>
      </div>

      <div class="panel">
        <h3>Okupansi Jurusan</h3>
        <?php foreach ($okupansi as $o):
            $persen = $o['kuota'] > 0 ? min(100, round($o['terisi'] / $o['kuota'] * 100)) : 0; ?>
          <div class="okup">
            <div><b><?= e($o['kode']) ?></b><small><?= (int)$o['terisi'] ?>/<?= (int)$o['kuota'] ?></small></div>
            <div class="meter"><span style="width:<?= $persen ?>%"></span></div>
          </div>
        <?php endforeach; ?>
      </div>
    </aside>
  </div>
</main>
<?php include 'footer.php'; ?>
