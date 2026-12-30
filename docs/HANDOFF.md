# Handoff
Updated: 2026-12-31 by Claude Code (Opus 5.6)

## Goal
UAS Proyek Sistem Informasi, Kelompok 5. Presentasi Senin 4 Jan 2027: 7 menit demo dan slide, 3 menit tanya jawab. Freeze sudah lewat (29 Des), jadi hanya perbaikan bug.

## Done
- Fitur F-01 s.d. F-15 di `main` (PR #1 s.d. #29). Rincian di docs/TASKS.md.
- Uji ulang 31 Des di laptop Danar: 177 test lulus, pint PASS, 17 skenario PRD lulus lewat skrip WebKit, npm audit bersih.
- Instalasi dari nol sesuai README: berhasil dari clone GitHub, 177 test lulus, sekitar 6 menit karena image PHP harus di-build.
- Laporan (docx, pdf 5 halaman) dan slide (7 halaman) ada di `luaran/`.

## In progress
- Tidak ada kode yang sedang dikerjakan.

## Next step
1. T-18 gladi (2–3 Jan): dua kali dengan timer, semua anggota. Naskah di docs/DEMO.md bagian 3, tanya jawab di bagian 6.
2. Danar: cetak satu laporan dan satu lembar label dari Safari di kertas, ukur label (70 × 37 mm), lalu scan dengan HP. Ini tidak bisa diuji agent.
3. 4 Jan pagi: docs/DEMO.md bagian 4. QR_URL harus disamakan dengan IP di jaringan presentasi sebelum mencetak label.
4. T-17 video ditunda Danar. Tugas dosen menulis "video demo atau demonstrasi langsung", dan meminta rekaman cadangan.

## Menunggu keputusan Danar
- Pembaruan dependency: `composer audit` melaporkan 7 catatan di email-validator, commonmark, carbon, dan nette/utils. Risiko rendah untuk demo lokal. Saran: tunda sampai setelah presentasi.
- Masukan pengembangan ada di docs/MASUKAN.md. Tidak ada yang wajib sebelum 4 Jan.

## Decisions
Semua ada di docs/DECISIONS.md. Yang sering bikin salah:
- Pengujian dijalankan agent di laptop Danar, bukan oleh anggota lain (Danar, 31 Des). Tulis apa adanya: lewat skrip peramban, bukan uji tangan.
- Service `app` tanpa `env_file`, supaya test tidak menghapus data MariaDB.
- Seeder tanpa WithoutModelEvents, supaya jatuh_tempo terisi.
- Riwayat kalibrasi hanya diubah lewat catatKalibrasi, ubahKalibrasi, dan hapusKalibrasi di AlatUkur (ADR-011).
- AlatUkur memakai getStatusAttribute dan whereDate, jangan diganti.
- Danar mencetak dari Safari. Uji cetak di WebKit: `@page` bernama dan nomor halaman CSS tidak didukung.
- Ikon baru: salin path Phosphor ke komponen `icon`, jangan pasang package.
- Pola kerja: gambar pilihan dulu untuk perubahan UI, lalu PR, dan merge hanya setelah Danar bilang OK.

## Open issues / risks
- Setelah pull, laptop lama wajib `php artisan migrate`. `db:seed` mengembalikan AU-001 s.d. AU-012 ke data contoh.
- Status data contoh bergeser tiap hari. Muat ulang di pagi hari presentasi.
- /cek/{kode} bisa dibuka siapa pun di jaringan. Jangan tambah data internal di situ.
- Laptop demo: set APP_DEBUG=false.
- Semua commit dari akun Danar. Tiap anggota wajib bisa menjelaskan bagiannya saat ditanya dosen.
- `luaran/`, docs/document.pdf, dan docs/MASTER_* sengaja tidak masuk git: memuat NIM atau milik Danar, dan repo ini publik. MASTER_PPT memuat foto dan teks perusahaan.

## Commands
- dev: `docker compose up -d`  test: `docker compose exec app php artisan test`  build: `docker compose run --rm node npm run build`
- uji skenario: baca komentar di `luaran/alat-uji/uji.swift`
