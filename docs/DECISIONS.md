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
- **Keputusan:** Satu `AuthController` dengan `Auth::attempt`, `session()->regenerate()`, logout, dan batas 5 percobaan gagal per menit lewat `RateLimiter`. Akun admin dibuat lewat seeder.
- **Konsekuensi:** Kode auth sedikit dan bisa dijelaskan saat tanya jawab. Tidak ada fitur lupa password (dicatat sebagai keterbatasan).
- **Catatan (22 Des 2026):** Rencana awal memakai middleware `throttle:5,1`. Diganti `RateLimiter` di `AuthController` saat T-03, alasannya di ARCHITECTURE bagian 5.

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

- **Status:** Diganti oleh ADR-011 (22 Des 2026)
- **Konteks:** Dosen meminta CRUD minimal satu data utama. Waktu terbatas.
- **Keputusan:** Hanya tabel `alat_ukur`. "Tandai dikalibrasi" menimpa tanggal lama.
- **Konsekuensi:** Riwayat kalibrasi masuk rencana pengembangan dan dicatat sebagai keterbatasan.

## ADR-007 — Test dengan SQLite in-memory

- **Status:** Diterima
- **Konteks:** Test harus cepat dan bisa jalan tanpa DB eksternal.
- **Keputusan:** Pakai konfigurasi `phpunit.xml` bawaan Laravel (`DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`).
- **Konsekuensi:** Kode tidak boleh memakai fungsi SQL khusus MariaDB. Lihat ADR-004.

## ADR-008 — Label QR dengan bacon/bacon-qr-code

- **Status:** Diterima (20 Des 2026)
- **Konteks:** Danar menambahkan label QR ke lingkup (F-13). QR harus bisa dibuat tanpa internet dan tercetak tajam.
- **Keputusan:** Package `bacon/bacon-qr-code` v3, keluaran SVG (tidak butuh ekstensi GD atau Imagick). QR berisi alamat `/cek/{kode}`, bukan data alat. Halaman itu bisa dibuka tanpa login, hanya baca, dan dibatasi 60 permintaan per menit. Alamat dasarnya dari `QR_URL` di `.env`, karena `localhost` tidak bisa dibuka dari HP.
- **Konsekuensi:** Status hasil scan selalu terbaru dan label tidak perlu dicetak ulang setelah kalibrasi. HP harus satu jaringan dengan server. Siapa pun di jaringan itu bisa melihat status alat, jadi halaman scan tidak menampilkan merek dan keterangan. Kalau `QR_URL` berubah, label lama harus dicetak ulang.

## ADR-009 — Tampilan bergaya shadcn/ui tanpa library-nya

- **Status:** Diterima (20 Des 2026)
- **Konteks:** Danar meminta tampilan modern seperti shadcn/ui dan aksi berupa ikon. shadcn/ui adalah komponen React, sedangkan SIKAL memakai Blade (ADR-001).
- **Keputusan:** Tetap Blade + Tailwind dengan token DESIGN. Ikon diambil dari Phosphor (lisensi MIT) dan disalin ke komponen `icon`, hanya yang dipakai. Navigasi pindah ke sidebar kiri yang bisa dikecilkan.
- **Konsekuensi:** Tidak ada dependency front-end baru. Menambah ikon berarti menyalin path SVG ke satu file.

## ADR-010 — Scan QR lewat foto dengan jsqr

- **Status:** Diterima (20 Des 2026)
- **Konteks:** Danar meminta tombol Scan QR di HP. Browser hanya mengizinkan kamera langsung di alamat HTTPS atau `localhost`, sedangkan HP membuka SIKAL lewat `http://<ip>:8000`.
- **Keputusan:** Tombol scan memakai `<input type="file" capture>` yang membuka kamera bawaan HP. Foto dibaca di HP dengan package `jsqr` 1.4.0 (Apache-2.0, tanpa dependency), dimuat hanya saat dipakai. Yang dibuka hanya path `/cek/AU-000` di server ini; host di dalam QR diabaikan.
- **Konsekuensi:** Tidak perlu HTTPS atau sertifikat di tiap HP, dengan satu langkah tambahan (memfoto). Foto tidak dikirim ke server. `jsqr` tidak diperbarui sejak 2021; diterima karena hanya membaca gambar di browser pengguna sendiri.

## ADR-011 — Riwayat kalibrasi di tabel kedua

- **Status:** Diterima (22 Des 2026), menggantikan ADR-006.
- **Konteks:** Danar meminta laporan riwayat kalibrasi per alat untuk diserahkan ke atasan. ADR-006 menimpa tanggal lama, jadi datanya tidak pernah ada.
- **Keputusan:** Tabel `riwayat_kalibrasi` dengan satu baris per kalibrasi yang lulus. `tgl_kalibrasi_terakhir` dan `jatuh_tempo` tetap disimpan di `alat_ukur` dan disamakan dengan catatan terbaru oleh model. Tombol "Tandai sudah dikalibrasi" dan route PATCH-nya diganti form Catat kalibrasi.
- **Konsekuensi:** Filter, dashboard, aturan status, dan halaman scan tidak berubah. Alat lama mendapat satu catatan awal tanpa pelaksana. Hasil "Tidak lulus" belum bisa dicatat dan masuk rencana pengembangan.
