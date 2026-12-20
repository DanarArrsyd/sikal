# Handoff
Updated: 2026-12-20 by Claude Code (Opus 5.5)

## Goal
Upgrade setelah semua fitur awal selesai: tampilan baru (T-19) dan label QR (T-20). Setelah itu T-14 uji manual. Code freeze 29 Des.

## Done
- T-01 sampai T-12 dan T-13 bagian terukur sudah di main (PR #1 sampai #13). Rincian di docs/TASKS.md.
- PR #14 (`docs/upgrade-tampilan-dan-qr`): PRD F-13, ADR-008, ADR-009, DESIGN, TASKS.
- PR #15 (`feat/T-19-tampilan`): logo, sidebar, ikon, login, dashboard, tabel.
- PR #16 (`feat/T-20-label-qr`): /label, /cek/{kode}, QR_URL.
- PR #17 (`feat/T-21-scan-mobile`, dari main): bar bawah dan Scan QR lewat foto (ADR-010).

## In progress
- PR #17 menunggu izin Danar untuk merge. PR #1 sampai #16 sudah di-squash ke main.

## Next step
1. Danar: scan label lewat kamera HP sudah berhasil (20 Des). Sisa: coba tombol Scan QR di aplikasi dan cek Print Preview.
2. T-14 (D): uji manual dan screenshot, termasuk skenario PRD 13 dan 14. Jalankan lagi checklist DESIGN bagian 11.
3. T-13: masukan B dan C setelah mencoba aplikasi.

## Decisions
- Semua keputusan teknis ada di docs/DECISIONS.md. Yang sering bikin salah:
- Service `app` tanpa `env_file`, supaya test tidak menghapus data MariaDB.
- Seeder tanpa WithoutModelEvents, supaya jatuh_tempo terisi.
- AlatUkur memakai getStatusAttribute dan whereDate, jangan diganti.
- Field tanpa atribut `required` HTML, supaya pesan Indonesia dari server tampil.
- Ikon baru: salin path dari Phosphor ke komponen `icon`, jangan pasang package.
- QR berisi alamat dari QR_URL, bukan APP_URL atau host request.

## Open issues / risks
- QR baru bisa dibuka dari HP setelah QR_URL diisi alamat jaringan. Kalau IP berubah, label dicetak ulang.
- /cek/{kode} bisa dibuka siapa pun di jaringan. Jangan tambah data internal di situ.
- Error "Failed opening required /index.php" setelah pindah branch: `docker compose restart app`.
- Setelah pull T-20: `docker compose exec app composer install`.
- docs/document.pdf milik Danar, belum masuk git.

## Commands
- dev: `docker compose up -d`  test: `docker compose exec app php artisan test`  build: `docker compose run --rm node npm run build`
