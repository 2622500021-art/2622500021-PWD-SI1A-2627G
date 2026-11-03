<?php
  // Pertemuan-08/index.php
  $nim = "2622500021";
  $nama = "Liristiari";
  $jurusan = "Sistem Informasi";
  $semester = 1;
  $TahunAjaran = "2025/2026";
  $mataKuliah = "Pemrograman Web Dasar";


<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Beranda - Liris Mart</title>
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <header>
      <img src="image/logo.jpeg" alt="Logo Liris Mart" class="logo" />
      <div class="info-toko">
        <h1>Liris Mart</h1>
        <p>Sembako Murah & Bahagia</p>
      </div>
    </header>

    <div class="wrapper">
      <nav>
        <h3>Menu</h3>
        <ul>
          <li><a href="index.html" class="aktif">Beranda</a></li>
          <li><a href="profil.toko.html">Profil Toko</a></li>
          <li><a href="registrasi.php">Registrasi</a></li>
          <li><a href="Daftar-Produk.html">Daftar Produk</a></li>
          <li><a href="Kontak.html">Kontak</a></li>
        </ul>
      </nav>

      <main>
        <h2>Selamat Datang di Liris Mart 🛒</h2>
        <p>
          Selamat berbelanja kebutuhan pokok keluarga dengan harga terjangkau!
        </p>

        <h3>Daftar Harga Produk</h3>
        <table>
          <tr>
            <th>No</th>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Stok</th>
          </tr>
          <tr>
            <td>1</td>
            <td>Beras Premium 5kg</td>
            <td>Rp 85.000</td>
            <td>Tersedia</td>
          </tr>
          <tr>
            <td>2</td>
            <td>Minyak Goreng 1L</td>
            <td>Rp 21.000</td>
            <td>Tersedia</td>
          </tr>
          <tr>
            <td>3</td>
            <td>Telur Ayam 1kg</td>
            <td>Rp 28.000</td>
            <td>Tersedia</td>
          </tr>
          <tr>
            <td>4</td>
            <td>Gula Pasir 1kg</td>
            <td>Rp 15.000</td>
            <td>Tersedia</td>
          </tr>
          <tr>
            <td>5</td>
            <td>Teh Celup 25pcs</td>
            <td>Rp 12.000</td>
            <td>Tersedia</td>
          </tr>
        </table>

        <h3>Informasi Toko</h3>
        <p><strong>Alamat:</strong> Jl. Kartini No.16, Pangkalpinang</p>
        <p><strong>Jam Buka:</strong> Senin–Minggu, 07.00–22.00 WIB</p>
      </main>
    </div>

    <footer>
      <p>&copy; 2622500021_Sembako Liris Mart_S1A_UTS Pemrograman Web Dasar</p>
    </footer>
  </body>
</html>
