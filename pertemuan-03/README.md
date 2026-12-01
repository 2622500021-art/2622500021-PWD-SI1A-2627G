P3
- Pertama, saya tulis session_start(); di baris paling atas. Agar saya bisa menyimpan data sementara yang tesimpan meskipun halaman dimuat ulang.
- Lalu, saya buat pengecekan: if ($_SERVER$['REQUEST METHOD'] === "POST"). Maksudnya lakukan ini hanya jika tombol kirim sudah ditekan". Kalau halaman baru dibuka, bagian ini dilewati.
- Di dalam blok if, saya mengambil setiap nilai dari formulir pakai $_POST. Laluu, saya pakai trim () untuk menghapus spasi yang tidak perlu diawal dan diakhir tulisan.
- Saya masukkan semua data tadi kr dalam satu wadaah bernama $_SESSION["data_formulir"]. Jadi datanya tersimpan dan bisa saya panggil di halaman lain kapan saja.
