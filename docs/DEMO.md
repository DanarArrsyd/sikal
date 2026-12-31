# DEMO — SIKAL

Panduan presentasi UAS: 7 menit presentasi + demo, 3 menit tanya jawab. Senin, 4 Januari 2027.

## 1. Pembagian waktu (7 menit)

| Menit | Slide / demo | Pembicara |
|---|---|---|
| 0:00–0:45 | Slide 1–2: judul, anggota, masalah, tujuan, pengguna | A |
| 0:45–1:30 | Slide 3: fitur utama + alur sistem, cara status dihitung | A |
| 1:30–3:00 | Demo: login, dashboard, tambah (dengan validasi), ubah, catat kalibrasi, hapus | B |
| 3:00–4:15 | Demo: cari, filter status, laporan cetak, scan label QR, logout | C |
| 4:15–5:30 | Slide 5: hasil pengujian + capaian | D |
| 5:30–6:30 | Slide 6: keterbatasan + rencana pengembangan | D |
| 6:30–7:00 | Slide 7: kesimpulan + kontribusi tiap anggota | A |

## 2. Struktur slide (sesuai saran dosen)

1. **Judul:** SIKAL — Sistem Informasi Kontrol Kalibrasi Alat Ukur, nama + NIM anggota.
2. **Masalah, tujuan, pengguna:** alat telat kalibrasi tidak ketahuan → hasil ukur tidak valid. Pengguna: Admin QC.
3. **Fitur + alur:** diagram alur PRD bagian 4, aturan status Overdue/Segera/Aman.
4. **Demo / screenshot:** dashboard, daftar dengan filter, form dengan error validasi, laporan, label QR dan hasil scan di HP.
5. **Hasil uji + capaian:** tabel uji (jumlah Lulus/Gagal), jumlah feature test lulus, bug yang diperbaiki.
6. **Keterbatasan + rencana:** PRD bagian 16 dan 6.3.
7. **Kesimpulan:** satu kalimat per tujuan, tercapai atau tidak.

## 3. Naskah demo

Data sudah di-seed segar pagi hari presentasi.

Fatsaid (1:30–3:00):

1. Buka `localhost:8000` → login `admin@sikal.test`.
2. Dashboard: "Ada 4 alat overdue dan 3 segera."
3. Tambah alat AU-013: isi interval `0` → tunjukkan error → perbaiki → simpan → pesan sukses.
4. Ubah lokasi alat baru → simpan.
5. Buka AU-004 (overdue) → **Catat kalibrasi** → isi "Lab Kalibrasi A" → simpan → status berubah ke Aman dan riwayatnya bertambah.
6. Hapus AU-013 → konfirmasi.

Hendra (3:00–4:15):

7. Daftar alat → tab Overdue: sekarang tinggal 3, karena AU-004 sudah dikalibrasi.
8. Reset → cari "mikrometer".
9. Laporan → tab Riwayat kalibrasi → pilih AU-004 → Tampilkan → Print Preview.
10. Scan label AU-004 yang sudah dicetak dengan kamera HP → halaman status terbuka tanpa login dan menampilkan Aman, sama dengan di aplikasi.
11. Keluar.

Target ≤ 3 menit 15 detik. Latih dengan timer.

## 4. Persiapan laptop demo (pagi 4 Jan)

