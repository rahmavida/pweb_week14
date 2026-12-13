<?php
require_once 'fungsi.php';

wajib_peran(['admin', 'pengurus']);

$status = $_POST['status'] ?? '';
$id = (int)($_POST['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valid() && $id > 0 && isset(STATUS_LABEL[$status])) {
    jalankan('UPDATE pendaftar SET status = ? WHERE id = ?', 'si', [$status, $id]);
}

$kembali = 'dashboard.php';
$asal = parse_url($_POST['kembali'] ?? '');
if (isset($asal['path']) && basename($asal['path']) === 'dashboard.php') {
    $kembali .= isset($asal['query']) ? '?' . $asal['query'] : '';
}
header('Location: ' . $kembali);
exit;
