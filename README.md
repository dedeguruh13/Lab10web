# Lab10Web — PHP OOP dan Framework Modular

**Nama:** Guruh Khaerullah Kusvhi  
**NIM:** 312310630  
**Kelas:** I251DC — Teknik Informatika, Universitas Pelita Bangsa  
**Mata Kuliah:** Pemrograman Web — Praktikum 10

---

## 1. Deskripsi Project

Project ini adalah hasil Praktikum 10: penerapan **Object-Oriented Programming (OOP)** pada PHP dan pembangunan **aplikasi modular** dengan front controller dan routing.

Isi project:
- Praktik class dan object (`Mobil`, `Mahasiswa`, `Produk`).
- Class library **Form** (form dinamis) dan **Database** (MySQLi + prepared statement).
- Integrasi Form dan Database (`tambah_user.php`).
- Aplikasi modular CRUD **Artikel** dan **Kategori** dengan template bersama, router whitelist, halaman 404, dan URL rewrite `.htaccess`.

## 2. Kebutuhan Perangkat

- PHP 8.x dan Apache (MAMP / XAMPP / Laragon)
- MySQL / MariaDB
- Browser (Chrome, Firefox, Safari)
- Visual Studio Code
- Modul Apache `mod_rewrite` aktif dan `AllowOverride All`

## 3. Instalasi

1. Clone repository ini ke folder docroot web server dengan nama folder **`lab10_php_oop`**:
   - MAMP (macOS): `/Applications/MAMP/htdocs/lab10_php_oop`
   - XAMPP (Windows): `C:\xampp\htdocs\lab10_php_oop`
   ```bash
   git clone https://github.com/dedeguruh13/Lab10Web.git lab10_php_oop
   ```
2. Jalankan Apache dan MySQL.
3. Import database (lihat bagian 4).
4. Buka di browser:
   - MAMP: `http://localhost:8888/lab10_php_oop/`
   - XAMPP: `http://localhost/lab10_php_oop/`

> Jika nama folder berbeda, ubah `RewriteBase` di file `.htaccess`.

## 4. Konfigurasi Database

1. Buka phpMyAdmin, lalu import file **`database.sql`**. File ini membuat database `latihan_oop` berisi tabel `users`, `kategori`, dan `artikel` beserta data contoh.
2. Sesuaikan `config.php`:

```php
$config = [
    "host"     => "localhost",
    "username" => "root",
    "password" => "root",   // MAMP: "root", XAMPP/Laragon: ""
    "db_name"  => "latihan_oop",
    "port"     => 8889      // MAMP: 8889, XAMPP/Laragon: 3306
];
```

3. Uji koneksi lewat `http://localhost:8888/lab10_php_oop/test_koneksi.php`. Jika berhasil, muncul tulisan **"Koneksi database berhasil."**

Skema tabel:

| Tabel | Kolom |
|---|---|
| `users` | id, nama, email (unik) |
| `kategori` | id, nama, deskripsi |
| `artikel` | id, judul, kategori_id (FK), status (draft/publish), tag, isi, created_at |

## 5. Struktur Folder

```
lab10_php_oop/
├── .htaccess               # URL rewrite ke index.php
├── config.php              # konfigurasi koneksi database
├── database.sql            # skema + data contoh
├── index.php               # front controller & router (whitelist)
├── class/
│   ├── Form.php            # class library form dinamis
│   └── Database.php        # class library database (prepared statement)
├── module/
│   ├── artikel/
│   │   ├── _form.php       # helper form & validasi artikel (bukan route)
│   │   ├── index.php       # daftar artikel
│   │   ├── tambah.php      # tambah artikel
│   │   ├── ubah.php        # ubah artikel
│   │   └── hapus.php       # hapus artikel (POST)
│   └── kategori/
│       ├── index.php
│       ├── tambah.php
│       ├── ubah.php
│       └── hapus.php
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
├── assets/
│   └── style.css
├── mobil.php               # 2.2 Praktik class Mobil
├── mahasiswa.php           # Latihan 1 — class Mahasiswa
├── produk.php              # Pengayaan A — class Produk
├── form_input.php          # 4.2 + Latihan 2 — penggunaan class Form
├── proses_form.php         # Latihan 2 — halaman penerima POST
├── test_koneksi.php        # 5.3 — uji koneksi database
├── latihan_database.php    # Latihan 3 — baca/insert/delete user
├── tambah_user.php         # 6 — integrasi Form + Database
└── screenshots/            # screenshot hasil praktikum
```

