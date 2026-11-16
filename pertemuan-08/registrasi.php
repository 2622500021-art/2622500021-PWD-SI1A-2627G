<?php
// Inisialisasi variabel
$pesan = "";
$nama = $email = $telepon = $alamat = "";

// Memproses data jika form dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil dan amankan data dari formulir
    $nama = htmlspecialchars(trim($_POST['nama']));
    $email = htmlspecialchars(trim($_POST['email']));
    $telepon = htmlspecialchars(trim($_POST['telepon']));
    $alamat = htmlspecialchars(trim($_POST['alamat']));
    
    // Tampilkan pesan berhasil
    $pesan = "<p class='sukses'>✅ Terima kasih <strong>$nama</strong>! Pendaftaran berhasil.</p>";
}
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Registrasi - Liris Mart</title>
    <link rel="stylesheet" href="style.css" />
    <style>
      .sukses { color: green; font-weight: bold; }
      .data-hasil { background: #f9f9f9; padding: 15px; margin-top: 20px; border-radius: 5px; }
    </style>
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
          <li><a href="index.php">Beranda</a></li>
          <li><a href="profil.toko.php">Profil Toko</a></li>
          <li><a href="registrasi.php" class="aktif">Registrasi</a></li>
          <li><a href="Daftar-Produk.php">Daftar Produk</a></li>
          <li><a href="Kontak.php">Kontak</a></li>
        </ul>
      </nav>

      <main>
        <h2>Formulir Registrasi Anggota</h2>
        <p>
          Silakan isi data di bawah ini untuk menjadi anggota Liris Mart.
          Dapatkan promo khusus anggota!
        </p>

        <div class="form-container">
          <!-- Pesan Berhasil -->
          <?php echo $pesan; ?>

          <form method="POST" action="registrasi.php">
            <div class="form-group">
              <label for="nama">Nama Lengkap</label>
              <input
                type="text"
                id="nama"
                name="nama"
                placeholder="Masukkan nama lengkap Anda"
                required
              />
            </div>

            <div class="form-group">
              <label for="email">Alamat Email</label>
              <input
                type="email"
                id="email"
                name="email"
                placeholder="contoh@email.com"
                required
              />
            </div>

            <div class="form-group">
              <label for="telepon">Nomor WhatsApp / Telepon</label>
              <input
                type="tel"
                id="telepon"
                name="telepon"
                placeholder="08xx-xxxx-xxxx"
                required
              />
            </div>

            <div class="form-group">
              <label for="alamat">Alamat Lengkap</label>
              <textarea
                id="alamat"
                name="alamat"
                rows="4"
                placeholder="Masukkan alamat lengkap..."
                required
              ></textarea>
            </div>

            <button type="submit">Kirim Pendaftaran</button>
          </form>

          <!-- 📋 BAGIAN TAMBAHAN: Tampilkan Data yang Dikirim -->
          <?php if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($nama)): ?>
            <div class="data-hasil">
              <h3>📋 Data yang Anda Kirim:</h3>
              <p><strong>Nama:</strong> <?php echo $nama; ?></p>
              <p><strong>Email:</strong> <?php echo $email; ?></p>
              <p><strong>Nomor Telepon:</strong> <?php echo $telepon; ?></p>
              <p><strong>Alamat:</strong> <?php echo $alamat; ?></p>
            </div>
          <?php endif; ?>
        </div>
      </main>
    </div>

    <footer>
      <p>&copy; 2622500021_Sembako Liris Mart_S1A_UTS Pemrograman Web Dasar</p>
    </footer>
  </body>
</html>