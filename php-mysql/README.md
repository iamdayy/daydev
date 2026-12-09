# Daydev Studio — PHP & MySQL

Versi PHP sederhana dari halaman publik Daydev Studio. Versi ini memakai PHP native, PDO, dan MySQL tanpa framework atau dependency Composer.

## Fitur

- Halaman beranda, tentang, dan kontak.
- Nama situs dan informasi kontak dibaca dari tabel `site_settings`.
- Formulir kontak menyimpan pesan ke tabel `contact_messages`.
- PDO prepared statements, validasi input, output escaping, dan token CSRF sederhana.
- CSS responsif dan pengalih tema digunakan bersama dari versi HTML statis.

## Kebutuhan

- PHP 8.1 atau lebih baru.
- MySQL 8.0+ atau MariaDB yang kompatibel.
- Ekstensi PHP `pdo_mysql` dan `mbstring`.

## Instalasi

1. Buat database dan tabel dengan menjalankan `database/schema.sql` melalui phpMyAdmin atau MySQL CLI.
2. Atur environment variable koneksi database:

   | Variable | Default |
   | --- | --- |
   | DB_HOST | 127.0.0.1 |
   | DB_PORT | 3306 |
   | DB_NAME | daydev_db |
   | DB_USER | root |
   | DB_PASS | (kosong) |

3. Jalankan dari folder `php-mysql`:

   ```bash
   php -S localhost:8000
   ```

4. Buka http://localhost:8000.

## Struktur

```
php-mysql/
├── about.php
├── contact.php
├── index.php
├── assets/
│   ├── site.css
│   └── site.js
├── database/
│   └── schema.sql
└── includes/
    ├── bootstrap.php
    ├── footer.php
    └── header.php
```

## Catatan keamanan

- Jangan commit kredensial database.
- Gunakan akun MySQL khusus aplikasi dengan hak akses minimum, bukan akun root, untuk deployment.
- Nonaktifkan tampilan error PHP di production dan gunakan HTTPS.
- Pesan formulir saat ini disimpan untuk ditindaklanjuti secara manual; belum ada dashboard/admin atau email otomatis.
