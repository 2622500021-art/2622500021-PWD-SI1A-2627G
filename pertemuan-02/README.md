# Pertemuan-02

Menyiapkan struktur Dasar HTML minimal, sebagai berikut:

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Profil Mahasiswa</title>
</head>
<body>
   <!-- Konten halaman ditulis disini -->
</body>
</html>

Hierarki elemen & indentasi. Elemen yang berada di dalam elemen lain ditulis pada tingkat indentasi yang lebih dalam agar struktur kode mudah dibaca.

Adapun struktur simantik pada HTML. Struktur halaman dibangun menggunakan elemen header, nav, main, section, article, dan footer sesuai fungsi kontennya dan menunjukkan maknanya.
Kerangka semantik artefak utama P2:

<header>
<h3>Profil Mahasiswa</h1>
<nav>...</nav>
</header>

<main>
<section id="home">...</section>
<section id="about">
<article>...</article>
<section id="contact">...</section>
</main>

<footer>...</footer>

Elemen nonsemantik tidak menjelaskan makna konten secara langsung; contoh umum yang digunakan adalah <div> & <span>. Elemen nonsemantik digunakan apabila diperlukan pengelompokkan umum dan tidak terdapat elemen semantik yang lebih tepat.

Untuk menyusun konten halaman menggunakan teks, daftar, tautan, dan gambar.
Daftar terurut dan tidak terurut

- Menggunakan ul untuk dafter tidak terurut dan setiap item menggunakan li
  <nav>
  <ul>
  <li><a href="#home">Beranda</a></li>
  <li><a href="#about">Tentang</a></li>
  <li><a href="#contact">Kontak</a></li>
  </u1>
  </nav>
- Daftar terurut menggunakan ol ketika urutan item memiliki makna. Pada halaman profil ol dapat digunakan untuk menuliskan
  urutan target belajar atau lanngkah pengembangan yang ingin dilakukan mahasiswa.

1.                                       <ol>
                            <li>Memahami dasar-dasar HTML, CSS, dan Java Script.</li>
                            <li>Memahami cara menambahkan fungsi dan interaksi sederhana ke halaman web.</li>
                            <li>Mampu menyusun halaman web yang rapi dan terstruktur.</li>
                        </ol>
2.                                        <ol>
                            <li>Membaca buku novel</li>
                            <li>Memasak</li>
                        </ol>
