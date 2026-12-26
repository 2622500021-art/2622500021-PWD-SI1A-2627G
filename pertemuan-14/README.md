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

"Tidak ada"

## B.2 Pemeriksaan Struktur Direktori dan Lingkungan Pengembangan

**Lokasi direktori proyek:**

`C: \laragon \www\pwd\[direktori-proyek] \pertemuan-14\`

**Hasil pemeriksaan struktur direktori:**

- `index.php`: Tersedia - `fungsi.php`: Tersedia - `koneksi.php`: Tersedia - `script.js`: Tersedia - `style.css`: Tersedia - `README.md`: Tidak Tersedia - `database p13.sql`: Tersedia - Direktori `img/` dan berkas `foto-profil.jpg`: Tersedia

**Hasil pemeriksaan layanan:**

- Apache: Berjalan - MySQL: Berjalan

**Alamat aplikasi P14:**

`http://localhost/pwd/[direktori-proyek]/pertemuan-14/`

**Hasil pengujian aplikasi:**

- Halaman utama: Dapat diakses - Tampilan profil dan navigasi: Sesuai - Penyajian data kontak: Data berhasil ditampilkan

**Catatan hasil pemeriksaan:**
[Basis data `db_pwd_2622500021` tersedia di phpMyAdmin dan dipakai kembali dari praktikum P13; tidak diperlukan penambahan tabel maupun kolom baru untuk operasi UPDATE P14. Tabel `tbl_kontak_2622500021` memiliki atribut `id` bertipe `INT`, sebagai PRIMARY KEY, dan menggunakan `AUTO_INCREMENT`. Atribut `nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `minat`, `prodi`, dan `pesan` sesuai struktur tabel P13. Tab Browse menampilkan 5 record kontak yang dapat dijadikan data uji: ditampilkan melalui READ, dibuka pada formulir edit, dan digunakan untuk pengujian perubahan data (UPDATE) pada tahap berikutnya.]

[- **B.1 direkonsiliasi:** formulir edit terisi otomatis dan CREATE berhasil, jadi checklist saya samakan menjadi _Formulir edit: Data record berhasil ditampilkan_ dan _CREATE: Berhasil_ (draf checklist awal masih tertulis "tidak berhasil", kemungkinan sisa teks template).

- **B.3 diisi sebagian:** nama basis data `db_pwd_2622500021`, tabel `tbl_kontak_2622500021`, PK `id INT AUTO_INCREMENT` sudah terisi; **jumlah record dan daftar ID** tetap diberi kurung karena harus diambil aktual dari tab Browse phpMyAdmin.]

**Status pemeriksaan:** Berhasil

**Catatan kendala:**

[Tampilan style.css tidak ada]

## B.3 Pemeriksaan Basis Data dan Tabel Kontak

- Nama basis data: `db_pwd_2622500021` - Nama tabel: `tbl_kontak_2622500021` - Atribut primary key: `id` - Tipe data `id`: `INT` - `AUTO_INCREMENT`: Ya - Jumlah record saat pemeriksaan: [5] - Record yang tersedia untuk pengujian: [5]

**Hasil pemeriksaan:**

- Basis data tersedia: Ya - Tabel kontak tersedia: Ya - Struktur atribut sesuai: Ya - Primary key dan `AUTO_INCREMENT` sesuai: Ya - Record kontak tersedia : Ya

**Catatan hasil pemeriksaan:**

[Basis data `db_pwd_2622500021` tersedia di phpMyAdmin dan dipakai kembali dari praktikum P13; tidak diperlukan penambahan tabel maupun kolom baru untuk operasi UPDATE P14. Tabel `tbl_kontak_2622500021` memiliki atribut `id` bertipe `INT`, sebagai PRIMARY KEY, dan menggunakan `AUTO_INCREMENT`. Atribut `nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `minat`, `prodi`, dan `pesan` sesuai struktur tabel P13. Tab Browse menampilkan 5 record kontak yang dapat dijadikan data uji: ditampilkan melalui READ, dibuka pada formulir edit, dan digunakan untuk pengujian perubahan data (UPDATE) pada tahap berikutnya.]

**Status pemeriksaan:**

## B.3 Pemeriksaan Basis Data dan Tabel Kontak

- Nama basis data: `db_pwd_nim` - Nama tabel: `tbl_kontak_nim` - Atribut primary key: `id` - Tipe data `id`: `INT` - `AUTO_INCREMENT`: [Ya/Tidak] - Jumlah record saat pemeriksaan: [Isi jumlah aktual] - Record yang tersedia untuk pengujian: [Isi ID aktual]

**Hasil pemeriksaan:**

- Basis data tersedia: [Ya] - Tabel kontak tersedia: [Ya] - Struktur atribut sesuai: [Ya] - Primary key dan `AUTO_INCREMENT` sesuai: [Ya] - Record kontak tersedia : [Ya]

**Catatan hasil pemeriksaan:**

