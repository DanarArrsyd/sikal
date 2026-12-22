# PRD — SIKAL: Sistem Informasi Kontrol Kalibrasi Alat Ukur

| | |
|---|---|
| Mata kuliah | Proyek Sistem Informasi (UAS) — Teknik Informatika UPB |
| Dosen | Handala Simetris Harahap, S.T., M.T.I. |
| Kelompok | 4 orang |
| Presentasi | Senin, 4 Januari 2027 (7 menit demo + 3 menit tanya jawab) |
| Versi dokumen | 1.0 — 17 Desember 2026 |
| Status | Disetujui tema, belum mulai implementasi |

Dokumen ini jadi acuan tunggal kelompok untuk *apa* yang dibangun. *Bagaimana* membangunnya ada di `AGENTS.md` dan folder `docs/`. Fitur yang tidak tertulis di sini tidak dikerjakan sebelum 4 Januari.

---

## 1. Masalah

Alat ukur di area produksi (jangka sorong, mikrometer, dial gauge, height gauge, pin gauge) wajib dikalibrasi berkala. Jadwalnya sering dicatat manual di buku atau Excel. Akibatnya:

- Alat yang sudah lewat jatuh tempo tidak ketahuan dan tetap dipakai.
- Hasil ukur dari alat itu belum tentu valid, sehingga produk NG bisa lolos inspeksi.
- Saat audit, admin butuh waktu lama untuk menyusun daftar alat yang harus dikalibrasi.

## 2. Tujuan

1. Mencatat seluruh alat ukur di satu tempat.
2. Menghitung tanggal jatuh tempo kalibrasi secara otomatis.
3. Menampilkan status setiap alat: **Aman**, **Segera** (≤ 30 hari), atau **Overdue**.
4. Menyediakan pencarian, filter, dan laporan ringkas yang bisa dicetak.

Ukuran keberhasilan untuk UAS: semua skenario uji di bagian 9 berstatus Lulus, dan alur demo bagian 10 selesai di bawah 4 menit.

## 3. Pengguna

| Role | Deskripsi | Akses |
|---|---|---|
| Admin QC | Staf QC yang mengelola data alat ukur | Semua fitur |

Hanya satu role. Multi-role (misalnya Operator hanya lihat) masuk rencana pengembangan.

## 4. Alur bisnis

1. Admin login.
2. Admin menambah alat ukur: kode, nama, tipe, lokasi, tanggal kalibrasi terakhir, interval kalibrasi (bulan).
3. Sistem menghitung jatuh tempo = tanggal kalibrasi terakhir + interval.
4. Sistem menentukan status dari jatuh tempo dibandingkan tanggal hari ini.
5. Admin memantau dashboard dan daftar alat, lalu mencari atau memfilter.
6. Setelah alat dikalibrasi, admin mengisi **Catat kalibrasi**: tanggal, pelaksana, dan nomor sertifikat. Catatan masuk riwayat, jatuh tempo dan status ikut berubah.
7. Admin membuka laporan, memilih jenis, alat, dan periodenya, lalu mencetaknya.

```
Login → Dashboard → Daftar alat ─┬─ Tambah / Ubah / Hapus
                                 ├─ Cari & filter
                                 ├─ Catat kalibrasi dan riwayat
                                 └─ Laporan (cetak)
```

## 5. Aturan status

Status **tidak disimpan** di database. Status dihitung setiap kali data dibaca dari `jatuh_tempo` dan tanggal hari ini, jadi tidak pernah basi.

| Status | Kondisi | Warna |
|---|---|---|
| Overdue | jatuh tempo < hari ini | Merah |
| Segera | hari ini ≤ jatuh tempo ≤ hari ini + 30 hari | Kuning |
| Aman | jatuh tempo > hari ini + 30 hari | Hijau |

Ambang 30 hari disimpan sebagai konstanta (`AlatUkur::BATAS_SEGERA_HARI`), bukan angka yang tersebar di kode.

Kolom **Sisa hari** = selisih jatuh tempo dengan hari ini. Nilai negatif ditampilkan sebagai "Lewat N hari".

## 6. Lingkup fitur

### 6.1 Wajib (sesuai instruksi dosen)