## 6. Daftar Route

Base URL: `/lab10_php_oop`

| URL | File modul | Keterangan |
|---|---|---|
| `/` atau `/artikel/index` | module/artikel/index.php | Daftar artikel |
| `/artikel/tambah` | module/artikel/tambah.php | Form tambah artikel |
| `/artikel/ubah?id=1` | module/artikel/ubah.php | Form ubah artikel |
| `/artikel/hapus` (POST) | module/artikel/hapus.php | Hapus artikel |
| `/kategori/index` | module/kategori/index.php | Daftar kategori |
| `/kategori/tambah` | module/kategori/tambah.php | Form tambah kategori |
| `/kategori/ubah?id=1` | module/kategori/ubah.php | Form ubah kategori |
| `/kategori/hapus` (POST) | module/kategori/hapus.php | Hapus kategori |
| Route lain, mis. `/admin/rahasia` | — | **404** Modul atau halaman tidak ditemukan |

Halaman latihan (diakses langsung, tanpa router): `mobil.php`, `mahasiswa.php`, `produk.php`, `form_input.php`, `test_koneksi.php`, `latihan_database.php`, `tambah_user.php`.

## 7. Penjelasan Per Bagian

### 2.2 Class Mobil — `mobil.php`
Class `Mobil` memiliki property private `warna`, `merk`, `harga`, constructor dengan nilai default, method `gantiWarna()` dan `tampilkanInfo()`. `$mobilA` diubah warnanya, `$mobilB` tidak ikut berubah, sehingga terbukti setiap object independen.

![Class Mobil](screenshots/01_mobil.png)

### Latihan 1 — `mahasiswa.php`
Class `Mahasiswa` (nim, nama, programStudi) dengan constructor, `tampilkanData()`, dan `ubahProgramStudi()`. Dibuat tiga object. Hanya program studi `$mhs1` yang diubah, dan `$mhs2` serta `$mhs3` tetap, sehingga object terbukti independen.

![Latihan 1](screenshots/02_mahasiswa.png)

### 4. Class Form — `class/Form.php` & `form_input.php`
Form mendukung tipe `text`, `password`, `textarea`, `select`, `radio`, `checkbox`, ditambah pengembangan Latihan 2:
- tipe **`date`** (tanggal lahir) dan `email`
- atribut **`required`** melalui parameter `$attrs`
- **nilai default** untuk select (Agama = Islam) dan textarea (Alamat)
- `setValues()` agar data input tetap tampil saat validasi gagal, dan `setErrors()` untuk pesan error per field

`proses_form.php` menerima POST dan menampilkan data kembali dengan `htmlspecialchars()`. Checkbox `hobi[]` dapat mengirim beberapa nilai sekaligus.

![Class Form](screenshots/03_form.png)
![Hasil POST](screenshots/04_proses_form.png)

### 5. Class Database — `class/Database.php`
Konfigurasi koneksi dipisah ke `config.php`. Semua operasi yang menerima input (insert, update, delete, select by id) memakai **prepared statement** melalui helper `run()`.

`latihan_database.php` (Latihan 3) menampilkan seluruh user, menambah, dan menghapus user, lengkap dengan pesan berhasil/gagal.

![Koneksi Database](screenshots/05_koneksi.png)
![Latihan 3](screenshots/06_latihan_database.png)

### 6. Integrasi Form + Database — `tambah_user.php`
Form dibuat oleh class `Form`, penyimpanan dilakukan oleh class `Database`, dan pemrosesan POST serta validasi ditangani di halaman aplikasi.

