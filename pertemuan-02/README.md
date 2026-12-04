# Pertemuan--02

📝 README — Pertemuan 3

Formulir HTML dan CSS Dasar

Nama: Liristiari
NIM: 2622500021
Mata Kuliah: Pemrograman Web Dasar

 

Pada pertemuan ke-3 ini, saya mempelajari menyusun formulir HTML lengkap dengan berbagai jenis input dan atribut yang tepat, memahami perilaku pengiriman data menggunakan metode GET dan POST, serta menerapkan CSS dasar agar formulir tertata rapi dan mudah dibaca.

 

- Tahap Menyiapkan Artefak P2 sebagai Baseline P3
  1. Membuat direktori baru bernama  pertemuan-03/ 
  2. Menyalin berkas  index.html  dan folder  img/  dari direktori  pertemuan-02/  ke  pertemuan-03/ 
  3. Membuka berkas  index.html  di peramban — memastikan struktur halaman masih berjalan dengan baik
  4. Memeriksa bahwa elemen semantik HTML5 sudah digunakan dengan benar

Perintah Git:

git status
git add .
git commit -m "P03-01: Salin artefak P2 ke direktori P3 sebagai dasar pengembangan"
git push

 

 

- Tahap Menambahkan Struktur Formulir HTML
  1. Membuka  index.html , cari bagian yang akan ditempati formulir — di dalam  <section id="contact"> 
  2. Menambahkan elemen  <form>  dengan atribut  action="index.html"  dan  method="get" 
  3. Menambahkan minimal 5 jenis input berbeda beserta elemen  <label>  yang terhubung dengan atribut  for  dan  id :
- Teks: Nama Lengkap —  <input type="text" id="nama" name="nama" required> 
- Email: Alamat Email —  <input type="email" id="email" name="email" required> 
- Angka: Semester —  <input type="number" id="semester" name="semester" min="1" max="14" required> 
- Tanggal: Tanggal Kunjungan —  <input type="date" id="tanggal" name="tanggal" required> 
- Pilihan Tunggal: Jenis Pesan —  <input type="radio" id="pertanyaan" name="jenis_pesan" value="pertanyaan" required> 
- Pilihan Ganda: Topik Minat —  <input type="checkbox" id="html" name="minat" value="HTML"> 
- Dropdown: Program Studi —  <select id="prodi" name="prodi" required> 
- Teks Panjang: Pesan —  <textarea id="pesan" name="pesan" maxlength="300"></textarea> 
  4. Menambahkan tombol kirim:  <button type="submit">Kirim</button> 

Perintah Git:

git add .
git commit -m "P03-02: Tambah struktur formulir lengkap dengan label, 5+ tipe input, dan atribut dasar"
git push

 

- Tahap Memahami & Menguji Metode GET dan POST
  1. Uji metode GET: Atur  method="get" , isi formulir lalu klik Kirim — amati data muncul di alamat URL dalam bentuk  nama=nilai&email=nilai 
  2. Uji metode POST: Ubah menjadi  method="post" , isi lalu Kirim — data tidak terlihat di URL
  3. Memahami perbedaan:
- GET: Data terlihat di URL, cocok untuk pencarian/filter
- POST: Data tersembunyi di dalam permintaan, lebih aman untuk data sensitif
  4. Mengembalikan ke metode yang sesuai kebutuhan — pada tahap ini keduanya hanya diamati perilakunya, belum diproses oleh server

Perintah Git:

git add .
git commit -m "P03-03: Uji perilaku pengiriman GET dan POST, kembalikan ke metode yang sesuai"
git push

 

- Tahap Menerapkan CSS Dasar untuk Penataan Formulir
  1. Menambahkan elemen  <style>  di bagian  <head>  pada  index.html 
  2. Menggunakan selector dasar — elemen, class, dan ID:
  css

/_ Selector ID _/
#contact {
background-color: #ffffff;
padding: 20px;
border: 1px solid #d0d7de;
margin-top: 20px;
}

/_ Selector Elemen _/
label {
display: block;
font-weight: bold;
color: #0f172a;
margin-top: 12px;
margin-bottom: 6px;
}

input, select, textarea {
width: 100%;
padding: 10px;
border: 1px solid #cbd5e1;
font-size: 16px;
box-sizing: border-box;
}

button {
background-color: #003366;
color: #ffffff;
padding: 10px 20px;
border: none;
margin-top: 16px;
cursor: pointer;
}

 
3. Memeriksa tampilan — label jelas, input tidak saling menempel, tombol mudah dilihat dan diklik

Perintah Git:

git add .
git commit -m "P03-04: Tambahkan CSS dasar — latar, padding, border, font, dan jarak elemen form"
git push

 

 

- Tahap Pengujian Lengkap & Perbaikan Galat

Apa yang saya lakukan:
Melakukan berbagai pengujian dan perbaikan:

Yang Diuji Hasil Diharapkan Hasil & Tindakan
Hubungan  for  ↔  id  Klik label → fokus ke input Sesuai, tidak ada galat
Atribut  name  pada semua input Data dapat dikirim Semua input memiliki atribut  name 
Atribut  required  Tombol Kirim ditahan jika belum diisi Peramban menampilkan pesan peringatan
 type="email"  Peramban memeriksa format alamat email Format salah ditolak otomatis
 minlength  &  maxlength  Membatasi panjang masukan Berfungsi sesuai batas yang ditentukan
Tampilan formulir Rapi, terbaca, elemen tidak saling menimpa Jika ada yang kurang rapi, perbaiki margin/padding
Perilaku GET Data tampil di URL setelah tanda  ? Teramati dengan benar
Perilaku POST Data tidak tampil di URL Teramati dengan benar

Perintah Git:

git add index.html
git commit -m "P03-05: Uji struktur form, atribut, validasi peramban, perilaku GET-POST, perbaiki galat yang ditemukan"
git push

 

 

- Tahap Verifikasi GitHub Pages & Dokumentasi Akhir

  1. Membuka repositori di GitHub → masuk ke tab Settings → Pages → memastikan halaman dapat diakses
  2. Membuka URL GitHub Pages di peramban — memeriksa formulir berfungsi dengan baik secara daring
  3. Menulis lengkap tahapan pengerjaan ini ke dalam  README.md 
  4. Memeriksa riwayat commit — setiap tahap tercatat secara bertahap dan bermakna

Perintah Git:

git add .
git commit -m "P03-06: Verifikasi GitHub Pages, lengkapi README.md dengan proses dan hasil P3"
git push

 

### Kendala:

1. Gambar tidak tampil di halaman
   Lupa membuat folder img & nama berkas salah
   Solusi:
   Membuat folder , menaruh foto di dalamnya, memastikan nama berkas di sama persis
2. Tautan navigasi tidak pindah ke bagian yang dituju
   Nilai pada elemen target tidak sama dengan teks setelah # di href
   Solusi:
   Menyamakan nilai: href="home" harus memiliki elemen dengan id="home"

   ### Kendala

3. Pesan  console.log()  tidak muncul di peramban Berkas  script.js  belum terhubung dengan benar atau letak tag  <script>  salah
   Solusi: Memastikan tag  <script src="script.js"></script>  diletakkan sebelum  </body> , periksa nama berkas sesuai huruf besar-kecil
4. Klik tombol navigasi tidak merespons Salah ketik nilai  id  saat memilih elemen, atau lupa menambahkan event listener Solusi: Periksa nama  id  di HTML dan kode JavaScript — harus persis sama; pastikan ada  .addEventListener("click", ...)
