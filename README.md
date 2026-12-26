# Sistem Akademik Kampus (siakad-kelas)

Aplikasi praktikum Pemrograman Visual II (Laravel 12, MySQL, Blade) modul P01-P10.

## Role Pengguna
- Admin: /admin/users, /admin/courses, /admin/offerings, /admin/approvals
- Dosen: /dosen/classes (input nilai draft & publish)
- Mahasiswa: /mahasiswa/krs, /mahasiswa/khs (IPS, SKS approved, cetak)

## Asumsi Akademik
- Periode aktif: 2026-Ganjil (config/academic.php)
- Batas maksimal SKS: 24 SKS; rentang SKS mata kuliah: 1-6
- Bobot nilai: 30% tugas, 30% UTS, 40% UAS
- Skala: A >= 85 (4), B >= 70 (3), C >= 55 (2), D >= 40 (1), E < 40 (0)
- IPS dihitung dari nilai yang sudah published

## Setup Lokal
1. composer install
2. Salin .env.example ke .env, atur DB_DATABASE=siakad_kelas
3. Atur DEMO_ADMIN_PASSWORD (min 12 karakter) hanya di .env lokal
4. php artisan key:generate && php artisan migrate && php artisan db:seed --class=AdminSeeder
5. php artisan serve
6. Admin tambahan: php artisan academic:admin

## Akun Demo (tanpa password di repo)
- Admin: admin@kampus.test
- Dosen: dosen1@kampus.test (D001), dosen2@kampus.test (D002)
- Mahasiswa: mhs1@kampus.test (20260001), mhs2@kampus.test (20260002)

## Menjalankan Test
Pastikan pdo_sqlite aktif: php artisan config:clear lalu php artisan test

## Batas Fitur & Backup
- SQLite in-memory tidak menguji row lock MySQL dua request bersamaan; uji kuota di MySQL InnoDB.
- Sebelum produksi masih perlu audit nilai, reset password, SSO, persetujuan dosen wali, dan backup/restore otomatis.
- Backup MySQL (mysqldump) sebelum migration; jangan unggah .env, password, atau dump database ke GitHub.
- Saat hosting: document root ke public, APP_DEBUG=false, HTTPS, composer install --no-dev --optimize-autoloader, php artisan migrate --force, php artisan config:cache, php artisan view:cache.