### 7–9. Aplikasi Modular, Routing, dan Template
- `index.php` menjadi **front controller**: memuat class library, membaca `PATH_INFO`, mencocokkan route dengan **whitelist**, lalu memuat template dan modul.
- `.htaccess` meneruskan URL seperti `/lab10_php_oop/artikel/tambah` ke `index.php/artikel/tambah`.
- Setiap file modul dan template dilindungi dari akses langsung dengan pengecekan `defined("BASE_URL")`.
- Hapus data hanya bisa lewat **POST**, dan pesan sukses ditampilkan dengan *flash message* (session).

![Struktur Folder](screenshots/07_struktur.png)
![Daftar Artikel](screenshots/08_artikel_index.png)
![Halaman 404](screenshots/09_404.png)

### 10. Tugas Integrasi Utama
CRUD **Artikel** dibangun di atas struktur modular: form tambah/ubah memakai class `Form`, operasi data memakai class `Database`, halaman dikelompokkan di `module/artikel/`, layout memakai `template/`, dan URL bersih lewat `.htaccess`.

### 11. Latihan Pengayaan
- **A.** `produk.php`: class `Produk` (kode, nama, harga, stok) dengan `ubahHarga()`, `tambahStok()`, `tampilkanInfo()`. Property private, perubahan hanya lewat method, ada validasi nilai negatif.
- **B.** Form artikel berisi judul, kategori (select), status (radio), tag (checkbox), dan isi (textarea). Ada validasi server-side (judul minimal 5 karakter, isi wajib, status valid). Pesan error tampil di bawah field **tanpa menghilangkan data input**.
- **C.** Method `getAllArtikel`, `getArtikel`, `insertArtikel`, `updateArtikel`, `deleteArtikel` memakai prepared statement. Diuji dengan input `Uji O'Reilly "kutip" <b>` dan `isi'); DROP TABLE artikel; --`. Data tersimpan apa adanya dan tabel tetap aman.
- **D.** Modul **kategori** (index, tambah, ubah, hapus) sudah ditambahkan ke sidebar dan whitelist route. Route tidak valid menghasilkan 404.

![Tambah Artikel + Validasi](screenshots/10_artikel_validasi.png)
![Daftar Kategori](screenshots/11_kategori.png)

## 8. Screenshot (Poin 14 no. 3)

### Class Mobil
![Kode class Mobil](screenshots/00a_kode_mobil.png)
![Output class Mobil](screenshots/01_mobil.png)

### Class Form
![Kode class Form](screenshots/00b_kode_class_form.png)

### Penggunaan Form
![Form input mahasiswa](screenshots/03_form.png)
![Hasil POST](screenshots/04_proses_form.png)

### Koneksi Database
![Kode class Database](screenshots/00c_kode_class_database.png)
![Uji koneksi](screenshots/05_koneksi.png)
![Latihan 3 — insert/delete user](screenshots/06_latihan_database.png)
![Integrasi Form + Database](screenshots/16_tambah_user.png)

### Struktur Direktori
![Struktur direktori](screenshots/07_struktur.png)

### Template
![Kode template header](screenshots/00f_kode_template.png)

### Routing
![Kode router index.php](screenshots/00d_kode_router.png)
![Kode .htaccess](screenshots/00e_kode_htaccess.png)
![Halaman 404](screenshots/09_404.png)

### Hasil Pengujian CRUD
![Read — daftar artikel](screenshots/08_artikel_index.png)
![Validasi form](screenshots/10_artikel_validasi.png)
![Create — tambah berhasil](screenshots/12_crud_tambah_berhasil.png)
![Update — form ubah](screenshots/13a_crud_ubah_form.png)
![Update — ubah berhasil](screenshots/13b_crud_ubah_berhasil.png)
![Delete — hapus berhasil](screenshots/14_crud_hapus_berhasil.png)
![CRUD kategori](screenshots/11_kategori.png)

### Latihan lain
![Latihan 1 — Mahasiswa](screenshots/02_mahasiswa.png)
![Pengayaan A — Produk](screenshots/15_produk.png)

## 9. Langkah Pengujian

