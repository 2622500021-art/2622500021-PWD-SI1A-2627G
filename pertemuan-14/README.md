# Pertemuan-14

# PWD – Pertemuan 14 (UPDATE II)

## Identitas Pengembangan

- Mata kuliah: Pemrograman Web Dasar - Pertemuan: 14 - Topik: CRUD – UPDATE II: Validasi dan Penyimpanan Perubahan Data - Direktori pengembangan: `pertemuan-14/` - Baseline: Kode final P13

## Ruang Lingkup P14

Pengembangan P14 melanjutkan aplikasi P13 dengan menambahkan proses validasi dan penyimpanan
perubahan data melalui operasi UPDATE pada tabel `tbl_kontak_2622500021`.

Ruang lingkup pengembangan meliputi:

1. Pemrosesan formulir edit menggunakan metode POST.
2. Validasi primary key dan data masukan di sisi peladen.
3. Normalisasi masukan sebelum penyimpanan.
4. Penyimpanan perubahan menggunakan MySQLi Prepared Statement.
5. Penerapan PRG dan flash message berbasis session.
6. Pemertahanan nilai masukan ketika validasi atau UPDATE tidak berhasil.
7. Pengujian UPDATE dan verifikasi hasil melalui READ.
8. Dokumentasi dan pengelolaan perkembangan kode menggunakan Git/GitHub.

Operasi CREATE dan READ dari P13 tetap dipertahankan. Operasi DELETE tidak termasuk dalam pembahasan
P14.

## Catatan Tahapan Pengembangan

**Tahap A – Pendahuluan**

- Posisi P14: Melanjutkan proses UPDATE dari pemilihan data dan formulir edit pada P13. - Fokus pengembangan: Validasi dan penyimpanan perubahan data. - Status: Ruang lingkup pengembangan telah dipahami. - Perubahan kode: Belum dilakukan pada tahap ini.

## B.1 Pemeriksaan Artefak P13

- Direktori sumber: `pertemuan-13/` - Status aplikasi: Dapat dijalankan - Tampilan profil dan navigasi: Berfungsi - Fitur READ: Data berhasil ditampilkan - Formulir edit: Tidak berhasil ditampilkan - Fitur CREATE:Tidak berhasil

**Catatan hasil pemeriksaan:**

Aplikasi dapat dijalankan dengan baik. Halaman daftar data berhasil menampilkan seluruh record yang tersimpan di dalam database. Ketika tombol edit pada salah satu data diklik, formulir edit sudah terisi secara otomatis dengan data lama yang akan diubah. Formulir tambah data juga dapat digunakan untuk memasukkan data baru, dan data yang ditambahkan berhasil tersimpan ke dalam database.

**Status pemeriksaan:** [Berhasil]

**Catatan kendala:**

["Tidak ada".]

## B.2 Pemeriksaan Struktur Direktori dan Lingkungan Pengembangan

**Lokasi direktori proyek:**

`C: \laragon \www\pwd\[direktori-proyek] \pertemuan-14\`

**Hasil pemeriksaan struktur direktori:**

- `index.php`: [Tersedia/Tidak tersedia] - `fungsi.php`: [Tersedia/Tidak tersedia] - `koneksi.php`: [Tersedia/Tidak tersedia] - `script.js`: [Tersedia /Tidak tersedia] - `style.css`: [Tersedia/Tidak tersedia] - `README.md`: [Tersedia/Tidak tersedia] - `database p13.sql`: [Tersedia/Tidak tersedia] - Direktori `img/` dan berkas `foto-profil.jpg`: [Tersedia/Tidak tersedia]

**Hasil pemeriksaan layanan:**

- Apache: [Berjalan/Tidak berjalan] - MySQL: [Berjalan/Tidak berjalan]

**Alamat aplikasi P14:**

`http://localhost/pwd/[direktori-proyek]/pertemuan-14/`

**Hasil pengujian aplikasi:**

- Halaman utama: [Dapat diakses/Tidak dapat diakses] - Tampilan profil dan navigasi: [Sesuai/Tidak sesuai] - Penyajian data kontak: [Data berhasil ditampilkan/Data tidak berhasil ditampilkan]

**Catatan hasil pemeriksaan:**

[Tuliskan hasil pemeriksaan aktual struktur direktori, layanan, dan akses aplikasi.]

**Status pemeriksaan:** [Berhasil/Belum berhasil]

**Catatan kendala:**

[Tuliskan kendala yang ditemukan atau "Tidak ada".]
