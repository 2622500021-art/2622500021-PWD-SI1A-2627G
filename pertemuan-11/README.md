# Pertemuan-11

Nama: Liristiari
NIM: 2622500021
Kelas: SI-1A
MataKuliah: Pemrogramman Web Dasar

Pada P11 ini, saya belajar bagaimana cara menghubungkan aplikasi PHP dengan basis data MySQL menggunakan ekstensi MySQLi, mengambil data dari tabel kontak dengan perintah SELECT, lalu menampilkannya di halaman weeb. Saya juga belajar menangani kondisi ketika koneksi gagal dan ketika tabel belum memiliki data

- Tahap Persiapan dan verifikasi Artefak

1. Menyalin seluruh berkas folder pertemuan-10 ke folder pertemuan-111
2. Membuka laragon dan menyalakan layanan Apache dan MySQL
3. Membuka halaman aplikasi di pramban untuk memastikan P10 msih berjalan dengan baik
4. Membuka phpMyAdmin guna memeriksa ketersediaan basis data dan tabel tbl_kontak_2622500021
   Perintah Git:
   git add .
   git commit -m "menyalin artefak pertemuan-10 ke pertemuan-11 sebagai baseline"
   git push

- Tahap Membuat Berkas Koneksi

1. Membuat berkas baru bernama koneksi.php
   Perintah Git:
   git add .
   git commit -m "membuat berkas koneksi PHP-MySQL P11"
   git push
2. Menuliskan parameter koneksi:

- Host: localhost
- User: root
- Password: Tidak ada
- Database: db_pwd_2622500021
  Perintah Git:
  git add .
  git commit -m "menentukan parameter koneksi basis data P11"
  git push

3. Menambahkan kode koneksi:
   mysqli_report(MYSQLI_REPORT_OFF);
   $koneksi = mysqli_connect($host, $user, $password, $database);
if (!$koneksi) {
   die("Koneksi ke basis data gagal.");
   }
   Perintah Git:
   git add .
   git commit -m "mengatur pelaporan kesalahan MySQLi P11"
   git push

git add .
git commit -m "mengimplementasikan koneksi PHP-MySQL menggunakan MySQLi"
git push

4. Membuat berkas uji coba uji_koneksi.php untuk memverifikasi koneksi berhasil

5. Setelah berhasil, menghapus berkas uji coba terrsebut
   Perintah Git:
   git add .
   git commit -m "menguji koneksi dari PHP ke MySQL dengan file sementara Bernama uji_koneksi.php "
   git push

- Tahap Mengintegrasikan Koneksi ke Halaman Utama

1. Membuka berkas index.php
2. Menambah pemanggilan berkas koneksi setelah fungsi.php:
   require_once("fungsi.php");
   require_once("koneksi.php");
   Perintah Git:
   git add .
   git commit -m "menyiapkan pemuatan berkas koneksi pada P11"
   git push

git add .
git commit -m "mengintegrasikan berkas koneksi pada index P11"
git push

3. Mematikan sementara session_start() karena tidak digunakan pada P11
4. Membuka halaman utama di peramban untuk memastikan tidak ada pesan error koneksi
   Perintah Git:
   git add .
   git commit -m "memeriksa alur ketersediaan koneksi pada index P11"
   git push

git add .
git commit -m "menguji integrasi koneksi PHP-MySQL pada index P11"
git push

- Tahap Mengambil Data dengan Kueri SELECT

1.  Menuliskan kueri SELECT untuk mengambil semua data dari tabel kontak
    $sql = "SELECT * FROM tbl_kontak_2622500021";
$hasil = mysqli_query($koneksi, $sql);

2.  Memeriksa keberhasilan kueri:
    if (!$hasil) {
    die("Kueri SELECT gagal dijalankan.");
    }
    Perintah Git:
    git add .
    git commit -m "menambahkan pemeriksaan kegagalan kueri SELECT"
    git push
3.  Mengambil hasil kueri ke dalam larik sosiatif
    $dataKontak = [];
while ($baris = mysqli_fetch_assoc($hasil)) {
    $dataKontak[] = $baris;
    }
    Perintah Git:
    git add .
    git commit -m "mengambil hasil SELECT menggunakan mysqli_fetch_assoc"
    git push

4.  Sementara menambahkan var_dump($dataKontak)untuk memeriksa struktur data, lalu memberi komentar setelah selesai
// P11: Pengujian sementara hasil pengambilan data. 
echo "<pre>"; 
var_dump($dataKontak);
    echo "</pre>";
    Perintah Git:
    git add .
    git commit -m "memeriksa hasil pengambilan data kontak"
    git push origin master - Tahap Menampilkan Data di Halaman Web 1. Mencari bagian yang sebelumnya menampilkan data dari sesi/formulir 2. Menggantinya dengan struktur tampilan dari basis data:
    <?php if (count($dataKontak) > 0): ?>
    <?php foreach ($dataKontak as $data): ?>
    <p><strong>ID:</strong> <?= bersihkan($data["id"]); ?></p>
    <p><strong>Nama:</strong> <?= bersihkan($data["nama"]); ?></p>
    <p><strong>Email:</strong> <?= bersihkan($data["email"]); ?></p>
    <p><strong>Semester:</strong> <?= bersihkan($data["semester"]); ?></p>
    <p><strong>Tanggal:</strong> <?= bersihkan($data["tanggal"]); ?></p>
    <p><strong>Jenis Pesan:</strong> <?= bersihkan($data["jenis_pesan"]); ?></p>
    <p><strong>Minat:</strong> <?= bersihkan($data["minat"]); ?></p>
    <p><strong>Prodi:</strong> <?= bersihkan($data["prodi"]); ?></p>
    <p><strong>Pesan:</strong> <?= nl2br(bersihkan($data["pesan"])); ?></p>
    <?php endforeach; ?>
    <?php else: ?>
    <p>Belum ada data kontak yang tersimpan.</p>
    <?php endif; ?>

5.  Menggunakan fungsi bersihkan() untuk mengamankan setiap nilai yang ditampilkan
6.  Menguji kondisi data kosong dengan mengosongkan tabel sementara di phpMyAdmin
    Perintah Git:
    git add .
    git commit -m "Menampilkan data kontak dari basis data"
    git push origin master

- Tahapan Mengekspor Basis Data dan Dokumentasi
  1.  Membuka phpMyAdmin dan memilih basis data yang digunakan
  2.  Klik tab export - pilih metode quick - format SQL - klik export
  3.  Menyimpan berkas hasil export db_pwd_2622500021.sql ke dalam foldder pertemuan-11
  4.  Memperbarui berkas README.md dengan seluruh tahapan dan hasil pengujian
      Perintah Git:
      git add .
      git commit -m "Menambahkan ekspor basis data praktikum"
      git push

### kendala

1. Pesan sukses/error hilang saat halaman dimuat ulang Session belum dihapus setelah ditampilkan sekali
   Solusi: Gunakan  unset($\_SESSION["form_errors"], $\_SESSION["old_input"], $\_SESSION["status_validasi"])  setelah menampilkan pesan