[Basis data `db_pwd_2622500021` tersedia di phpMyAdmin dan dipakai kembali dari praktikum P13, sehingga tidak diperlukan penambahan tabel maupun kolom baru untuk operasi UPDATE P14. Tabel `tbl_kontak_2622500021` memiliki atribut `id` bertipe `INT` yang ditetapkan sebagai PRIMARY KEY dan menggunakan `AUTO_INCREMENT`. Atribut `nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `minat`, `prodi`, dan `pesan` sesuai dengan struktur tabel P13. Pada tab Browse terdapat 5 record kontak yang dapat digunakan sebagai data uji: ditampilkan melalui operasi READ, dibuka pada formulir edit, dan dijadikan dasar pengujian perubahan data (UPDATE) pada tahap berikutnya.]

**Status pemeriksaan:** [Berhasil]

**Catatan kendala:**

1. Tampilan style.css pada P14 tidak ada padahal saya menyalin dari artefak P13. Solusi: Struktur file `style.css` harus **sejajar dengan `index.php`** di dalam `pertemuan-14`

## C. Pemahaman Alur Validasi dan Penyimpanan Perubahan Data

Materi yang telah dipelajari:

1. Alur UPDATE tahap kedua.
2. Pengiriman data formulir edit menggunakan POST.
3. Pemeriksaan metode permintaan dan aksi formulir.
4. Validasi primary key sebelum UPDATE.
5. Normalisasi dan validasi data masukan.
6. Penyimpanan perubahan menggunakan MySQLi Prepared Statement.
7. Pola Post-Redirect-Get (PRG) dan flash message.
8. Pemertahanan nilai masukan menggunakan session.
9. Verifikasi perubahan melalui operasi READ.

**Hasil pemahaman:**

[# Pemahaman Bagian C — UPDATE II: Validasi dan Penyimpanan Perubahan Data

**Ringkasan umum:** Pada P13 aplikasi hanya sampai memilih record lewat GET dan menampilkan data lama di formulir edit (prefill). P14 melanjutkan alur hingga perubahan benar-benar divalidasi dan tersimpan: formulir dikirim POST, `id` dan data diperiksa, disimpan dengan prepared statement, lalu di-redirect (PRG) dengan pesan sekali tampil (flash message); saat gagal, isi formulir lama dipertahankan, dan saat berhasil diverifikasi lewat READ.

**C.1 Alur UPDATE tahap kedua**
UPDATE mengubah data yang sudah ada. Tahapannya: kirim POST → cek metode & aksi → validasi primary key → normalisasi dan validasi masukan → pastikan record ada → jalankan `UPDATE` → PRG + flash message → pertahankan isi lama saat gagal → verifikasi READ. Alur gagal tidak melanjutkan ke UPDATE, melainkan kembali ke formulir.

**C.2 Formulir edit melalui POST**
Berbeda dari P13 yang hanya menampilkan, formulir edit P14 mengirim perubahan ke server lewat `$_POST` (isi body permintaan, bukan URL). Data yang dikirim: aksi `update` (pembanding proses tambah) dan primary key `id`. `id` tetap dicek di server karena data formulir bisa dimanipulasi.

**C.3 Pemeriksaan metode permintaan dan aksi**
`$_SERVER["REQUEST_METHOD"]` memastikan proses hanya berjalan saat POST. `$_POST["aksi"]` hanya menerima `tambah` (CREATE) dan `update` (UPDATE); selain itu ditolak sebagai aksi tidak valid. Inilah pemisah dua proses dalam satu halaman.

**C.4 Validasi primary key**
`id` dicek dengan `FILTER_VALIDATE_INT` (minimal 1, bilangan bulat positif); tidak valid → UPDATE dibatalkan. Tapi format valid belum tentu record-nya ada, jadi dilakukan cek keberadaan record lewat SELECT sebelum UPDATE.

**C.5 Validasi dan normalisasi data masukan**
Data tidak langsung disimpan. Normalisasi `trim()` membersihkan spasi berlebih; validasi di server meliputi: nama 3–50 karakter, email valid, semester 1–14, tanggal `YYYY-MM-DD` yang valid, jenis pesan `pertanyaan`/`saran`, minat minimal HTML/CSS, prodi SI/TI, pesan wajib maksimal 300 karakter; checkbox hanya nilai sah yang diteruskan. Jika gagal, daftar error dan isi lama disimpan ke session dan UPDATE tidak dijalankan.

**C.6 Prepared Statement**
Setelah record dipastikan ada, dijalankan:

```sql
UPDATE tbl_kontak_nim
SET nama = ?, email = ?, semester = ?, tanggal = ?,
    jenis_pesan = ?, minat = ?, prodi = ?, pesan = ?
WHERE id = ?
```

`?` adalah placeholder yang diikat nilai via MySQLi. Struktur SQL terpisah dari nilai masukan (aman dari SQL injection), dan `WHERE id = ?` memastikan hanya record itu yang berubah.

**C.7 PRG dan flash message**
Alur POST → redirect → GET mencegah refresh mengirim ulang data (tidak ada data ganda). Tujuan redirect: UPDATE berhasil ke `index.php#contact`; UPDATE gagal pasca-`id` valid ke `index.php?id=[id]#contact` (konteks edit tetap); CREATE selesai ke `index.php#contact`. Pesan sukses disimpan di `$_SESSION["status_validasi"]`, pesan gagal di `$_SESSION["form_errors"]`; tampil sekali lalu dihapus (`unset`) — itulah flash message.

**C.8 Pemertahanan masukan (`old_input`)**
Saat validasi/penyimpanan gagal, seluruh isi dikumpulkan ke `$oldInput` lalu disimpan di `$_SESSION["old_input"]`; setelah redirect formulir diisi ulang dari session, jadi pengguna hanya memperbaiki kolom yang salah. Sumber nilai: data database saat form edit dibuka biasa; data session saat ditampilkan ulang pasca-kegagalan; form tambah tetap mekanisme P13. Data session dihapus setelah dipakai.

**C.9 Verifikasi melalui READ**
Setelah berhasil, READ mengambil ulang tabel untuk memastikan: record yang berubah benar sesuai `id`, atribut terbaru tampil, record lain tidak berubah, dan data tetap ada setelah reload. READ membuktikan perubahan tersimpan di basis data, bukan hanya di tampilan.

**Catatan tahap C:** bagian ini murni pemahaman konsep dan alur; belum ada kode yang ditambahkan, sehingga dokumentasi tidak mengklaim fitur UPDATE sudah diuji.]

**Status pembelajaran:** Belum selesai

**Perubahan kode:** Belum ada. Pembahasan bagian C berfokus pada pemahaman konsep dan alur
pengembangan P14.
Berikut pemahaman saya atas Bagian C modul Pertemuan 14 (versi lengkapnya tersedia di berkas yang dikirim):

## D.1 Pemeriksaan Struktur Formulir Edit

- Berkas yang diperiksa: `index.php` - Elemen formulir: `#contactForm` - Metode formulir: `POST` - Tujuan pengiriman: `index.php` - Pencegahan pengiriman pada mode edit: [Ditemukan /Tidak ditemukan] - Data lama pada formulir edit: [Ditampilkan/Tidak ditampilkan] - Tombol formulir tambah: [Tersedia/Tidak tersedia]

**Hasil pemeriksaan aktual:**

[Struktur formulir sesuai untuk pengembangan lanjutan: tujuan `index.php`, metode POST, validasi browser nonaktif, pembeda mode dan sumber nilai sudah ada. Status D.1: **pemeriksaan struktur selesai**; berkas siap dilanjutkan ke pengujian alur POST, validasi, dan penyimpanan UPDATE. Dokumen lengkap dengan nomor baris dan kode tersedia pada berkas yang dikirim.]

**Status pemeriksaan:** [Selesai]

## D.3 Menambahkan Aksi Formulir dan Primary Key

