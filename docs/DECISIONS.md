# DECISIONS — SIKAL

Catatan keputusan teknis (ADR ringkas). Keputusan berstatus **Diterima** tidak boleh diubah agent tanpa ADR baru yang disetujui Danar.

Format ADR baru: salin blok terakhir, naikkan nomornya, isi Konteks, Keputusan, Konsekuensi, dan Status **Diusulkan**.

---

## ADR-001 — Laravel 13 monolit dengan Blade

- **Status:** Diterima (17 Des 2026)
- **Konteks:** Sistem kecil, 4 anggota, 18 hari, dinilai dari fungsi dan pemahaman. Danar paling fasih di Laravel.
- **Keputusan:** Laravel 13 (PHP 8.4), view Blade + Tailwind v4 lewat Vite. Tanpa SPA dan tanpa API terpisah.
- **Konsekuensi:** Titik gagal saat demo lebih sedikit. Anggota cukup belajar satu framework.

## ADR-002 — Login manual, tanpa starter kit

- **Status:** Diterima
- **Konteks:** Laravel 13 tidak lagi memakai Breeze. Starter kit resmi (Livewire/React/Vue/Svelte + Fortify) membawa registrasi, reset password, 2FA, dan profil yang tidak ada di PRD.
- **Keputusan:** Satu `AuthController` dengan `Auth::attempt`, `session()->regenerate()`, logout, dan `throttle:5,1`. Akun admin dibuat lewat seeder.
- **Konsekuensi:** Kode auth sedikit dan bisa dijelaskan saat tanya jawab. Tidak ada fitur lupa password (dicatat sebagai keterbatasan).

## ADR-003 — MariaDB 11 di Docker Compose

- **Status:** Diterima
- **Konteks:** Pengembangan di MacBook Air M1 8 GB. Image harus ARM64 native dan hemat RAM.
- **Keputusan:** Service `app` (php:8.4-cli + `artisan serve`) dan `db` (mariadb:11). Service `node` hanya untuk build aset (profile `tools`).
- **Konsekuensi:** Satu perintah untuk menyalakan sistem. Anggota tanpa Docker memakai jalur cadangan di README.

## ADR-004 — `jatuh_tempo` disimpan, `status` dihitung

- **Status:** Diterima
- **Konteks:** Filter status perlu query ke DB. Menghitung `tgl + interval` di SQL butuh fungsi khusus MySQL (`DATE_ADD`) yang tidak jalan di SQLite untuk test.
- **Keputusan:** Kolom `jatuh_tempo` diisi otomatis oleh event `saving` model dari `tgl_kalibrasi_terakhir` dan `interval_bulan`. Kolom ini tidak bisa diisi dari form. `status` dan `sisa_hari` tetap accessor yang membandingkan `jatuh_tempo` dengan hari ini.
- **Konsekuensi:** Query filter portabel dan bisa diindeks. Status tidak pernah basi. Data yang diubah langsung lewat SQL (di luar model) tidak akan memperbarui `jatuh_tempo`; ini diterima karena semua perubahan lewat aplikasi.

## ADR-005 — Aset front-end di-commit

- **Status:** Diterima
- **Konteks:** Laptop demo mungkin tanpa internet dan tanpa Node.
- **Keputusan:** Hasil `npm run build` di `public/build` ikut di-commit. Hapus `public/build` dari `.gitignore`. Font Inter di-host lokal lewat `@fontsource/inter`.
- **Konsekuensi:** Setiap perubahan CSS/JS wajib diikuti `npm run build` sebelum commit.

## ADR-006 — Satu tabel domain, tanpa riwayat

- **Status:** Diterima
- **Konteks:** Dosen meminta CRUD minimal satu data utama. Waktu terbatas.
- **Keputusan:** Hanya tabel `alat_ukur`. "Tandai dikalibrasi" menimpa tanggal lama.
- **Konsekuensi:** Riwayat kalibrasi masuk rencana pengembangan dan dicatat sebagai keterbatasan.

## ADR-007 — Test dengan SQLite in-memory

- **Status:** Diterima
- **Konteks:** Test harus cepat dan bisa jalan tanpa DB eksternal.
- **Keputusan:** Pakai konfigurasi `phpunit.xml` bawaan Laravel (`DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`).
- **Konsekuensi:** Kode tidak boleh memakai fungsi SQL khusus MariaDB. Lihat ADR-004.
