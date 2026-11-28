# 🏫 Web Sekolah - Sistem Autentikasi Multi-Role

Aplikasi web sekolah berbasis **Laravel 12** yang dilengkapi dengan sistem autentikasi multi-role (Admin & Siswa) menggunakan Laravel Breeze dan Tailwind CSS.

---

## 🚀 Fitur Utama

- 🔐 **Autentikasi Multi-Role**: Sistem login cerdas yang memisahkan hak akses antara **Admin** dan **Siswa**.
- 🛡️ **Role-Based Middleware (`CheckRole`)**: Proteksi halaman ketat untuk mencegah akses tanpa izin (*unauthorized action* / 403 Forbidden).
- 📊 **Dashboard Khusus**:
  - **Dashboard Admin**: Halaman khusus untuk pengelolaan sistem sekolah.
  - **Dashboard Siswa**: Halaman khusus untuk informasi siswa.
- 🎨 **Tampilan Modern & Responsif**: Dibangun dengan komponen modern dan Tailwind CSS.

---

## 👥 Role & Hak Akses

| Role | Email Demo | Password Demo | Hak Akses Dashboard |
| :--- | :--- | :--- | :--- |
| **Admin** | `adminsekolah@gmail.com` | *(password akun)* | `/admin/dashboard` |
| **Siswa** | `siswa@gmail.com` | *(password akun)* | `/siswa/dashboard` |

---

## 🛠️ Tech Stack

- **Framework**: Laravel 12
- **Bahasa Pemrograman**: PHP 8.2+
- **Styling**: Tailwind CSS
- **Database**: MySQL (Laragon)
- **Autentikasi**: Laravel Breeze

---

## 💻 Panduan Instalasi & Menjalankan

1. **Clone repository ini:**
   ```bash
   git clone https://github.com/gueewazz19/web-sekolah.git
   cd web-sekolah
   ```

2. **Install dependency PHP:**
   ```bash
   composer install
   ```

3. **Konfigurasi Environment:**
   Salin `.env.example` menjadi `.env` lalu sesuaikan konfigurasi database Anda:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Jalankan Migrasi Database:**
   ```bash
   php artisan migrate
   ```

5. **Jalankan Server Lokal:**
   ```bash
   php artisan serve
   ```
   Akses aplikasi di browser melalui: `http://127.0.0.1:8000`

---

## 👨‍💻 Author

Dibuat dengan dedikasi untuk project pembelajaran web sekolah.
