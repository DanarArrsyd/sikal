---
name: sikal-feature
description: Alur kerja mengerjakan satu task fitur SIKAL dari TASKS.md, mulai audit kode, rencana, implementasi, test, sampai PR. Pakai saat diminta "kerjakan T-xx" atau menambah/mengubah perilaku aplikasi.
---

# sikal-feature

Pakai skill ini untuk setiap task berlabel T-xx atau perubahan perilaku aplikasi.

## Langkah

### 1. Pahami task

- Baca baris task dan acceptance criteria di `docs/TASKS.md`.
- Baca bagian PRD yang dirujuk task (fitur F-xx, aturan status, data, route).
- Cek dependensi task di kolom "Bergantung". Kalau belum Selesai, berhenti dan laporkan.
- Kalau task meminta sesuatu di luar PRD bagian 6.1/6.2, berhenti dan tanya.

### 2. Audit

Jangan menulis apa pun di tahap ini.

```bash
git status
git log --oneline -10
docker compose exec app php artisan route:list --except-vendor
```

- Baca file yang akan disentuh dan file yang memanggilnya.
- Catat nama class, method, route, kolom, dan komponen Blade yang sudah ada. Pakai yang ada, jangan membuat duplikat.

### 3. Rencana

Tulis rencana singkat lalu tunggu persetujuan:

```
Task: T-xx — <judul>
File baru:     <path> — <isi>
File diubah:   <path> — <perubahan>
Test:          <file test + method yang ditambah>
Risiko:        <route/test lain yang bisa terdampak>
Di luar scope: <hal yang sengaja tidak dikerjakan>
```

### 4. Implementasi

- Branch: `feat/T-xx-nama-singkat`.
- Ikuti lapisan di `docs/ARCHITECTURE.md` bagian 2:
  - logika status dan tanggal → model `AlatUkur`
  - validasi → `AlatUkurRequest`
  - controller tipis
  - view memakai komponen Blade (lihat skill `sikal-ui`)
- Pesan user dalam bahasa Indonesia, sama persis dengan teks di `docs/DESIGN.md` bila sudah ditentukan.
- Commit kecil dengan format di `docs/WORKFLOW.md` bagian 4.
- Jangan menambah package. Jangan mengubah migration yang sudah di-merge; buat migration baru.

### 5. Verifikasi

```bash
docker compose exec app php artisan test
docker compose exec app ./vendor/bin/pint --test
```

- Tambah atau perbarui test sesuai skill `sikal-testing`.
- Jalankan fitur di browser: jalur sukses, jalur gagal validasi, keadaan kosong.
- Bila CSS/JS berubah: `docker compose run --rm node npm run build` dan commit `public/build`.

### 6. Serahkan

- Isi `.github/pull_request_template.md`.
- Perbarui `docs/TASKS.md`: status `Review`, link PR.
- Laporkan: file diubah, hasil test, hal yang belum selesai.

## Berhenti dan tanya bila

- PRD tidak menjawab aturan bisnis yang dibutuhkan.
- Perlu package baru atau perubahan stack.
- Perlu mengubah migration, route, atau komponen milik task lain.
- Test lama gagal karena perubahan ini dan perbaikannya mengubah perilaku yang sudah disepakati.
