# Panduan Menjalankan Website ELVARA (untuk Client)

Dokumen ini berisi dua hal:
- **Bagian A** — pesan siap kirim ke client (WhatsApp/email).
- **Bagian B** — prompt siap tempel untuk asisten AI (mis. Claude Code) di komputer client, agar instalasi berjalan otomatis.
- **Bagian C** — langkah manual lengkap (XAMPP dan cPanel) beserta pemecahan masalah.

> Kata sandi admin awal TIDAK ditulis di sini. Kirim terpisah lewat pesan pribadi.

---

## Bagian A — Pesan untuk Client

Halo, website ELVARA sudah siap dijalankan. Berikut cara menjalankannya di komputer Anda:

**Yang perlu disiapkan (sekali saja)**
1. Pasang XAMPP (PHP 8.1 atau lebih baru): https://www.apachefriends.org
2. Pasang Git (opsional, boleh juga unduh ZIP): https://git-scm.com

**Langkah singkat**
1. Buka XAMPP Control Panel, klik **Start** pada **Apache** dan **MySQL**.
2. Ambil kode website:
   - Dengan Git, di PowerShell: `git clone https://github.com/adedian/Elvara.git C:\xampp\htdocs\Elvara`
   - Atau unduh ZIP dari https://github.com/adedian/Elvara (tombol Code → Download ZIP), lalu ekstrak ke `C:\xampp\htdocs\Elvara`.
3. Buka http://localhost/phpmyadmin → **New** → nama database `elvara`, collation `utf8mb4_unicode_ci` → **Create**.
4. Pilih database `elvara` → tab **Import** → pilih file `C:\xampp\htdocs\Elvara\database\elvara.sql` → **Import**.
5. Di folder `C:\xampp\htdocs\Elvara`, salin `.env.example` menjadi `.env` (isinya sudah cocok untuk XAMPP bawaan).
6. Buka website: http://localhost/Elvara/
7. Buka admin: http://localhost/Elvara/admin/ — login dengan username `admin` dan kata sandi awal yang saya kirim terpisah. Anda akan diminta langsung membuat kata sandi baru.

Jika ada kendala, kirim tangkapan layar pesan error ke saya.

---

## Bagian B — Prompt untuk Asisten AI di Komputer Client

Salin teks di dalam kotak berikut ke Claude Code (atau asisten AI sejenis) yang berjalan di komputer client:

```text
Saya ingin menjalankan website ELVARA (PHP native + MySQL) di komputer Windows saya memakai XAMPP.
Repositori: https://github.com/adedian/Elvara (branch main).

Tolong lakukan langkah berikut secara berurutan, dan berhenti untuk bertanya jika ada yang gagal:

1. Periksa apakah XAMPP terpasang di C:\xampp dan PHP versinya 8.1 atau lebih baru (C:\xampp\php\php.exe -v).
   Pastikan ekstensi pdo_mysql, mbstring, gd, dan fileinfo aktif (php -m).
   Jika XAMPP belum terpasang, beri tahu saya untuk memasangnya dulu. Jangan memasangnya sendiri.
2. Clone repositori ke C:\xampp\htdocs\Elvara (git clone https://github.com/adedian/Elvara.git).
   Jika folder itu sudah ada dan berisi file, JANGAN timpa. Tanyakan dulu kepada saya.
3. Pastikan Apache dan MySQL di XAMPP berjalan. Jika belum, minta saya menyalakannya lewat XAMPP Control Panel.
4. Buat database bernama elvara (utf8mb4, utf8mb4_unicode_ci) dan impor file database\elvara.sql:
   C:\xampp\mysql\bin\mysql.exe -uroot -e "CREATE DATABASE IF NOT EXISTS elvara CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
   Get-Content database\elvara.sql -Raw | C:\xampp\mysql\bin\mysql.exe -uroot --default-character-set=utf8mb4 elvara
   Jika MySQL root saya memakai kata sandi, tanyakan kepada saya. Jangan menebak kata sandi.
5. Salin .env.example menjadi .env. Sesuaikan DB_USER dan DB_PASS hanya jika perlu. Jangan commit file .env.
6. Verifikasi dengan membuka http://localhost/Elvara/ dan http://localhost/Elvara/admin/ (cek kode HTTP 200 dan tidak ada error PHP).
7. Laporkan hasilnya dalam Bahasa Indonesia: apa yang berhasil, apa yang gagal, dan alamat yang bisa saya buka.

Catatan penting:
- Kata sandi admin awal akan saya terima dari pengembang. Jangan membuat, menebak, atau menampilkan kata sandi admin.
  Saat login pertama, sistem akan meminta saya mengganti kata sandi.
- Jangan mengubah kode sumber kecuali saya meminta.
- Jangan menjalankan git push.
```

---

## Bagian C — Langkah Manual Lengkap

### C1. Menjalankan di XAMPP (Windows)

| Langkah | Detail |
|---|---|
| 1. Pasang XAMPP | PHP 8.1+ (disarankan 8.2/8.3). Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel. |
| 2. Ambil kode | `git clone https://github.com/adedian/Elvara.git C:\xampp\htdocs\Elvara` atau unduh ZIP lalu ekstrak ke folder yang sama. |
| 3. Buat database | phpMyAdmin → New → `elvara`, collation `utf8mb4_unicode_ci`. |
| 4. Impor data | Pilih database `elvara` → Import → `database/elvara.sql`. |
| 5. Konfigurasi | Salin `.env.example` → `.env`. Default XAMPP (`DB_USER=root`, `DB_PASS` kosong) sudah cocok. |
| 6. Buka situs | http://localhost/Elvara/ |
| 7. Buka admin | http://localhost/Elvara/admin/ |