| ID | Fitur | Syarat dosen |
|---|---|---|
| F-01 | Login dan logout admin | Login sederhana |
| F-02 | Tambah alat ukur | CRUD |
| F-03 | Lihat daftar dan detail alat | CRUD |
| F-04 | Ubah alat ukur | CRUD |
| F-05 | Hapus alat ukur dengan konfirmasi | CRUD |
| F-06 | Cari berdasarkan kode atau nama | Pencarian |
| F-07 | Filter berdasarkan status dan tipe | Filter |
| F-08 | Dashboard: jumlah per status + daftar alat Overdue dan Segera | Tampilan ringkas |
| F-09 | Laporan cetak: alat yang harus dikalibrasi (Overdue + Segera) | Laporan ringkas |
| F-10 | Validasi input dengan pesan bahasa Indonesia | Validasi input |
| F-11 | Seeder 12 alat fiktif yang mencakup ketiga status | Minimal 5 data contoh |

### 6.2 Tambahan kecil (disetujui)

| ID | Fitur | Alasan |
|---|---|---|
| F-12 | Tombol **Tandai sudah dikalibrasi** | Menunjukkan logika status berubah secara langsung saat demo |
| F-13 | Label QR per alat siap cetak, halaman status hasil scan tanpa login, dan tombol Scan QR di layar kecil | Status alat bisa dicek langsung di samping alatnya. Ditambahkan 20 Des 2026 (ADR-008) |
| F-14 | Riwayat kalibrasi per alat: catat, ubah, dan hapus catatan. Form catat menggantikan tombol F-12 | Bukti kalibrasi sebelumnya tidak hilang. Ditambahkan 22 Des 2026 (ADR-011) |
| F-15 | Pusat laporan: perlu dikalibrasi, riwayat kalibrasi per alat dan periode, daftar semua alat | Satu tempat untuk laporan yang diserahkan ke atasan. Ditambahkan 22 Des 2026 (ADR-011) |

### 6.3 Di luar lingkup (masuk rencana pengembangan)

- Hasil kalibrasi "Tidak lulus" beserta status alat tidak layak pakai
- Upload sertifikat kalibrasi
- Multi-role dan manajemen user
- Notifikasi email atau WhatsApp menjelang jatuh tempo
- Export Excel
- Deploy ke server publik

## 7. Data

### 7.1 Tabel `users` (bawaan Laravel)

Satu akun seed: `admin@sikal.test`. Password demo ditulis di README, bukan di slide.

### 7.2 Tabel `alat_ukur`

| Kolom | Tipe | Aturan |
|---|---|---|
| id | bigint PK | auto |
| kode | varchar(20) | wajib, unik, format `AU-001` |
| nama | varchar(100) | wajib |
| tipe | enum | wajib: Jangka Sorong, Mikrometer, Dial Gauge, Height Gauge, Pin Gauge, Lainnya |
| merek | varchar(50) | opsional |
| rentang_ukur | varchar(50) | wajib, teks bebas, contoh `0–150 mm` |
| lokasi | varchar(50) | wajib, contoh `Line A`, `QC Room` |
| tgl_kalibrasi_terakhir | date | wajib, tidak boleh lebih dari hari ini |
| interval_bulan | tinyint unsigned | wajib, 1–60 |
| jatuh_tempo | date | **tidak diinput user**; diisi otomatis oleh model saat `saving` |
| keterangan | text | opsional, maks 500 karakter |
| created_at, updated_at | timestamp | auto |

Index: `kode` (unique), `tipe`, `jatuh_tempo`.

### 7.2.1 Tabel `riwayat_kalibrasi`

Satu baris per kalibrasi. Kolom dan aturannya ada di `docs/superpowers/specs/2026-12-22-riwayat-dan-laporan-design.md`. `tgl_kalibrasi_terakhir` di `alat_ukur` selalu sama dengan catatan terbaru.

### 7.3 Nilai turunan

- `jatuh_tempo` = `tgl_kalibrasi_terakhir->addMonthsNoOverflow(interval_bulan)`. Dihitung di event `saving` model, jadi selalu sinkron dengan dua kolom sumbernya.
- `sisa_hari` = selisih hari antara hari ini dan `jatuh_tempo` (accessor, tidak disimpan).
- `status` = Aman / Segera / Overdue sesuai bagian 5 (accessor, tidak disimpan).

