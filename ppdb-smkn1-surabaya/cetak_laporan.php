<?php
require_once __DIR__ . '/fpdf.php';
require_once __DIR__ . '/fungsi.php';

$akun = wajib_peran(['admin', 'pengurus', 'pegawai']);

$q = trim($_GET['q'] ?? '');
$jurusan = $_GET['jurusan'] ?? '';
$status = isset(STATUS_LABEL[$_GET['status'] ?? '']) ? $_GET['status'] : '';
$unduh = isset($_GET['unduh']);

$where = []; $types = ''; $vals = [];
if ($q !== '') {
    $where[] = '(p.nama_lengkap LIKE ? OR p.nisn LIKE ? OR p.nomor_pendaftaran LIKE ?)';
    $types .= 'sss';
    array_push($vals, "%$q%", "%$q%", "%$q%");
}
if ($jurusan !== '') { $where[] = 'p.jurusan_id = ?'; $types .= 'i'; $vals[] = (int)$jurusan; }
if ($status !== '')  { $where[] = 'p.status = ?';     $types .= 's'; $vals[] = $status; }
$sqlWhere = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$data = ambil("SELECT p.*, j.kode FROM pendaftar p JOIN jurusan j ON j.id = p.jurusan_id
               $sqlWhere ORDER BY p.nomor_pendaftaran", $types, $vals);

$ringkas = [];
if ($q !== '') $ringkas[] = "Pencarian: $q";
if ($jurusan !== '') {
    $kode = ambil('SELECT kode FROM jurusan WHERE id = ?', 'i', [(int)$jurusan])[0]['kode'] ?? '-';
    $ringkas[] = "Jurusan: $kode";
}
if ($status !== '') $ringkas[] = 'Status: ' . STATUS_LABEL[$status];

class Laporan extends FPDF
{
    public $info = '';
    public $total = 0;
    public $pencetak = '';
    public $lebar = [10, 38, 64, 30, 24, 34, 36, 40];

    function Header()
    {
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 6, 'LAPORAN REKAPITULASI PENDAFTARAN PESERTA DIDIK BARU', 0, 1, 'C');
        $this->SetFont('Arial', 'B', 11);
        $this->Cell(0, 6, strtoupper(NAMA_SEKOLAH) . ' - TAHUN AJARAN ' . TAHUN_AJARAN, 0, 1, 'C');
        $this->SetFont('Arial', '', 9);
        $this->Cell(0, 5, t($this->info) . '  |  ' . $this->total . ' data', 0, 1, 'C');
        $this->Ln(4);
        $this->Line(10, $this->GetY(), 287, $this->GetY());
        $this->Ln(3);

        $this->SetFont('Arial', 'B', 10);
        $this->SetFillColor(230, 232, 245);
        foreach (['No', 'No. Pendaftaran', 'Nama Lengkap', 'NISN', 'Jurusan', 'No. HP', 'Status', 'Tanggal Daftar'] as $i => $h) {
            $this->Cell($this->lebar[$i], 8, $h, 1, 0, 'C', true);
        }
        $this->Ln();
    }

    function Footer()
    {
        $this->SetY(-12);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(180, 6, t('Dicetak oleh: ' . $this->pencetak), 0, 0, 'L');
        $this->Cell(0, 6, 'Halaman ' . $this->PageNo() . ' dari {nb}', 0, 0, 'R');
    }
}

$pdf = new Laporan('L', 'mm', 'A4');
$pdf->info = $ringkas ? implode('  |  ', $ringkas) : 'Semua data';
$pdf->total = count($data);
$pdf->pencetak = $akun['nama_lengkap'] . ' (' . label_peran($akun['role']) . ') - ' . date('d-m-Y H:i');
$pdf->SetTitle('Rekapitulasi Pendaftaran');
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 10);

if (!$data) {
    $pdf->Cell(array_sum($pdf->lebar), 10, 'Data tidak ditemukan.', 1, 1, 'C');
}

$hitung = ['menunggu' => 0, 'terverifikasi' => 0, 'ditolak' => 0];
foreach ($data as $i => $r) {
    $hitung[$r['status']]++;
    $isi = [(string)($i + 1), $r['nomor_pendaftaran'], $r['nama_lengkap'], $r['nisn'], $r['kode'],
            $r['no_hp'], STATUS_LABEL[$r['status']], date('d-m-Y H:i', strtotime($r['created_at']))];
    $rata = ['C', 'C', 'L', 'C', 'C', 'C', 'C', 'C'];
    foreach ($isi as $k => $nilai) {
        $pdf->Cell($pdf->lebar[$k], 7, t($nilai), 1, 0, $rata[$k]);
    }
    $pdf->Ln();
}

$pdf->Ln(4);
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(0, 6, sprintf('Ringkasan: Menunggu %d  |  Terverifikasi %d  |  Ditolak %d  |  Total %d',
    $hitung['menunggu'], $hitung['terverifikasi'], $hitung['ditolak'], count($data)), 0, 1, 'L');

$pdf->Output($unduh ? 'D' : 'I', 'Laporan_PPDB_SMKN1Surabaya.pdf');
