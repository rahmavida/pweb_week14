<?php
require_once __DIR__ . '/fpdf.php';
require_once __DIR__ . '/fungsi.php';

$sql = 'SELECT p.*, j.nama AS jurusan FROM pendaftar p JOIN jurusan j ON j.id = p.jurusan_id WHERE ';
if (pengguna() && isset($_GET['id'])) {
    $hasil = ambil($sql . 'p.id = ?', 'i', [(int)$_GET['id']]);
} else {
    $hasil = ambil($sql . 'p.nomor_pendaftaran = ? AND p.nisn = ?', 'ss', [$_GET['no'] ?? '', $_GET['nisn'] ?? '']);
}
if (!$hasil) {
    http_response_code(404);
    exit('Data pendaftaran tidak ditemukan.');
}
$d = $hasil[0];

$pdf = new FPDF('P', 'mm', 'A4');
$pdf->SetTitle('Bukti Pendaftaran ' . $d['nomor_pendaftaran']);
$pdf->SetMargins(15, 15, 15);
$pdf->AddPage();

$pdf->SetFont('Arial', 'B', 15);
$pdf->Cell(0, 7, strtoupper(NAMA_SEKOLAH), 0, 1, 'C');
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 6, 'PENERIMAAN PESERTA DIDIK BARU (PPDB)', 0, 1, 'C');
$pdf->Cell(0, 6, 'TAHUN AJARAN ' . TAHUN_AJARAN, 0, 1, 'C');
$pdf->SetFont('Arial', '', 9);
$pdf->Cell(0, 5, 'Surabaya, Jawa Timur', 0, 1, 'C');
$pdf->Ln(3);
$pdf->SetLineWidth(0.6);
$pdf->Line(15, $pdf->GetY(), 195, $pdf->GetY());
$pdf->SetLineWidth(0.2);
$pdf->Ln(8);

$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 7, 'BUKTI PENDAFTARAN', 0, 1, 'C');
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 6, 'Nomor: ' . $d['nomor_pendaftaran'], 0, 1, 'C');
$pdf->Ln(6);

$mulaiY = $pdf->GetY();
$baris = [
    'Nama Lengkap'     => $d['nama_lengkap'],
    'NISN'             => $d['nisn'],
    'Jenis Kelamin'    => $d['jenis_kelamin'],
    'Tanggal Lahir'    => tgl_indo($d['tanggal_lahir']),
    'Asal Sekolah'     => $d['asal_sekolah'],
    'Program Keahlian' => $d['jurusan'],
    'Email'            => $d['email'],
    'No. HP'           => $d['no_hp'],
    'Alamat'           => $d['alamat'],
    'Tanggal Daftar'   => tgl_indo($d['created_at']),
];
foreach ($baris as $label => $nilai) {
    $pdf->SetX(15);
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(40, 7, t($label), 0, 0);
    $pdf->Cell(4, 7, ':', 0, 0);
    $pdf->SetFont('Arial', '', 10);
    $pdf->MultiCell(86, 7, t($nilai), 0, 'L');
}

$pdf->Rect(160, $mulaiY, 35, 46);
$berkas = $d['foto'] ? __DIR__ . '/uploads/' . $d['foto'] : '';
if ($berkas && is_file($berkas)) {
    $pdf->Image($berkas, 161, $mulaiY + 1, 33, 44);
} else {
    $pdf->SetXY(160, $mulaiY + 20);
    $pdf->SetFont('Arial', 'I', 9);
    $pdf->Cell(35, 6, 'Pas Foto 3x4', 0, 0, 'C');
}

$pdf->SetY(max($pdf->GetY(), $mulaiY + 48) + 6);
$warna = ['menunggu' => [180, 110, 0], 'terverifikasi' => [20, 130, 60], 'ditolak' => [190, 30, 50]][$d['status']];
$pdf->SetDrawColor(...$warna);
$pdf->SetTextColor(...$warna);
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetLineWidth(0.6);
$pdf->Cell(0, 12, 'STATUS: ' . strtoupper(STATUS_LABEL[$d['status']]), 1, 1, 'C');
$pdf->SetDrawColor(0);
$pdf->SetTextColor(0);
$pdf->SetLineWidth(0.2);

$pdf->Ln(10);
$pdf->SetFont('Arial', '', 10);
$pdf->SetX(125);
$pdf->Cell(70, 6, 'Surabaya, ' . tgl_indo(date('Y-m-d')), 0, 1, 'C');
$pdf->SetX(125);
$pdf->Cell(70, 6, 'Panitia PPDB', 0, 1, 'C');
$pdf->Ln(20);
$pdf->SetX(125);
$pdf->Cell(70, 6, '(.............................)', 0, 1, 'C');

$pdf->SetY(-25);
$pdf->SetFont('Arial', 'I', 8);
$pdf->MultiCell(0, 4, 'Bukti ini dicetak otomatis oleh sistem PPDB. Bawa dokumen ini saat daftar ulang bila status pendaftaran Terverifikasi.', 0, 'C');

$pdf->Output('I', 'Bukti_' . $d['nomor_pendaftaran'] . '.pdf');