Filter status cukup membandingkan `jatuh_tempo` dengan tanggal hari ini (scope `status()`). Query ini portabel: jalan di MariaDB untuk aplikasi dan SQLite untuk test. Alasannya dicatat di `docs/DECISIONS.md` (ADR-004).

### 7.4 Data contoh (seeder)

12 alat fiktif. Komposisi minimum: 4 Overdue, 3 Segera, 5 Aman. Tanggal di seeder dihitung relatif terhadap hari ini (`now()->subMonths(...)`), supaya statusnya tetap campur kapan pun demo dijalankan.

## 8. Halaman dan route

| Halaman | Route | Method | Keterangan |
|---|---|---|---|
| Login | `/login` | GET, POST | Tamu saja |
| Logout | `/logout` | POST | |
| Dashboard | `/` | GET | Jumlah per status + daftar yang perlu tindakan |
| Daftar alat | `/alat` | GET | Query: `q`, `status`, `tipe`, `page` |
| Tambah | `/alat/create`, `/alat` | GET, POST | |
| Detail | `/alat/{alat}` | GET | |
| Ubah | `/alat/{alat}/edit`, `/alat/{alat}` | GET, PUT | |
| Hapus | `/alat/{alat}` | DELETE | Konfirmasi dulu |
| Catat kalibrasi | `/alat/{alat}/kalibrasi/create`, `/alat/{alat}/kalibrasi` | GET, POST | Menggantikan PATCH |
| Ubah dan hapus catatan | `/alat/{alat}/kalibrasi/{riwayat}/edit`, `/alat/{alat}/kalibrasi/{riwayat}` | GET, PUT, DELETE | Konfirmasi dulu sebelum hapus |
| Laporan | `/laporan` | GET | Query: `jenis`, `alat[]`, `dari`, `sampai`, `status`, `tipe`. Tampilan siap cetak |
| Label QR | `/label` | GET | Query: `alat[]`, kosong berarti semua alat. Tampilan siap cetak |
| Hasil scan | `/cek/{kode}` | GET | Tanpa login, hanya baca |

Semua route kecuali login dan hasil scan (`/cek/{kode}`) berada di balik middleware `auth`. Route alat memakai `Route::resource`.

## 9. Pengujian

Pengujian manual dicatat di laporan. Skenario 1–8 juga dibuat sebagai feature test (`php artisan test`) supaya bisa dijalankan ulang sebelum demo.

| No | Skenario | Langkah | Hasil diharapkan |
|---|---|---|---|
| 1 | Login benar | Isi email dan password demo | Masuk ke dashboard |
| 2 | Login salah | Password salah | Tetap di login, pesan "Email atau password salah" |
| 3 | Akses tanpa login | Buka `/alat` saat logout | Diarahkan ke `/login` |
| 4 | Tambah data valid | Isi semua field wajib | Data tampil di daftar, muncul pesan sukses |
| 5 | Tambah data tidak valid | Kode duplikat / interval 0 / tanggal besok | Data tidak tersimpan, pesan error per field |
| 6 | Ubah data | Ganti lokasi dan interval | Perubahan tampil, status dihitung ulang |
| 7 | Hapus data | Klik hapus lalu konfirmasi | Data hilang dari daftar |
| 8 | Cari nama | Ketik "mikrometer" | Hanya alat yang relevan tampil |
| 9 | Filter status | Pilih Overdue | Hanya alat Overdue tampil |
| 10 | Catat kalibrasi | Catat kalibrasi hari ini pada AU-004 (Overdue) | Status berubah ke Aman, catatan muncul di riwayat |
| 11 | Pencarian kosong | Ketik "xyz" | Pesan "Tidak ada alat dengan kata kunci 'xyz'" + tombol reset |
| 12 | Laporan | Buka laporan lalu cetak | Hanya Overdue + Segera, urut jatuh tempo terdekat |
| 13 | Cetak label | Klik ikon QR pada alat lalu cetak | Label 70 × 37 mm berisi QR, kode, dan nama alat |
| 14 | Scan label | Scan QR dengan HP di jaringan yang sama | Halaman status alat terbuka tanpa login, statusnya sama dengan di aplikasi |
| 15 | Catat kalibrasi lama | Catat tanggal yang lebih lama dari catatan terbaru | Masuk riwayat, jatuh tempo tidak berubah |
| 16 | Laporan riwayat | Pilih dua alat dan satu periode, lalu cetak | Hanya kalibrasi dua alat itu di periode tersebut, dikelompokkan per alat |
| 17 | Laporan daftar alat | Pilih "Daftar semua alat", saring status Aman | Hanya alat Aman, dengan kop dan nomor dokumen |

