<?php
// Konfigurasi kkoneksi ke basis data MySQL
$host = "localhost";
$user = "root";
$password = "";
$database = "db_pwd_nim";

// Membuat koneksi PHP dengan MySQL dengan menggunakan MySQLi
mysqli report(MYSQLI_REPORT_OFF);
$koneksi = mysqli connect ($host, $user, $password, $database);

// Memeriksa keberhasilan koneksi
if (!$koneksi) {
    . die("Koneksi ke basis data gagl");
}