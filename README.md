# Lab10Web - Praktikum 10: PHP OOP dan Framework Modular

| | |
|---|---|
| Nama | Fernando Dermawan |
| NIM | 312510476 |
| Mata Kuliah | Pemrograman Web |

## Deskripsi Project

Aplikasi PHP berbasis OOP dengan struktur modular: class library (`Form`, `Database`), module (`artikel`, `kategori`), template bersama, front controller dengan routing whitelist, halaman 404, dan URL rewrite memakai `.htaccess`. Aplikasi menyediakan CRUD Artikel dan Kategori.

## Kebutuhan Perangkat

- PHP 8.x + Apache (XAMPP/Laragon), modul `mod_rewrite` aktif dan `AllowOverride All`
- MySQL/MariaDB
- Browser dan Visual Studio Code

## Instalasi

1. Salin isi repository ini ke folder `lab10_php_oop` di docroot (mis. `C:\xampp\htdocs\lab10_php_oop`).
2. Nyalakan Apache dan MySQL.
3. Import `database.sql` melalui phpMyAdmin (atau `mysql -u root < database.sql`).
4. Sesuaikan `config.php` (host, username, password, db_name).
5. Buka `http://localhost/lab10_php_oop/`.

> Jika nama folder bukan `lab10_php_oop`, ubah `base_url` di `config.php` dan `RewriteBase` di `.htaccess`.

## Konfigurasi Database

Database `latihan_oop` berisi tabel `users`, `kategori`, dan `artikel` (lihat `database.sql`). Seluruh query yang menerima input memakai prepared statement.

## Struktur Folder

```
Lab10Web/
├── .htaccess
├── config.php
├── index.php               (front controller / router)
├── database.sql
├── class/
│   ├── Database.php
│   └── Form.php
├── module/
│   ├── artikel/  index.php, tambah.php, ubah.php, hapus.php, _form.php
│   └── kategori/ index.php, tambah.php, ubah.php, hapus.php
├── template/     header.php, sidebar.php, footer.php
├── assets/style.css
├── screenshots/
└── Latihan: mobil.php, mahasiswa.php, produk.php, form_input.php,
             terima_form.php, test_db.php, tambah_user.php
```

## Daftar Route

| URL | File |
|---|---|
| `/artikel/index` (default) | module/artikel/index.php |
| `/artikel/tambah` | module/artikel/tambah.php |
| `/artikel/ubah?id=..` | module/artikel/ubah.php |
| `/artikel/hapus` (POST) | module/artikel/hapus.php |
| `/kategori/index` | module/kategori/index.php |
| `/kategori/tambah` | module/kategori/tambah.php |
| `/kategori/ubah?id=..` | module/kategori/ubah.php |
| `/kategori/hapus` (POST) | module/kategori/hapus.php |
| selain di atas | 404 |

Semua route didaftarkan pada whitelist di `index.php`.

## Langkah Praktikum dan Screenshot

### 1. Class Mobil (`mobil.php`)
Class dengan property `private`, constructor, `gantiWarna()`, dan `tampilkanInfo()`; dua object dibuat dengan data berbeda.

![Class Mobil](screenshots/01-mobil.png)

### 2. Latihan 1 - Class Mahasiswa (`mahasiswa.php`)
Class `Mahasiswa` (nim, nama, programStudi) dengan tiga object. Mengubah program studi satu object tidak mengubah object lain.

![Mahasiswa](screenshots/02-mahasiswa.png)

### 3. Class Form (`class/Form.php`, `form_input.php`)
Mendukung field text, password, textarea, select, radio, checkbox, dan date, plus atribut `required`, nilai default, pengisian ulang nilai, dan pesan error. Latihan 2: field tanggal lahir, required, default, dan halaman penerima POST (`terima_form.php`).

![Penggunaan Form](screenshots/03-form.png)

### 4. Class Database (`class/Database.php`, `test_db.php`)
Koneksi MySQLi dengan konfigurasi dari `config.php`, method baca/insert/delete memakai prepared statement.

![Koneksi Database](screenshots/04-database.png)

### 5. Integrasi Form + Database (`tambah_user.php`)

![Integrasi](screenshots/05-integrasi.png)

### 6. Struktur Direktori Modular

