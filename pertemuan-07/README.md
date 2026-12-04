# Pertemuan-07

Nama: Liristiari
Kelas: SI-1A
NIM: 2622500021

- Tahap Persiapan dan Verifikasi Artefak

1. Menyalin seluruh berkas dari folder pertemuan-06 ke folder pertemuan-07
2. Memeriksa berkas utama: index.php, script.js, style.css, dan folder img
3. Membuka Laragon untuk menjalankan layanan Apache
   git add .
   git commit -m "menguji http://localhost/pwd/0344300002-PWD-TI1A-2627O/pertemuan-07/ dengan hasil
   sama dengan http://localhost/pwd/0344300002-PWD-TI1A-2627O/pertemuan-06/"
   git push 4. Mengakses halaman melalui localhost untuk memastikan P6 berjalan dengan baik 5. Memeriksa elemen formulir dan penanganan event submit di JavaScript
   Perintah Git:
   git add .
   git commit -m "salin artefak P6 ke direktori P7 dan verifikasi awal berjalan"
   git push

- Tahap Mengenal Metode GET

1. Membuka index.php untuk memeriksa atribut method="get" pada tag <form>
2. Menambahkan kode PHP di bagian atas halaman untuk membaca parameter URL:
   php
   if (isset($_GET['nama'])) {
    $nama = $_GET['nama'];
    echo "Nama yang diterima: " . htmlspecialchars($nama, ENT_QUOTES, 'UTF-8');
   }
   Perintah Git:
   git add .
   git commit -m "mempelajari penggunaan parameter GET"
   git push
3. Menguji secara langsung melalui URL:
   localhost/.../pertemuan-07/?nama=Liristiari
4. Mengamati perubahan URL setelah tombol kirim ditekan
5. Menyimpan salinan demonstrasi GET sebagai indexGet.php
   Perintah Git:
   git add .
   git commit
   m "mempraktikkan pengiriman formulir GET"
   git push
   git add .
   git commit
   m "menyimpan demonstrasi formulir GET"
   git push

- Tahap Mengubah ke Metode POST

1. Mengubah atribut pada formulir utama
<form id="contactForm" action="index.php" method="post" novalidate>
2. Mengubah kode penerimaan data dari $\_GET menjadi $\_POST
3. Mengubah nama checkbox agar dapat menerima banyak pilihan:
   Dari: name="minat" Menjadi name="minat[]"
4. Menyesuaikan selector JavaScript agar mendukung kedua formulir
   const topikDipilih = document.querySelectorAll(
   'input[name="minat"]:checked, input[name="minat[]"]:checked'
   );
5. Menguji Pengiriman-data tidak lagi muncul URL
   Perintah Git:
   git add .
   git commit -m "mengubah formulir utama menjadi POST"
   git push

   git add .
   git commit -m "menyesuaikan pembacaan input dan validasi formulir"
   git push

- Tahap Normalisasi & Validasi Sisi Peladen

1. Normalisasi data dengan tambahkan trim() untuk membersihkan spasi:
   $nama = trim((string) ($\_POST['nama'] ?? ''));
   $email = trim((string) ($\_POST['email'] ?? ''));
   // ... kolom lainnya
2. Validasi kelengkapan-periksa apakah kolom wajib sidah diisi
3. Validasi format & tipe data

- Semester: angka 1–14 menggunakan  filter_var(FILTER_VALIDATE_INT) 

- Email: format valid menggunakan  filter_var(FILTER_VALIDATE_EMAIL)

4. validasi nilai pilihan-pastikan nilai sesuai daftar yang diizinkan menggunakan in_array()
5. Menyusun pesan kesalahan ke dalam variabel $pesanKesalahan
   Perintah Git:
   git add .
   git commit -m "menampilkan pesan kesalahan validasi PHP"
   git push

- Tahap Menampilkan Pesan Kesalahan & Data yang Diterima

1. Menampilkan pesan kesalahan tepat setelah judul Kontak:
      <?php if ($pesanKesalahan !== ''): ?>
      <p class="form-feedback-error">
          <?= htmlspecialchars($pesanKesalahan, ENT_QUOTES, 'UTF-8') ?>
      </p>
      <?php endif; ?>
   2. Menambahkan bagian "Data yang Diterima Peladen" setelah formulir ditutup

3. Menggunakan  htmlspecialchars()  pada setiap nilai yang ditampilkan untuk mencegah injeksi HTML

4. Menguji: kosongkan kolom → pesan muncul ; isi lengkap maka data ditampilkan
Perintah Git:
git add index.php
git commit -m "P07-05: Tampilkan pesan kesalahan dan data yang diterima peladen dengan aman"
git push

- Tahap Menerapkan Session & Pola PRG
  1. Menambahkan  session_start();  di baris paling atas berkas
  2. Setelah proses validasi selesai, simpan data ke session lalu alihkan halaman:
  php

if ($\_SERVER['REQUEST_METHOD'] === 'POST') {
$\_SESSION['pesanKesalahan'] = $pesanKesalahan;
$\_SESSION['nama'] = $nama;
$\_SESSION['email'] = $email;
// ... simpan kolom lainnya
header('Location: index.php');
exit;
}

 
3. Membaca data dari session setelah pengalihan:
php

$pesanKesalahan = $_SESSION['pesanKesalahan'] ?? '';
$nama = $_SESSION['nama'] ?? '';
// ... baca kolom lainnya
unset($\_SESSION['pesanKesalahan']); // hapus setelah ditampilkan

 
4. Mengubah kondisi tampilan data dari  $_SERVER['REQUEST_METHOD'] === 'POST'  menjadi  !empty($nama) 
5. Pengujian PRG: Kirim formulir → halaman beralih ke GET → muat ulang → tidak ada peringatan "Kirim ulang formulir" ✅

Perintah Git:
git add index.php
git commit -m "P07-06: Terapkan session dan pola Post-Redirect-Get"
git push

 - Tahap Pengujian Lengkap & Dokumentasi
1.  Formulir kosong → muncul pesan kesalahan
2.  Email tidak valid → pesan format email muncul
3.  Semester 0 atau 15 → pesan rentang semester muncul
4.  Tidak memilih minat → pesan wajib pilih muncul
5.  Data lengkap & valid → pesan sukses, data ditampilkan
6.  Muat ulang halaman setelah kirim → tidak ada peringatan kirim ulang
7.  Nilai formulir tetap terisi kembali jika ada kesalahan
8. Memperbarui  README.md  dengan seluruh tahapan

Perintah Git:

bash

git add .
git commit -m "P07-07: Pengujian lengkap, dokumentasi akhir P7"
git push

 

### Kendala

1. Data tidak diterima / galat  Undefined array key "nama"  saat pakai  $_GET  atau  $\_POST  Lupa menambahkan atribut  name  pada elemen input, atau nama tidak persis sama

Solusi: Tambahkan atribut  name  pada setiap input yang dikirim; pastikan penulisan sama persis saat dipanggil di PHP

2. Pesan error muncul di halaman setelah halaman dimuat ulang/dikirim ulang Belum menerapkan pola PRG — browser menanyakan "Kirim ulang formulir?" saat dimuat ulang

Solusi: Terapkan  session_start() , simpan pesan ke  $\_SESSION , lalu  header("Location: ...")  dan hapus pesan setelah ditampilkan sekali
