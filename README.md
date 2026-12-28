# ELVARA — Renewable Energy Solution

Website company profile **ELVARA** berbasis **PHP Native (tanpa framework) + MySQL (PDO) + HTML5/CSS3/Vanilla JS**, dilengkapi **Admin CMS** penuh. Berjalan di **XAMPP** dan kompatibel dengan **cPanel / shared hosting**.

> Seluruh konten bawaan (layanan, produk, portfolio, artikel, angka statistik, visi/misi, dsb.) adalah **contoh** dan ditandai `is_dummy` / label “Contoh”. Info kontak (alamat, email, WhatsApp, jam operasional) sudah diisi data asli. Tidak ada kapasitas proyek, sertifikasi, atau pencapaian perusahaan yang diklaim — semuanya dapat diganti lewat Admin.

## Fitur

**Website publik**
- Beranda etalase: hero dengan pencarian, belanja per kategori, produk unggulan, belanja per merek, cara pesan, profil singkat, artikel. Proyek dan statistik baru tampil setelah berisi data asli.
- Tentang Kami, Produk (pencarian, filter kategori dan merek, urutan, galeri, spesifikasi, “Tanyakan Produk” via WhatsApp/form), Portfolio (filter, detail, galeri), Blog (kategori, pencarian, artikel terkait, share), Hubungi Kami (form tersimpan ke DB), Privacy Policy, Terms & Conditions, halaman 404.
- Gerak: smooth scroll (Lenis, khusus mouse/trackpad), reveal saat scroll (IntersectionObserver + CSS), parallax ringan (CSS scroll-driven, bila didukung browser), transisi antar halaman (View Transitions), navbar menyingkir saat scroll turun. Menghormati `prefers-reduced-motion`; konten tetap tampil bila JS gagal dimuat.
- SEO: URL bersih, meta title/description per halaman, Open Graph/Twitter Card, canonical, JSON-LD, `sitemap.xml` dan `robots.txt` dinamis, HTML semantik, lazy loading.
- Marketing: GA4, Meta Pixel, verifikasi Search Console dan domain Meta (Admin › Pengaturan Website › Marketing). Event: `generate_lead` / `Lead` saat formulir terkirim, `contact_click` / `Contact` saat WhatsApp, email, atau telepon diklik. Hanya aktif bila `APP_ENV=production`; data pribadi pengunjung tidak dikirim.

**Admin CMS** (`/admin`)
- Login aman (throttling, sesi diperkuat, timeout, ganti sandi wajib di login pertama).
- Dashboard, Tentang Kami (ringkasan, visi, misi, nilai inti, komitmen, mengapa Elvara, intro beranda, statistik), Layanan, Produk (multi-gambar, spesifikasi), Portfolio (galeri), Blog (editor rich text, draft/terbit, SEO per artikel), Kategori untuk tiap modul, Pesan Masuk (baca/belum dibaca, hapus), Pengaturan Website (logo, favicon, kontak, sosial media, hero/CTA, banner halaman, SEO default, footer & legal), Pengaturan Akun.
- CRUD lengkap dengan upload gambar (divalidasi, dikonversi ke WebP), slug otomatis, urutan, aktif/nonaktif, SEO title/description.

## Struktur Folder

```
index.php            Front controller (routing URL bersih)
.htaccess            Rewrite, proteksi folder internal, header keamanan, cache
config/              Loader .env, konfigurasi, koneksi PDO
includes/            Helper, auth, repository query, komponen UI, header/footer, CRUD engine admin
pages/               Template halaman publik (+ sitemap.xml & robots.txt dinamis)
admin/               Panel admin (login, dashboard, modul CRUD, pengaturan, pesan)
assets/              css, js, vendor (Lenis lokal), fonts, images (brand, placeholders), dist (hasil build)
uploads/             Media unggahan admin (konten tidak di-commit)
database/            schema.sql (struktur) dan elvara.sql (struktur + data contoh)
tools/               Skrip bantu CLI (build aset, reset sandi admin, generator)
```

## Struktur Database

Database `elvara` (InnoDB, utf8mb4). Semua query memakai PDO prepared statement.

| Tabel | Fungsi |
|---|---|
| `users` | Akun admin (hash `password_hash`, flag `must_change_password`) |
| `login_attempts` | Pembatasan percobaan login (per IP & akun) |
| `website_settings` | Pengaturan situs (key/value: logo, kontak, hero, SEO, legal, …) |
| `company_profile` | Konten Tentang Kami & bagian beranda (per `section_key`) |
| `service_categories`, `services` | Kategori dan layanan |
| `product_categories`, `products`, `product_images` | Kategori, produk, galeri produk |
| `portfolio_categories`, `portfolios`, `portfolio_images` | Kategori, proyek, galeri proyek |
| `blog_categories`, `blog_posts` | Kategori dan artikel (draft/published) |
| `contact_messages` | Pesan dari formulir kontak/produk |

Relasi memakai foreign key (`ON DELETE SET NULL` untuk kategori, `CASCADE` untuk galeri), slug unik, dan indeks untuk kolom filter/urutan.

## Instalasi di XAMPP (Windows)

1. Pasang XAMPP (PHP ≥ 8.1 dengan ekstensi `pdo_mysql`, `mbstring`, `gd` (+WebP), `fileinfo`) dan jalankan **Apache** + **MySQL**.
2. Salin folder proyek ke `C:\xampp\htdocs\Elvara`.
> Sudah punya database dari versi sebelumnya? Jangan impor ulang (isi lama akan terhapus). Impor saja file terbaru di `database/updates/`.

