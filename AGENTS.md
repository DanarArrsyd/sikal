# AGENTS.md — SIKAL

Aturan kerja untuk semua AI coding agent (Claude Code, Codex, Antigravity, OpenCode, dll.) dan anggota tim di repo ini. `CLAUDE.md` mengimpor file ini. Agent lain wajib membaca file ini lebih dulu.

## Proyek singkat

SIKAL (Sistem Informasi Kontrol Kalibrasi Alat Ukur) adalah web app Laravel untuk UAS Proyek Sistem Informasi, Teknik Informatika UPB. Satu role (Admin QC), CRUD tabel utama `alat_ukur`, riwayat kalibrasi, cari/filter, dashboard, tiga laporan cetak, dan label QR. Presentasi: **Senin, 4 Januari 2027**. **Code freeze: 29 Desember 2026 (sudah lewat, hanya perbaikan bug).**

Penilaian dosen menekankan sistem yang berfungsi, bukti pengujian, dan pemahaman tim, bukan kompleksitas teknologi.

## Urutan baca wajib sebelum mengubah apa pun

1. `AGENTS.md` (file ini)
2. `docs/PRD.md`: apa yang dibangun, scope, aturan status, skenario uji
3. `docs/ARCHITECTURE.md`: struktur kode, alur request, Docker
4. `docs/DECISIONS.md`: keputusan yang sudah dikunci
5. `docs/TASKS.md`: task yang sedang dikerjakan dan pemiliknya
6. Sesuai jenis tugas:
   - UI/Blade: `docs/DESIGN.md` (arah) → `.claude/skills/antislop/SKILL.md` (filter inti) → `.claude/skills/antislop-ui/SKILL.md` + `.claude/skills/antislop-human/SKILL.md` (UI dan aksesibilitas) → `.claude/skills/sikal-ui/SKILL.md` (penerapan di repo ini)
   - Fitur/backend: `.claude/skills/sikal-feature/SKILL.md`, dan `.claude/skills/antislop-code/SKILL.md` untuk komentar kode
   - Test: `docs/TESTING.md` + `.claude/skills/sikal-testing/SKILL.md`
   - Review PR: `docs/WORKFLOW.md` + `.claude/skills/sikal-review/SKILL.md`

Agent yang tidak mendukung skill tetap membaca file `SKILL.md` di atas sebagai dokumen biasa.

## Aturan keras

1. **Audit dulu, ubah kemudian.** Baca kode dan struktur repo yang ada sebelum menulis. Jangan mengarang nama file, route, kolom, atau method yang belum dicek.
2. **Rencana dulu.** Untuk perubahan lebih dari satu file, tulis rencana singkat (file yang disentuh, alasan, cara uji), lalu tunggu persetujuan pemilik task.
3. **Scope terkunci.** Hanya fitur F-01 s.d. F-15 di `docs/PRD.md`. Fitur di bagian "Di luar lingkup" tidak boleh dibuat, termasuk "sekalian".
4. **Stack terkunci.** Jangan mengganti framework, database, atau menambah package Composer/NPM tanpa ADR baru di `docs/DECISIONS.md` yang disetujui Danar.
5. **Perubahan kecil dan bertahap.** Satu task = satu branch = satu PR. Jangan merusak route, migration, atau test yang sudah ada.
6. **Test wajib hijau.** `php artisan test` harus lulus sebelum PR dibuka.
7. **Data fiktif saja.** Tidak ada data perusahaan, nama orang asli, atau kredensial asli di kode, seeder, screenshot, maupun dokumen.
8. **Jangan commit rahasia.** `.env` tidak boleh masuk git. Hanya `.env.example`.
9. **Setelah code freeze (29 Des)** hanya perbaikan bug. Tidak ada fitur, refactor besar, atau perubahan UI yang tidak terkait bug.
10. **Antislop untuk semua UI.** Mode 1 (During) sudah ditetapkan di `docs/DESIGN.md`, jadi tidak perlu ditanyakan lagi. Dial ENERGY 1 / RHYTHM 1 / MOTION 1. Jalankan Delivery Gate antislop dan checklist antislop-ui sebelum PR yang menyentuh view.
11. **Balasan chat ringkas (caveman).** Ikuti `.claude/skills/caveman/SKILL.md` untuk gaya balasan: jawaban dulu, tanpa basa-basi, semua fakta teknis tetap utuh. Kode, komentar, commit, PR, dan isi `docs/` ditulis normal dan lengkap.
12. **Ragu? Tanya.** Kalau PRD tidak menjawab, berhenti dan tanya pemilik task. Jangan menebak aturan bisnis.

## Perintah

Semua perintah dijalankan dari root repo di host. Laravel berjalan di container `app`.

| Tujuan | Perintah |
|---|---|
| Nyalakan | `docker compose up -d --build` |
| Matikan | `docker compose down` |
| Install dependency PHP (pertama kali, sebelum `up`) | `docker compose run --rm app composer install` |
| Migrasi + seed ulang | `docker compose exec app php artisan migrate:fresh --seed` |
| Jalankan test | `docker compose exec app php artisan test` |
| Format kode | `docker compose exec app ./vendor/bin/pint` |
| Cek format saja | `docker compose exec app ./vendor/bin/pint --test` |
| Build aset front-end | `docker compose run --rm node npm run build` |
| Dev aset (hot reload) | `docker compose run --rm --service-ports node npm run dev` |
| Daftar route | `docker compose exec app php artisan route:list --except-vendor` |
| Log | `docker compose logs -f app` |

Aplikasi: http://localhost:8000. Akun demo ada di `README.md`.

## Konvensi kode

- PHP 8.4, Laravel 13. Ikuti gaya Laravel Pint bawaan.
- Nama domain dalam bahasa Indonesia, konsisten dengan PRD: `AlatUkur`, `alat_ukur`, `tgl_kalibrasi_terakhir`, `interval_bulan`, `jatuh_tempo`. Kode infrastruktur tetap nama bawaan Laravel.
- Riwayat kalibrasi hanya diubah lewat method di `AlatUkur` (ADR-011).
- Logika status hanya ada di model `AlatUkur` (accessor + scope + konstanta). Controller dan view tidak menghitung status sendiri.
- Validasi lewat Form Request (`AlatUkurRequest`, `KalibrasiRequest`), bukan `$request->validate()` di controller.
- Controller tipis: ambil input, panggil model, kembalikan view/redirect.
- View memakai komponen Blade di `resources/views/components/`. Tidak ada warna hex langsung di Blade; pakai token dari `docs/DESIGN.md`.
- Pesan untuk user dalam bahasa Indonesia. Komentar kode secukupnya, menjelaskan *kenapa*, bukan *apa*.
- Tanggal memakai Carbon. Format tampilan: `17 Des 2026` (`translatedFormat('d M Y')` dengan locale `id`).
- Tidak ada query di Blade.

## Definition of Done

Sebuah task dianggap selesai bila:

- [ ] Sesuai acceptance criteria task di `docs/TASKS.md`
- [ ] `php artisan test` lulus, termasuk test baru untuk perilaku baru
- [ ] `pint --test` lulus
- [ ] UI sesuai `docs/DESIGN.md` (bila menyentuh view), termasuk keadaan kosong dan error
- [ ] Tidak ada fitur di luar PRD
- [ ] `docs/TASKS.md` diperbarui (status + link PR)
- [ ] PR sudah direview minimal satu anggota lain

## Yang harus dilaporkan agent di akhir pekerjaan

1. File yang diubah dan alasannya
2. Perintah test yang dijalankan beserta hasilnya
3. Hal yang belum selesai atau perlu keputusan manusia
