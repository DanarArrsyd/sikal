# SIKAL — Sistem Informasi Kontrol Kalibrasi Alat Ukur

Proyek UAS Proyek Sistem Informasi, Teknik Informatika Universitas Pelita Bangsa.

SIKAL mencatat alat ukur produksi dan menghitung jadwal kalibrasinya. Setiap alat otomatis berstatus **Aman**, **Segera** (≤ 30 hari), atau **Overdue**. Semua data di aplikasi ini fiktif.

## Fitur

- Login admin
- Tambah, lihat, ubah, hapus alat ukur
- Cari berdasarkan kode/nama, filter status dan tipe
- Dashboard alat yang perlu tindakan
- Catat kalibrasi dan lihat riwayatnya per alat
- Laporan siap cetak: perlu dikalibrasi, riwayat per alat dan periode, dan daftar semua alat
- Label QR per alat, scan untuk melihat status kalibrasi

## Menjalankan dengan Docker (disarankan)

Prasyarat: Docker Desktop (atau OrbStack) dan Git.

```bash
git clone <url-repo> sikal && cd sikal
cp .env.example .env
docker compose build
docker compose run --rm app composer install
docker compose run --rm app php artisan key:generate
docker compose up -d
docker compose exec app php artisan migrate --seed
```

`composer install` dijalankan sebelum `up` karena container `app` langsung menjalankan `artisan serve`, yang butuh folder `vendor`.

Buka http://localhost:8000

## Menjalankan tanpa Docker

Prasyarat: PHP 8.4, Composer, MariaDB/MySQL (Laragon, XAMPP, atau Herd).

1. Buat database `sikal`.
2. `cp .env.example .env`, lalu ubah `DB_HOST=127.0.0.1`, `DB_PORT=3306`, dan username/password sesuai lokal.
3. Jalankan:
   ```bash
   composer install
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```
4. Buka http://localhost:8000

Aset front-end sudah di-build (`public/build`), jadi Node tidak diperlukan untuk menjalankan aplikasi.

## Scan label QR dari HP

HP tidak bisa membuka `localhost`, jadi alamat di QR harus alamat komputer ini di jaringan.

1. Sambungkan komputer dan HP ke jaringan yang sama. Wi-Fi kampus sering memblokir koneksi antarperangkat, jadi hotspot HP lebih aman.
2. Cari alamat IP komputer. Mac: `ipconfig getifaddr en0`. Windows: `ipconfig`, lihat "IPv4 Address".
3. Isi di `.env`, misalnya `QR_URL=http://192.168.1.10:8000`.
4. Buka menu Alat ukur, klik "Cetak semua label", lalu scan salah satunya.

Kalau alamat IP berubah, perbarui `QR_URL` dan cetak ulang labelnya.

## Akun demo

| Email | Password |
|---|---|
| `admin@sikal.test` | `password` |

Akun ini hanya untuk demo lokal.

## Menjalankan test

```bash
docker compose exec app php artisan test
```

## Dokumentasi

| Dokumen | Isi |
|---|---|
| [`docs/PRD.md`](docs/PRD.md) | Kebutuhan, scope, aturan status, skenario uji |
| [`docs/DESIGN.md`](docs/DESIGN.md) | Panduan UI |
| [`docs/ARCHITECTURE.md`](docs/ARCHITECTURE.md) | Struktur kode dan Docker |
| [`docs/DECISIONS.md`](docs/DECISIONS.md) | Keputusan teknis |
| [`docs/WORKFLOW.md`](docs/WORKFLOW.md) | Alur kerja Git dan PR |
| [`docs/TESTING.md`](docs/TESTING.md) | Strategi pengujian |
| [`docs/TASKS.md`](docs/TASKS.md) | Papan task kelompok |
| [`docs/DEMO.md`](docs/DEMO.md) | Panduan presentasi dan demo |
| [`docs/MASUKAN.md`](docs/MASUKAN.md) | Temuan kecil dan rencana setelah UAS |
| [`AGENTS.md`](AGENTS.md) | Aturan untuk AI coding agent |

## Anggota

| Nama | Kontribusi |
|---|---|
| Eka Danar Arrasyid | Setup, autentikasi, model dan logika status/bisnis |
| Fatsaid Winantyo | CRUD dan validasi |
| Hendra Hermawan | Pencarian, dashboard, laporan |
| Suparman | Seeder, pengujian, dokumentasi |