Kolom di laporan PDF: No, Skenario, Hasil diharapkan, Hasil aktual, Status (Lulus/Gagal), Perbaikan.

## 10. Alur demo (target ≤ 4 menit)

1. Login dengan akun demo.
2. Dashboard: tunjukkan jumlah per status dan alat Overdue.
3. Daftar alat: cari "mikrometer", lalu filter Overdue.
4. Tambah alat baru. Coba sekali dengan input salah untuk memperlihatkan validasi, lalu simpan dengan input benar.
5. Ubah alat tersebut.
6. Catat kalibrasi untuk satu alat Overdue. Status berubah ke Aman dan riwayatnya bertambah.
7. Hapus alat yang baru ditambah.
8. Buka laporan cetak.
9. Logout.

Rekaman layar alur ini menjadi video cadangan (3–5 menit).

## 11. Kebutuhan non-fungsional

| Aspek | Target |
|---|---|
| Keamanan | Password di-hash (bcrypt bawaan), CSRF aktif, semua route data di balik `auth`, rate limit login 5x/menit, output Blade ter-escape |
| Validasi | Form Request terpisah untuk simpan dan ubah; pesan bahasa Indonesia |
| Performa | Daftar dipaginasi 10 baris per halaman |
| Aksesibilitas | Status tidak hanya dibedakan warna (selalu ada teks), bisa dipakai dengan keyboard |
| Portabilitas | Jalan dengan satu perintah `docker compose up`, ada jalur cadangan tanpa Docker |
| Data | Semua data fiktif; tidak ada data perusahaan asli |

## 12. Teknologi

| Lapisan | Pilihan | Alasan |
|---|---|---|
| Framework | Laravel 13 (PHP 8.4) | Versi stabil terbaru, semua anggota bisa belajar dari dokumentasi resmi |
| Auth | Login manual (`Auth::attempt`) | Laravel 13 tidak lagi memakai Breeze; starter kit resmi membawa registrasi, 2FA, dan Livewire/Flux yang tidak dibutuhkan. Login manual cuma 1 controller dan mudah dijelaskan saat tanya jawab |
| View | Blade + Tailwind CSS v4 (Vite) | Tanpa SPA, lebih sedikit titik gagal saat demo |
| Database | MariaDB 11 | Image resmi ARM64, lebih hemat RAM daripada MySQL 8 di MacBook M1 8 GB |
| Lingkungan | Docker Compose: `app` + `db` | Hasil sama di semua laptop anggota |
| Uji | PHPUnit feature test bawaan Laravel, SQLite in-memory | Skenario bagian 9 bisa dijalankan ulang dengan cepat |
| Repo | GitHub, branch per fitur, merge lewat PR | Bukti kontribusi tiap anggota |

### 12.1 Catatan Docker (MacBook M1)

- Semua image harus punya varian `linux/arm64` (`php:8.4-cli`, `mariadb:11`, `node:22-alpine`).
- Batasi Docker Desktop ke 3–4 GB RAM.
- Port: app `8000`, db `3307` (menghindari bentrok dengan MySQL lokal).
- Aset front-end di-build sekali (`npm run build`) dan hasil `public/build` ikut di-commit. Dengan begitu, laptop demo tidak perlu Node atau internet.
- README wajib memuat jalur cadangan tanpa Docker (Laragon/XAMPP/Herd + `composer install`).

### 12.2 Struktur kode utama

