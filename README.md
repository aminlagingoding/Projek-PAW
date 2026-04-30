# Struktur Direktori Proyek Praktikum-7

Proyek ini adalah aplikasi web manajemen pengguna dengan fitur login, registrasi, dan admin panel.

## 📁 Struktur Direktori

```
Praktikum-7/
├── assets/                          # File aset statis
│   ├── css/                         # File CSS
│   │   ├── style.css               # Stylesheet untuk login dan register
│   │   └── welcome.css             # Stylesheet untuk halaman welcome
│   └── images/                      # File gambar
│       └── image.png               # Gambar proyek
│
├── src/                             # Source code utama
│   ├── config/                      # Konfigurasi database
│   │   └── connectDb.php           # Koneksi ke database MySQL (PDO)
│   │
│   ├── auth/                        # Authentikasi & otorisasi
│   │   ├── login_proccess.php      # Proses login pengguna
│   │   ├── register_process.php    # Proses registrasi pengguna
│   │   └── logout.php              # Proses logout
│   │
│   ├── pages/                       # Halaman utama
│   │   ├── login.html              # Halaman login
│   │   ├── Register.html           # Halaman registrasi
│   │   └── welcome.php             # Halaman selamat datang (dashboard)
│   │
│   └── admin/                       # Halaman admin & member
│       ├── admin.php               # Halaman admin khusus
│       └── member_admin.php        # Halaman member & admin
│
├── account/                         # Manajemen akun pengguna
│   ├── delete_account.php          # Proses hapus akun
│   └── update_username.php         # Proses ubah username
│
└── README.md                        # File dokumentasi ini
```

## 🔄 Alur Aplikasi

### Proses Login

1. User membuka `src/pages/login.html`
2. Form di-submit ke `src/auth/login_proccess.php`
3. Kredensial diverifikasi dengan database (via `src/config/connectDb.php`)
4. Jika berhasil, user diarahkan ke `src/pages/welcome.php`
5. Jika gagal, user kembali ke halaman login

### Proses Registrasi

1. User membuka `src/pages/Register.html`
2. Form di-submit ke `src/auth/register_process.php`
3. Data pengguna disimpan ke database
4. User diarahkan ke halaman login

### Halaman Dashboard (Welcome)

1. User hanya bisa akses jika sudah login
2. Tersedia fitur:
   - Ubah Username → memproses melalui `account/update_username.php`
   - Logout → memproses melalui `src/auth/logout.php`
   - Hapus Akun → memproses melalui `account/delete_account.php`

### Halaman Admin

- `src/admin/admin.php` - Hanya bisa diakses oleh user dengan role "admin"
- `src/admin/member_admin.php` - Bisa diakses oleh role "admin" dan "member"

## 🗄️ Database

Database: `web_praktikum`
Tabel: `users`

**Struktur tabel users:**

- `username` - Username unik pengguna
- `email` - Email pengguna
- `password` - Password pengguna
- `role` - Role pengguna (user, member, admin)

## 🔧 Konfigurasi Database

Edit file `src/config/connectDb.php` untuk menyesuaikan dengan konfigurasi database Anda:

```php
$servername = "localhost";
$db_username = "root";
$db_password = "";
$dbname = "web_praktikum";
```

## 📌 Catatan Penting

1. **Security**: Gunakan password hashing (password_hash/password_verify) untuk produksi
2. **Session**: Semua halaman yang memerlukan login telah diperiksa session
3. **Path References**: Semua referensi path telah diperbarui sesuai struktur direktori baru
4. **CSS Files**: Semua file CSS sudah dipindahkan ke folder `assets/css/`

## 🚀 Cara Menjalankan

1. Pastikan XAMPP sudah berjalan
2. Letakkan proyek di `htdocs` folder XAMPP
3. Import database dari file SQL (jika ada)
4. Buka browser dan akses: `http://localhost/Praktikum-7/src/pages/login.html`

---

_Dokumentasi terakhir diperbarui: 30 April 2026_
