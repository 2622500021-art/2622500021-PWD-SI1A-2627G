# Pertemuan-05

JavaScript Dasar, DOM, Event, dan Validasi Sisi Klien

Nama: Liristiari
NIM: 2622500021
Mata Kuliah: Pemrograman Web Dasar
Tanggal: 4 Desember 2026

Pada P5 ini mempelajari peran JavaScript sebagai bahasa pemrograman sisi klien, menyisipkan JavaScript pada halaman web, menggunakan Document Object Model (DOM) untuk mengakses dan memanipulasi elemen, menangani peristiwa dengan event listener, membuat navigasi responsif yang dapat dibuka-tutup, serta menerapkan validasi formulir sisi klien dan memberikan umpan balik kepada pengguna.

 

## Tahap Menyiapkan Artefak P4 sebagai Baseline P5

1. Membuat direktori  pertemuan-05/ 
2. Menyalin berkas dari P4 ke direktori P5:

-  index.html 
-  style.css 
- folder  img/  beserta  foto-profil.jpg 
  3. Memverifikasi struktur berkas dan membuka halaman di peramban — memastikan tampilan sesuai dengan hasil P4
  4. Membuat berkas  README.md  awal

Perintah Git:

bash

git status
git add .
git commit -m "P05-01: Siapkan baseline P5 dari artefak P4, verifikasi struktur dan tampilan awal"
git push

 

 

## Tahap Menyiapkan JavaScript Eksternal

1. Membuat berkas baru  script.js  di folder  pertemuan-05/ 
2. Menambahkan kode uji di  script.js :  console.log("script.js berhasil dijalankan."); 
3. Menghubungkan  script.js  ke  index.html  dengan menambahkan sebelum  </body> :
html

<script src="script.js"></script>

 
4. Membuka halaman → buka DevTools tab Console → memastikan pesan muncul
5. Menghapus kode uji setelah berhasil diverifikasi

Perintah Git:

bash

git add .
git commit -m "P05-02: Siapkan dan hubungkan berkas script.js ke index.html"
git push

 

 

## Tahap Mengakses Elemen dengan DOM

Di dalam  script.js , memilih elemen yang akan digunakan:

javascript

// Memilih elemen berdasarkan id
const navToggle = document.getElementById("navToggle");
const navMenu = document.getElementById("navMenu");
const contactForm = document.getElementById("contactForm");
const formFeedback = document.getElementById("formFeedback");

 

Memverifikasi melalui Console DevTools — elemen berhasil terpilih, bukan  null .

Perintah Git:

git add .
git commit -m "P05-03: Pilih elemen kunci menggunakan getElementById dan simpan referensi"
git push

 

 

# Tahap Menambahkan Tombol Navigasi Responsif

1. Membuka  index.html , di bagian navigasi menambahkan tombol hamburger:
html

<button class="nav-toggle" id="navToggle" type="button" aria-label="Buka navigasi" aria-controls="navMenu" aria-expanded="false">&#9776;</button>

 
2. Memeriksa tampilan — tombol muncul di posisi yang tepat pada layar kecil

Perintah Git:

bash

git add .
git commit -m "P05-04: Tambahkan tombol navigasi responsif pada struktur HTML"
git push

 

 

## Tahap Event Click & Navigasi Responsif

1. Menambahkan penanganan event  click  pada tombol navigasi:
javascript

navToggle.addEventListener("click", () => {
navMenu.classList.toggle("nav-open");
});

 
2. Menguji: klik tombol → menu terbuka, klik lagi → menu tertutup

Perintah Git:

git add .
git commit -m "P05-05: Tambah event click untuk membuka-tutup menu navigasi"
git push

 

 

## Tahap Event Submit & Pencegahan Pengiriman Bawaan

1. Menambahkan penanganan event  submit  pada formulir:
javascript

contactForm.addEventListener("submit", (event) => {
event.preventDefault();
formFeedback.textContent = "Form sedang diproses...";
});

 
2. Menguji: klik Kirim — halaman tidak berpindah, pesan muncul

Perintah Git:

bash

git add .
git commit -m "P05-06: Tangani event submit dan cegah pengiriman bawaan peramban"
git push

 

 

## Tahap Validasi Formulir Sisi Klien

Melengkapi penanganan submit dengan pemeriksaan setiap kolom:

javascript

contactForm.addEventListener("submit", (event) => {
event.preventDefault();
formFeedback.textContent = "";

    // Membaca nilai input
    const nama = document.getElementById("nama").value;
    const email = document.getElementById("email").value;
    const semester = document.getElementById("semester").value;
    const tanggal = document.getElementById("tanggal").value;
    const jenisPesan = document.querySelector('input[name="jenis_pesan"]:checked');
    const minatDipilih = document.querySelectorAll('input[name="minat"]:checked');
    const prodi = document.getElementById("prodi").value;
    const pesan = document.getElementById("pesan").value;

    let pesanError = [];

    // Validasi satu per satu
    if (nama.length < 3 || nama.length > 50) {
        pesanError.push("Nama harus diisi 3–50 karakter.");
    }
    if (!email.includes("@")) {
        pesanError.push("Alamat email tidak valid.");
    }
    if (!semester || semester < 1 || semester > 14) {
        pesanError.push("Semester harus angka 1–14.");
    }
    if (!tanggal) {
        pesanError.push("Tanggal kunjungan harus diisi.");
    }
    if (!jenisPesan) {
        pesanError.push("Pilih jenis pesan.");
    }
    if (minatDipilih.length === 0) {
        pesanError.push("Pilih minimal satu topik yang diminati.");
    }
    if (!prodi) {
        pesanError.push("Pilih program studi.");
    }
    if (pesan === "" || pesan.length > 300) {
        pesanError.push("Pesan harus diisi, maksimal 300 karakter.");
    }

    // Hasil validasi
    if (pesanError.length > 0) {
        formFeedback.textContent = pesanError.join(" ");
        formFeedback.style.color = "red";
    } else {
        formFeedback.textContent = " Formulir berhasil divalidasi!";
        formFeedback.style.color = "green";
    }

});

 

Perintah Git:

bash

git add .
git commit -m "P05-07: Terapkan validasi lengkap untuk semua kolom formulir"
git push

 

 

## Tahap Event Input & Reset untuk Umpan Balik

1. Event  input  — hapus pesan saat pengguna mulai mengetik ulang:
javascript

contactForm.addEventListener("input", () => {
formFeedback.textContent = "";
});

 
2. Event  reset  — hapus pesan saat tombol Batal ditekan:
javascript

contactForm.addEventListener("reset", () => {
formFeedback.textContent = "";
});

 
3. Menguji kedua perilaku — berfungsi dengan benar

Perintah Git:

git add .
git commit -m "P05-08: Tambah event input dan reset untuk menghapus pesan validasi"
git push

 

 

## Tahap Pengujian Lengkap & Dokumentasi

Melakukan berbagai skenario pengujian:

Skenario Hasil yang Diharapkan Hasil Aktual
Klik tombol navigasi Menu terbuka/tutup Berhasil
Kirim formulir kosong Muncul pesan error Berhasil
Nama kurang dari 3 karakter Pesan: Nama harus 3–50 karakter Berhasil
Email tanpa @ Pesan: Alamat email tidak valid Berhasil
Semester 15 Pesan: Semester harus 1–14 Berhasil
Tanpa pilih topik minat Pesan: Pilih minimal satu topik Berhasil
Semua data benar Pesan: Formulir berhasil divalidasi Berhasil
Ubah input setelah error Pesan error hilang otomatis Berhasil
Tekan tombol Batal Formulir kosong + pesan hilang Berhasil

Memperbarui  README.md  lengkap dengan seluruh tahapan dan hasil pengujian.

Perintah Git:

git add .
git commit -m "P05-09: Lengkapi pengujian berbagai skenario dan dokumentasi akhir P5"
git push

 

 

### Kendala

1. Pesan  console.log()  tidak muncul di peramban Berkas  script.js  belum terhubung dengan benar atau letak tag  <script>  salah
   Solusi: Memastikan tag  <script src="script.js"></script>  diletakkan sebelum  </body> , periksa nama berkas sesuai huruf besar-kecil
2. Klik tombol navigasi tidak merespons Salah ketik nilai  id  saat memilih elemen, atau lupa menambahkan event listener Solusi: Periksa nama  id  di HTML dan kode JavaScript — harus persis sama; pastikan ada  .addEventListener("click", ...)