```
app/
  Http/Controllers/AuthController.php
  Http/Controllers/DashboardController.php
  Http/Controllers/AlatUkurController.php
  Http/Controllers/LaporanController.php
  Http/Requests/AlatUkurRequest.php
  Models/AlatUkur.php          # accessor status, scope filter, konstanta
database/
  migrations/..._create_alat_ukur_table.php
  seeders/AlatUkurSeeder.php
  factories/AlatUkurFactory.php
resources/views/
  layouts/app.blade.php
  auth/login.blade.php
  dashboard.blade.php
  alat/index|create|edit|show|_form.blade.php
  laporan/index.blade.php
tests/Feature/
  AuthTest.php
  AlatUkurCrudTest.php
  AlatUkurFilterTest.php
docker-compose.yml
Dockerfile
README.md
```

## 13. Pembagian tugas

Pembagian per fitur supaya setiap anggota bisa menjelaskan kontribusinya sendiri.

| Anggota | Tanggung jawab | Bagian presentasi |
|---|---|---|
| A — Danar | Setup repo, Docker, layout dasar, login/logout, model `AlatUkur` + logika status, review PR | Arsitektur dan logika status |
| B | CRUD alat ukur, Form Request validasi, konfirmasi hapus, tombol tandai dikalibrasi | Demo CRUD dan validasi |
| C | Pencarian, filter, paginasi, dashboard, halaman laporan cetak | Demo cari/filter dan laporan |
| D | Seeder dan factory, feature test, tabel pengujian, laporan PDF, slide, rekaman video | Hasil uji, capaian, keterbatasan |

Semua anggota ikut gladi resik dan harus bisa menjawab pertanyaan umum: apa masalahnya, bagaimana status dihitung, dan apa keterbatasannya.

## 14. Jadwal

Hari ini Kamis, 17 Desember 2026. Ada libur Natal (25 Des) dan Tahun Baru (1 Jan). Danar biasanya masuk kerja hari Sabtu.

| Fase | Tanggal | Hasil |
|---|---|---|
| 0. Persiapan | 17–19 Des | PRD dan DESIGN disepakati, repo + Docker jalan di semua laptop |
| 1. Fitur inti | 20–26 Des | F-01 s.d. F-15 selesai di branch masing-masing |
| 2. Integrasi dan uji | 27–29 Des | Semua PR di-merge, bug diperbaiki, tabel uji terisi. **Code freeze 29 Des malam** |
| 3. Dokumen | 30 Des–1 Jan | Laporan 3–5 halaman, slide 5–7, video demo 3–5 menit |
| 4. Gladi | 2–3 Jan | 2x gladi resik dengan timer 7 menit, cek laptop demo, cek semua link dan file |
| Presentasi | Sen, 4 Jan 2027 | |

Setelah code freeze, hanya perbaikan bug yang boleh masuk. Tidak ada fitur baru.

## 15. Luaran

| Luaran | Format | Penanggung jawab |
|---|---|---|
| Source code + README | Link GitHub | A |
| Laporan ringkas 3–5 halaman | PDF | D (konten dari semua) |
| Slide 5–7 | PDF/PPTX | D (konten dari semua) |
| Video demo 3–5 menit | MP4 | D |

Nama file: `UAS_PSI_KelompokXX_SIKAL`.

## 16. Keterbatasan (untuk laporan)

Minimal dua ini ditulis apa adanya:

1. Hanya satu role; belum ada pembedaan hak akses admin dan operator.
2. Hanya mencatat kalibrasi yang lulus; belum ada hasil "Tidak lulus" dan status alat tidak layak pakai.
3. Belum ada notifikasi otomatis menjelang jatuh tempo.
4. Hanya diuji di lingkungan lokal (Docker), belum di-deploy.

## 17. Risiko

| Risiko | Dampak | Mitigasi |
|---|---|---|
| Docker gagal di laptop demo | Demo macet | Container sudah `up` sebelum maju; video cadangan siap |
| Anggota tidak bisa menjalankan Docker | Pengerjaan lambat | Jalur cadangan tanpa Docker di README |
| Libur akhir tahun | Waktu efektif berkurang | Code freeze 29 Des, sisa waktu untuk dokumen |
| Konflik merge | Fitur rusak | Branch per fitur, PR kecil, A me-review |
| Status keliru di tanggal tertentu | Demo salah | Seeder relatif ke hari ini + feature test status |