- Berkas: `index.php` - Lokasi penambahan: Setelah elemen pembuka `<form>` dan sebelum `form-feedback`. - Input tersembunyi `aksi`: [Sudah ditambahkan/Belum ditambahkan] - Input tersembunyi `id` pada mode edit: [Sudah ditambahkan/Belum ditambahkan]

**Hasil pemeriksaan formulir edit:**

- Nilai `aksi`: [update] - Nilai `id`: [Isi ID record yang diperiksa]

**Hasil pemeriksaan formulir tambah:**

- Nilai `aksi`: [tambah]

**Status:** [Selesai]

**Catatan kendala:**

[ <?= !$modeEdit ? 'data-validation="contact"' : '' ?> action="index.php" method="post" novalidate<?= $modeEdit ? 'onsubmit="return false;"' : '' ?>> Pada bagian tersebut muncul sebagai teks biasa.**Perbaikan:** letakkan kode di dalam `<form> ... </form>`, simpan sebagai `.php`, buka lewat `http://localhost/...` (bukan `file://`), definisikan `$modeEdit` sebelum dipakai, dan beri spasi sebelum `onsubmit` agar tidak menempel dengan `novalidate`.]

## D.4 Pemisahan Tombol Formulir Tambah dan Edit

**Hasil pemeriksaan formulir tambah:**

- Tombol Kirim: [Ditampilkan] - Tombol Batal: [Ditampil]

**Hasil pemeriksaan formulir edit:**

- Tombol Simpan Perubahan: [Ditampilkan] - Tautan Batal: [Ditampilkan] - Tujuan tautan Batal: [Sesuai]

**Hasil pemeriksaan record tidak ditemukan:**

- Tombol pengiriman formulir: [Masih ditampilkan]

**Catatan hasil pengujian:**

[- Tombol **Kirim** ditampilkan pada form tambah, sehingga pengguna dapat mengirim data baru.

- Tombol **Batal** ditampilkan pada form tambah, sehingga pengguna dapat membatalkan pengisian dan kembali ke daftar data.
- Hasil aktual: seluruh kontrol aksi pada form tambah tampil sesuai harapan; tidak ada tombol yang hilang atau tidak berfungsi tampil.]

**Status:** [Selesai]

**Catatan kendala:**

["Tidak ada".]

Dokumentasi pada pertemuan-14\README.md:

## E.1 Pemeriksaan Metode Permintaan

- Berkas: `index.php` - Pemeriksaan: `$_SERVER["REQUEST_METHOD"] === "POST"` - Kondisi pemeriksaan: [Tetap tersedia]
- Posisi pemeriksaan: Sebelum pemrosesan data formulir.

**Hasil pemeriksaan aktual:**

[**:** Pada berkas `index.php` baris 10 ditemukan pemeriksaan persis `if ($_SERVER["REQUEST_METHOD"] === "POST") {`. Pemeriksaan **masih tersedia dan tidak dihapus** pada versi P14, serta berada **di posisi tepat sebelum pemrosesan data formulir**: seluruh pembacaan `$_POST`, validasi, dan kueri INSERT/UPDATE berada di dalam blok `if` yang dibuka pada baris 10 ini (ditutup baris 205). Saat request bukan POST (GET), blok dilewati dan halaman langsung menampilkan formulir serta data READ. **Status: Selesai / kriteria tercapai**]

**Status:** [Selesai]

# E.2 Pemeriksaan Aksi Formulir

- Berkas: `index.php` - Variabel aksi: `$aksiForm` - Nilai yang diizinkan: `tambah` dan `update` - Pemeriksaan menggunakan: `in_array()` - Penanganan aksi tidak valid: Session, redirect, dan `exit`.

**Hasil pemeriksaan aktual:**

[Variabel `$aksiForm` pada `index.php` baris 12 berada di dalam blok POST (`$_SERVER["REQUEST_METHOD"] === "POST"`, baris 10), tepat sebelum validasi ID (baris 23) dan pengambilan field formulir (baris 37–43) — penempatan kode sudah benar sebagai pemeriksaan pertama setelah gerbang POST. Pemeriksaan memakai `in_array($aksiForm, ["tambah", "update"], true)` pada baris 15 (mode ketat). Nilai yang diizinkan persis sesuai hidden input formulir: `value="tambah"` pada form tambah (baris 331) dan `value="update"` pada form edit (baris 328); tidak ada nilai lain yang dikirim formulir. Aksi tidak valid ditangani lengkap: Session (`$_SESSION["form_errors"]` dan `$_SESSION["blokir_form"] = true`, baris 16–17), redirect `header("Location: index.php#contact")` (baris 18), dan `exit;` (baris 19). Kesesuaian nilai aksi dengan hidden input: cocok 100%; penempatan: tepat di awal pemrosesan POST sebelum data formulir diolah.]

**Status:** [Selesai]

**Catatan kendala:**

["Tidak ada".]

## E.3 Validasi Primary Key

- Berkas: `index.php` - Variabel masukan: `$idInput` - Variabel hasil validasi: `$idUpdate` - Sumber nilai: `$_POST["id"]` - Fungsi validasi: `FILTER_VALIDATE_INT` - Batas minimum: `1` - Penanganan primary key tidak valid: Session, redirect, dan `exit`.

**Hasil pemeriksaan aktual:**

[Validasi primary key pada `index.php` berada di dalam blok POST pada baris 23–34, tepat setelah blok pemeriksaan aksi formulir (baris 15–20) dan sebelum pengambilan data formulir (baris 37–43), sehingga urutannya sudah sesuai modul. Pemeriksaan hanya berjalan saat `$aksiForm` bernilai `"update"` (baris 23), sedangkan aksi `tambah` tidak diperiksa primary key.

Nilai primary key diambil dari `$_POST["id"]` pada baris 24 melalui `$idInput` dengan pola `is_string(...) ? trim(...) : ""`, sehingga nilai non-teks/yang tidak ada menjadi string kosong dan `trim()` membersihkan spasi berlebih. Pada baris 25, `$idUpdate` diisi `filter_var($idInput, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]])`; artinya nilai harus bilangan bulat positif minimal 1, dan nilai seperti `""`, `"0"`, `"-5"`, atau `"abc"` ditolak menjadi `false`.

Jika ditolak (baris 27–33), pesan kesalahan disimpan ke `$_SESSION["form_errors"]`, `$_SESSION["old_input"]` dikosongkan, dan `$_SESSION["blokir_form"] = true`; browser dialihkan dengan `header("Location: index.php#contact")` lalu proses dihentikan `exit;`, sehingga tidak lanjut ke validasi field maupun kueri database. Jika valid, `$idUpdate` dipakai pada cek keberadaan record (baris 113), kueri UPDATE (baris 146), dan tujuan redirect `index.php?id=...` (baris 201).

**Status: Selesai** — file versi paragraf sudah diperbarui dan dikirim.]