| No | Pengujian | Hasil yang diharapkan |
|---|---|---|
| 1 | Buka `mobil.php` | Info mobil pertama, setelah ganti warna, dan mobil kedua tampil |
| 2 | Buka `mahasiswa.php` | Hanya data mahasiswa pertama yang berubah |
| 3 | Buka `form_input.php`, submit kosong | Browser menahan karena field `required` |
| 4 | Isi form lengkap dan centang beberapa hobi | `proses_form.php` menampilkan semua data, hobi dipisah koma |
| 5 | Buka `test_koneksi.php` | "Koneksi database berhasil." |
| 6 | `latihan_database.php`: tambah user lalu hapus | Muncul pesan "Berhasil", tabel ter-update |
| 7 | Tambah user dengan email yang sama | Muncul pesan "Gagal" |
| 8 | Buka `/lab10_php_oop/artikel/index` | Daftar artikel tampil dengan layout template |
| 9 | `/artikel/tambah`, isi judul "abc" dan isi kosong | Pesan error tampil, data input tetap ada |
| 10 | Tambah artikel valid | Redirect ke daftar + pesan "Artikel berhasil ditambahkan." |
| 11 | Klik **Ubah**, ganti data, lalu simpan | Data berubah di daftar |
| 12 | Klik **Hapus**, lalu konfirmasi | Artikel hilang + pesan berhasil |
| 13 | CRUD di menu Kategori | Semua operasi berhasil |
| 14 | Buka `/lab10_php_oop/admin/rahasia` | Halaman **404** |
| 15 | Buka `/lab10_php_oop/module/artikel/index.php` langsung | "Akses langsung tidak diizinkan." |

## 10. Jawaban Pertanyaan

### Latihan 3 no. 6 — Mengapa input tidak boleh langsung digabung ke string SQL?
Jika input digabung langsung, misalnya `"... WHERE id = " . $_GET['id']`, penyerang bisa menyisipkan perintah SQL sendiri (**SQL injection**). Contohnya `1 OR 1=1` untuk membaca semua data, atau `1; DROP TABLE users` untuk menghapus tabel. Dengan prepared statement, struktur query dikirim lebih dulu dan input dikirim terpisah sebagai **data**, sehingga input tidak pernah dieksekusi sebagai perintah SQL.

### 13. Pertanyaan Pemahaman

**1. Perbedaan class dan object.**
Class adalah cetak biru yang mendefinisikan property dan method, sedangkan object adalah wujud nyata (instance) dari class. Contoh: `Mobil` adalah class, dan `$mobilA = new Mobil()` serta `$mobilB = new Mobil("Hijau", "Toyota", 250000000)` adalah dua object dengan data berbeda.

**2. Fungsi constructor dan kapan `__construct()` dijalankan.**
Constructor dipakai untuk menyiapkan nilai awal property. `__construct()` dijalankan **otomatis saat object dibuat** dengan operator `new`.

**3. Perbedaan public, private, dan protected.**
`public` bisa diakses dari dalam maupun luar class. `private` hanya bisa diakses dari dalam class yang mendeklarasikannya. `protected` bisa diakses dari class itu sendiri dan class turunannya (pewarisan).

**4. Fungsi `$this`.**
`$this` adalah referensi ke object yang sedang aktif. Dengan `$this`, method bisa mengakses property dan method lain milik object itu sendiri, misalnya `$this->warna = $warnaBaru`.

**5. Mengapa class library tidak langsung menghasilkan halaman ketika file class dibuka?**
Karena file class hanya berisi **deklarasi** class (definisi property dan method), bukan kode yang dieksekusi. Halaman baru dihasilkan ketika file lain memuat class (`require_once`), membuat object, lalu memanggil method-nya, misalnya `displayForm()`.

**6. Alur penggunaan class Form.**
`require_once` file `Form.php`, lalu buat object `new Form($action, $submit)`, tambahkan field dengan `addField()` (nama, label, tipe, opsi), opsional isi nilai atau error dengan `setValues()`/`setErrors()`, dan terakhir panggil `displayForm()` untuk mencetak HTML form.

**7. Tanggung jawab class Database.**
Mengelola koneksi ke database (membaca konfigurasi, membuka koneksi, mengatur charset) dan menyediakan method operasi data (`query`, ambil data, insert, update, delete) yang aman memakai prepared statement, sehingga halaman lain tidak perlu menulis kode koneksi berulang.

