# Handoff
Updated: 2026-12-17 by Claude Code (Opus 5.5)

## Goal
Fase 0: T-01 (skeleton) dan T-02 (layout + komponen) siap review, lanjut T-03.

## Done
- T-01 di PR #1 (branch `feat/T-01-skeleton`): skeleton Laravel 13.48, Docker app/db/node, port db 127.0.0.1:3307
- T-02 di PR #2 (branch `feat/T-02-layout`, ditumpuk di atas T-01):
  - 349c9ae Inter lokal (@fontsource/inter), bunny() dihapus dari vite.config.js
  - e5e1a90 token Tailwind v4 di resources/css/app.css + token baru `--line-strong`
  - 38d6587 layout + komponen: button, status-badge, flash, field, confirm-dialog, empty-state, nav-link
  - 7f3cc55 /contoh-komponen (hanya APP_ENV=local) + tests/Feature/KomponenTest.php
  - b117db3 public/build

## In progress
- PR #1 dan #2 menunggu review anggota lain. Merge #1 dulu; base #2 pindah otomatis ke main.

## Next step
1. Setelah review: squash-merge #1, lalu #2. Set T-01/T-02 = Selesai di TASKS.md.
2. T-03 (login/logout + seeder admin): buat route bernama `login`, `logout`, `dashboard`; menu layout muncul otomatis.

## Decisions
- Service `app` tanpa `env_file`: kalau ada, env `.env` mengalahkan phpunit.xml dan test menghapus data MariaDB.
- Menu layout dirender hanya bila named route ada (antislop R-24, tidak ada link mati).
- `--line-strong` #868F9E untuk border input/tombol sekunder: `--line` 1.35:1, gagal WCAG 1.4.11.
- Field tidak memakai atribut `required` HTML supaya pesan validasi Indonesia dari server yang tampil.
- Font subset latin saja (UI bahasa Indonesia).

## Open issues / risks
- Akun `admin@sikal.test` di README baru ada setelah T-03.
- Container jalan sebagai root; di Linux file di `storage/` bisa milik root. Di Mac aman.
- Setiap ubah CSS/JS wajib `docker compose run --rm node npm run build` dan commit public/build.

## Commands
- dev: `docker compose up -d`  test: `docker compose exec app php artisan test`  build: `docker compose run --rm node npm run build`