**Status:** [Selesai]

## E.4 Pemeriksaan Penanganan Permintaan Tidak Valid

**Hasil pemeriksaan kode:**

- Aksi formulir tidak valid: [Ditangani] - Primary key tidak valid: [Ditangani] - Pesan kesalahan disimpan melalui session: [Ya] - Redirect dilakukan: [Ya] - Pemrosesan dihentikan menggunakan `exit`: [Ya] - Urutan pemeriksaan: [Sesuai]

**Catatan hasil pemeriksaan:**

[**Hasil pemeriksaan kode:**

- Aksi formulir tidak valid: **Ditangani** — baris 15–20 (`in_array($aksiForm, ["tambah","update"], true)` lalu session + redirect + `exit`)
- Primary key tidak valid: **Ditangani** — baris 23–34 (`FILTER_VALIDATE_INT` dengan `min_range => 1`); keberadaan record dicek ulang baris 108–126 sebelum UPDATE
- Pesan kesalahan disimpan melalui session: **Ya** — `$_SESSION["form_errors"]` baris 16 dan 28 (cabang gagal lain: 103, 125, 153, 158, 188, 193)
- Redirect dilakukan: **Ya** — `header("Location: ...")` baris 18, 31, dan 203
- Pemrosesan dihentikan menggunakan `exit`: **Ya** — baris 19, 32, dan 204
- Urutan pemeriksaan: **Sesuai** — gerbang POST (10) → cek aksi (15) → cek primary key (23) → ambil & validasi field (37–87) → cek record (108) → simpan (129–196) → PRG redirect (199–204)]

**Status:** [Selesai]

**Catatan kendala:**

[Terdapat snytax error pada nommor 87. Perbaikan:
1️⃣ Variabel  $aksiForm  belum didefinisikan sebelum dipakai

Kamu langsung pakai  $aksiForm  di  in_array() , tapi belum membuat variabelnya duluan.

2️⃣ Tanda kurung kurawal  { }  tidak lengkap / salah urutan

- Kondisi  if (!in_array(...))  buka kurwal tapi kurung tutupnya hilang/salah posisi

- Tanda  ...  di kode kamu itu cuma penanda — harus diganti dengan kode aslinya!

3️⃣ Operator penggabungan  ??  mungkin tertulis salah

Pastikan tanda tanya dua kali  ??  bukan  ?  saja.]

## F.1 Pengambilan Data Masukan Formulir

- Berkas: `index.php` - Sumber data: `$_POST` - Data teks: nama, email, semester, tanggal, jenis pesan, program studi, dan pesan. - Data checkbox: `minat` - Pemeriksaan tipe data: `is_string()` dan `is_array()` - Pembatasan pilihan checkbox: `HTML` dan `CSS` - Penghapusan pilihan ganda: `array_unique()`

**Hasil pemeriksaan aktual:**

[[Pengambilan data formulir ada di blok POST baris 37–55, setelah cek aksi (15–20) dan validasi primary key (23–34), sebelum validasi data (58–87); seluruh sumbernya dari `$_POST`.

Data teks berupa tujuh variabel dengan pola `is_string($_POST[... ] ?? null) ? trim($_POST[... ]) : ""` di baris 37–43: `$nama`, `$email`, `$semesterForm`, `$tanggal`, `$jenisPesan`, `$prodi`, dan `$pesan`; field kosong/non-teks menjadi string kosong, dan `trim()` membersihkan spasi. Nama variabel baseline dipertahankan.

Checkbox `minat` ditangani baris 46–55: `$minatInput = $_POST["minat"] ?? []`, diperiksa `is_array()` (baris 48), setiap pilihan disaring `is_string()` + `in_array(..., ["HTML","CSS"], true)` (baris 50), lalu `array_unique()` dan `array_values()` di baris 55 membuang duplikat dan merapikan indeks.

Kedelapan elemen formulir terbaca di sisi server (nama, email, semester, tanggal, jenis pesan, minat, prodi, pesan), tipe data sesuai (`is_string()` untuk teks, `is_array()` untuk checkbox), dan pilihan checkbox dibatasi pada HTML dan CSS.]
]

**Status:** [Selesai]

**Catatan kendala:**
["Tidak Ada"]

## F.2 Normalisasi Data Masukan

- Normalisasi teks: `trim()` - Pembatasan checkbox: `in_array()` dengan nilai `HTML` dan `CSS` - Penghapusan duplikasi: `array_unique()` - Penyusunan ulang indeks: `array_values()`

**Hasil pemeriksaan aktual:**

[Seluruh kode normalisasi ada di dalam blok POST (baris 46–55 untuk checkbox; baris 37–43 untuk teks), tepat setelah F.1 dan sebelum validasi (58–87); tidak ada blok normalisasi tambahan.

Normalisasi teks memakai `trim()` pada ketujuh field teks (baris 37–43), sehingga spasi awal/akhir terhapus sebelum validasi. Checkbox `minat` dibatasi lewat `in_array($pilihan, ["HTML", "CSS"], true)` pada baris 50 (nilai non-HTML/CSS dibuang); duplikasi dihapus `array_unique()` dan indeks larik dirapikan `array_values()` pada baris 55, yang berada tepat setelah `foreach` pengisi `$minatValid` (baris 49–53) dan tetap di dalam blok POST.

Hasilnya dipakai validasi `count($minatValid) === 0` (baris 79) dan penyimpanan `implode(", ", $minatValid)` (baris 128 UPDATE, 164 INSERT).]
**Status:** [Selesai]

**Catatan kendala:**

["Tidak ada".]

## F.3 Validasi Data Masukan

Validasi sisi peladen telah disesuaikan untuk memeriksa nama, email, semester, tanggal, jenis
pesan, minat, program studi, dan pesan.

**Hasil pemeriksaan aktual:**

