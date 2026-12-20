# Handoff
Updated: 2026-12-20 by Claude Code (Opus 5.5)

## Goal
T-01..T-05 dan T-07..T-09 sudah di-merge ke main. T-10 sudah di-merge. T-11 sudah di-merge; semua fitur PRD F-01..F-12 ada di main. T-06 sudah di-merge. T-12 sudah di-merge. T-13 bagian terukur sudah di-merge. Berikutnya masukan B dan C, lalu T-14 (D).

## Done
- T-01 di PR #1 (branch `feat/T-01-skeleton`): skeleton Laravel 13.48, Docker app/db/node, port db 127.0.0.1:3307
- T-02 di PR #2 (branch `feat/T-02-layout`, ditumpuk di atas T-01):
  - 349c9ae Inter lokal (@fontsource/inter), bunny() dihapus dari vite.config.js
  - e5e1a90 token Tailwind v4 di resources/css/app.css + token baru `--line-strong`
  - 38d6587 layout + komponen: button, status-badge, flash, field, confirm-dialog, empty-state, nav-link
  - 7f3cc55 /contoh-komponen (hanya APP_ENV=local) + tests/Feature/KomponenTest.php
  - b117db3 public/build
- T-03 di PR #3 (branch `feat/T-03-login`, ditumpuk di atas T-02):
  - da5a833 AuthController + LoginRequest + DashboardController placeholder, route guest/auth, welcome dihapus
  - 2413e61 layouts/guest + auth/login, token --container-login
  - 1a38a61 seeder admin (updateOrCreate)
  - 0524a93 AuthTest (9 test)
- T-04 di PR #4 (branch `feat/T-04-model`, ditumpuk di atas T-03):
  - 31a8e6d migration alat_ukur
  - f198fbc model AlatUkur (konstanta, hook saving, accessor, scope, tandaiDikalibrasi)
  - 5d7b776 factory + state overdue/segera/aman
  - f944838 AlatUkurModelTest (10 test)
- T-05 di PR #5 (branch `feat/T-05-seeder`, ditumpuk di atas T-04): AlatUkurSeeder + AlatUkurSeederTest. Milik D, dikerjakan A atas keputusan Danar.
- T-07 di PR #6 (branch `feat/T-07-crud`, ditumpuk di atas T-05): CRUD alat, AlatUkurRequest, dialog hapus, test CRUD + validasi. Milik B, dikerjakan A.
- T-08 di PR #7 (branch `feat/T-08-tandai`, ditumpuk di atas T-07): komponen tandai-dikalibrasi, route alat.kalibrasi, AlatUkur::jatuhTempoBila(). Milik B, dikerjakan A.
- T-09 di PR #8 (branch `feat/T-09-filter`, ditumpuk di atas T-08): filter q/status/tipe, komponen paginasi, AlatUkurFilterTest. Milik C, dikerjakan A.
- T-10 di PR #9 (branch `feat/T-10-dashboard`, dari main): dashboard, komponen tabel-alat dan ubin-status, DashboardTest. Milik C, dikerjakan A.
- T-11 di PR #10 (branch `feat/T-11-laporan`, dari main): /laporan, gaya cetak A4, LaporanTest. Milik C, dikerjakan A.
- T-06 di PR #11 (branch `feat/T-06-test-status`, dari main): AlatUkurStatusTest. Milik D, dikerjakan A.
- T-12 di PR #12 (branch `feat/T-12-feature-test`, dari main): AlurDemoTest, validasi lengkap, filter tipe. Milik D, dikerjakan A.
- T-13 di PR #13 (branch `feat/T-13-polish`, dari main): halaman error Indonesia, area klik kode, audit checklist DESIGN 11.

## In progress
- Tidak ada PR terbuka. PR #1–#13 di-squash ke main pada 20 Des 2026; mulai task baru dari main terbaru.

## Next step
1. T-13: kumpulkan masukan B dan C, cek Print Preview di browser demo. Lalu T-14 uji manual dengan screenshot.

## Decisions
- Service `app` tanpa `env_file`: kalau ada, env `.env` mengalahkan phpunit.xml dan test menghapus data MariaDB.
- Menu layout dirender hanya bila named route ada (antislop R-24, tidak ada link mati).
- `--line-strong` #868F9E untuk border input/tombol sekunder: `--line` 1.35:1, gagal WCAG 1.4.11.
- Field tidak memakai atribut `required` HTML supaya pesan validasi Indonesia dari server yang tampil.
- Font subset latin saja (UI bahasa Indonesia).
- Batas login via RateLimiter di AuthController (bukan middleware throttle) agar pesan tampil di form.
- `/` = dashboard placeholder; T-10 hanya mengisi DashboardController + view.
- AlatUkur: accessor gaya getStatusAttribute (method status() bentrok dengan scopeStatus); scope pakai whereDate (SQLite simpan date sebagai Y-m-d 00:00:00).
- Seeder: jangan pakai WithoutModelEvents, hook saving AlatUkur jadi mati dan jatuh_tempo kosong. db:seed ulang memulihkan AU-001..AU-012.

## Open issues / risks
- Error "Failed opening required /index.php" setelah pindah branch: jalankan `docker compose restart app`.
- Container jalan sebagai root; di Linux file di `storage/` bisa milik root. Di Mac aman.
- Setiap ubah CSS/JS wajib `docker compose run --rm node npm run build` dan commit public/build.

## Commands
- dev: `docker compose up -d`  test: `docker compose exec app php artisan test`  build: `docker compose run --rm node npm run build`
