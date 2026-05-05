# Sistem Manajemen Data Mahasiswa

Aplikasi web untuk mengelola data mahasiswa dengan fitur autentikasi, CRUD operations, dan antarmuka yang user-friendly.

## Deskripsi Proyek

Sistem Manajemen Data Mahasiswa adalah aplikasi berbasis web yang dibangun menggunakan PHP dan MySQL. Aplikasi ini memungkinkan pengguna untuk melakukan login, registrasi, dan mengelola data mahasiswa secara efisien dengan antarmuka yang intuitif.

## Fitur Utama

- Sistem Autentikasi (Login dan Register)
- Manajemen Data Mahasiswa (CRUD - Create, Read, Update, Delete)
- Dashboard dengan Navigasi yang Jelas
- Responsive Design
- Keamanan Dasar dengan Sesi

## Teknologi yang Digunakan

- PHP 7.x
- MySQL / MariaDB
- HTML5
- CSS3
- JavaScript

## Struktur Proyek

```
data_mahasiswa/
├── index.php                 # File utama aplikasi
├── readme.md                 # Dokumentasi proyek
├── assets/                   # File statis
│   ├── css/                  # Stylesheet
│   │   ├── layout.css        # Style layout utama
│   │   ├── login.css         # Style halaman login
│   │   ├── mahasiswa-index.css   # Style daftar mahasiswa
│   │   ├── mahasiswa-tambah.css  # Style form tambah mahasiswa
│   │   ├── mahasiswa-ubah.css    # Style form ubah mahasiswa
│   │   └── register.css      # Style halaman registrasi
│   └── img/                  # Folder gambar
├── config/                   # Konfigurasi aplikasi
│   └── koneksi.php          # Koneksi database
├── includes/                 # Komponen yang digunakan berkali-kali
│   ├── footer.php           # Footer halaman
│   ├── header.php           # Header halaman
│   └── navbar.php           # Navigation bar
└── modules/                  # Modul fungsional
    ├── auth/                 # Modul autentikasi
    │   ├── login.php         # Logika dan tampilan login
    │   ├── logout.php        # Proses logout
    │   └── register.php      # Logika dan tampilan registrasi
    └── mahasiswa/            # Modul manajemen mahasiswa
        ├── index.php         # Tampilan daftar mahasiswa
        ├── tabel.php         # Tabel mahasiswa
        ├── tambah.php        # Tampilan form tambah mahasiswa
        ├── simpan.php        # Proses simpan data baru
        ├── ubah.php          # Tampilan form ubah mahasiswa
        ├── edit.php          # Proses update data
        └── hapus.php         # Proses hapus data
```

## Instalasi dan Setup

### Prerequisites

- Web Server (Apache, Nginx, dll)
- PHP 7.x atau lebih tinggi
- MySQL atau MariaDB
- Laragon atau XAMPP (opsional, untuk development)

### Langkah-langkah Instalasi

1. Clone atau download proyek ini ke folder htdocs (jika menggunakan Laragon/XAMPP)
   ```
   c:\laragon\www\data_mahasiswa
   ```

2. Buat database MySQL baru
   ```sql
   CREATE DATABASE data_mahasiswa;
   ```

3. Konfigurasi koneksi database di `config/koneksi.php`
   ```php
   $host = 'localhost';
   $user = 'root';
   $password = '';
   $database = 'data_mahasiswa';
   ```

4. Buat tabel mahasiswa dan users (jika belum ada)
   ```sql
   CREATE TABLE mahasiswa (
       id INT PRIMARY KEY AUTO_INCREMENT,
       nama VARCHAR(100) NOT NULL,
       nim VARCHAR(20) NOT NULL,
       email VARCHAR(100),
       telepon VARCHAR(15),
       alamat TEXT,
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
   );

   CREATE TABLE users (
       id INT PRIMARY KEY AUTO_INCREMENT,
       username VARCHAR(50) NOT NULL UNIQUE,
       email VARCHAR(100) NOT NULL UNIQUE,
       password VARCHAR(255) NOT NULL,
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
   );
   ```

5. Akses aplikasi melalui browser
   ```
   http://localhost:8000/data_mahasiswa/
   ```

## Penggunaan

### Login
- Masukkan username dan password yang sudah terdaftar
- Jika belum memiliki akun, klik pada link registrasi

### Registrasi
- Isi form registrasi dengan data yang valid
- Username dan email harus unik
- Password akan di-hash untuk keamanan

### Manajemen Data Mahasiswa
- Lihat Daftar: Navigasi ke halaman mahasiswa untuk melihat semua data
- Tambah: Klik tombol "Tambah Mahasiswa" dan isi form
- Ubah: Klik tombol edit pada data yang ingin diubah
- Hapus: Klik tombol hapus dengan konfirmasi terlebih dahulu

## File Penting

- `index.php` - Entry point aplikasi
- `config/koneksi.php` - Konfigurasi koneksi database
- `modules/auth/` - Menangani login, logout, dan registrasi
- `modules/mahasiswa/` - CRUD operations untuk data mahasiswa

## Catatan Keamanan

- Selalu gunakan prepared statements untuk query database
- Hash password menggunakan password_hash()
- Validasi input di sisi server dan client
- Gunakan session untuk autentikasi pengguna
- Jangan expose informasi sensitif dalam error messages

## Pengembangan Lebih Lanjut

Beberapa fitur yang dapat ditambahkan:
- Pencarian dan filter data mahasiswa
- Paginasi untuk data besar
- Export data ke format CSV atau PDF
- Upload foto profil mahasiswa
- Role-based access control (admin, user)
- Dashboard dengan statistik
- Validation form yang lebih komprehensif

## Troubleshooting

### Error Koneksi Database
- Pastikan MySQL server berjalan
- Periksa konfigurasi di `config/koneksi.php`
- Verifikasi username dan password database

### Session Error
- Pastikan direktori temporary PHP memiliki permission yang tepat
- Clear browser cookies dan cache jika diperlukan

### File Not Found
- Periksa struktur folder sesuai dengan dokumentasi
- Pastikan file path di require/include statement sudah benar

## Lisensi

Proyek ini tersedia untuk penggunaan pribadi dan pembelajaran.

## Kontribusi

Untuk perbaikan atau fitur baru, silakan lakukan fork dan submit pull request.

---

Dibuat dengan PHP dan MySQL
