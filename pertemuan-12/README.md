# Pertemuan-12

Nama: Liristiari
NIM: 2622500021
Kelas: SI 1A
Mata Kuliah: Pemrogramman Web Dasar

Pada P12, Saya belajar cara menyimpan data formulir ke dalam basis data MySQLi Prepared statement, menerrapkan validasi data, pola Post-Redirect-Get (PRG), pesan notifikasi ssementara (flash message) dan mempertahankan nilai masukan formulir.

- Tahap Persiapan

1. Menyalin seluruh berkas dari folder pertemuan-11 ke folder pertemuan-12
2. Memastikan layanan Laragon berjalan (Apache dan MySQL aktif)
3. Membuka PhpMyAdmin untuk memeriksa ketersediaan halaman web
4. Membuka halaman aplikasi di peramban guna memastikan P11 masih berjalan dengan baik
   Pada, tahap ini saya melakukan Perintah Git:
   git add .
   git commit -m "menyiapkan direktori dan lingkungan pengembangan pertemuan-12"
   git push origin master

   git add .
   git commit -m "memeriksa kesiapan basis data dan tabel kontak P12"
   git push

- Tahap Mengaktifkan session

1. Membuka berkas index.php
2. Menambahkan kode session_start(); di baris paling atas,
   sebelum perintah reequire_onceb dan sebelum keluaran HTML apapun
   git add .
   git commit -m "mengaktifkan session pada halaman utama P12"
   git push origin master

- Tahap Memproses & Memvalidasi Data Formulir

1. Menulis kondisi if ($\_SEREVER["REQUEST_METHOD"]) ==== "POST") agar pemprosesan berjalan saat formulir dikirim
   Perintah Git:
   git add .
   git commit -m "menambahkan pemeriksaan metode POST pada P12"
   git push
2. Mengambil setiap nilai dari $\_POST , membersihkan dengan trim( ) ,dan memastikan tipe datanya berupa teks
   Perintah Git:
   git add .
   git commit -m "mengambil dan menormalisasi data formulir P12"
   git push
3. Memproses pillihan checkbox minat menjadi , lalu menggabungkannya menjadi satu teks dengan implode()
   Perintah Git:
   git add .
   git commit
   m "mengolah dan memvalidasi pilihan checkbox P12"
   git push
4. Menulis aturan validasi untuk setiap kolom
   Misalnya, "Nama harus memiliki panjang antara 3 hingga 50 karakter."
   Perintah Git:
   git add .
   git commit
   m "menerapkan validasi sisi peladen pada formulir P12"
   git push
5. Menyimpan nilai masukkan ke dalam variabel $oldInput untuk dipulihkan jika validasi gagal
6. Jika ada error, simpan pesan keaslahan dan input lama ke dalam $\_SESSION
   Perintah Git:
   git add .
   git commit
   m "menguji validasi dan normalisasi data formulir P12"
   git push

- Tahap Menyimpan Data dengan MysQLi Prepared Statement

1. Menyiapkan kueri INSERT dengan placeholder tanda tanya ? :
2. Menyiapkan statemaent menggunakan mysqli_prepare(koneksi, $sqlInsert)
3. Mengikat nilai ke parameter dengan mysqli_stmt_bind() - tipe datanya ssisssss
   s =String, i =Integer
4. Menjalankan kueri dengan mysqli_stmt_execute($stmt)
   Perintah Git:
   git add .
   git commit
   m "menjalankan kueri INSERT menggunakan MySQLi"
   git push

5. Memeriksa hasil eksekusi-Simpann pesan berhasil atau gagal ke $\_SESSION
6. Menutup statement dengan mysqli_stmt_close($stmt)
   Perintah Git:
   git add .
   git commit
   m "menutup statement setelah proses INSERT P12"
   git push

- Tahap Menerapkan PRG, Flash Message & Old Input

  1.Setelah proses selessai, arahkan kembali ke halaman menggunakan:
  header("Location: index.php#contact");
  exit;

  2.Di bagian atas halaman (Sebelum tampilan formulir), ambil pesan dari session:
  $errors = $\_SESSION["form_errors"] ?? [];
  $statusValidasi = $\_SESSION["status_validasi"] ?? "";
  $oldInput = $\_SESSION["old_input"] ?? [];
  Perintah Git:
  git add .
  git commit
  m "menjalankan kueri INSERT menggunakan MySQLi"
  git push

3. Hapus data session agar pesan hanya tampil satu kali
4. Tampilkan pesan error atau berhasil di atas formulir
5. Isi kembali nilai formulir dengan htmlspecialchars($oldInput["nama"] ?? "", ...)  agar aman dari karakter khusus
   Perintah Git:
   git add .
   git commit
   m "Menerapkan PRG flash message dan old input P12"
   git push

- Tahap Pengujian & Dokumentasi

  1. Menguji formulir dengan data valid - pesan berhasil muncul, data tersimpan di database
  2. Menguji dengan data tidak valid - pesan kesalahan muncul, nilai formulir tetap terisi
  3. Mengecek di phpMyAdmin - data baru bertambah
  4. Mengekspor database ke berkas  db_pwd_2622500021.sql 
  5. Memperbarui berkas  README.md

  ### Kendala

1. Setelah dikirim, halaman masih menampilkan formulir kosong, tidak ada pesan apa pun Lupa menerapkan PRG — tidak ada redirect, atau session belum dijalankan
   Solusi: Tambahkan  session_start()  di paling atas, simpan pesan ke session, lalu  header("Location: ...#contact"); exit;
2. Pesan sukses/error hilang saat halaman dimuat ulang Session belum dihapus setelah ditampilkan sekali
   Solusi: Gunakan  unset($\_SESSION["form_errors"], $\_SESSION["old_input"], $\_SESSION["status_validasi"])  setelah menampilkan pesan
