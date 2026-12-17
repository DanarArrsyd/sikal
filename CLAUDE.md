# CLAUDE.md

@AGENTS.md

## Khusus Claude Code

- Mulai setiap sesi dengan membaca dokumen sesuai urutan di `AGENTS.md`. Jangan langsung menulis kode.
- Untuk perubahan lebih dari satu file, pakai Plan Mode dan tunggu persetujuan.
- Skill project ada di `.claude/skills/`:
  - `sikal-feature`: alur kerja mengerjakan satu task fitur dari audit sampai PR
  - `sikal-ui`: menerapkan `docs/DESIGN.md` ke Blade
  - `sikal-testing`: menulis dan menjalankan feature test sesuai `docs/TESTING.md`
  - `sikal-review`: checklist review PR
  - `antislop`, `antislop-ui`, `antislop-human`: filter anti-AI-slop untuk semua UI (Mode 1, dial di `docs/DESIGN.md`)
  - `antislop-code`: kebersihan komentar kode
  - `caveman`: gaya balasan chat yang ringkas. Aktif sepanjang sesi. Hanya untuk balasan chat; kode, komentar, commit, PR, dan dokumen tetap ditulis normal dan lengkap (aturan caveman sendiri).
- Jalankan perintah Laravel lewat `docker compose exec app ...`, bukan `php` di host.
- Jangan menjalankan `migrate:fresh` atau `down -v` tanpa izin. Keduanya menghapus data lokal.
- Setelah selesai, laporkan dengan format di bagian akhir `AGENTS.md`.
