<?php
$connect = mysqli_connect("localhost", "root", "", "db_ppdb_smkn1sby");

if (!$connect) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

mysqli_set_charset($connect, "utf8mb4");
