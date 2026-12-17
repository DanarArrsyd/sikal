# Handoff
Updated: 2026-12-17 20:10 by Claude Code (Opus 5.5)

## Goal
T-01: skeleton Laravel 13 + Docker + README, siap di-clone anggota lain.

## Done
- 3ea38a4 docs: dokumen awal proyek (repo git baru di `sikal/`, remote `origin` = github.com/DanarArrsyd/sikal)
- 5b8c614 chore(docker): Dockerfile + docker-compose (app, db, node)
- c630a31 chore: skeleton Laravel 13 (v13.48.0, PHP 8.4.28)
- 5e8cd22 chore(config): timezone Asia/Jakarta, locale id, MariaDB, public/build tidak di-ignore
- Commit docs: ARCHITECTURE 7.1 (tanpa env_file), TASKS T-01 = Review, file ini

## In progress
- PR #1 (https://github.com/DanarArrsyd/sikal/pull/1) menunggu review anggota lain.

## Next step
1. Review dan squash-merge PR #1, lalu set T-01 = Selesai di TASKS.md.
   Usulan terbuka: bind port db ke `127.0.0.1:3307:3306` (menunggu keputusan Danar).
2. Setelah merge: T-02 (layout + token) dan T-03 (login) bisa jalan.

## Decisions
- Service `app` tanpa `env_file`: kalau ada, env `.env` mengalahkan `phpunit.xml` dan test menghapus data MariaDB.
- AGENTS.md/CLAUDE.md bawaan skeleton (Laravel Boost) dibuang; isinya menyuruh install PHP di host.
- `public/build` belum ada; build aset masuk T-02. Halaman welcome jalan tanpa build.

## Open issues / risks
- Akun `admin@sikal.test` di README baru ada setelah T-03.
- Container jalan sebagai root; di Linux file di `storage/` bisa milik root. Di Mac aman.

## Commands
- dev: `docker compose up -d`  test: `docker compose exec app php artisan test`  build: `docker compose run --rm node npm run build`
