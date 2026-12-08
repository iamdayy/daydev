# Daydev Studio — Static HTML

Folder ini berisi versi HTML, CSS, dan JavaScript biasa dari tiga halaman publik Daydev Studio:

- `index.html` — Beranda
- `about.html` — Tentang Daydev
- `contact.html` — Kontak

## Menjalankan

Tidak memerlukan Bun, Node.js, Astro, atau proses build. Buka `index.html` langsung di browser, atau jalankan server statis sederhana dari folder ini:

```bash
cd static-html
python -m http.server 8080
```

Kemudian buka `http://localhost:8080`.

## Cakupan konversi

Halaman dibuat sebagai dokumen HTML mandiri dengan satu stylesheet bersama dan sedikit JavaScript vanilla. Layout responsif, navigasi ant halaman, menu mobile, tautan WhatsApp/Instagram, FAQ native `details`, dan pengalih tema terang/gelap disertakan.

Bagian yang membutuhkan layanan backend atau runtime aplikasi asli tidak direplikasi sebagai data palsu, termasuk data portofolio/testimoni/artikel yang dimuat dari API, panel admin, autentikasi, kalkulator harga dinamis, dan komponen 3D. Untuk itu, gunakan aplikasi Astro utama.

Tampilan statis mengikuti konten publik dan arahan visual di `DESIGN.md`. Nomor WhatsApp dan akun Instagram mengikuti konfigurasi yang digunakan oleh halaman Astro saat konversi dibuat.
