<?php
require('fpdf.php');
include 'koneksi.php';

$q        = trim($_GET['q'] ?? '');
$prodi    = $_GET['prodi'] ?? '';
$angkatan = $_GET['angkatan'] ?? '';
$unduh    = isset($_GET['unduh']);

$where = []; $types = ''; $vals = [];
if ($q !== '')        { $where[] = '(nama_lengkap LIKE ? OR nim LIKE ?)'; $types .= 'ss'; $vals[] = "%$q%"; $vals[] = "%$q%"; }
if ($prodi !== '')    { $where[] = 'prodi = ?';    $types .= 's'; $vals[] = $prodi; }
if ($angkatan !== '') { $where[] = 'angkatan = ?'; $types .= 'i'; $vals[] = (int)$angkatan; }
$sqlWhere = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$st = mysqli_prepare($connect, "SELECT * FROM mahasiswa $sqlWhere ORDER BY nim");
if ($types !== '') mysqli_stmt_bind_param($st, $types, ...$vals);
mysqli_stmt_execute($st);
$data = mysqli_fetch_all(mysqli_stmt_get_result($st), MYSQLI_ASSOC);

function t($s) { return mb_convert_encoding((string)$s, 'ISO-8859-1', 'UTF-8'); }

$ringkasan = [];
if ($q !== '')        $ringkasan[] = "Pencarian: $q";
if ($prodi !== '')    $ringkasan[] = "Prodi: $prodi";
if ($angkatan !== '') $ringkasan[] = "Angkatan: $angkatan";
$teksFilter = $ringkasan ? implode('  |  ', $ringkasan) : 'Semua data';

class Laporan extends FPDF
{
    public $teksFilter = '';
    public $total = 0;
    public $lebar = [28, 55, 45, 22, 40];

    function Header()
    {
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 7, 'DAFTAR MAHASISWA', 0, 1, 'C');
        $this->SetFont('Arial', '', 9);
        $this->Cell(0, 5, t($this->teksFilter) . '  -  ' . $this->total . ' data', 0, 1, 'C');
        $this->Ln(2);
        $this->Line(10, $this->GetY(), 200, $this->GetY());
        $this->Ln(4);

        $this->SetFont('Arial', 'B', 10);
        $this->SetFillColor(230, 232, 245);
        foreach (['NIM', 'NAMA', 'PROGRAM STUDI', 'ANGKATAN', 'NO HP'] as $i => $h) {
            $this->Cell($this->lebar[$i], 7, $h, 1, 0, 'L', true);
        }
        $this->Ln();
    }

    function Footer()
    {
        $this->SetY(-12);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 6, 'Halaman ' . $this->PageNo() . ' dari {nb}', 0, 0, 'C');
    }
}

$pdf = new Laporan('P', 'mm', 'A4');
$pdf->teksFilter = $teksFilter;
$pdf->total = count($data);
$pdf->AliasNbPages();
$pdf->SetTitle('Daftar Mahasiswa');
$pdf->AddPage();
$pdf->SetFont('Arial', '', 10);

if (!$data) {
    $pdf->Cell(array_sum($pdf->lebar), 10, 'Data tidak ditemukan.', 1, 1, 'C');
}
foreach ($data as $i => $r) {
    $pdf->SetFillColor(247, 248, 252);
    $fill = $i % 2 === 1;
    $pdf->Cell($pdf->lebar[0], 7, t($r['nim']), 1, 0, 'L', $fill);
    $pdf->Cell($pdf->lebar[1], 7, t($r['nama_lengkap']), 1, 0, 'L', $fill);
    $pdf->Cell($pdf->lebar[2], 7, t($r['prodi']), 1, 0, 'L', $fill);
    $pdf->Cell($pdf->lebar[3], 7, t($r['angkatan']), 1, 0, 'L', $fill);
    $pdf->Cell($pdf->lebar[4], 7, t($r['no_hp']), 1, 1, 'L', $fill);
}

$pdf->Output($unduh ? 'D' : 'I', 'daftar_mahasiswa.pdf');
