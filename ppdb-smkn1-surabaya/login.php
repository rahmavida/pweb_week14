<?php
require_once 'fungsi.php';

if (pengguna()) {
    header('Location: dashboard.php');
    exit;
}

$galat = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $sandi = $_POST['password'] ?? '';
    $akun = ambil('SELECT id, username, password_hash, nama_lengkap, role FROM pengguna WHERE username = ?', 's', [$username])[0] ?? null;

    if (!csrf_valid()) {
        $galat = 'Sesi formulir tidak valid. Muat ulang halaman.';
    } elseif (!$akun || !password_verify($sandi, $akun['password_hash'])) {
        $galat = 'Username atau password salah.';
    } else {
        session_regenerate_id(true);
        $_SESSION['pengguna'] = ['id' => $akun['id'], 'username' => $akun['username'],
                                 'nama_lengkap' => $akun['nama_lengkap'], 'role' => $akun['role']];
        header('Location: dashboard.php');
        exit;
    }
}

$judul = 'Login Staf';
include 'header.php';
?>
<main class="wrap narrow section">
  <h2>Login Staf</h2>
  <?php if ($galat): ?><div class="alert error"><?= e($galat) ?></div><?php endif; ?>
  <form method="post" class="form panel">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <label>Username
      <input type="text" name="username" required autofocus>
    </label>
    <label>Password
      <input type="password" name="password" required>
    </label>
    <button type="submit" class="btn">Masuk</button>
  </form>
</main>
<?php include 'footer.php'; ?>
