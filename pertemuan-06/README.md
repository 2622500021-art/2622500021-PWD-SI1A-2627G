# Pertemuan-06

PHP Dasar dan Pemrograman Sisi Peladen

Nama: Liristiari
NIM: 2622500021
Mata Kuliah: Pemrograman Web Dasar
Tanggal: 3 Desember 2026

Pada pertemuan ke-6 ini, saya belajar cara kerja PHP sebagai bahasa pemrograman sisi peladen, sintaks dasar PHP, variabel, konstanta, tipe data, operator, percabangan, perulangan, serta menerapkannya untuk menghasilkan konten dinamis pada halaman web.

 

## Tahap Persiapan & Verifikasi Artefak

1. Menyalin seluruh berkas dari folder  pertemuan-05  ke folder  pertemuan-06 
2. Mengubah nama berkas utama dari  index.html  menjadi  index.php 
3. Membuka Laragon → menyalakan layanan Apache
4. Membuka halaman di peramban melalui  localhost/.../pertemuan-06/  → memastikan halaman dapat diakses

Perintah Git:

git add .
git commit -m "P06-01: Salin artefak P5 ke P6, ubah index.html menjadi index.php, verifikasi awal"
git push

 

 

## Tahap Mengenal Sintaks Dasar PHP

1. Menyisipkan kode uji PHP di bagian awal  <body>  pada  index.php :
php

<?php echo "PHP berhasil dijalankan."; ?>

 
2. Membuka halaman melalui peramban → memastikan teks muncul
3. Memeriksa kode sumber — kode PHP tidak terlihat, hanya hasilnya
4. Menghapus kode uji setelah berhasil

Perintah Git:

bash

git add .
git commit -m "P06-02: Uji eksekusi PHP, pahami tag pembuka-penutup dan echo"
git push

 

 

## Tahap Variabel, Konstanta & Tipe Data

1. Menambahkan blok PHP di bagian paling atas berkas:
php

<?php
// Variabel
$nim = "2622500021";
$namaMahasiswa = "Liristiari";
$programStudi = "SI";
$tahunAkademik = "2026/2027";
$semester = 2;
$ipk = 3.75;
$statusAktif = true;
$catatanTambahan = null;

// Konstanta
const NAMA_MATA_KULIAH = "Pemrograman Web Dasar";
const PROFIL_GITHUB = "satpamal";
?>

 
2. Memastikan tidak ada pesan error saat halaman dimuat

Perintah Git:

bash

git add .
git commit -m "P06-03: Deklarasi variabel dan konstanta lengkap"
git push

 

 

## Tahap Menampilkan Data Dinamis ke Halaman

1. Di bagian beranda, menampilkan informasi mahasiswa:
php

<p>Halo, saya <strong><?php echo $namaMahasiswa; ?></strong>.
Saya sedang mempelajari matakuliah <strong><?= NAMA_MATA_KULIAH; ?></strong>
pada tahun akademik <?= $tahunAkademik; ?>.</p>
 
2. Menggunakan konstanta untuk tautan GitHub:
php
  
<a target="_blank" href="https://github.com/<?= PROFIL_GITHUB ?>">profil GitHub saya</a>
 
3. Memeriksa — nama, mata kuliah, tahun akademik, dan tautan GitHub tampil dengan benar
 
Perintah Git:
 
bash
  
git add .
git commit -m "P06-04: Tampilkan variabel dan konstanta pada halaman profil"
git push
 
 
 
 ## Tahap Operator Aritmetika, Perbandingan & Logika
 
 
1. Menambahkan perhitungan sisa semester:
php
  
$batasSemester = 8;
$sisaSemester = $batasSemester - $semester;
 
2. Menampilkan hasil di bagian Tentang Saya:
php
  
<p>Sisa semester hingga batas: <?php echo $sisaSemester; ?></p>
 
3. Menambahkan pemeriksaan rentang dan status:
php
  
$semesterValid = $semester >= 1 && $semester <= $batasSemester;
$statusSemester = ($semesterValid && $statusAktif) ? "Sesuai rentang" : "Di luar rentang";
 
4. Menampilkan hasil pemeriksaan:
php
  
<p>Pemeriksaan rentang semester: <?php echo $statusSemester; ?></p>
 
 
Perintah Git:
 
bash
  
git add .
git commit -m "P06-05: Terapkan operator aritmetika, perbandingan, logika, dan ternary"
git push
 
 
 
 
## Tahap Percabangan if-elseif-else & switch-case