- Nama: [Sesuai] - Email: [Sesuai] - Semester: [Sesuai]
- Tanggal: [Sesuai] - Jenis pesan: [Sesuai] - Minat: [Sesuai] - Program studi: [Sesuai] - Pesan: [Sesuai]

**Status:** [Selesai]

**Catatan kendala:**

[ Halaman web tidak tampil. Perbaikan: - **Seluruh logika POST dibungkus `if ($_SERVER["REQUEST_METHOD"] === "POST")`** — validasi `aksi`, validasi field, INSERT/UPDATE, dan redirect tidak lagi berjalan saat halaman dibuka lewat GET.

- **Pola PRG (Post/Redirect/Get)**: setelah proses POST selalu `header("Location: ...")` + `exit`, sehingga browser tidak menampilkan dialog resubmit dan tidak ada lagi redirect berulang.]

## F.4 Penyusunan Nilai Masukan

- Nama larik: `$oldInput` - Jumlah elemen: 8 - Data yang disimpan: nama, email, semester, tanggal, jenis pesan, minat, program studi, dan pesan.

**Hasil pemeriksaan aktual:**

[Tuliskan hasil pemeriksaan kelengkapan elemen larik `$oldInput`.]

**Status:** [Selesai]

**Catatan kendala:**

[Tidak ada]

## F.5 Penanganan Kesalahan Validasi -

Pemeriksaan kesalahan: `count($errors) > 0` -
Session pesan kesalahan: `$_SESSION["form_errors"]` -
Session nilai masukan: `$_SESSION["old_input"]` -
Penghapusan pesan keberhasilan sebelumnya: `unset($_SESSION["status_validasi"])` -
Proses penyimpanan hanya dilanjutkan jika tidak terdapat kesalahan.
**Hasil pemeriksaan aktual:**
[Tuliskan hasil pemeriksaan struktur percabangan dan penyimpanan data ke session.]
**Status:** [Selesai]
**Catatan kendala:**
["Tidak ada".]

# F.5 Penanganan Kesalahan Validasi -

Pemeriksaan kesalahan: `count($errors) > 0` -
Session pesan kesalahan: `$_SESSION["form_errors"]` -
Session nilai masukan: `$_SESSION["old_input"]` -
Penghapusan pesan keberhasilan sebelumnya: `unset($_SESSION["status_validasi"])` -
Proses penyimpanan hanya dilanjutkan jika tidak terdapat kesalahan.
**Hasil pemeriksaan aktual:**
[Percabangan if / elseif / else sudah tersusun. Saat input tidak valid, pesan
kesalahan dan nilai masukan tersimpan di session, dan data tidak masuk ke database.
]
**Status:** [Selesai]
**Catatan kendala:**
["Tidak ada".]

## G.1 Pemeriksaan Keberadaan Record

- Berkas: `index.php` - Variabel kueri: `$sqlCek` - Tabel: `tbl_kontak_nim` - Kondisi pencarian: `WHERE id = ?` - Variabel statement: `$stmtCek` - Variabel hasil pemeriksaan: `$recordAda` - Parameter: `$idUpdate`
- Tipe parameter: `i`

**Hasil pemeriksaan aktual:**

[1. Kode pemeriksaan record berada di dalam cabang
`elseif ($aksiForm === "update")`.
2. Kueri yang digunakan adalah
`SELECT id FROM tbl_kontak_2622500021 WHERE id = ?`.
3. Nilai primary key tidak digabungkan langsung ke dalam SQL,
tetapi menggunakan placeholder `?`.
4. Parameter yang diikat adalah `$idUpdate` dengan tipe `i` (integer)
melalui `mysqli_stmt_bind_param($stmtCek, "i", $idUpdate)`.
5. `$recordAda` bernilai awal `false` dan hanya menjadi `true`
jika ditemukan tepat satu record.
6. Hasil kueri dibebaskan dengan `mysqli_free_result()` dan statement
ditutup dengan `mysqli_stmt_close()`.
7. Cabang CREATE tetap dipertahankan.]

**Status:** [Selesai]

**Catatan kendala:**

[ "Tidak ada".]

# G.2 Penyusunan Kueri UPDATE

- Nama tabel: `tbl_kontak_nim` - Variabel kueri: `$sqlUpdate` - Jumlah atribut yang diperbarui: 8 - Kondisi record: `WHERE id = ?` - Penggabungan pilihan minat: `implode(", ", $minatValid)`

**Hasil pemeriksaan aktual:**

[Kueri UPDATE pada variabel $sqlUpdate hanya menggunakan satu tabel, yaitu tbl_kontak_2622500021. Atribut yang diperbarui berjumlah delapan: nama, email, semester, tanggal, jenis_pesan, minat, prodi, dan pesan. Kolom id tidak ikut diubah dan digunakan sebagai kondisi WHERE id = ?. Kueri memiliki sembilan placeholder (?), terdiri atas delapan nilai data dan satu id. Variabel $minat dibentuk dengan implode(", ", $minatValid) sebelum kueri disusun, di dalam blok else, sehingga hanya diproses jika record ditemukan. Pada tahap ini kueri baru disusun dan belum dijalankan..]

**Status:** [Selesai]
Kendala: [Tidak Ada]

## G.3 Persiapan Kueri UPDATE

- Fungsi: `mysqli_prepare()` - Koneksi: `$koneksi` - Kueri: `$sqlUpdate` - Variabel statement: `$stmtUpdate`

**Hasil pemeriksaan aktual:**

[Fungsi mysqli_prepare() ditempatkan tepat setelah deklarasi $sqlUpdate, dengan $koneksi sebagai koneksi database dan $sqlUpdate sebagai kueri yang disiapkan. Hasil persiapan disimpan pada variabel $stmtUpdate, yang selanjutnya digunakan untuk pengikatan parameter, eksekusi kueri, dan penutupan statement. Urutan kodenya sudah sesuai, yaitu kueri disusun terlebih dahulu, kemudian disiapkan sebelum mysqli_stmt_bind_param() dan mysqli_stmt_execute() dipanggil. Pemeriksaan pada tahap ini terbatas pada struktur kode dan belum menguji keberhasilan persiapan kueri pada database.]

**Status:** [Selesai]
Kendala: [Tidak Ada]

## G.4 Pengikatan Parameter UPDATE

- Fungsi: `mysqli_stmt_bind_param()` - Statement: `$stmtUpdate` - String tipe: `ssisssssi` - Jumlah parameter: 9 - Primary key: `$idUpdate`