3. Buat database dan impor data:
   - phpMyAdmin → *New* → nama `elvara`, collation `utf8mb4_unicode_ci` → *Import* → pilih `database/elvara.sql`; atau lewat terminal:
     ```powershell
     C:\xampp\mysql\bin\mysql.exe -uroot -e "CREATE DATABASE IF NOT EXISTS elvara CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
     Get-Content database\elvara.sql -Raw | C:\xampp\mysql\bin\mysql.exe -uroot --default-character-set=utf8mb4 elvara
     ```
4. Salin konfigurasi: `copy .env.example .env`, lalu sesuaikan `DB_USER`/`DB_PASS` bila MySQL Anda memakai kata sandi.
5. Pastikan `mod_rewrite` aktif dan `AllowOverride All` untuk `htdocs` (bawaan XAMPP sudah demikian).
6. Buka **http://localhost/Elvara/** (website) dan **http://localhost/Elvara/admin/** (admin).

## Akun Admin Awal & Mengganti Kata Sandi

- Username: `admin` (email `admin@elvara.local`).
- Kata sandi awal **acak** dan tidak disimpan di repositori (hanya hash-nya yang ada di `database/elvara.sql`). Pemilik instalasi lokal menerimanya dari pengembang; untuk membuat ulang kapan saja:
  ```powershell
  php tools\reset-admin-password.php admin
  ```
  Skrip mencetak kata sandi baru satu kali (atau gunakan `php tools\reset-admin-password.php admin "KataSandiBaru1"`). Dapat juga membangun ulang SQL dengan sandi pilihan sendiri: `php tools/generate-sql.php "KataSandiAnda1"`.
- Saat login pertama sistem **memaksa penggantian kata sandi** (min. 10 karakter, huruf besar + kecil + angka). Setelahnya ubah kapan saja di **Admin → Pengaturan Akun**.

## Deploy ke cPanel

1. **Database**: cPanel → *MySQL® Databases* → buat database + user, beri *All Privileges*. Buka phpMyAdmin, pilih database, *Import* `database/elvara.sql`.
2. **Upload**: unggah seluruh isi proyek ke `public_html` (atau subfolder/subdomain) via File Manager/FTP. `.htaccess` harus ikut terunggah (aktifkan *Show Hidden Files*).
3. **.env**: salin `.env.example` → `.env`, isi:
   ```ini
   APP_ENV=production
   APP_DEBUG=0
   APP_URL=https://www.domainanda.com    # tanpa slash di akhir; sertakan subfolder bila ada
   DB_HOST=localhost
   DB_NAME=cpuser_elvara
   DB_USER=cpuser_elvara
   DB_PASS=sandi-database
   ASSET_MIN=1
   ```
4. **PHP**: pilih PHP 8.1+ di *Select PHP Version* dan aktifkan `pdo_mysql`, `mbstring`, `gd`, `fileinfo`, `intl`/`iconv`.
5. **Izin**: folder `uploads/` harus dapat ditulis (755 atau 775 sesuai host). File `.env` sebaiknya 640/600.
6. **HTTPS**: aktifkan SSL (AutoSSL) lalu paksa HTTPS dengan menambahkan di awal `.htaccess`:
   ```apache
   RewriteEngine On
   RewriteCond %{HTTPS} off
   RewriteRule ^(.*)$ https://%{HTTP_HOST}/$1 [L,R=301]
   ```
7. Login ke `/admin`, ganti kata sandi, lengkapi **Pengaturan Website** (kontak, WhatsApp, logo, SEO) dan ganti konten contoh. Kirim `https://domainanda.com/sitemap.xml` ke Google Search Console.

> Aset minified sudah disertakan di `assets/dist/`. Setelah mengubah `assets/css/style.css` atau `assets/js/app.js`, jalankan `php tools/build.php` lalu commit hasilnya.

## Keamanan

- Kata sandi: `password_hash()` / `password_verify()` (bcrypt/argon sesuai PHP), re-hash otomatis, pembatasan login (6 percobaan / 15 menit), sesi `HttpOnly` + `SameSite=Lax` (+`Secure` di HTTPS), `session_regenerate_id` saat login, timeout & fingerprint sesi.
- CSRF token pada semua form (publik & admin), honeypot + time-trap + rate limit + deteksi duplikat pada formulir kontak.
- PDO prepared statements; semua output di-escape (`e()`); HTML rich text disaring whitelist DOM (`sanitize_html`).
- Upload: validasi MIME (finfo) + `getimagesize`, batas ukuran, nama acak, re-encode ke WebP; eksekusi script di `uploads/` diblokir.
- `.htaccess` memblokir `config/`, `includes/`, `pages/`, `database/`, `tools/`, `.env`, `*.sql`; header `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`.
- Tidak ada rahasia di repositori: `.env` di-ignore, hanya `.env.example` yang ikut.

## Penggunaan Konten & Gambar

Gambar bawaan adalah ilustrasi SVG buatan sendiri di `assets/images/placeholders/` agar tidak ada link rusak. Ganti lewat Admin (upload otomatis dioptimalkan ke WebP). Logo Elvara yang diberikan dipakai apa adanya (navbar, footer, login admin, favicon) — varian terang untuk latar gelap dibuat dengan mengganti warna navy menjadi putih tanpa mengubah bentuk.

## Pengujian

Lihat ringkasan pengujian pada laporan akhir proyek. Pengecekan manual yang disarankan setelah deploy: semua rute publik (200), halaman 404, kirim formulir kontak (sukses/invalid/CSRF), login/logout admin, CRUD tiap modul, upload gambar valid & tidak valid, tampilan mobile/tablet/desktop.

## Lisensi

Hak cipta © Elvara. Seluruh hak dilindungi. Pustaka pihak ketiga: Lenis (MIT); font Manrope (SIL OFL).
