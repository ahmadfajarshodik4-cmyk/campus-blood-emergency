# Campus Blood Emergency (PHP + MySQL)

Butuh PHP 8.0 ke atas dan MySQL/MariaDB (XAMPP atau Laragon).

## Cara menjalankan
1. Salin folder `campus-blood-emergency` ke `htdocs` (XAMPP) atau `www` (Laragon).
2. Nyalakan Apache dan MySQL.
3. Di phpMyAdmin, buat database `campus_blood_emergency`.
4. Import `database/01_awal.sql`, lalu `database/02_tambahan.sql` (urut).
   - Jika database lama kamu sudah ada isinya (dua tabel), cukup import `02_tambahan.sql` sekali. Backup dulu.
5. Sesuaikan `config/database.php` bila user/password MySQL berbeda.
6. Buka http://localhost/campus-blood-emergency/

## Menjadikan akun sebagai admin
Daftar akun biasa dulu, lalu jalankan di phpMyAdmin:

    UPDATE users SET role = 'admin' WHERE email_kampus = 'emailmu@kampus.ac.id';

Menu "Kelola jadwal" akan muncul di Beranda.

## Catatan
- Email pendaftaran harus berakhiran .ac.id (belum ada verifikasi email).
- Belum ada lupa password, notifikasi, dan pembatasan percobaan login.
- Untuk tugas/demo di komputer lokal; perlu pengamanan tambahan sebelum dipakai publik.
