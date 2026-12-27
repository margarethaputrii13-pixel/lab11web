# lab10_php_oop — Autentikasi, Manajemen Sesi & RBAC
nama:margaretha futri irwan

kelas; 1253C

NIM: 312510337

Aplikasi web modular berbasis **PHP 8+ (OOP)**, **MySQL (PDO)**, dan **custom router** yang mengintegrasikan sistem autentikasi (`Auth`), kontrol akses berbasis peran (`role`), serta fitur CRUD artikel dari Praktikum 10.

## Struktur Direktori

```text
lab10_php_oop/
├── class/
│   ├── Auth.php
│   ├── Database.php
│   └── Form.php
├── module/
│   ├── artikel/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   └── ubah.php
│   ├── auth/
│   │   ├── login.php
│   │   ├── logout.php
│   │   └── register.php
│   └── dashboard/
│       └── index.php
├── template/
│   ├── footer.php
│   ├── header.php
│   └── sidebar.php
├── .htaccess
├── config.php
└── index.php
```

## Skema Database (`latihan_oop`)

### Tabel `users`
```sql
CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(120) NOT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` VARCHAR(30) NOT NULL DEFAULT 'user',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### Tabel `artikel`
```sql
CREATE TABLE `artikel` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `judul` VARCHAR(255) NOT NULL,
  `kategori` VARCHAR(100) NOT NULL DEFAULT 'Umum',
  `status` ENUM('draft', 'publish') NOT NULL DEFAULT 'draft',
  `tag` VARCHAR(255) DEFAULT NULL,
  `isi` TEXT NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

## Daftar Route Utama

| Route | Akses | Keterangan |
| :--- | :--- | :--- |
| `/auth/register` | Publik | Registrasi akun baru (role default `user`, tanpa pilihan `admin`) |
| `/auth/login` | Publik | Login dengan verifikasi `password_verify()` & `session_regenerate_id(true)` |
| `/auth/logout` | Login | Menghapus session dan mengarahkan ke halaman login |
| `/dashboard/index` | Login | Ringkasan dashboard & data profil dari session |
| `/artikel/index` | Login | Daftar artikel + aksi hapus via `POST` |
| `/artikel/tambah` | Login | Form tambah artikel baru |
| `/artikel/ubah` | Login | Form ubah artikel berdasarkan `id` |

## Keamanan & Role

- Password disimpan memakai `password_hash()` dan dicek dengan `password_verify()`.
- Registrasi publik tidak menyediakan opsi pemilihan `role` `admin`.
- Promosi akun uji ke `admin` dilakukan langsung di database:
  ```sql
  UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
  ```
- Route/modul pengelolaan khusus admin dilindungi pengecekan `Auth::requireRole('admin')` di sisi server.

## Cara Menjalankan

1. Salin folder `lab10_php_oop` ke `/Applications/XAMPP/xamppfiles/htdocs/lab10_php_oop/` (atau `htdocs` XAMPP).
2. Jalankan Apache dan MySQL di XAMPP.
3. Buat database `latihan_oop` lalu jalankan skema tabel `users` dan `artikel`.
4. Sesuaikan kredensial koneksi pada `config.php`.
5. Akses `http://localhost/lab10_php_oop/`.

## Akun Uji
1.<img width="976" height="413" alt="Tangkapan Layar 2026-12-27 pukul 15 12 46" src="https://github.com/user-attachments/assets/1e89dc69-53ec-4c7b-af13-051feb855237" />

2.<img width="1465" height="515" alt="Tangkapan Layar 2026-12-27 pukul 15 13 00" src="https://github.com/user-attachments/assets/3b328f65-8f8e-4a8f-a11e-e1da05a90d53" />

3.<img width="1120" height="432" alt="Tangkapan Layar 2026-12-27 pukul 15 13 11" src="https://github.com/user-attachments/assets/0d1b191b-9708-47f7-acdf-b7a63dfefc80" />

4.<img width="1249" height="391" alt="Tangkapan Layar 2026-12-27 pukul 15 13 25" src="https://github.com/user-attachments/assets/508170f3-a8f3-47c6-949d-d148d14344f0" />

5.<img width="724" height="429" alt="Tangkapan Layar 2026-12-27 pukul 15 13 36" src="https://github.com/user-attachments/assets/ad1e90bf-2f94-4702-a508-f8677c78a66e" />

## Kendala & Solusi Saat Praktikum

- **Kolom `users` kurang lengkap (`SQLSTATE`):** menambahkan kolom `password_hash` dan `role` pada tabel `users`.
- **Tabel `artikel` belum ada (`1146`):** membuat tabel `artikel` agar `/artikel/index` dan `getAllArtikel()` berjalan.
- **Navigasi ganda & error di `module/artikel/index.php`:** merapikan pemanggilan `sidebar.php` di `index.php` serta menghapus `<form>` bertumpuk pada kolom aksi.