Login admin pertama:
- Username: `admin`
- Kata sandi: dikirim terpisah oleh pengembang.
- Sistem langsung meminta kata sandi baru (minimal 10 karakter, ada huruf besar, huruf kecil, dan angka).
- Setelah itu bisa diubah kapan saja di **Admin → Pengaturan Akun**.

Lupa kata sandi? Jalankan di PowerShell dari folder proyek:
```powershell
C:\xampp\php\php.exe tools\reset-admin-password.php admin
```
Skrip mencetak kata sandi baru satu kali. Setelah login, sistem meminta Anda menggantinya.

### C2. Setelah Berhasil Jalan: Yang Perlu Diisi Client

Masuk ke admin, lalu:
1. **Pengaturan Website**: alamat, telepon, email, nomor WhatsApp, media sosial, logo/favicon bila perlu, SEO default.
2. **Tentang Kami**: profil perusahaan, visi, misi, nilai inti, angka statistik. Semua angka bawaan hanya contoh.
3. **Layanan, Produk, Portfolio, Blog**: ganti konten contoh (berlabel "Contoh") dengan konten asli. Hapus atau nonaktifkan yang tidak dipakai.
4. **Pesan Masuk**: pesan dari formulir kontak masuk ke sini.
5. **Pengaturan Website › Marketing**: isi ID Google Analytics 4, ID Meta Pixel, serta kode verifikasi Search Console dan domain Meta. Data baru dikirim bila `.env` berisi `APP_ENV=production`; di komputer lokal pelacakan sengaja mati. Setelah aktif, cantumkan pemakaian cookie Google dan Meta di Privacy Policy (tab **Footer & Legal**).

### C3. Deploy ke Hosting (cPanel)

1. **Database**: cPanel → *MySQL® Databases* → buat database dan user, beri *All Privileges*. Buka phpMyAdmin → pilih database → *Import* `database/elvara.sql`.
2. **Upload**: unggah semua isi proyek ke `public_html` (atau subfolder/subdomain) lewat File Manager atau FTP. Aktifkan *Show Hidden Files* agar `.htaccess` ikut terunggah.
3. **Buat `.env`** dari `.env.example`, lalu isi:
   ```ini
   APP_ENV=production
   APP_DEBUG=0
   APP_URL=https://www.domainanda.com
   DB_HOST=localhost
   DB_NAME=cpuser_elvara
   DB_USER=cpuser_elvara
   DB_PASS=sandi-database
   ASSET_MIN=1
   ```
4. **PHP**: pilih PHP 8.1+ di *Select PHP Version*, aktifkan `pdo_mysql`, `mbstring`, `gd`, `fileinfo`.
5. **Izin**: folder `uploads/` harus bisa ditulis (755, atau 775 bila perlu).
6. **HTTPS**: aktifkan SSL (AutoSSL), lalu tambahkan di awal `.htaccess`:
   ```apache
   RewriteEngine On
   RewriteCond %{HTTPS} off
   RewriteRule ^(.*)$ https://%{HTTP_HOST}/$1 [L,R=301]
   ```
7. Login ke `/admin`, ganti kata sandi, lengkapi Pengaturan Website. Kirim `https://domainanda.com/sitemap.xml` ke Google Search Console.

### C4. Pemecahan Masalah

| Gejala | Penyebab umum | Solusi |
|---|---|---|
| Halaman putih / error koneksi database | MySQL belum jalan, atau `.env` belum dibuat/isinya salah | Nyalakan MySQL di XAMPP, cek `DB_NAME`, `DB_USER`, `DB_PASS` di `.env` |
| Semua halaman selain beranda 404 | `mod_rewrite` mati atau `.htaccess` tidak terbaca | Pastikan `AllowOverride All` di konfigurasi Apache, restart Apache. Di cPanel pastikan `.htaccess` ikut terunggah |
| Gambar/CSS tidak muncul | Folder diletakkan di tempat berbeda dari URL yang dibuka | Buka lewat `http://localhost/Elvara/`. Di hosting, isi `APP_URL` dengan benar |
| Upload gambar gagal | Folder `uploads/` tidak bisa ditulis, atau ekstensi `gd`/`fileinfo` mati | Atur izin folder, aktifkan ekstensi PHP |
| "Tabel tidak ditemukan" | `elvara.sql` belum diimpor ke database yang benar | Impor ulang ke database yang sama dengan `DB_NAME` |
| Tidak bisa login berkali-kali | Pembatasan login (6 percobaan per 15 menit) | Tunggu 15 menit, atau reset dengan `tools/reset-admin-password.php` |
| Port 80 / 3306 bentrok | Aplikasi lain memakai port yang sama (Skype, IIS, MySQL lain) | Hentikan aplikasi itu, atau ubah port di XAMPP |

### C5. Catatan Keamanan untuk Client

- Jangan membagikan file `.env` dan kata sandi admin lewat chat publik atau repositori.
- Ganti kata sandi awal pada login pertama (sistem memaksanya).
- Di hosting produksi pastikan `APP_ENV=production` dan `APP_DEBUG=0`.
- Lakukan backup rutin: ekspor database lewat phpMyAdmin dan salin folder `uploads/`.
