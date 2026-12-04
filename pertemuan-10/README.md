# Pertemuan-10

Nama: Liristiari
NIM: 2622500021
Kelas: SI-1A
MataKuliah: Pemrogramman Web Dasar

- Tahap Persiapan & Verifikasi Artefak

1. Menyalin seluruh berkas dari folder pertemuan-09 ke folder pertemuan-10
2. Membuka Laragon untuk menyalakan layanan Apache dan MySQL
3. Membuka halaman aplikasi di peramban untuk memastikan P7 masih berjalan dengan baik
4. Memeriksa struktur halaman direktori aplikasi P10
   Perintah Git:
   git add .
   git commit -m "Menyalin artefak P7 ke direktori P10"
   git push

- Tahap Analisis Kebutuhan Data Formulir

1. Membuka berkas index.php untuk memeriksa elemen formulir kontak
2. Mengidentifikasi 8 data yang dikirimkan formulir:

- Nama Lengkap

- Email

- Semester

- Tanggal Kunjungan

- Jenis Pesan

- Topik yang Diminati

- Program Studi

- Pesan
  Perintah Git:
  git add .
  git commit -m "mengidentifikasi kebutuhan data formulir kontak P10"
  git push

3. Menentukan cara menyimpan pilihan checkbox: disimpan dalam satu kolom sebagai teks yang dipisahkan koma, contoh: HTML, CSS
   Perintah Git:
   git add .
   git commit -m "menentukan data formulir yang akan disimpan ke basis data"
   git push

- Tahap Merancang Struktur Tabel MySQl

1. Menentukan nama basis data
   db_pwd_2622500021
2. Menentukan nama tabel
   tbl_kontak_2622500021
3. Menentukan 9 atribut
   Perintah Git:
   git add .
   git commit -m "memeriksa rancangan akhir struktur tabel kontak"
   git push

- Tahap Membuat Basis Data dan Tabel di phpMyAdmin

1. Membuka phpMyAdmin melalui laragon
2. Membuat basis data baru
   Klik menu Databases
   Nama: db_pwd_262250021
   Collation:  utf8mb4_general_ci 
   Klik Create
3. Membuat tabel:

- Pilih basis data yang baru dibuat
- Nama tabel:  tbl_kontak_2622500021 
- Jumlah kolom: 9
- Klik Create

4. Mengisi struktur tabel sesuai rancangan pada tahap sebelumnya
5. Mengatur atribut id sebagai primary key dan mengaktifkan AUTO_INCREMENT
6. Klik Save lalu memeriksa hasil di tab structure
   Perintah Git:
   git add .
   git commit -m "P10-04: Buat basis data dan tabel melalui phpMyAdmin, dokumentasi struktur"
   git push

- Tahap Memasukkan & Memeriksa Data Awal

1. Memasukkan data pertama melalui tab insert

- nama : Liristiari
-  email : 2622500021@mahasiswaa.atmaluhur.ac.id
-  semester : 2
-  tanggal : 2026-11-15
-  jenis_pesan : saran
-  minat : HTML, CSS
-  prodi : SI
-  pesan : rajin-rajin lah belajar, jangan sampai menyesal di kemudian hari

2. Mengosongkan kolom id, nilainya dibuat otomatis
3. Klik Go untuk memeriksa hasil melalui tab Browser
4. Memasukkan data kedua sebagai latihan
5. Memveerifikasi: nilai id bertambah otomatis, semua data tersimpan sesuai yang diinput
   Perintah Git:
   git add .
   git commit -m "memasukkan data awal ke tabel kontak"
   git push
   git add .
   git commit -m "memasukkan data awal ke tabel kontak"
   git push
   git add .
   git commit -m "memeriksa data awal pada tabel kontak"
   git push 6. Memeriksa kesesuaian dan tidak kesesuaiaan data

- Tahap Mengekspor Basis Data ke Berkas SQL

1. Memillih basis data db_pwd_2622500021 di phpMyAdmin
2. Klik tab Export
3. Pengaturan:
   Export method: Quick
   Format: SQL 4. klik Export: berkas otomatis terunduh 5. Menyimpan berkas sebagai db_pwd_2622500021.sql ke dalam folder pertemuan-10 6. Memeriksa isi berks SQL dengan Vs Code untuk memastikan ada perintah CREATE TABLE dan INSERT INTO
   Perintah Git:
   git add .
   git commit -m "mengekspor basis data ke berkas SQL"
   git push
   git add .
   git commit -m "mengekspor basis data ke berkas SQL"
   git push

### Kendala

1. phpMyAdmin tidak bisa dibuka / halaman tidak ditemukan Layanan MySQL belum berjalan di Laragon, atau alamat yang diketik salah
   Solusi: Buka Laragon → klik Start All → pastikan tombol Database di Laragon bisa diklik untuk membuka phpMyAdmin
   2. Bingung membedakan data formulir kontak dengan data profil Semua teks di halaman terlihat seperti "data", padahal hanya yang dikirim dari  <form>  yang perlu disimpan
      Solusi: Periksa atribut  name  di dalam tag  <form>  — hanya itu yang menjadi data yang dikirim dan perlu disimpan
