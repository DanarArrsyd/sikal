# Handoff
Updated: 2026-12-22 by Claude Code (Opus 5.6)

## Goal
Semua fitur F-01 s.d. F-15 sudah jadi di `main`. Tidak ada fitur baru lagi. Sisa pekerjaan: pengujian tim, laporan, slide, video, gladi. Code freeze 29 Des 2026, presentasi 4 Jan 2027.

## Done
- T-01 s.d. T-12 dan T-19 s.d. T-21 selesai, PR #1 s.d. #17 di-squash ke `main`. Rincian di docs/TASKS.md.
- T-13 bagian terukur selesai (PR #13): halaman error, kontras, keyboard, ukuran layar.
- Test terakhir (22 Des): 176 passed, pint PASS.
- Scan label lewat kamera HP dan lewat tombol Scan QR sudah dicoba Danar di HP dan berhasil.
- DEMO, ARCHITECTURE, dan ADR-002 disamakan dengan kode (22 Des, branch `docs/sinkron-qr-dan-throttle`).
- Redesign navy selesai: T-22 s.d. T-25 (PR #20 s.d. #23). Desain: docs/superpowers/specs/2026-12-22-redesign-navy-design.md.
- F-14 riwayat kalibrasi dan F-15 pusat laporan selesai: T-26, T-27 (PR #24 s.d. #26). Desain: docs/superpowers/specs/2026-12-22-riwayat-dan-laporan-design.md.
- Dokumen laporan bergaya formulir mutu selesai: T-28 (PR #27).

## In progress
- Tidak ada kode yang sedang dikerjakan.

## Next step
1. T-13 (B, C): clone `main`, ikuti README, jalankan alur demo PRD bagian 10, catat yang membingungkan. Belum ada laporan bahwa aplikasi jalan di laptop selain milik Danar.
2. T-13 (Danar): cetak laporan dan satu lembar label dari Safari. Ukur label: di uji mesin WebKit ukurannya sekitar 62 × 33 mm, bukan 70 × 37 mm. Kalau di Safari asli juga meleset, perbaiki sebelum memakai kertas stiker.
3. T-14 (D, 29 Des): uji manual 17 skenario PRD bagian 9 dengan screenshot, isi tabel TESTING.md bagian 6, ulangi checklist DESIGN bagian 11. Agent boleh menyiapkan tabel dan screenshot, tetapi kolom "Hasil aktual" dan "Status" diisi D.
4. T-15 dan T-16 (31 Des): draf ada di `luaran/` (lokal, tidak masuk git karena memuat NIM). Yang masih kosong: kolom Hasil Aktual, Status, Perbaikan di laporan, angka skenario lulus di slide 5, dan nomor kelompok. Setelah terisi, ekspor laporan ke PDF dan pastikan tetap 5 halaman.
5. T-17 video (1 Jan) dan T-18 gladi (3 Jan). Ikuti docs/DEMO.md.

Pemetaan ke syarat dan rubrik dosen: docs/TASKS.md bagian "Syarat tugas dosen".

## Menunggu keputusan Danar
- Tabel alat di HP masih digeser ke samping. Versi ringkas (nama dan status saja) sudah ditawarkan, belum dijawab.

## Decisions
Semua ada di docs/DECISIONS.md. Yang sering bikin salah:
- Service `app` tanpa `env_file`, supaya test tidak menghapus data MariaDB.
- Seeder tanpa WithoutModelEvents, supaya jatuh_tempo terisi.
- Riwayat kalibrasi hanya diubah lewat catatKalibrasi, ubahKalibrasi, dan hapusKalibrasi di AlatUkur, supaya tanggal di alat selalu cocok (ADR-011).
- AlatUkur memakai getStatusAttribute dan whereDate, jangan diganti.
- Field tanpa atribut `required` HTML, supaya pesan Indonesia dari server tampil.
- Ikon baru: salin path Phosphor ke komponen `icon`, jangan pasang package.
- QR berisi alamat dari QR_URL. Scan di aplikasi lewat foto, karena browser memblokir kamera langsung di http (ADR-010).

## Open issues / risks
- Laptop yang sudah pernah menjalankan SIKAL wajib `docker compose exec app php artisan migrate` setelah pull (tabel riwayat_kalibrasi). `db:seed` mengembalikan AU-001 s.d. AU-012 ke data contoh.
- Setiap pindah jaringan: samakan QR_URL di `.env` dengan IP laptop, lalu cetak ulang label.
- /cek/{kode} bisa dibuka siapa pun di jaringan. Jangan tambah data internal di situ.
- Laptop demo: set APP_DEBUG=false supaya halaman error Indonesia yang tampil.
- Error "Failed opening required /index.php" setelah pindah branch: `docker compose restart app`.
- T-05 s.d. T-12 milik B, C, D dikerjakan dari akun Danar, dan tidak ada review yang tercatat di GitHub. Kontribusi mereka perlu terlihat di T-13 s.d. T-18.
- docs/document.pdf, docs/MASTER_*, dan luaran/ milik Danar, sengaja tidak masuk git. MASTER_PPT memuat foto dan teks perusahaan, jangan dipakai mentah.

## Commands
- dev: `docker compose up -d`  test: `docker compose exec app php artisan test`  build: `docker compose run --rm node npm run build`
- sebelum demo: `docker compose exec app php artisan test --filter=AlurDemoTest`