**8. Mengapa konfigurasi koneksi dipisahkan dari class Database?**
Agar pengaturan (host, user, password, nama database) bisa diubah di satu tempat tanpa menyentuh kode class, mudah disesuaikan antar lingkungan (MAMP, XAMPP, server), dan kredensial lebih mudah dijaga, misalnya tidak diunggah ke repository publik untuk server produksi.

**9. Perbedaan module dan template.**
**Module** berisi halaman atau fitur aplikasi (misalnya daftar, tambah, ubah artikel). Isinya berbeda-beda per halaman. **Template** berisi komponen layout bersama (header, sidebar, footer) yang sama di setiap halaman dan membungkus konten module.

**10. Fungsi index.php sebagai front controller.**
Menjadi satu-satunya pintu masuk aplikasi. Semua request melewati `index.php`, yang memuat class library, memulai session, membaca URL, memilih route yang sesuai, lalu menyusun template dan modul. Dengan begitu logika umum cukup ditulis sekali.

**11. Bagaimana .htaccess meneruskan URL ke index.php?**
Dengan `mod_rewrite`: `RewriteCond %{REQUEST_FILENAME} !-f` dan `!-d` mengecek bahwa yang diminta bukan file atau folder asli. Jika benar, `RewriteRule ^(.*)$ index.php/$1` meneruskan request, misalnya `artikel/tambah` menjadi `index.php/artikel/tambah`. Bagian setelah `index.php` dibaca PHP sebagai `$_SERVER["PATH_INFO"]`.

**12. Mengapa router perlu whitelist route?**
Agar hanya file modul yang memang direncanakan yang bisa dijalankan. Jika path file dibentuk langsung dari URL, penyerang bisa memanggil file lain yang tidak seharusnya diakses, misalnya dengan `../` (*path traversal*). Route yang tidak terdaftar otomatis menghasilkan 404.

**13. Risiko SQL injection dan bagaimana prepared statement membantu.**
SQL injection memungkinkan penyerang membaca, mengubah, atau menghapus data, bahkan melewati login, dengan menyisipkan perintah SQL melalui input. Prepared statement memisahkan **struktur query** (dengan placeholder `?`) dari **data input** yang dikirim lewat `bind_param()`. Database memperlakukan input selalu sebagai nilai, bukan perintah.

**14. Alur request browser hingga konten modul tampil.**
Browser meminta `/lab10_php_oop/artikel/tambah`. Apache dan `.htaccess` meneruskannya ke `index.php/artikel/tambah`. `index.php` memuat class library, membaca `PATH_INFO`, lalu mencocokkan `artikel/tambah` di whitelist. Setelah itu `template/header.php` (dan sidebar) dimuat, kemudian `module/artikel/tambah.php` dijalankan dengan memakai `Form` dan `Database`. Terakhir `template/footer.php` dimuat, dan HTML lengkap dikirim kembali ke browser.

## 11. Kendala dan Solusi

| Kendala | Solusi |
|---|---|
| URL `/artikel/index` menghasilkan 404 dari Apache (bukan dari router) | Mengaktifkan `mod_rewrite`, memastikan `AllowOverride All`, dan menyesuaikan `RewriteBase` dengan nama folder |
| Koneksi database gagal di MAMP | Password MySQL MAMP adalah `root` dan port-nya `8889`, sehingga `config.php` disesuaikan |
| `Cannot modify header information` saat redirect setelah simpan data | Menambahkan `ob_start()` di `index.php` karena template header sudah tercetak sebelum modul melakukan redirect |
| Data input hilang saat validasi gagal | Menambahkan method `setValues()` pada class Form untuk mengisi ulang nilai dari `$_POST` |
| Checkbox tag hanya menyimpan satu nilai | Memakai nama `tag[]` agar dikirim sebagai array, lalu disimpan dengan `implode(",")` |
| File modul bisa dibuka langsung tanpa router | Menambahkan pengecekan `if (!defined("BASE_URL")) exit;` di setiap modul dan template |
| Path CSS salah saat URL bertingkat (`/artikel/tambah`) | Memakai helper `url()` berbasis `BASE_URL` sehingga path aset selalu absolut |
