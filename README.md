# SIAKAD — Sistem Informasi Akademik

A PHP and MySQL academic information system for a campus: students, lecturers, courses, classes, schedules, study plans (KRS), grades and academic years, with three role-based dashboards.

## Features

- Login with three roles, admin, dosen and mahasiswa, each landing on its own dashboard
- Admin data entry for dosen, mahasiswa, mata kuliah, kelas, jadwal, tahun akademik and user accounts
- KRS entry and verification, with search and semester filter on the verification page
- Reports written as SQL aggregates: number of students per study programme, SKS statistics, KRS recap
- Session-guarded pages and logout

## Tables

Ten tables in `academic.sql`: `admin`, `users`, `dosen`, `mahasiswa`, `mata_kuliah`, `kelas`, `jadwal`, `krs`, `nilai`, `semester`.

## Stack

PHP 8, procedural with `mysqli`, MySQL / MariaDB, one CSS file per page (no framework), and a phpMyAdmin dump for the schema.

## Run it

1. Install XAMPP or Laragon (PHP 8 + MySQL/MariaDB)
2. Import `academic.sql` into a database named `academic`
3. Check the connection settings in `includes/koneksi.php` (the defaults are localhost, user `root`, empty password, database `academic`)
4. Put the folder inside `htdocs` and open `http://localhost/siakad/auth/login.php`
5. Log in with an account from the `users` table

## Known limitations

This is an academic project, not a production app. Passwords are stored as unsalted MD5, several queries are built by string concatenation instead of prepared statements, and the database credentials are hard-coded in `includes/koneksi.php`. All three should be fixed before it faces the public internet.
