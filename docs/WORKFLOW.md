# WORKFLOW — SIKAL

Cara kelompok dan agent bekerja di repo ini, dari ambil task sampai merge.

## 1. Fase proyek

| Fase | Tanggal | Yang boleh dikerjakan |
|---|---|---|
| 0. Persiapan | 17–19 Des | Skeleton Laravel, Docker, layout, auth, dokumen |
| 1. Fitur inti | 20–26 Des | Task T-xx fitur sesuai `TASKS.md` |
| 2. Integrasi & uji | 27–29 Des | Merge, bug fix, polish UI, isi tabel uji |
| **Code freeze** | **29 Des 23:59** | Setelah ini hanya bug fix dengan label `bug` |
| 3. Dokumen | 30 Des–1 Jan | Laporan, slide, video |
| 4. Gladi | 2–3 Jan | Gladi resik, cek laptop demo |
| Presentasi | 4 Jan 2027 | |

## 2. Alur satu task

```
Ambil task di TASKS.md (isi pemilik, status "Dikerjakan")
 → git switch main && git pull
 → git switch -c feat/T-xx-nama-singkat
 → Audit kode yang ada
 → Rencana singkat (agent: tunggu persetujuan pemilik task)
 → Kerjakan dalam commit kecil
 → php artisan test + pint --test
 → (bila ubah CSS/JS) npm run build, commit public/build
 → Push, buka PR ke main pakai template
 → Review oleh 1 anggota lain
 → Merge (squash) → TASKS.md status "Selesai" + link PR
```

## 3. Branch

| Prefix | Untuk |
|---|---|
| `feat/T-xx-...` | Fitur dari TASKS.md |
| `fix/...` | Perbaikan bug |
| `docs/...` | Dokumen saja |
| `chore/...` | Setup, config, dependency yang sudah disetujui |

`main` selalu bisa dijalankan. Jangan push langsung ke `main`.

## 4. Commit

Format Conventional Commits, bahasa Indonesia atau Inggris, konsisten per orang.

```
feat(alat): tambah filter status di daftar alat
fix(laporan): urutkan berdasarkan jatuh tempo
test(alat): skenario hapus data
docs: perbarui tabel pengujian
chore(docker): healthcheck mariadb
```

Satu commit = satu perubahan logis. Jangan mencampur format ulang kode dengan perubahan perilaku.

## 5. Pull request

- Judul: `T-xx: deskripsi singkat`.
- Isi memakai `.github/pull_request_template.md`.
- PR kecil: idealnya < 300 baris perubahan di luar `public/build`.
- Reviewer menjalankan aplikasi dan test di lokal, bukan hanya membaca diff.
- Reviewer memakai checklist `.claude/skills/sikal-review/SKILL.md`.

## 6. Konflik dan file bersama

File yang rawan konflik: `routes/web.php`, `layouts/app.blade.php`, `resources/css/app.css`, `DatabaseSeeder.php`, `docs/TASKS.md`.

- Tambah baris di bagian masing-masing, jangan mengurutkan ulang isi file.
- Rebase ke `main` terbaru sebelum minta review: `git pull --rebase origin main`.
- Konflik di `public/build`: ambil versi `main`, lalu jalankan `npm run build` ulang.

## 7. Bekerja dengan AI agent

1. Beri agent tugas spesifik dengan ID task: "Kerjakan T-05 sesuai TASKS.md".
2. Agent wajib mengikuti urutan baca di `AGENTS.md`.
3. Minta rencana dulu. Setujui atau koreksi sebelum agent menulis kode.
4. Periksa diff sendiri sebelum commit. Pemilik task yang bertanggung jawab, bukan agent.
5. Pastikan bisa menjelaskan setiap baris yang dibuat agent. Dosen akan bertanya.
6. Saat ganti agent (Claude Code → Codex/Antigravity/OpenCode), cukup arahkan ke `AGENTS.md`. Aturannya sama.

## 8. Komunikasi

- Update status singkat di grup setiap malam: task, progres, hambatan.
- Hambatan > 2 jam langsung dibagikan, jangan ditahan.
- Keputusan teknis baru dicatat di `DECISIONS.md`, bukan hanya di chat.
