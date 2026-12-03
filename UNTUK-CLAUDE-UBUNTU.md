# Handover Document: SI-PANTAS → Ubuntu Server
> Dokumen ini dibuat untuk Claude AI di server Ubuntu agar bisa memahami konteks proyek
> dan membantu proses setup/deployment. Baca seluruh dokumen sebelum mulai.

---

## 1. GAMBARAN PROYEK

**Nama:** SI-PANTAS (Sistem Pemantauan Terintegrasi & Notifikasi Supervisi)

**Apa ini:**
Aplikasi web internal berbasis Laravel untuk pegawai Kanwil DJPb (Kantor Wilayah Direktorat
Jenderal Perbendaharaan) dan KPPN (Kantor Pelayanan Perbendaharaan Negara). Fokus awal:
Kanwil DJPb Provinsi Aceh, dirancang untuk bisa direplikasi ke Kanwil DJPb provinsi lain.

**Tujuan:**
Mengubah pekerjaan manual (Excel, PDF, proses manual) menjadi berbasis web:
- Monitoring → upload langsung, langsung terpetakan
- Upload, verifikasi, dan proses persetujuan laporan
- Fitur-fitur lain untuk memudahkan Kanwil DJPb dan KPPN

**Pengguna:** Puluhan s.d. ratusan user (pegawai internal ASN + PPNPN). Bukan aplikasi publik.

---

## 2. TECH STACK (WAJIB DIPASANG DI SERVER)

| Komponen | Versi | Keterangan |
|----------|-------|------------|
| **PHP** | **8.3+** | Wajib, minimal 8.3 |
| **Laravel** | **13.x** | Framework utama |
| **Livewire** | 4.3 | Komponen reaktif server-side |
| **Alpine.js** | 3.x | JS ringan untuk interaktivitas frontend |
| **Tailwind CSS** | 4.0 | Utility-first CSS framework |
| **MySQL** | 8.0+ | Database utama |
| **Node.js** | 20+ LTS | Untuk build asset (Vite/npm) |
| **npm** | terbaru | Package manager JS |
| **Composer** | 2.x | Package manager PHP |
| **Nginx** | terbaru | Web server (direkomendasikan) |

**PHP Extensions yang WAJIB aktif:**
```
php8.3-fpm, php8.3-mysql, php8.3-mbstring, php8.3-xml, php8.3-bcmath,
php8.3-curl, php8.3-zip, php8.3-tokenizer, php8.3-fileinfo, php8.3-dom,
php8.3-intl, php8.3-gd
```

**Packages Composer penting:**
- `livewire/livewire` ^4.3
- `spatie/laravel-activitylog` ^5.0

**Packages npm penting:**
- `vite` ^8.0 (build tool)
- `@tailwindcss/vite` ^4.0
- `laravel-vite-plugin` ^3.1
- `@alpinejs/collapse`, `@alpinejs/sort`

---

## 3. STATUS PENGEMBANGAN SAAT INI

Proyek dikembangkan di Windows (Laragon) dan sudah selesai untuk tahap awal.

### Yang sudah SELESAI (100%):
- ✅ Database & Model
- ✅ Auth & Session (Login, Register, Cek Pendaftaran)
- ✅ Role & Permission (Superadmin, Admin Kanwil, Admin KPPN, user biasa, Sekretaris)
- ✅ Layout & Navigasi (sidebar dinamis per role)
- ✅ Master Data (kantor, jabatan, dll)
- ✅ Alur Registrasi (self-register ASN + admin daftarkan)
- ✅ Panel Admin (Daftar User, Detail User, reset password, jabatan tambahan)
- ✅ Panel User (Profil, avatar, ganti password/email)
- ✅ Log Aktivitas (spatie/laravel-activitylog)
- ✅ Dashboard per role
- ✅ Sistem Menu Dinamis
- ✅ Notifikasi in-app
- ✅ Fitur Pengaduan & Feedback (tiket)
- ✅ Fitur Chat internal
- ✅ Redesign Halaman Login (two-panel, animasi latar, logo animasi, favicon)
- ✅ Kelola Latar Login (Basic: 3 animasi; Epic: Cuaca dinamis)
- ✅ Kelola Slide & Logo (tabel auth_slides, logo_peta)
- ✅ UI Form Daftar & Cek Pendaftaran

