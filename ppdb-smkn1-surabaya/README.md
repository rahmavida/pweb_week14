# PPDB Online SMK Negeri 1 Surabaya

Aplikasi web pendaftaran peserta didik baru (PPDB) dengan laporan PDF. Dibuat dengan PHP, MySQL, dan FPDF.

## Fitur

**Calon siswa**
- Formulir pendaftaran dengan validasi dan unggah pas foto (JPG/PNG, maks. 2 MB)
- Nomor pendaftaran otomatis (`PPDB-2026-0001`)
- Cek status pendaftaran memakai nomor pendaftaran dan NISN
- Cetak bukti pendaftaran PDF (A4 portrait) lengkap dengan logo, pas foto, status, dan kolom tanda tangan

**Staf (admin, pengurus, pegawai)**
- Login dengan password ter-hash dan akses berdasarkan peran
- Dasbor dengan statistik, filter (nama/NISN/nomor, jurusan, status), dan paginasi
- Verifikasi atau tolak pendaftaran (admin dan pengurus)
- Okupansi kuota tiap jurusan
- Laporan rekapitulasi PDF (A4 landscape) yang mengikuti filter, berisi nama pencetak dan nomor halaman
- Cetak bukti pendaftaran milik pendaftar mana pun

**Keamanan**
- Prepared statement di semua query
- Token CSRF pada formulir
- Validasi tipe file unggahan dan nama file acak
- Eksekusi PHP di folder `uploads/` diblokir lewat `.htaccess`

## Struktur Berkas

```
ppdb-smkn1-surabaya/
├── index.php           beranda dan daftar jurusan
├── daftar.php          formulir pendaftaran
├── cek_status.php      cek status dan tautan cetak bukti
├── cetak_bukti.php     PDF bukti pendaftaran
├── login.php           login staf
├── logout.php          keluar
├── dashboard.php       dasbor staf
├── ubah_status.php     verifikasi / tolak pendaftaran
├── cetak_laporan.php   PDF rekapitulasi
├── fungsi.php          fungsi bantu, sesi, CSRF, hak akses
├── koneksi.php         koneksi database
├── header.php          kepala halaman
├── footer.php          kaki halaman
├── style.css           tampilan
├── database.sql        database, tabel, dan data contoh
├── fpdf.php + font/    library FPDF
├── assets/logo.png     logo sekolah (ganti dengan logo asli)
└── uploads/            pas foto pendaftar
```

## Cara Menjalankan

1. Salin folder ke `C:\xampp\htdocs\ppdb-smkn1-surabaya`.
2. Jalankan Apache dan MySQL di XAMPP.
3. Buka phpMyAdmin, pilih tab Import, lalu impor `database.sql`. Database `db_ppdb_smkn1sby` dibuat otomatis.
4. Sesuaikan akses database di `koneksi.php` bila perlu.
5. Buka `http://localhost/ppdb-smkn1-surabaya/`.

## Akun Staf Contoh

| Username | Password | Peran |
|---|---|---|
| admin | admin123 | admin |
| pengurus | pengurus123 | pengurus |
| pegawai | pegawai123 | pegawai (hanya melihat dan mencetak) |

Ganti password ini sebelum dipakai di luar latihan.

## Tangkapan Layar

Tambahkan gambar di folder `screenshots/` lalu tautkan di sini.

![Dasbor](screenshots/dasbor.png)
![Bukti pendaftaran](screenshots/bukti-pendaftaran.png)

## Catatan

Seluruh data pada `database.sql` fiktif dan hanya untuk latihan. FPDF memakai lisensi bebas pakai, lihat [fpdf.org](https://www.fpdf.org/).
