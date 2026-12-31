# TASKS — SIKAL

Papan task kelompok. Satu task = satu branch = satu PR. Perbarui kolom Status dan PR setiap ada perubahan.

**Status:** `Belum` · `Dikerjakan` · `Review` · `Selesai` · `Tertahan`

| Anggota | Peran |
|---|---|
| A | Danar: setup, auth, model & logika status, reviewer utama |
| B | Fatsaid Winantyo: CRUD + validasi + tandai dikalibrasi |
| C | Hendra Hermawan: cari/filter, dashboard, laporan |
| D | Suparman: seeder, test, dokumen, video |

## Ringkasan

| ID | Task | Pemilik | Bergantung | Target | Status | PR |
|---|---|---|---|---|---|---|
| T-01 | Skeleton Laravel 13 + Docker + README | A | — | 18 Des | Selesai | [#1](https://github.com/DanarArrsyd/sikal/pull/1) |
| T-02 | Layout, token desain, komponen Blade dasar | A | T-01 | 19 Des | Selesai | [#2](https://github.com/DanarArrsyd/sikal/pull/2) |
| T-03 | Login / logout + seeder admin | A | T-01 | 19 Des | Selesai | [#3](https://github.com/DanarArrsyd/sikal/pull/3) |
| T-04 | Migration, model `AlatUkur`, logika status, factory | A | T-01 | 20 Des | Selesai | [#4](https://github.com/DanarArrsyd/sikal/pull/4) |
| T-05 | Seeder 12 alat fiktif | D (dikerjakan A) | T-04 | 21 Des | Selesai | [#5](https://github.com/DanarArrsyd/sikal/pull/5) |
| T-06 | Test logika status | D (dikerjakan A) | T-04 | 21 Des | Selesai | [#11](https://github.com/DanarArrsyd/sikal/pull/11) |
| T-07 | CRUD alat + `AlatUkurRequest` | B (dikerjakan A) | T-02, T-04 | 23 Des | Selesai | [#6](https://github.com/DanarArrsyd/sikal/pull/6) |
| T-08 | Dialog konfirmasi hapus + tandai dikalibrasi | B (dikerjakan A) | T-07 | 24 Des | Selesai | [#7](https://github.com/DanarArrsyd/sikal/pull/7) |
| T-09 | Cari, filter, paginasi di daftar alat | C (dikerjakan A) | T-02, T-04 | 23 Des | Selesai | [#8](https://github.com/DanarArrsyd/sikal/pull/8) |
| T-10 | Dashboard | C (dikerjakan A) | T-09 | 24 Des | Selesai | [#9](https://github.com/DanarArrsyd/sikal/pull/9) |
| T-11 | Laporan cetak | C (dikerjakan A) | T-09 | 26 Des | Selesai | [#10](https://github.com/DanarArrsyd/sikal/pull/10) |
| T-12 | Feature test auth, CRUD, validasi, filter, laporan | D (dikerjakan A) | T-03, T-07, T-09 | 27 Des | Selesai | [#12](https://github.com/DanarArrsyd/sikal/pull/12) |
| T-13 | Polish UI + keadaan kosong/error di semua halaman | A, B, C | T-07–T-11 | 28 Des | Selesai | [#13](https://github.com/DanarArrsyd/sikal/pull/13) |
| T-14 | Uji manual + tabel pengujian | D | T-13, T-19 s.d. T-28 | 29 Des | Selesai | |
| T-15 | Laporan PDF 3–5 hlm | D (+ semua) | T-14 | 31 Des | Selesai | |
| T-16 | Slide 5–7 | D (+ semua) | T-14 | 31 Des | Selesai | |
| T-17 | Video demo 3–5 menit | D | T-14 | 1 Jan | Tertahan | |
| T-18 | Gladi resik 2x + cek laptop demo | Semua | T-15–T-17 | 3 Jan | Belum | |
| T-19 | Tampilan baru: logo, sidebar, login, dashboard, ikon | A | T-13 | 22 Des | Selesai | [#15](https://github.com/DanarArrsyd/sikal/pull/15) |
| T-20 | Label QR dan halaman hasil scan (F-13) | A | T-19 | 24 Des | Selesai | [#16](https://github.com/DanarArrsyd/sikal/pull/16) |
| T-21 | Bar bawah dan Scan QR di layar kecil | A | T-20 | 24 Des | Selesai | [#17](https://github.com/DanarArrsyd/sikal/pull/17) |
| T-22 | Tema navy: token, sidebar, bar, login, dropdown | A | T-21 | 23 Des | Selesai | [#20](https://github.com/DanarArrsyd/sikal/pull/20) |
| T-23 | Dashboard tanpa tombol Tandai, filter tab status | A | T-22 | 24 Des | Selesai | [#21](https://github.com/DanarArrsyd/sikal/pull/21) |
| T-24 | Form tambah dan ubah dua panel | A | T-22 | 26 Des | Selesai | [#22](https://github.com/DanarArrsyd/sikal/pull/22) |
| T-25 | Laporan cetak resmi | A | T-22 | 27 Des | Selesai | [#23](https://github.com/DanarArrsyd/sikal/pull/23) |
| T-26 | Riwayat kalibrasi: tabel, form catat, detail alat, seeder (F-14) | A | T-25 | 24 Des | Selesai | [#25](https://github.com/DanarArrsyd/sikal/pull/25) |
| T-27 | Pusat laporan tiga jenis (F-15) | A | T-26 | 26 Des | Selesai | [#26](https://github.com/DanarArrsyd/sikal/pull/26) |
| T-28 | Dokumen laporan bergaya formulir mutu | A | T-27 | 23 Des | Selesai | [#27](https://github.com/DanarArrsyd/sikal/pull/27) |
| T-29 | Perbaikan bug: label QR tercetak 62 × 33 mm di Safari | A | T-14 | 23 Des | Selesai | [#29](https://github.com/DanarArrsyd/sikal/pull/29) |

## Syarat tugas dosen

Per 31 Des 2026. Sumber: lembar tugas UAS Proyek Sistem Informasi.

| Syarat | Bobot rubrik | Status | Task |
|---|---|---|---|
| Fitur inti: login, CRUD, cari/filter, laporan, validasi, minimal 5 data contoh | 35% | Selesai, 12 data contoh | T-01 s.d. T-12, T-19 s.d. T-28 |
| Demo alur lengkap dan rekaman cadangan | 25% | Naskah siap. Rekaman ditunda (keputusan Danar, 31 Des), gladi belum | T-17, T-18 |
| Presentasi 7 menit + 3 menit tanya jawab, 5–7 slide | 20% | 7 slide siap, gladi belum | T-16, T-18 |
| Bukti uji minimal 5 skenario, capaian, minimal 2 keterbatasan | 15% | Keterbatasan ada di PRD bagian 16. 177 test otomatis dan 17 skenario lulus (22 dan 31 Des) | T-14, T-15 |
| Berkas: repo, petunjuk, akun demo, laporan PDF 3–5 halaman, slide | 5% | Repo, petunjuk, dan akun demo siap. Laporan 5 halaman dan slide siap | T-15, T-16 |
| Setiap anggota menjelaskan kontribusinya | — | Terisi: Kelompok 5, nama dan bagian tiap anggota | T-13 s.d. T-18 |

Nama file: `UAS_PSI_Kelompok05_SIKAL`.

## Detail dan acceptance criteria

### T-01 — Skeleton Laravel 13 + Docker + README
- `composer create-project laravel/laravel` versi 13, `Dockerfile` dan `docker-compose.yml` sesuai `ARCHITECTURE.md` bagian 7.
- `APP_TIMEZONE=Asia/Jakarta`, `APP_LOCALE=id`, `.env.example` siap pakai untuk Docker.
- `public/build` dihapus dari `.gitignore`.
- **Selesai bila:** anggota lain bisa clone → `docker compose up -d --build` → buka `localhost:8000` tanpa langkah tambahan selain di README.

### T-02 — Layout, token desain, komponen
- `resources/css/app.css` berisi token `DESIGN.md` bagian 2 lewat `@theme` Tailwind v4. Inter via `@fontsource/inter`.
- Komponen: `button`, `status-badge`, `flash`, `field`, `confirm-dialog`, `empty-state`.
- `layouts/app.blade.php` dengan bar atas (Dashboard, Alat Ukur, Laporan, nama user, Keluar).
- **Selesai bila:** halaman contoh menampilkan semua varian komponen sesuai DESIGN.md, menu aktif bergaris bawah.

### T-03 — Login / logout
- `AuthController` sesuai ADR-002. Throttle 5x/menit.
- `DatabaseSeeder` membuat admin `admin@sikal.test`.
- **Selesai bila:** skenario PRD 1–3 berjalan manual.

### T-04 — Model `AlatUkur`
- Migration sesuai PRD 7.2 (termasuk `jatuh_tempo` + index).
- Model sesuai `ARCHITECTURE.md` bagian 3: konstanta, casts, hook `saving`, accessor `status`/`sisa_hari`, scope `cari`/`status`/`tipe`/`perluTindakan`, method `tandaiDikalibrasi()`.
- Factory dengan state `overdue()`, `segera()`, `aman()`.
- **Selesai bila:** `tinker` bisa membuat alat dan status sesuai PRD bagian 5.

### T-05 — Seeder alat
- 12 alat fiktif: 4 Overdue, 3 Segera, 5 Aman. Tanggal relatif ke `today()`.
- Variasi tipe dan lokasi (Line A, Line B, Line C, QC Room, Tool Room).
- **Selesai bila:** `migrate:fresh --seed` menghasilkan komposisi status di atas di hari apa pun.

### T-06 — Test status
- `AlatUkurStatusTest` sesuai `TESTING.md` bagian 3.

### T-07 — CRUD
- `Route::resource('alat', ...)`, view `index`, `create`, `edit`, `show`, `_form`.
- `AlatUkurRequest`: aturan PRD 7.2, pesan Indonesia, unik mengabaikan id sendiri saat ubah.
- Flash sukses setelah simpan/ubah/hapus.
- **Selesai bila:** skenario PRD 4–7 berjalan, error tampil per field, old input tetap terisi.

### T-08 — Konfirmasi + tandai dikalibrasi
- Dialog konfirmasi hapus sudah dikerjakan di T-07; sisanya tandai dikalibrasi.
- `confirm-dialog` untuk hapus dan tandai dikalibrasi (teks sesuai DESIGN.md 6.6).
- Route `PATCH /alat/{alat}/kalibrasi`.
- **Selesai bila:** skenario PRD 10 berjalan; Esc menutup dialog; fokus awal di Batal.

### T-09 — Cari, filter, paginasi
- Query `q`, `status`, `tipe`; urut `jatuh_tempo` naik; 10 per halaman; `withQueryString()`.
- Keadaan kosong dan filter kosong sesuai DESIGN.md 6.3.
- **Selesai bila:** skenario PRD 8, 9, 11 berjalan; filter tetap terisi setelah reload.

### T-10 — Dashboard
- Tiga ubin hitungan per status (link ke filter) + tabel "Perlu tindakan".
- **Selesai bila:** angka sama dengan hasil filter di daftar alat.

### T-11 — Laporan
- Halaman `/laporan` + `@media print` sesuai DESIGN.md 6.7.
- **Selesai bila:** skenario PRD 12 berjalan; Print Preview A4 rapi.

### T-12 — Feature test
- `AlatUkurCrudTest` dan `AlatUkurValidasiTest` sudah dibuat di T-07; tandai dikalibrasi di T-08. filter di T-09, dashboard di T-10, laporan di T-11. Sisanya cek ulang terhadap TESTING.md bagian 2 dan 4.
- Semua baris di `TESTING.md` bagian 2 dan 4.

### T-13 — Polish UI
- Uji di laptop anggota lain ditiadakan (keputusan Danar, 31 Des), diganti instalasi dari nol sesuai README di laptop Danar.
- Bagian terukur selesai di #13. Sisa: masukan B dan C setelah mencoba aplikasi di laptop masing-masing, dan Print Preview di browser demo.
- Checklist `DESIGN.md` bagian 11.

### T-14 — Uji manual
- Selesai. Keputusan Danar 31 Des: pengujian dijalankan agent di laptop Danar, bukan oleh anggota lain. 17 skenario lewat skrip peramban WebKit, lulus pada 22 dan 31 Des. Skrip di `luaran/alat-uji/`, screenshot di `luaran/bukti-uji*/` (lokal).
- Mulai setelah T-19 s.d. T-28 di-merge, supaya screenshot memakai tampilan final.
- Tabel pengujian lengkap di `TESTING.md` bagian 6, dengan screenshot.

### T-15 s.d. T-18
- Mengikuti `DEMO.md`.
- Draf laporan dan slide ada di folder `luaran/` di laptop Danar. Tidak masuk git, karena memuat NIM dan repo ini publik.
- Laporan PDF 3–5 halaman memuat: identitas, tujuan, fitur, tangkapan layar, tabel pengujian (lulus/gagal dan perbaikannya), capaian, keterbatasan, kesimpulan.
- Slide 5–7 mengikuti struktur di `DEMO.md` bagian 2. Video 3–5 menit.

### T-19 — Tampilan baru
- DESIGN bagian 5, 6.1 sampai 6.3, dan 7.6 (ADR-009).
- **Selesai bila:** semua halaman memakai sidebar, pilihan lebar sidebar bertahan setelah pindah halaman, dan semua ikon bisa dipakai lewat keyboard.

### T-20 — Label QR
- F-13, DESIGN 6.9 dan 6.10 (ADR-008).
- **Selesai bila:** skenario PRD 13 dan 14 berjalan, dan status hasil scan sama dengan di aplikasi.

### T-21 — Scan QR di layar kecil
- DESIGN 5.2 (ADR-010).
- **Selesai bila:** label bisa discan dari tombol di HP sampai status alat terbuka, dan QR lain ditolak dengan pesan yang jelas.

### T-22 s.d. T-25 — Tampilan navy
- Desain dan kriteria selesai: `docs/superpowers/specs/2026-12-22-redesign-navy-design.md`.

### T-26 dan T-27 — Riwayat kalibrasi dan pusat laporan
- Desain dan kriteria selesai: `docs/superpowers/specs/2026-12-22-riwayat-dan-laporan-design.md`.

### T-28 — Dokumen laporan
- DESIGN 6.7: judul kapital, kop berbingkai, data berlabel, dan tanda tangan dalam kotak.