1. Menambahkan percabangan untuk keterangan semester:
php

if ($semester < 3) {
    $keteranganSemester = "Semester awal";
} elseif ($semester <= 6) {
$keteranganSemester = "Semester menengah";
} else {
$keteranganSemester = "Semester akhir";
}

 
2. Menambahkan operator ternary untuk nama prodi dan status:
php

$namaProdi = ($programStudi == "SI") ? "Sistem Informasi" : "Teknik Informatika";
$statusTeks = $statusAktif ? "Aktif" : "Tidak aktif";

 
3. Menambahkan struktur switch-case untuk fokus program studi:
php

switch ($programStudi) {
case "SI":
$fokusProgramStudi = "Sistem informasi dan proses bisnis";
break;
case "TI":
$fokusProgramStudi = "Komputasi dan pengembangan perangkat lunak";
break;
default:
$fokusProgramStudi = "Belum ditentukan";
}

 
4. Menampilkan semua hasil di bagian Profil Singkat

Perintah Git:

bash

git add .
git commit -m "P06-06: Terapkan percabangan if-elseif-else, ternary, dan switch-case"
git push

 

 

## Tahap Perulangan for & while

1. Mengganti daftar Target Belajar yang statis menjadi menggunakan perulangan  for :
php

<h3>Target Belajar (Perulangan for)</h3>
<ol>
<?php
for ($i = 1; $i <= 5; $i++) {
    echo "<li>";
    switch ($i) {
        case 1: echo "Memahami sintaks dasar PHP."; break;
        case 2: echo "Menggunakan variabel dan konstanta."; break;
        case 3: echo "Menerapkan operator dan percabangan."; break;
        case 4: echo "Menggunakan perulangan for dan while."; break;
        default: echo "Belum dipetakan."; break;
    }
    echo "</li>";
}
?>
</ol>
 
2. Menambahkan daftar Semester menggunakan perulangan  while :
php
  
<h3>Semester (Perulangan while):</h3>
<?php
$nomorSemester = 1;
while ($nomorSemester <= 3) {
    echo "<li>Semester " . $nomorSemester . "</li>";
    $nomorSemester++;
}
?>
 
 
Perintah Git:
 
bash
  
git add .
git commit -m "P06-07: Terapkan perulangan for untuk target dan while untuk daftar semester"
git push
 
 
 
 
## Tahap Fungsi Bawaan & Penyesuaian Formulir

1. Menampilkan IPK dengan format 2 desimal:
php

<p>IPK: <?php echo number_format($ipk, 2); ?></p>
 
2. Menampilkan catatan tambahan dengan pemeriksaan NULL:
php
  
<p>Catatan tambahan: <?php echo $catatanTambahan === null ? "Belum ada" : $catatanTambahan; ?></p>
 
3. Memperbarui tahun di footer menggunakan fungsi  date() :
php
  
<p>&copy; <?= date("Y") ?> <?php echo $namaMahasiswa; ?> [<?= $nim ?>]</p>
 
4. Menyesuaikan atribut  action  pada formulir menjadi  index.php 
 
Perintah Git:
 
bash
  
git add index.php
git commit -m "P06-08: Tambah fungsi number_format, date(), pemeriksaan NULL, dan sesuaikan atribut formulir"
git push
 
 
 
 
 ## Tahap Pengujian Lengkap & Dokumentasi
 
1. Mengakses halaman melalui  localhost  — semua bagian tampil tanpa error 
2. Memeriksa variabel, konstanta, perhitungan, percabangan, dan perulangan — hasil sesuai 
3. Menguji kondisi alternatif dengan mengubah nilai variabel sementara — logika berfungsi benar 
4. Memperbarui  README.md  dengan seluruh tahapan pengerjaan
 
Perintah Git:
 
bash
  
git add .
git commit -m "P06-09: Lengkapi pengujian dan dokumentasi akhir pertemuan 6"
git push

### Kendala

1. Halaman menampilkan kode PHP mentah, bukan hasil eksekusi Berkas masih bernama  index.html  atau Laragon/Apache belum berjalan
   Solusi: Ubah nama berkas menjadi  index.php  dan pastikan Laragon + Apache sudah berjalan, akses lewat  localhost/...  bukan buka langsung dari folder
2. Galat:  syntax error, unexpected end of file  Lupa menutup tag  ?>  atau kurang kurung kurawal  { }  pada percabangan Solusi: Periksa setiap pasangan  { }  dan pastikan blok kode tertutup dengan benar