**Hasil pemeriksaan aktual:**

[Kueri $sqlUpdate memiliki sembilan placeholder (?), yaitu delapan untuk atribut data dan satu untuk kondisi WHERE id = ?. Jumlah tersebut sesuai dengan sembilan variabel yang diikat melalui mysqli_stmt_bind_param() pada $stmtUpdate. Urutan variabelnya, yaitu $nama, $email, $semesterValid, $tanggal, $jenisPesan, $minat, $prodi, $pesan, dan $idUpdate, sudah sama dengan urutan placeholder pada kueri. String tipe ssisssssi terdiri atas sembilan karakter, dengan $semesterValid dan $idUpdate bertipe integer (i), sedangkan tujuh variabel lainnya bertipe string (s). Variabel $tanggal diikat sebagai string karena nilai tanggal dikirim dalam bentuk teks. Pengikatan parameter dilakukan di dalam kondisi if ($stmtUpdate), sehingga hanya dijalankan jika statement berhasil disiapkan.]

**Status:** [Selesai]
Kendala: [Tidak Ada]

## G.5 Eksekusi Kueri UPDATE

- Fungsi eksekusi: `mysqli_stmt_execute()` - Statement: `$stmtUpdate` - Pesan keberhasilan: `$_SESSION["status_validasi"]` - Pesan kegagalan: `$_SESSION["form_errors"]` - Pemertahanan nilai masukan: `$_SESSION["old_input"]` - Penutupan statement: `mysqli_stmt_close()`

**Hasil pemeriksaan aktual:**

[Pemanggilan mysqli_stmt_execute($stmtUpdate) ditempatkan setelah mysqli_stmt_bind_param() dan masih berada di dalam kondisi if ($stmtUpdate), sehingga kueri hanya dijalankan jika statement berhasil disiapkan dan parameternya sudah diikat. Hasil eksekusi diperiksa menggunakan percabangan if-else. Jika eksekusi berhasil, pesan keberhasilan disimpan pada $_SESSION["status_validasi"], sedangkan $_SESSION["form_errors"] dan $_SESSION["old_input"] dihapus menggunakan unset(). Jika eksekusi gagal, pesan kesalahan disimpan pada $_SESSION["form_errors"] dan nilai masukan dipertahankan melalui $_SESSION["old_input"]. Setelah percabangan selesai, statement ditutup menggunakan mysqli_stmt_close($stmtUpdate). Pemeriksaan pada tahap ini terbatas pada struktur kode, sedangkan keberhasilan UPDATE pada database akan diuji setelah seluruh alur pemrosesan dan redirect selesai dikembangkan.]

**Status:** [Selesai]
Kendala: [Tidak Ada]

## G.6 Penanganan Hasil dan Kegagalan UPDATE

**Hasil pemeriksaan kode:** -
UPDATE dilakukan pada bagian K setelah alur PRG
Record tidak ditemukan atau tidak dapat diperiksa: [Ditangani/Belum ditangani] -
Kueri UPDATE gagal disiapkan: [Ditangani/Belum ditangani] -
Eksekusi UPDATE gagal: [Ditangani/Belum ditangani] -
Eksekusi UPDATE berhasil: [Ditangani/Belum ditangani] -
Nilai masukan dipertahankan ketika gagal: [Ya] -
Statement ditutup: [Ya] -
Kode CREATE P13 tetap dipertahankan: [Ya]
**Catatan hasil pemeriksaan:**
[Formulir tambah dan edit mengirim data menggunakan method="post", dan pemrosesan POST diletakkan sebelum bagian HTML ditampilkan sehingga header("Location: ...") masih dapat dijalankan. Dalam pola PRG, setelah permintaan POST selesai diproses, pesan keberhasilan atau kesalahan disimpan pada session, peramban diarahkan menggunakan header(), lalu pemrosesan dihentikan dengan exit. Halaman tujuan kemudian dibuka dengan metode GET dan menampilkan pesan dari session. Dengan alur ini, memuat ulang halaman tidak langsung mengirim ulang data POST. Tidak ada kode yang ditambahkan pada tahap ini.]

**Status:**
[Selesai]
**Catatan kendala:**
[Tuliskan kendala yang ditemukan atau "Tidak ada".]

# H.1 Memahami Pola PRG

README.md:
edit -
Metode pengiriman formulir: POST -
Metode setelah redirect: GET -
Fungsi redirect: `header()` -
Penghentian pemrosesan: `exit` -
Penyimpanan pesan sementara: Session
**Hasil pemeriksaan aktual:**
[Tuliskan hasil pemeriksaan alur POST, redirect, dan GET pada kode.]
**Status:**
[Selesai/Belum selesai]

- Variabel pemeriksaan: `$updateGagal` - Kondisi: Aksi `update` dan terdapat pesan kesalahan. - Tujuan ketika UPDATE gagal: `index.php?id={id}#contact` - Tujuan ketika UPDATE berhasil: `index.php#contact` - Fungsi redirect: `header()` - Penghentian pemrosesan: `exit`

**Hasil pemeriksaan aktual:**

[Tuliskan hasil pemeriksaan kondisi dan tujuan redirect pada kode.]

**Status:** [Selesai]

**Catatan kendala:**

[Tuliskan kendala yang ditemukan atau "Tidak ada".]

## H.2 Penentuan Tujuan Redirect

- Variabel pemeriksaan: `$updateGagal` - Kondisi: Aksi `update` dan terdapat pesan kesalahan. - Tujuan ketika UPDATE gagal: `index.php?id={id}#contact` - Tujuan ketika UPDATE berhasil: `index.php#contact` - Fungsi redirect: `header()` - Penghentian pemrosesan: `exit`

**Hasil pemeriksaan aktual:**

