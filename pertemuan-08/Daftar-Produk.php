<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Daftar Produk - Liris Mart</title>
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <header>
      <img src="image/logo.jpeg" alt="Logo Liris Mart" class="logo" />
      <div class="info-toko">
        <h1>Liris Mart</h1>
        <p>Toko Kebutuhan Sehari-hari</p>
      </div>
    </header>

    <div class="wrapper">
      <nav>
        <h3>Menu</h3>
        <ul>
          <li><a href="index.html">Beranda</a></li>
          <li><a href="profil.toko.html">Profil Toko</a></li>
          <li><a href="registrasi.html">Registrasi</a></li>
          <li><a href="daftar-produk.html" class="aktif">Daftar Produk</a></li>
          <li><a href="kontak.html">Kontak</a></li>
        </ul>
      </nav>

      <main>
        <h2>Daftar Produk Kami</h2>
        <p>Berikut produk yang tersedia di Liris Mart:</p>

        <div class="produk-grid">
          <div class="produk-card">
            <img
              src="image/beras.webp"
              alt="Beras Premium"
              class="produk-img"
            />
            <div class="produk-nama">Beras Premium 5kg</div>
            <div class="produk-harga">Rp 85.000</div>
          </div>
          <div class="produk-card">
            <img
              src="image/minyak.jpg"
              alt="Minyak Goreng"
              class="produk-img"
            />
            <div class="produk-nama">Minyak Goreng 1L</div>
            <div class="produk-harga">Rp 20.000</div>
          </div>

          <div class="produk-card">
            <img src="image/telur.webp" alt="Telur Ayam" class="produk-img" />
            <div class="produk-nama">Telur Ayam 1kg</div>
            <div class="produk-harga">Rp 28.000</div>
          </div>

          <div class="produk-card">
            <img src="image/gula.webp" alt="Gula Pasir" class="produk-img" />
            <div class="produk-nama">Gula Pasir 1kg</div>
            <div class="produk-harga">Rp 14.000</div>
          </div>

          <div class="produk-card">
            <img src="image/gandum.jpeg" alt="Gandum" class="produk-img" />
            <div class="produk-nama">Gandum Segitiga 1kg</div>
            <div class="produk-harga">Rp 13.000</div>
          </div>
        </div>
      </main>
    </div>

    <footer>
      <p>&copy; 2026 Liris Mart. Semua Hak Dilindungi.</p>
    </footer>
  </body>
</html>
