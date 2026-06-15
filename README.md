# Chzan Photobox 📸🎬

Aplikasi Photobooth Kios premium berbasis web yang dibuat menggunakan **CodeIgniter 4** dan **Vanilla CSS**. Aplikasi ini mendukung pengambilan foto secara bertahap (slot-by-slot) sesuai template frame yang dipilih, live filter real-time, pengaturan crop/posisi foto, dan pembuatan **Live Photo (Video Strip .webm)**.

---

## 🌟 Fitur Utama

1. **Multi-Slot Photo Session:** Pengambilan foto bertahap sesuai template frame yang dipilih (misal: 3 slot foto vertikal).
2. **Live Filter Real-time:** Pilihan filter estetik (Original, B&W, Sepia, Cold, Warm, Crema, Clarendon) yang langsung merender pratinjau kamera, foto (JPG), dan video (WebM).
3. **Crop & Position Adjustment:** Fitur seret (drag), perbesar (zoom), cubit (pinch), dan geser untuk menyesuaikan posisi foto dalam bingkai.
4. **Live Photo Generator:** Merekam gerakan sebelum/sesudah jepretan di setiap slot, lalu menyusunnya menjadi video strip strip bergerak berbentuk WebM.
5. **Admin Frame Manager:** Kelola template frame secara dinamis di panel admin `/admin/frames`.
6. **Dual Download:** Unduh hasil akhir berupa **JPG (Foto Strip)** dan **WebM (Live Photo Video)**.

---

## 🛠️ Persyaratan Sistem

- **PHP** `>= 8.2` (dengan ekstensi `intl`, `mbstring`, dan `pdo_pgsql` / `pgsql` diaktifkan)
- **PostgreSQL** Database
- **Composer** (untuk instalasi library dependensi PHP)
- Browser modern dengan akses webcam/kamera (Chrome, Edge, Safari, Firefox)

---

## 🚀 Cara Instalasi & Menjalankan Project

Ikuti langkah-langkah berikut untuk setup project setelah melakukan **git clone**:

### 1. Duplikasi & Konfigurasi Environment File
Salin file `.env` dari template default:
```bash
cp env .env
```
Buka file `.env` baru tersebut, lalu sesuaikan konfigurasi database PostgreSQL Anda:
```env
database.default.hostname = localhost
database.default.database = nama_database_anda
database.default.username = username_postgres_anda
database.default.password = password_postgres_anda
database.default.DBDriver = Postgre
database.default.port = 5432
```

### 2. Install Dependensi PHP
Jalankan composer untuk mengunduh library CodeIgniter 4:
```bash
composer install
```
*(Atau jika composer tidak terinstall secara global, gunakan: `php composer.phar install`)*

### 3. Jalankan Migrasi & Seeder Database
Buat tabel database dan isi data konfigurasi awal:
```bash
php spark migrate
php spark db:seed SettingsSeeder
```

### 4. Konfigurasi Web Server / Virtual Host
Arahkan dokumen root virtual host server lokal Anda (seperti Laragon, Herd, XAMPP, Nginx, atau Apache) ke direktori **`public/`** dari project ini.

Contoh lokal domain:
- `https://photobox.test` -> mengarah ke folder `/public`

*(Catatan: Aplikasi ini membutuhkan koneksi aman HTTPS atau localhost agar browser mengizinkan akses ke kamera).*

---

## 📂 Struktur Folder Utama

- `app/Controllers/` - Logika alur aplikasi (seperti `Home.php` untuk kamera, `Session.php` untuk sesi jepretan).
- `app/Database/` - Berisi file `Migrations` dan `Seeds` pengaturan database.
- `app/Views/` - Tampilan UI utama aplikasi (`camera.php`).
- `public/assets/` - Aset statis seperti file CSS (`css/index.css`) dan javascript.
- `public/uploads/` - Lokasi penyimpanan hasil foto dan file frame yang diunggah.