- [ ] Charger tersambung, mode Jangan Ganggu aktif, notifikasi mati
- [ ] Docker Desktop jalan, `docker compose up -d` sudah selesai
- [ ] `APP_DEBUG=false` di `.env`, supaya halaman error berbahasa Indonesia yang tampil
- [ ] `docker compose exec app php artisan migrate:fresh --seed`
- [ ] `docker compose exec app php artisan test` → semua lulus
- [ ] Laptop dan HP di jaringan yang sama (hotspot HP lebih aman daripada Wi-Fi kampus), `QR_URL` di `.env` berisi IP laptop saat ini. Caranya ada di README
- [ ] Label AU-004 dicetak setelah `QR_URL` benar, lalu dicoba scan dari HP
- [ ] Browser: tab login sudah terbuka, zoom 110–125% supaya terbaca di proyektor, bookmark bar disembunyikan
- [ ] Tidak ada password tersimpan yang muncul di autofill
- [ ] Cadangan offline siap: video bila ada, atau screenshot di `luaran/bukti-uji-31des/`
- [ ] Slide PDF terbuka di aplikasi terpisah
- [ ] Adapter HDMI/USB-C tersedia

## 5. Rencana cadangan

| Masalah | Tindakan |
|---|---|
| Docker gagal start | Putar video demo, lanjut presentasi |
| Proyektor tidak terbaca | Turunkan resolusi ke 1280×720 |
| Data berantakan saat demo | `migrate:fresh --seed` (±5 detik) |
| HP tidak bisa membuka hasil scan | Buka `localhost:8000/cek/AU-004` di laptop, jelaskan bahwa HP harus satu jaringan |
| Waktu habis | Lewati langkah 10, lalu 4 dan 9 naskah demo |

## 6. Persiapan tanya jawab

Setiap anggota harus bisa menjawab semua pertanyaan di bawah, bukan hanya bagiannya sendiri.

| Pertanyaan kemungkinan | Inti jawaban |
|---|---|
| Kenapa status tidak disimpan di DB? | Supaya tidak basi. Status bergantung tanggal hari ini, jadi dihitung saat dibaca dari `jatuh_tempo`. |
| Kenapa `jatuh_tempo` disimpan? | Supaya filter bisa dilakukan di query dan portabel antar database (ADR-004). |
| Bagaimana kalau kalibrasi tanggal 31 dan interval 1 bulan? | `addMonthsNoOverflow` → jatuh ke tanggal terakhir bulan berikutnya. |
| Apa isi QR-nya? | Hanya alamat `/cek/{kode}`, bukan data alat. Status dihitung saat dibuka, jadi label tidak perlu dicetak ulang setelah kalibrasi (ADR-008). |
| Kenapa hasil scan tanpa login? | Supaya status bisa dicek langsung di samping alat. Halamannya hanya baca, tanpa merek dan keterangan, dibatasi 60 permintaan per menit. |
| Kenapa pakai Docker? | Lingkungan sama di semua laptop anggota, satu perintah untuk menjalankan. |
| Validasi apa saja? | Sebutkan aturan PRD 7.2 dan tunjukkan pesan errornya. |
| Bagaimana keamanan login? | Password di-hash, CSRF, session regenerate, batas 5 percobaan gagal per menit, semua route data di balik `auth` kecuali halaman hasil scan yang hanya baca. |
| Bagaimana riwayat dan jatuh tempo tetap cocok? | Riwayat hanya diubah lewat model `AlatUkur`, dalam satu transaksi. Jatuh tempo selalu mengikuti catatan dengan tanggal terbaru (ADR-011). |
| Apa keterbatasannya? | Satu role, hanya mencatat kalibrasi yang lulus, tanpa notifikasi, belum deploy. |
| Kontribusi kamu apa? | Sebut task T-xx dan PR milik sendiri. |
| Apakah memakai AI? | Jawab jujur: AI membantu menulis kode, tim memeriksa, menguji, dan memahami setiap bagiannya. |

## 7. Pengumpulan

- [ ] Repo publik/akses dosen, README lengkap, akun demo tertulis
- [ ] `UAS_PSI_KelompokXX_SIKAL.pdf` (laporan)
- [ ] `UAS_PSI_KelompokXX_SIKAL_Slide.pdf`
- [ ] `UAS_PSI_KelompokXX_SIKAL_Demo.mp4`
- [ ] Semua file sudah dibuka ulang dari perangkat lain untuk memastikan tidak rusak