### Yang BELUM dibangun (antrian berikutnya):
- ⏳ Logo otomatis per-kanwil/KPPN di dashboard (infrastruktur sudah ada)
- ⏳ Broadcast/Pengumuman ke seluruh user via Dashboard
- ⏳ Fitur Operasional (upload Excel, verifikasi, persetujuan laporan) — target Juni 2026

---

## 4. STRUKTUR FOLDER PROYEK

```
SI-PANTAS/
├── app/
│   ├── Http/Controllers/
│   ├── Livewire/           ← Semua komponen Livewire
│   │   ├── Auth/           ← AuthPage, TokenDisplay, FirstLogin*
│   │   ├── Admin/          ← PanelTiket, dll
│   │   └── ...
│   ├── Models/             ← Eloquent models
│   └── ...
├── database/
│   ├── migrations/         ← Semua migrasi database
│   └── seeders/            ← Data awal (kantor, jabatan, menu, dll)
├── public/
│   └── favicon.svg         ← Favicon custom (lingkaran biru + peta Aceh + radar)
├── resources/
│   ├── css/app.css         ← Tailwind + animasi logo + custom scrollbar
│   ├── js/app.js           ← Alpine.js + plugins
│   └── views/
│       ├── layouts/
│       │   ├── auth.blade.php   ← Layout halaman auth (login/register)
│       │   └── app.blade.php    ← Layout utama aplikasi
│       └── livewire/
├── routes/web.php
├── composer.json
├── package.json
└── vite.config.js
```

---

## 5. AKUN TEST (untuk testing setelah deploy)

| NIP | Password | Role | Keterangan |
|-----|----------|------|------------|
| `197501011999031001` | `Admin@12345` | User biasa | Budi Santoso, Ka.Seksi IA Kanwil Aceh |
| `198001012005011001` | `Admin@1234` | Superadmin | Kepala Kanwil Aceh |

---

## 6. CARA MENDAPATKAN FILE PROYEK

File proyek ada di komputer Windows user, path: `d:\Latihan\TesClaude\SI-PANTAS`

**Opsi transfer ke server Ubuntu:**

### Opsi A — Zip & Upload via SCP/SFTP (paling mudah)
```bash
# Di Windows, zip dulu (tanpa folder vendor/ dan node_modules/)
# Lalu di server Ubuntu:
scp /path/to/SI-PANTAS.zip user@server-ip:/var/www/

# Di server Ubuntu:
cd /var/www
unzip SI-PANTAS.zip
cd SI-PANTAS
composer install --no-dev --optimize-autoloader
npm install
npm run build
```

### Opsi B — Git (jika sudah ada remote repo)
```bash
git clone <repo-url> /var/www/SI-PANTAS
cd /var/www/SI-PANTAS
composer install --no-dev --optimize-autoloader
npm install
npm run build
```

### Yang TIDAK perlu di-transfer (abaikan/hapus):
- `vendor/` — akan di-generate ulang oleh `composer install`
- `node_modules/` — akan di-generate ulang oleh `npm install`

---

## 7. LANGKAH SETUP SERVER (PHASE 2)

Ini yang diminta Claude AI di Ubuntu untuk dipasang. Pasang berurutan:

### Step 6 — Install Nginx
```bash
sudo apt update
sudo apt install nginx -y
sudo systemctl enable nginx
sudo systemctl start nginx
```

