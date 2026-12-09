# Lab10Web — Praktikum 10 dan 11
Project CRUD artikel PHP OOP Praktikum 10 yang dilanjutkan dengan autentikasi, session, dan hak akses.

## Instalasi
1. Ekstrak folder `Lab10Web` ke `htdocs`.
2. Jalankan Apache dan MySQL.
3. Impor `database.sql` melalui phpMyAdmin.
4. Periksa `config.php` jika konfigurasi database berbeda.
5. Aktifkan Apache `mod_rewrite` dan `AllowOverride All`.
6. Sesuaikan `RewriteBase /Lab10Web/` pada `.htaccess` jika nama folder berbeda.
7. Buka `http://localhost/Lab10Web/`.

## Struktur
- `class/`: Database.php, Form.php, Auth.php
- `module/artikel/`: CRUD Praktikum 10
- `module/auth/`: register.php, login.php, logout.php
- `module/dashboard/`, `module/profile/`, `module/admin/`
- `template/`, `assets/`, `config.php`, `index.php`, `.htaccess`, `database.sql`

## Skema users
id, nama, email (UNIQUE), password_hash, role (default user), created_at.
Password disimpan sebagai hash, bukan teks biasa.

## Route
- `/artikel/index` publik
- `/artikel/tambah`, `/artikel/ubah`, `/artikel/hapus` memerlukan login
- `/auth/register`, `/auth/login`, `/auth/logout`
- `/dashboard/index`, `/profile/index` memerlukan login
- `/admin/kelola` khusus role admin

## Akun admin untuk pengujian
Daftarkan akun melalui form registrasi, lalu ubah role melalui phpMyAdmin:
```sql
UPDATE users SET role='admin' WHERE email='email-uji@example.com';
```
Form publik tidak menyediakan pilihan role admin.

## Pengujian
Uji registrasi valid/tidak valid, email duplikat, hash password, login benar/salah, dashboard tanpa login, refresh session, logout, role user/admin, dan route 404.

Catatan: pemeriksaan sintaks PHP dilakukan menggunakan PHP CLI. Pengujian runtime Apache/MySQL dan screenshot harus dilakukan di XAMPP/Laragon.
