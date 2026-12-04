# Pertemuan-04

## Tahap Menyiapkan Artefak P3 sebagai Baseline P4

1. Membuat direktori  pertemuan-04/ 
2. Menyalin berkas dari P3 ke direktori P4:

-  index.html 
- folder  img/  beserta  foto-profil.jpg 
  3. Memverifikasi struktur berkas dan membuka halaman di peramban — memastikan tampilan sesuai dengan hasil P3

Perintah Git:

git status
git add .
git commit -m "P04-01: Siapkan baseline P4 dari artefak P3, verifikasi struktur dan tampilan awal"
git push

 

 

## Tahap Memisahkan CSS ke Berkas Eksternal

1. Membuat berkas baru bernama  style.css  di folder  pertemuan-04/ 
2. Memindahkan seluruh aturan CSS yang ada di dalam elemen  <style>  pada  index.html  ke berkas  style.css 
3. Menghapus elemen  <style>  dari  index.html 
4. Menghubungkan berkas CSS ke HTML dengan menambahkan di bagian  <head> :
html

<link rel="stylesheet" href="style.css" />
 
5. Membuka halaman di peramban — memastikan tampilan tetap sama seperti sebelum CSS dipisahkan
 
Perintah Git:
 
git add .
git commit -m "P04-02: Pisahkan CSS internal ke berkas eksternal style.css dan hubungkan ke index.html"
git push
 
 
 
 
## Tahap Menerapkan CSS Box Model

1. Menambahkan aturan  box-sizing: border-box;  pada selector universal di bagian awal  style.css :
css

- {
  box-sizing: border-box;
  }
   
  2. Menambahkan pengaturan dasar pada elemen  <body> :
  css

body {
margin: 0;
padding: 12px;
font-family: Arial, sans-serif;
color: #111827;
background-color: #eef2f7;
}

 
3. Menerapkan Box Model pada bagian  #home  — atur  padding ,  border , dan  margin 
4. Melanjutkan penataan pada  header ,  section , formulir, dan  footer  dengan properti  padding ,  border , dan  margin  yang sesuai

Perintah Git:

git add .
git commit -m "P04-03: Terapkan Box Model — box-sizing, padding, border, margin pada seluruh elemen utama halaman"
git push

 

 

## Tahap Flexbox untuk Navigasi

1. Menjadikan daftar navigasi  <ul>  sebagai Flex Container:
css

nav ul {
display: flex;
flex-direction: column;
justify-content: flex-start;
align-items: flex-start;
gap: 8px;
margin: 0;
padding: 0;
list-style: none;
}

 
2. Menata tampilan tautan navigasi agar sesuai dengan desain
3. Memeriksa tampilan — navigasi tersusun vertikal tanpa penanda daftar bawaan

Perintah Git:

bash

git add .
git commit -m "P04-04: Terapkan Flexbox pada navigasi — display: flex, arah kolom, perataan, jarak antar-item"
git push

 

 

## Tahap CSS Grid untuk Tata Letak Utama

1. Menjadikan elemen  <main>  sebagai Grid Container dengan satu kolom sebagai kondisi dasar:
css

main {
display: grid;
grid-template-columns: 1fr;
gap: 16px;
}

 
2. Mengubah menjadi dua kolom untuk layar lebar (akan diatur lebih lanjut di media query)
3. Menempatkan bagian Kontak agar membentang pada lebar penuh Grid:
css

#contact {
grid-column: 1 / -1;
}

 
4. Memeriksa tampilan — elemen tersusun vertikal dalam satu kolom

Perintah Git:

git add .
git commit -m "P04-05: Terapkan CSS Grid pada main — satu kolom dasar, jarak antar elemen, kontak lebar penuh"
git push

 

 

## Tahap Desain Responsif dengan Mobile-First & Media Query

1. Memastikan aturan dasar untuk layar sempit sudah menggunakan satu kolom
2. Menambahkan media query untuk breakpoint  768px :
css

@media (min-width: 768px) {
main {
grid-template-columns: 1fr 1fr;
}

    nav ul {
        flex-direction: row;
        justify-content: flex-start;
        align-items: center;
        gap: 16px;
    }

    #contact {
        grid-column: 1 / -1;
    }

}

 
3. Menguji dengan Responsive Design Mode di peramban:

- Layar sempit (<768px): navigasi vertikal, tata letak 1 kolom ✅
- Layar lebar (≥768px): navigasi horizontal, tata letak 2 kolom, Kontak lebar penuh

Perintah Git:

git add .
git commit -m "P04-06: Terapkan media query 768px — ubah Grid jadi 2 kolom dan navigasi jadi horizontal pada layar lebar"
git push

 

 

## Tahap Validasi CSS & Dokumentasi Akhir

1. Membuka W3C CSS Validation Service → mengunggah/menempelkan kode  style.css 
2. Memperbaiki pesan peringatan/galat yang muncul
3. Memvalidasi ulang — tidak ada galat yang perlu diperbaiki ✅
4. Memperbarui  README.md  lengkap dengan seluruh tahapan, hasil pengujian, dan hasil validasi CSS

Perintah Git:

git add .
git commit -m "P04-07: Validasi CSS selesai tanpa galat, lengkapi dokumentasi akhir P4"
git push

 

### Kendala

1.  Setelah CSS dipindahkan ke berkas eksternal, tampilan halaman berubah/tidak sesuai Path menuju  style.css  salah atau lupa menambahkan atribut  rel="stylesheet"  pada tag  <link> 
    Solusi:
    Memeriksa atribut  href  dan  rel  — memperbaiki path agar sesuai lokasi berkas
2.  Saat di layar lebar, navigasi tetap vertikal Media query belum ditulis atau penulisan breakpoint salah
    Solusi:
    Memeriksa  @media (min-width: 768px)  dan pastikan di dalamnya ada  flex-direction: row