### Step 7 — Install MySQL
```bash
sudo apt install mysql-server -y
sudo systemctl enable mysql
sudo systemctl start mysql
sudo mysql_secure_installation
# Buat database & user untuk SI-PANTAS:
sudo mysql -u root -p
```
```sql
CREATE DATABASE si_pantas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'sipantas'@'localhost' IDENTIFIED BY 'password_kuat_disini';
GRANT ALL PRIVILEGES ON si_pantas.* TO 'sipantas'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### Step 8 — Install PHP 8.3 + Extensions
```bash
sudo add-apt-repository ppa:ondrej/php -y
sudo apt update
sudo apt install php8.3 php8.3-fpm php8.3-mysql php8.3-mbstring php8.3-xml \
  php8.3-bcmath php8.3-curl php8.3-zip php8.3-tokenizer php8.3-fileinfo \
  php8.3-dom php8.3-intl php8.3-gd -y
```

### Step 8b — Install Composer
```bash
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
composer --version
```

### Step 8c — Install Node.js 20 LTS + npm
```bash
curl -fsSL https://deb.nodesource.com/setup_20.x | sudo -E bash -
sudo apt install nodejs -y
node --version   # harus 20.x
npm --version
```

---

## 8. KONFIGURASI .ENV UNTUK PRODUKSI

Setelah file proyek ada di server, buat `.env` dari `.env.example`:
```bash
cp .env.example .env
php artisan key:generate
```

Ubah bagian ini di `.env`:
```dotenv
APP_NAME="SI-PANTAS"
APP_ENV=production
APP_DEBUG=false
APP_URL=http://ip-server-atau-domain

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=si_pantas
DB_USERNAME=sipantas
DB_PASSWORD=password_kuat_disini
```

---

## 9. KONFIGURASI NGINX UNTUK LARAVEL

Buat config Nginx:
```bash
sudo nano /etc/nginx/sites-available/si-pantas
```

Isi config:
```nginx
server {
    listen 80;
    server_name ip-server-atau-domain;
    root /var/www/SI-PANTAS/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Aktifkan & reload:
```bash
sudo ln -s /etc/nginx/sites-available/si-pantas /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

---

## 10. FINALISASI DEPLOY

```bash
cd /var/www/SI-PANTAS

# Set permission folder
sudo chown -R www-data:www-data /var/www/SI-PANTAS
sudo chmod -R 755 /var/www/SI-PANTAS
sudo chmod -R 775 storage bootstrap/cache

# Jalankan migrasi + seeder
php artisan migrate --force
php artisan db:seed --force

# Cache untuk produksi
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Build frontend assets
npm run build

# Storage link (untuk file upload)
php artisan storage:link
```

---

## 11. CATATAN PENTING UNTUK CLAUDE DI UBUNTU

1. **Selalu konfirmasi ke user** sebelum menjalankan perintah yang mengubah sistem atau database.
2. **Prinsip pengembangan:** selesaikan satu bagian sampai tuntas sebelum lanjut ke bagian berikutnya.
3. **Bahasa komunikasi:** gunakan Bahasa Indonesia dalam semua respons ke user.
4. **Stack ini semua gratis** — jangan rekomendasikan tools berbayar.
5. **Queue worker dibutuhkan** untuk notifikasi in-app dan activity log:
   ```bash
   php artisan queue:work --daemon &
   ```
   Atau gunakan Supervisor untuk production.
6. **Livewire 4.x** memerlukan PHP 8.1+, sudah terpenuhi dengan PHP 8.3.
7. **File `UNTUK-CLAUDE-UBUNTU.md`** ini adalah sumber kebenaran konteks proyek. Jika ada konflik antara dokumen ini dengan kode aktual, percaya kode aktualnya.

---

*Dokumen ini dibuat otomatis pada 2026-06-02 dari memory sesi pengembangan sebelumnya.*
*Untuk pertanyaan lebih lanjut tentang arsitektur atau keputusan desain, tanyakan ke user.*
