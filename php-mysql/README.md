# Daydev Studio — PHP & MySQL

Versi PHP native sederhana untuk halaman publik dan pengelolaan konten dasar. Menggunakan PDO dan MySQL tanpa framework atau dependency Composer.

## Fitur publik

- Halaman beranda, tentang, dan kontak.
- Informasi website dibaca dari tabel `site_settings`.
- Formulir kontak menyimpan pesan ke database.

## Panel admin

- Login admin.
- Dashboard ringkas.
- Melihat daftar dan detail pesan kontak.
- Mengubah status pesan: **Baru**, **Diproses**, atau **Selesai**.
- Menghapus pesan.
- Menambah, mengubah, dan menghapus pengaturan website (nama, email, Instagram, dan key lainnya).

## Kebutuhan

- PHP 8.1 atau lebih baru.
- MySQL 8.0+ atau MariaDB yang kompatibel.
- Ekstensi PHP `pdo_mysql` dan `mbstring`.

## Instalasi

1. Jalankan `database/schema.sql` melalui phpMyAdmin atau MySQL CLI. Untuk database lama, jalankan migrasi berikut sekali:

   ```sql
   ALTER TABLE contact_messages
     ADD COLUMN status ENUM('Baru', 'Diproses', 'Selesai') NOT NULL DEFAULT 'Baru';
   CREATE TABLE admins (
     id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
     name VARCHAR(120) NOT NULL,
     email VARCHAR(190) NOT NULL UNIQUE,
     password_hash VARCHAR(255) NOT NULL,
     created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
   ) ENGINE=InnoDB;
   ```

   Lewati migrasi di atas jika tabel sudah memiliki kolom/tabel tersebut dari schema terbaru.
2. Atur environment variable koneksi database: `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, dan `DB_PASS`.
3. Buat akun admin dari folder `php-mysql`:

   ```bash
   php database/create_admin.php
   ```

   Masukkan nama, email, dan password (minimal 12 karakter). Password disimpan dalam bentuk hash; script hanya dapat dijalankan lewat CLI.
4. Jalankan server lokal:

   ```bash
   php -S localhost:8000
   ```

5. Buka `http://localhost:8000/admin/login.php` untuk login admin.

## Struktur

```
php-mysql/
├── admin/
│   ├── login.php
│   ├── logout.php
│   ├── index.php
│   ├── admin.css
│   ├── messages/
│   └── settings/
├── database/
│   ├── schema.sql
│   └── create_admin.php
└── includes/
    ├── admin.php
    ├── bootstrap.php
    ├── header.php
    └── footer.php
```

## Keamanan dan batasan

- Semua operasi tulis panel admin memakai POST dan token CSRF.
- Query memakai prepared statements; output ditampilkan dengan escaping.
- Login memakai `password_hash()` / `password_verify()` dan regenerasi session ID.
- Gunakan HTTPS, nonaktifkan error display di production, dan gunakan akun database dengan hak minimum.
- Batasi akses ke direktori `database/` pada konfigurasi server production; script pembuatan admin tetap memeriksa SAPI CLI.
- Versi sederhana ini belum memiliki fitur lupa password, pengelolaan banyak role, atau pagination untuk pesan.