![Struktur Direktori](screenshots/06-struktur.png)

### 7. Template (header, sidebar, footer)

![Template](screenshots/07-template.png)

### 8. Routing dan 404

![Routing](screenshots/08-routing.png)
![404](screenshots/08b-404.png)

### 9. Pengujian CRUD (Artikel dan Kategori)

![CRUD](screenshots/09-crud.png)

## Langkah Pengujian

1. `/artikel/index` menampilkan daftar artikel.
2. `/artikel/tambah`: kirim form kosong, harus muncul pesan error dan data tidak hilang. Isi lengkap, data tersimpan.
3. `/artikel/ubah?id=1`: data terisi otomatis, simpan perubahan.
4. Tombol Hapus pada daftar menghapus data (POST + konfirmasi).
5. Ulangi untuk modul kategori. Nama kategori duplikat ditolak.
6. `/admin/rahasia` menampilkan halaman 404.
7. Uji input berisi tanda kutip dan karakter khusus (`O'Brien "x" <b>`). Data tersimpan dan tampil aman (di-escape).

## Kendala dan Solusi

Isi sesuai pengalaman sendiri. Contoh yang umum terjadi:

| Kendala | Solusi |
|---|---|
| URL `/artikel/index` menghasilkan 404 dari Apache | Aktifkan `mod_rewrite`, set `AllowOverride All`, samakan `RewriteBase` dengan nama folder |
| Koneksi database gagal | Periksa service MySQL dan `config.php`, pastikan database sudah di-import |
| Redirect setelah simpan tidak jalan ("headers already sent") | Router memakai output buffering (`ob_start()`) |
| CSS tidak tampil | Gunakan path aset dengan `base_url` dari `config.php` |

## Jawaban Pertanyaan Pemahaman

1. **Class vs object:** class adalah cetak biru (mis. `Mobil`); object adalah hasil instansiasi (`$mobilA = new Mobil()`), masing-masing punya data sendiri.
2. **Constructor:** method `__construct()` yang otomatis dijalankan saat object dibuat dengan `new`, untuk mengisi nilai awal property.
3. **Visibility:** `public` bisa diakses dari mana saja; `private` hanya dari class itu sendiri; `protected` dari class itu dan turunannya.
4. **`$this`:** referensi ke object yang sedang menjalankan method, dipakai untuk mengakses property/method miliknya.
5. **File class tidak menghasilkan halaman:** file class hanya berisi deklarasi (definisi) tanpa memanggil/mencetak apa pun. Kode baru berjalan ketika file dimuat dan object dibuat/dipanggil.
6. **Alur Form:** `require_once` file class, `new Form(action, submit)`, panggil `addField()` per field, (opsional `setValues()`/`setErrors()`), lalu `displayForm()` untuk mencetak HTML.
7. **Class Database:** mengelola koneksi dan operasi data (query, baca, insert, update, delete) sehingga halaman tidak menulis kode koneksi/SQL berulang.
8. **Konfigurasi dipisah:** agar kredensial mudah diganti per lingkungan tanpa mengubah class, dan tidak ikut di-hardcode di logika class.
9. **Module vs template:** module berisi halaman/fitur (logika dan konten per fitur); template berisi layout bersama (header, sidebar, footer) yang membungkus konten module.
10. **Front controller:** `index.php` menjadi pintu masuk tunggal: memuat class, membaca URL, memilih route, memanggil template dan modul.
11. **`.htaccess`:** aturan rewrite meneruskan semua URL yang bukan file/folder nyata ke `index.php/<path>`, sehingga URL tidak perlu menulis `index.php`.
12. **Whitelist route:** hanya route terdaftar yang boleh dimuat, mencegah pengguna memanggil file sembarangan lewat manipulasi URL.
13. **SQL injection:** input yang digabung ke string SQL bisa mengubah makna query. Prepared statement memisahkan SQL dan data (`?` + `bind_param`) sehingga input selalu diperlakukan sebagai nilai, bukan kode SQL.
14. **Alur request:** browser kirim request, Apache menerapkan rewrite ke `index.php`, router membaca path dan memilih route di whitelist, template header dimuat, modul dijalankan (memakai Form/Database), template footer dimuat, lalu HTML dikirim ke browser.
