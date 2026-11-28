# Pertemuan-02

Pada pertemuan-02, saya belajar cara melihat kerja peramban, belajar emmet dan struktur halaman, dan membuat halaman profil saya
Cara melihat kerja peramban, yakni:
Saya membuat dua berkas HTML-satu ditulis lengkap. Lalu saya buka di peramban dan periksa strukturnya lewat fitur Inspect Element. Ternyata peramban tetap bisa menampilkan halaman meskipun kodenya belum dituliskan lengkap. Tapi kode harus tetap ditulis lengkap dan benar agar program bisa berjalan tanpa error
Belajar Emmet & Struktur Halaman
Saya belajar cara mempercepat penulisan kode pakai fitur Emmet di VS Code. Cukup ketik tanda ! lalu tab maka struktur dasar HHTML 5 langsung terbentuk otomatis
Membuat Halaman Profil Saya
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

  <main>
                <section id="home">
                    <h2>Halo!Selamat Datang</h2>
                    <p>Hai teman-teman, perkenalkan nama saya Liristiari. Saya biasa dipanggil Riris.</p>
                    <img src="../Foto.jpeg" alt="Foto Profil Mahasiswa" width="200">
                </section>

                <sectionid="about">
                    <h2>TENTANG SAYA</h2>
                    <article>
                        <h3>Profil Singkat</h3>
                        <p>Saya adalah mahasiswi semester 1 di ISB Atma Luhur. Saya mengambil program studi sistem informasi. Saat ini, saya sedang fokus mendalami pemrograman web dasar untuk fondasi keterampilan di bidang teknologi.</p>

                        <h3>Target Belajar</h3>
                        <ol>
                            <li>Memahami dasar-dasar HTML, CSS, dan Java Script.</li>
                            <li>Memahami cara menambahkan fungsi dan interaksi sederhana ke halaman web.</li>
                            <li>Mampu menyusun halaman web yang rapi dan terstruktur.</li>
                        </ol>

                        <h3>Hobi</h3>
                        <ol>
                            <li>Membaca buku novel</li>
                            <li>Memasak</li>
                        </ol>

                        <h3>Motto Hidup</h3>
                        <p>"Setiap hari adalah kesempatan untuk belajar dan tumbuh."</p>
                    </article>
                </section>

                <section id="contact">
                    <h2>KONTAK</h2>
                    <p>Wa/Telepon: 085758802612</p>
                    <p>Email: 2622500021@mahasiswa.atmaluhur.ac.id</p>
                    <p>Kunjungi <a href="https://github.com/2622500021-art">Profil Github Saya</a></p>
                </section>

  </main>

Adapun struktur simantik pada HTML. Struktur halaman dibangun menggunakan elemen header, nav, main, section, article, dan footer sesuai fungsi kontennya dan menunjukkan maknanya.
Kerangka semantik artefak utama P2:

<header>
<h3>Profil Mahasiswa</h1>t  diperlukan pengelompokkan umum dan tidak terdapat elemen semantik yang lebih tepat.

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
  urutan target belajar atau langkah pengembangan yang ingin dilakukan mahasiswa.

1.                                                  <ol>
                            <li>Memahami dasar-dasar HTML, CSS, dan Java Script.</li>
                            <li>Memahami cara menambahkan fungsi dan interaksi sederhana ke halaman web.</li>
                            <li>Mampu menyusun halaman web yang rapi dan terstruktur.</li>
                        </ol>
2.                                                   <ol>
                            <li>Membaca buku novel</li>
                            <li>Memasak</li>
                        </ol>