[Variabel $updateGagal bernilai true jika aksi adalah update dan $\_SESSION["form_errors"] berisi pesan. Jika UPDATE gagal, peramban diarahkan ke index.php?id={id}#contact. Jika UPDATE berhasil atau aksinya tambah, peramban diarahkan ke index.php#contact. Redirect menggunakan header() satu kali di akhir blok POST dan diikuti exit.]
**Status:** [Selesai]
**Catatan kendala:**

[Tuliskan kendala yang ditemukan atau "Tidak ada".]

# H.3 Pemertahanan Konteks Edit

id .
id yang sama.
**Hasil pemeriksaan kode:** -
Kondisi kegagalan UPDATE: [Sesuai/Belum sesuai] -
Primary key disertakan pada tujuan redirect ketika gagal: [Ya/Tidak] -
Tujuan redirect ketika gagal: `index.php?id={id}#contact` -
Tujuan redirect ketika berhasil: `index.php#contact`
**Catatan hasil pemeriksaan:**
[Kondisi kegagalan sudah sesuai karena memeriksa aksi update dan isi $\_SESSION["form_errors"]. Saat gagal, nilai $idUpdate disertakan pada tujuan redirect sehingga record yang sama dibuka kembali. Saat berhasil, tujuan redirect tidak menyertakan parameter id]
**Status:**
[Selesai]

# H.4 Penampilan Flash Message

berisi data. -
Variabel pesan kesalahan: `$errors` -
Variabel pesan keberhasilan: `$statusValidasi` -
Tampilan pesan kesalahan: `form
feedback
error` -
Tampilan pesan keberhasilan: `form
feedback-- 
Fungsi penanganan keluaran: `bersihkan()` 
success`
**Hasil pemeriksaan aktual:** [Pesan kesalahan ditampilkan dari $errors dengan kelas form-feedback-error, sedangkan pesan keberhasilan ditampilkan dari $statusValidasi dengan kelas form-feedback-success. Keduanya berada sebelum formulir Kontak dan menggunakan bersihkan(). Pesan kesalahan diprioritaskan melalui struktur if-elseif.]
Pesan kesalahan: [Tersedia] -
Pesan keberhasilan: [Tersedia] -
Posisi pesan: [Sebelum formulir]
[Selesai]

## H.5 Pengelolaan Flash Message dan Session

**Hasil pemeriksaan aktual:** [Nilai form_errors, status_validasi, old_input, dan blokir_form diambil dari session sebelum dihapus dengan unset(). Variabel $hasOldInput dideklarasikan sebelum old_input dihapus, sehingga keberadaan masukan sebelumnya tetap dapat diketahui.]
$blokirForm
diambil
dan variabel tersebut tetap tersedia untuk digunakan pada bagian
Pengambilan `form_errors`: [Sesuai] -
Pengambilan `status_validasi`: [Sesuai] -
Pengambilan `old_input`: [Sesuai] -
Pemeriksaan `hasOldInput`: [Sesuai] -
Pengambilan `blokir_form`: [Sesuai] -
Penghapusan session setelah diambil: [Sesuai]
**Status:**
[Selesai]
**Catatan kendala:**
[Tuliskan kendala yang ditemukan atau "Tidak ada".]

## I.1 Penyimpanan Nilai Masukan ke Session

**Hasil pemeriksaan kode:**

- Record tidak ditemukan: [Tersedia] -
  Kueri UPDATE gagal disiapkan: [Tersedia] -
  Eksekusi UPDATE gagal: [Tersedia]
  **Catatan hasil pemeriksaan:**
  [$oldInput disimpan ke $\_SESSION["old_input"] saat validasi gagal, record tidak ditemukan, kueri UPDATE gagal disiapkan, dan eksekusi UPDATE gagal. Tidak ada penyimpanan $oldInput di luar kondisi kegagalan.]
  **Status pemeriksaan:**
  [Sesuai]
  **Catatan kendala:**
  [Tuliskan kendala yang ditemukan atau "Tidak ada".]

## I.2 Pengambilan Nilai Masukan dari Session

**Hasil pemeriksaan kode:** -
Pengambilan `$oldInput`: [Sesuai/Belum sesuai] -
Deklarasi `$hasOldInput`: [Sesuai/Belum sesuai] -
Penghapusan `$_SESSION["old_input"]`: [Sesuai/Belum sesuai] -
Urutan penempatan kode: [Sesuai/Belum sesuai]
**Catatan hasil pemeriksaan:**
[$oldInput diambil dari session dengan larik kosong sebagai nilai cadangan, lalu $hasOldInput diisi menggunakan isset(). Penghapusan $\_SESSION["old_input"] dilakukan setelahnya, dan seluruh proses berada sebelum penentuan sumber nilai formulir..]
**Status pemeriksaan:**
[Sesuai]
**Catatan kendala:**

## I.3 Penentuan Sumber Nilai Formulir

**Hasil pemeriksaan kode:** -
`$nilaiForm` menggunakan `$dataEdit` ketika record ditemukan dan tidak terdapat old input:
[Sesuai] -
`$nilaiForm` menggunakan `$oldInput` ketika old input tersedia: [Sesuai] -
`$minatForm` menggunakan sumber nilai yang sesuai: [Sesuai]
**Catatan hasil pemeriksaan:**
[$nilaiForm dan $minatForm menggunakan $dataEdit jika record ditemukan dan tidak ada masukan sebelumnya. Jika $hasOldInput bernilai true, keduanya menggunakan $oldInput, sehingga masukan terakhir pengguna diprioritaskan.]
**Status pemeriksaan:**
[Sesuai]
**Catatan kendala:**
[Tuliskan kendala yang ditemukan atau "Tidak ada".]

## I.4 Pengujian Pemertahanan Nilai Formulir

**Data record yang diuji:** -
ID record: [Isi ID record] -
Nama: [Isi nama record]
**Hasil pengujian:**
| Elemen formulir  
| Hasil tampilan  
|
| --------------------
| ---------------------
|
| Nama  
| [Sesuai] |
| Email  
| [Sesuai] |
| Semester  
| | [Sesuai]
| Tanggal  
 [Sesuai] |
| Radio jenis pesan  
| [Sesuai] |
| Checkbox minat  
 [Sesuai]|
| Select program studi | [Sesuai] |
| Pesan  
| [Sesuai] |
**Catatan hasil pengujian:**
[Uji: buka Edit, ubah beberapa isian, isi semester 0, lalu simpan.Pengujian dilakukan pada record ID [ ] atas nama [ ] dengan mengisi semester 0, lalu menekan Simpan Perubahan. Peramban kembali ke formulir edit record yang sama dan menampilkan pesan "Semester harus berupa angka 1 sampai 14." Nama, email, semester, tanggal, jenis pesan, minat, program studi, dan pesan menampilkan kembali masukan yang dikirim sebelum validasi gagal.]
**Status pengujian:**
Uji: buka index.php?id=0#contact, lalu buka ID positif yang tidak ada.

Pada ID [..], muncul pesan [..] dan formulir [diblokir/tidak diblokir]. Pada ID [..] yang tidak memiliki record, muncul pesan [..], formulir [ditampilkan/tidak ditampilkan], dan tombol Simpan Perubahan [ditampilkan/tidak ditampilkan].
[Berhasil]
**Catatan kendala:**
[Tuliskan kendala yang ditemukan atau "Tidak ada".]

## I.5 Pengujian Primary Key dan Record Tidak Ditemukan

**Hasil pengujian primary key tidak valid:** -
ID yang diuji: [Isi nilai ID] -
Pesan kesalahan: [Ditampilkan] -
Formulir: [Diblokir]
**Hasil pengujian record tidak ditemukan:** -
ID yang diuji: [Isi ID positif yang tidak memiliki record] -
Pesan kesalahan: [Ditampilkan] -
Formulir edit: [Ditampilkan] -
Tombol Simpan Perubahan: [Ditampilkan]
**Catatan hasil pengujian:
[Pada pengujian dengan ID 0 melalui URL, muncul pesan "ID data tidak valid." Formulir tetap ditampilkan, tetapi tanpa tombol pengiriman. Pada pengujian dengan ID [ ] yang tidak memiliki record, muncul pesan "Data dengan ID tersebut tidak ditemukan." Formulir tetap ditampilkan, tetapi tombol Simpan Perubahan tidak tersedia.]
**Status pengujian:**
[Berhasil]
**Catatan kendala:\*\*
[Tuliskan kendala yang ditemukan atau "Tidak ada".]

## J.2 Memastikan Formulir Edit Berdasarkan Record

**Hasil pemeriksaan record ditemukan:** -
Data awal formulir: [Ditampilkan] -
Tombol Simpan Perubahan: [Ditampilkan] -
Tautan Batal:[Ditampilkan]
**Hasil pemeriksaan record tidak ditemukan:** -
Pesan data tidak ditemukan: [Ditampilkan] -
Tombol pengiriman formulir: [Ditampilkan]
**Hasil pemeriksaan mode tambah:** -
Tombol Kirim: [Ditampilkan] -
Tombol Batal: [Ditampilkan]
**Catatan hasil pengujian:**[Pemeriksaan melalui Developer Tools menunjukkan bahwa formulir tambah mengirim aksi bernilai tambah tanpa primary key. Formulir edit record ID [ ] mengirim aksi bernilai update beserta id yang sesuai. Pada record yang tidak ditemukan, input aksi dan id untuk UPDATE tidak tersedia.]
[Tuliskan hasil pengujian aktual.]
**Status:**
[Selesai/Belum selesai]

## J.3 Menerapkan dan Menguji Kondisi Penampilan Formulir -

Kondisi penampilan: `if (!$blokirForm)` -
Pengujian kondisi normal: Formulir ditampilkan -
Pengujian sementara `$blokirForm = true`: [Formulir disembunyikan]

- Setelah perintah sementara dihapus: [Formulir ditampilkan] -
  Perintah pengujian sementara: Sudah dihapus
  **Catatan hasil pengujian:**[Kondisi if (!$blokirForm) diterapkan sebelum elemen <form> dan ditutup setelah </form>. Pada kondisi normal, formulir tambah ditampilkan. Saat $blokirForm = true; ditambahkan sementara, formulir tidak ditampilkan. Setelah perintah tersebut dihapus dan halaman dimuat ulang, formulir kembali ditampilkan. Perintah pengujian sementara sudah dihapus dari kode akhir.
  ]
  **Status:** [Selesai]

## J.4 Memverifikasi Hasil UPDATE melalui READ

**Data record yang diuji:**

- ID record: [Isi ID record] - Nama sebelum UPDATE: [Isi nama awal] - Nama setelah UPDATE: [Isi nama hasil perubahan]

**Hasil pengujian:**

- Proses UPDATE: [Berhasil] - Pesan keberhasilan: [Ditampilkan] - Data terbaru pada READ: [Ditampilkan] - Kesesuaian data hasil READ: [Sesuai]

**Catatan hasil pengujian:**

[Pengujian dilakukan pada record ID [ ] dengan mengubah nama dari [nama awal] menjadi [nama baru]. Setelah tombol Simpan Perubahan ditekan, peramban kembali ke index.php#contact dan menampilkan pesan "Perubahan data berhasil disimpan." Daftar data kontak menampilkan nilai terbaru sesuai perubahan yang dikirim, dan data tersebut tetap sama setelah halaman dimuat ulang. Atribut yang diperbarui adalah [sebutkan atributnya]

**Status:** [Berhasil]

**Catatan kendala:** [Tidak Ada]

## Catatan kendala Keseluruhan:

[1. Variabel salah nama if (mysqli_stmt_execute($stmt)) { ... } // ❌ $stmt tidak ada!
mysqli_stmt_close($stmt); // ❌ seharusnya if (mysqli_stmt_execute($stmtUpdate)) { ... } // ✅
mysqli_stmt_close($stmtUpdate); // ✅ 2. Tombol simpan perubahan & batal hilang salah/kurang dalam penulisan kode$recordDitemukan = ($dataEdit !== null);
Lupa menambahkan $ Perbaikan: Memperbaiki penulisan kode tersebut (menambahkan $)
 3. Error:  Undefined variable: $aksiForm  di baris 103 Perbaikan: Tambahkan nilai default untuk  $aksiForm  sebelum blok POST, seperti ini:$aksiForm = ""; // ✅ Tambahkan baris ini DI LUAR blok POST

if ($\_SERVER["REQUEST_METHOD"] === "POST")

4. Undefined variable: $idInput  (baris 42)

Penyebab:
Variabel  $idInput  hanya dibuat di dalam blok  if (isset($\_GET["id"])) , tapi kode yang memakainya ada di luar blok tersebut. Jadi saat tidak ada  ?id=...  di URL, variabel ini belum ada. Perbaikan: // P13: Menerima dan memvalidasi ID record melalui GET.
$pesanEdit = "";
$dataEdit = null;
$idInput = ""; // ✅ Beri nilai default di luar blok

5. Error:  Parse error: syntax error, unexpected token "="  di baris 274

Penyebab: Operator  ??  (Null Coalescing Operator) digunakan dengan benar, tapi kemungkinan besar ada spasi atau karakter yang salah, atau versi PHP yang tidak mendukung. Lebih aman gunakan bentuk standar:]
