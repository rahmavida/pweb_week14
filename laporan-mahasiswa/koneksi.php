<?php
$connect = mysqli_connect("localhost", "root", "", "laporan_mahasiswa");

if (!$connect) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
