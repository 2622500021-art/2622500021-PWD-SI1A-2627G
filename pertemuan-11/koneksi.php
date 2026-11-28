<?php
// Konfigurasi kkoneksi ke basis data MySQL
$host = "localhost";
$user = "root";
$password = "";
$database = "db_pwd_2622500021";

// Membuat koneksi PHP dengan MySQL dengan menggunakan MySQLi
mysqli_report(MYSQLI_REPORT_OFF);
$koneksi = mysqli_connect($host, $user, $password, $database);

// Memeriksa keberhasilan koneksi
if (!$koneksi) {
    die("Koneksi ke basis data gagal");
}

</?php
#dimatian pada P11
#session_start();

require_once("fungsi.php"); #Pengugunaan require_once() memastikan berkas tersebut tersedia dan tidak dimuat berulangkali.
#P11
require_once("koneksi.php");