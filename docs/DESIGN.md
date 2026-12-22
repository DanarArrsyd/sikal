# DESIGN — SIKAL

Panduan visual dan UI untuk SIKAL. Dibaca bersama `PRD.md`. Semua halaman Blade wajib mengikuti dokumen ini. Kalau ada keputusan desain yang tidak tercakup, tambahkan di sini dulu, baru implementasikan.

---

## 1. Arah desain

**Karakter:** alat kerja QC di pabrik. Tenang, rapi, cepat dibaca. Bukan produk SaaS dan bukan landing page.

**Tugas utama layar:** menjawab satu pertanyaan, *"alat mana yang harus dikalibrasi sekarang?"*. Semua hierarki visual melayani pertanyaan itu.

**Prinsip:**

1. Kejelasan di atas dekorasi. Tidak ada elemen yang ada hanya supaya "kelihatan didesain".
2. Status adalah satu-satunya warna yang "berbicara". Selain status, aksi utama, dan navigasi navy, antarmuka netral.
3. Angka dan tanggal harus mudah dipindai: rata kanan dan memakai angka tabular.
4. Setiap layar punya keadaan kosong, keadaan error, dan keadaan sukses yang menyebut penyebab dan langkah berikutnya.

**Design Read (antislop):**

> Reading this as: internal admin web app for QC staff, in a restrained industrial-corporate style, dial ENERGY 1 / RHYTHM 1 / MOTION 1.

Dial: ENERGY 1 / RHYTHM 1 / MOTION 1

- **ENERGY 1:** tenang, netral, satu aksen biru untuk aksi utama. Energi visual datang dari warna status, bukan dekorasi.
- **RHYTHM 1:** pola halaman seragam dengan sengaja (judul → filter/aksi → tabel atau form). Untuk alat kerja, prediktabilitas adalah fitur.
- **MOTION 1:** hanya perubahan state hover/focus.

**Mode antislop:** Mode 1 (During). Aturan diterapkan sejak awal, dan Delivery Gate dijalankan sebelum PR yang menyentuh UI. Agent tidak perlu menanyakan mode lagi.

**Aksen yang disengaja:** badge status. Itu satu-satunya tempat warna berbicara.

**Tema:** terang saja. Alasannya, aplikasi ini dipakai di ruang QC dan dicetak ke kertas. Mode gelap tidak dibuat.

**Gerak:** hanya transisi warna saat hover dan focus (150 ms). Tidak ada animasi masuk, loop, atau skeleton palsu.

## 2. Warna

Palet turunan tema Industrial Blue SINNIC: satu biru untuk aksi, netral untuk struktur, navy untuk navigasi (keputusan Danar, 22 Des 2026), tiga warna untuk status.

### 2.1 Token

| Token | Hex | Dipakai untuk |
|---|---|---|
| `--ink` | `#142033` | Teks utama, judul |
| `--muted` | `#5B6677` | Teks sekunder, label, keterangan |
| `--line` | `#D9DEE5` | Border tabel, panel, pemisah |
| `--line-strong` | `#868F9E` | Border input dan tombol sekunder (kontras 3.26:1 di putih, 3.01:1 di `--canvas`, memenuhi WCAG 1.4.11) |
| `--canvas` | `#F4F6F8` | Latar halaman |
| `--surface` | `#FFFFFF` | Panel, tabel, form |
| `--primary` | `#1F4E79` | Tombol utama, link, focus ring, menu aktif |
| `--primary-hover` | `#183E61` | Hover tombol utama |
| `--primary-light` | `#8FB3D3` | Benda kerja di logo |
| `--primary-soft` | `#E8EEF4` | Latar tombol ikon dan pilihan dropdown saat disorot |
| `--sidebar` | `#14304D` | Latar sidebar, bar atas HP, panel login |
| `--sidebar-ink` | `#C9D8E6` | Teks di atas navy (9.26:1) |
| `--sidebar-hover` | `#1D3E60` | Menu saat disorot |
| `--sidebar-active` | `#285A8A` | Latar menu aktif, teks putih (7.19:1) |
| `--sidebar-line` | `#35536F` | Garis pemisah di sidebar |
| `--table-head` | `#EEF2F6` | Latar header tabel |
| `--danger` | `#B42318` | Tombol hapus (hanya di dialog konfirmasi) |

### 2.2 Status

| Status | Teks | Latar | Border |
|---|---|---|---|
| Overdue | `#B42318` | `#FEF3F2` | `#FECDCA` |
| Segera | `#B54708` | `#FFFAEB` | `#FEDF89` |
| Aman | `#067647` | `#ECFDF3` | `#ABEFC6` |

Semua pasangan teks/latar di atas lolos kontras WCAG AA (≥ 4.5:1). Wajib dicek ulang dengan alat kontras sebelum code freeze.

### 2.3 Aturan pakai

- Biru `--primary` hanya untuk aksi utama, link, dan menu aktif di bar bawah. Satu tombol biru per layar.
- Warna status hanya muncul di badge status, ubin ringkasan dashboard, dan teks "Lewat N hari".
- Tidak ada gradien, glow, glassmorphism, atau latar bermotif.

## 3. Tipografi

**Font:** Inter, di-host lokal lewat `@fontsource/inter`, bukan dari CDN, supaya demo tetap jalan tanpa internet.

Alasan: konsisten dengan sistem internal yang sudah dibuat sebelumnya (SINNIC), angka tabularnya rapi untuk kolom tanggal dan kode, dan mudah dibaca di ukuran kecil.

| Peran | Ukuran / tinggi baris | Berat |
|---|---|---|
| Judul halaman (h1) | 24 / 32 px | 600 |
| Judul bagian (h2) | 18 / 28 px | 600 |
| Teks isi, sel tabel | 14 / 20 px | 400 |
| Teks bar bawah | 11 / 14 px | 500 |
| Label form, header tabel | 13 / 20 px | 500 |
| Teks bantu, keterangan | 13 / 18 px | 400, `--muted` |
| Angka ringkasan dashboard | 36 / 40 px | 600 |
| Judul panel login | 36 / 44 px | 600 |
| Pengantar panel login | 16 / 24 px | 400 |

- Kolom kode, tanggal, dan sisa hari memakai `font-variant-numeric: tabular-nums`.
- Header tabel tidak memakai huruf kapital semua dan tidak memakai letter-spacing lebar.
- Tidak ada font monospace sebagai gaya.

## 4. Bentuk dan ruang

| Elemen | Nilai |
|---|---|
| Radius input dan tombol | 6 px |
| Radius panel dan tabel | 8 px |
| Radius badge status | 4 px (bukan pil) |
| Border | 1 px `--line` |
| Bayangan | Tidak ada, kecuali dialog konfirmasi (`0 8px 24px rgb(20 32 51 / .16)`) |

**Skala jarak (px):** 4, 8, 12, 16, 24, 32, 48.

- Antar field form: 16.
- Antar kelompok field: 32.
- Antar bagian halaman: 32.
- Padding sel tabel: 12 vertikal, 16 horizontal.

**Lebar konten:** maksimal 1200 px, rata tengah, padding samping 24 px.

## 5. Kerangka halaman

Navigasi memakai sidebar kiri yang bisa dikecilkan (keputusan Danar, 20 Des 2026, ADR-009).

```
┌────────────┬─────────────────────────────────────────────────┐
│ [logo] SIKAL│ [pesan sukses / error]                          │
│ ▣ Dashboard │ Judul halaman                    [Aksi utama]   │
│ ▣ Alat ukur │ Keterangan singkat                              │
│ ▣ Laporan   │                                                 │
│             │ Isi halaman                                     │
│ Admin QC    │                                                 │
│ Keluar      │                                                 │
│ Kecilkan    │                                                 │
└────────────┴─────────────────────────────────────────────────┘
```

| Keadaan | Lebar | Isi |
|---|---|---|
| Lebar | 224 px | Ikon dan teks |
| Kecil | 64 px | Ikon saja. Nama menu muncul saat disorot atau difokus |
| Layar di bawah 1024 px | Bar bawah | Lihat 5.2. Bar atas navy hanya berisi logo |

- Pilihan lebar atau kecil diingat di browser itu.
- Latar `--sidebar`, teks `--sidebar-ink`, logo versi terbalik.
- Menu aktif: teks dan ikon putih di atas `--sidebar-active`. Ini menandai state nyata, bukan dekorasi.
- "Keluar" adalah tombol form `POST /logout`.

### 5.1 Logo

Dua rahang jangka sorong mengapit benda kerja (Logo 3). Dipakai bersama teks "SIKAL" berat 600. Di sidebar kecil dan favicon, logo berdiri sendiri. Versi warna: kotak `--primary` dengan rahang putih, atau kotak putih di atas `--sidebar`.

### 5.2 Bar bawah (di bawah 1024 px)

```
                    ( QR )
 Dashboard  Alat ukur  Scan QR  Laporan  Menu
```

- Tinggi 64 px ditambah area aman iPhone. Menu aktif berwarna `--primary`.
- **Scan QR** adalah aksi utama di HP: lingkaran 68 px yang menonjol di atas bar, satu-satunya tombol bulat dan satu-satunya bayangan di luar dialog. Bentuk itu yang membedakannya dari empat menu lain.
- "Menu" membuka lembar dari bawah: nama akun, Tambah alat, Cetak semua label, Keluar. Tertutup dengan Esc, tombol Tutup, atau sentuhan di luar.
- Scan membuka kamera HP untuk memfoto label, lalu status alat terbuka. Selama membaca, teksnya "Membaca...".
- QR tidak terbaca: "Dekatkan kamera sampai QR memenuhi sebagian besar foto, dan pastikan tidak buram." QR lain: "QR terbaca, tapi bukan milik alat ukur. Foto QR di label alat." Keduanya punya tombol "Foto ulang".

## 6. Halaman

### 6.1 Login

- Dua panel. Kiri latar `--sidebar`: logo, judul "Ukuran yang benar dimulai dari alat yang terkalibrasi.", lalu "Catat semua alat ukur di satu tempat, lihat yang jatuh tempo, dan cetak daftarnya saat audit." Kanan: form selebar maksimal 360 px.
- Di bawah 1024 px panel navy hilang, logo pindah ke atas form.
- Form: judul "Masuk", field email, field password, tombol "Masuk".
- Placeholder jujur: `email@contoh.com`. Jangan mengisi kredensial di placeholder.
- Login gagal: pesan di atas form, "Email atau password salah." Isi field email tetap ada.
- Terlalu banyak percobaan: "Terlalu banyak percobaan. Coba lagi dalam N detik."

### 6.2 Dashboard

Tujuan: admin langsung melihat alat yang perlu tindakan.

```
Dashboard                                           [+ Tambah alat]
12 alat terdaftar · per 20 Des 2026

│ 4 Overdue                │ 3 Segera              │ 5 Aman               │

Perlu tindakan (7)
[Cari kode atau nama                                   ] [Cari] Semua alat
Nama alat             | Lokasi  | Status  | Jatuh tempo  | mata pensil QR   sampah
AU-011 · rentang ukur |         |         | Lewat 90 hari|
```

- Ringkasan satu baris berisi tiga link ke `/alat?status=...`. Hanya angkanya yang berwarna status. Angka harus nyata dari database.
- Tidak ada grafik. Satu tabel sudah menjawab pertanyaan utama.
- Tabel "Perlu tindakan" berisi Overdue dan Segera, diurutkan dari jatuh tempo terdekat (Overdue paling atas).
- Catat kalibrasi hanya ada di halaman detail, supaya baris tabel tetap ringkas (keputusan Danar, 22 Des 2026).
- Pencarian di dashboard membuka daftar alat dengan kata kunci itu.
- Keadaan kosong: "Semua alat masih dalam masa kalibrasi. Jatuh tempo terdekat: AU-007, 12 Feb 2027."

### 6.3 Daftar alat

```
Alat Ukur                                       [Tambah alat]
[Cari alat ....] [Semua 12 | Overdue 4 | Segera 3 | Aman 5] [Tipe ▾] Reset
Menampilkan 1–10 dari 12 alat

Nama alat          | Lokasi  | Status  | Jatuh tempo   | Aksi
Mikrometer Luar    | Line B  | Overdue | 05 Des 2026   | mata pensil QR   sampah
AU-004 · 0–25 mm   |         |         | Lewat 15 hari |
```

- Kolom dipilih dari keputusan admin: kapan jatuh tempo dan seberapa mendesak.
- Baris kedua di kolom nama (kode · rentang ukur) berwarna `--muted`.
- Jatuh tempo rata kanan, sisa hari di bawahnya. Nilai negatif ditulis "Lewat N hari" dengan warna Overdue.
- Aksi berupa ikon: mata (lihat), pensil (ubah), QR (label), tong sampah (hapus). Hapus berwarna `--danger`, diberi jarak, dan selalu lewat dialog konfirmasi.
- Status berupa tab dengan jumlah alat. Jumlahnya mengikuti kata kunci dan tipe yang aktif, jadi sama dengan hasil setelah tab diklik. Tab aktif: teks putih di atas `--primary`.
- Tab dan tipe langsung menyaring saat dipilih. Pencarian jalan dengan Enter. Tanpa JavaScript, tombol "Terapkan" tampil.
- Filter yang aktif tetap terisi setelah halaman dimuat ulang. Paginasi membawa parameter filter.
- Hasil filter kosong: "Tidak ada alat dengan kata kunci 'xyz'." + link "Reset filter".
- Hasil kosong dari filter status atau tipe saja: "Tidak ada alat yang cocok dengan filter ini." Bila digabung dengan kata kunci: "Tidak ada alat dengan kata kunci 'xyz' pada filter ini."
- Data kosong total: "Belum ada alat ukur. Tambahkan alat pertama untuk mulai memantau kalibrasi." + tombol "Tambah alat".

### 6.4 Form tambah / ubah

Selebar halaman. Dua panel di 1024 px ke atas (2/3 dan 1/3), satu kolom di bawahnya. Kosong tanpa error, form muat tanpa scroll di 1366 × 768:

| Kelompok | Field |
|---|---|
| Identitas alat (dua kolom) | Kode, Nama, Tipe, Merek (opsional), Rentang ukur, Lokasi, Keterangan (opsional) |
| Kalibrasi | Tanggal kalibrasi terakhir (hanya saat tambah; saat ubah berupa teks), Interval (bulan), lalu "Jatuh tempo dan status dihitung otomatis setelah disimpan." |

- Label di atas field. Field wajib ditandai teks "(wajib)" di label, bukan hanya tanda bintang.
- Teks bantu di bawah field bila perlu, misalnya "Format: AU-001", "1–60 bulan".
- Error ditampilkan di bawah field yang salah, warna `--danger`, dan border field berubah merah. Di atas form ada ringkasan "Periksa 2 isian yang belum benar."
- Tombol: "Batal" (link kembali) dan "Simpan alat" (utama), di kanan bawah.
- Input tanggal memakai `<input type="date" max="{hari ini}">`.

### 6.5 Detail alat

- Blok atas: kode + nama sebagai judul, badge status, lalu kalimat "Jatuh tempo 02 Des 2026 (lewat 15 hari)".
- Dua panel seperti form: Identitas alat dan Kalibrasi. Isinya daftar data, label kiri `--muted`, nilai kanan.
- Panel "Riwayat kalibrasi (N)" selebar halaman, terbaru di atas: Tanggal, Dikerjakan oleh, No. sertifikat, Jatuh tempo berikutnya, Catatan, dan ikon ubah serta hapus. Ikon hapus hilang bila catatannya tinggal satu. Catatan awal tanpa pelaksana ditulis "Tidak tercatat".
- Aksi: "Catat kalibrasi" (tombol utama), "Ubah" (tombol sekunder), "Hapus" (link merah, dipisah di bagian paling bawah).

### 6.6 Dialog konfirmasi

Memakai elemen `<dialog>` HTML, tanpa library.

- Hapus alat: "Hapus AU-004 Mikrometer 0–25 mm? Data dan 3 catatan kalibrasinya tidak bisa dikembalikan." Tombol: "Hapus" (`--danger`) dan "Batal".
- Hapus catatan: "Hapus kalibrasi AU-004 tanggal 17 Des 2026? Data tidak bisa dikembalikan, dan jatuh tempo alat dihitung ulang." Tombol: "Hapus" dan "Batal".
- Fokus awal pada tombol "Batal". Esc menutup dialog.

### 6.7 Laporan

- Tampilan layar dan cetak memakai halaman yang sama. Tombol "Cetak" memanggil `window.print()`.
- Dokumen resmi untuk Supervisor dan Direktur (keputusan Danar, 22 Des 2026). Di layar tampil sebagai lembar A4.
- Tab jenis di atas: Perlu dikalibrasi, Riwayat kalibrasi, Semua alat. Filternya mengikuti jenis dan tidak ikut tercetak.
- Bergaya formulir mutu (keputusan Danar, 22 Des 2026). Tidak ada kalimat ringkasan: datanya ditulis berlabel, misalnya "Overdue : 4 unit".
- Kop berbingkai di setiap lembar: logo dan SIKAL, judul berhuruf kapital, lalu No. Dokumen, Tanggal, dan Halaman ("1 dari 2").

| Jenis | Judul | Nomor | Kolom |
|---|---|---|---|
| Perlu dikalibrasi | LAPORAN JATUH TEMPO KALIBRASI ALAT UKUR | `LAP-KAL/<tanggal>` | No., Kode, Nama Alat, Lokasi, Kalibrasi Terakhir, Jatuh Tempo, Status, Keterangan |
| Riwayat kalibrasi | LAPORAN RIWAYAT KALIBRASI ALAT UKUR | `RWY-KAL/<tanggal>` | Per alat: No., Tanggal Kalibrasi, Pelaksana, No. Sertifikat, Jatuh Tempo Berikutnya |
| Semua alat | LAPORAN DAFTAR INDUK ALAT UKUR | `DFT-ALAT/<tanggal>` | No., Kode, Nama Alat, Tipe, Rentang Ukur, Lokasi, Kalibrasi Terakhir, Jatuh Tempo, Status |

- Semua sel bergaris `--line-strong`. Judul kolom berhuruf besar di awal kata dan rata tengah. Huruf kapital dan gaya ini hanya untuk dokumen cetak, bukan tampilan aplikasi.
- Keterangan: "Terlambat 17 hari", "Hari ini", atau "Sisa 4 hari". Data kosong ditulis "-".
- 12 alat per lembar. Riwayat dibagi `LembarRiwayat`; alat yang terpotong berjudul "(lanjutan)".
- Pemilih alat: kotak berisi kode terpilih atau "Semua alat". Dibuka menjadi kotak cari dan daftar centang. Esc atau klik di luar menutupnya.
- Periode terbalik: "Tanggal awal tidak boleh lebih dari tanggal akhir." Tanpa hasil: "Tidak ada kalibrasi yang cocok dengan filter ini." + link "Reset filter".
- Tanda tangan di lembar terakhir: dalam kotak: Dibuat oleh Admin QC, Diperiksa oleh Supervisor QC, Disetujui oleh Direktur. Nama dan tanggal diisi tangan.
- Keadaan kosong: "Tidak ada alat yang harus dikalibrasi saat ini." + link ke daftar alat, tanpa tombol "Cetak".
- `@media print`: sembunyikan navigasi dan tombol, latar putih, ukuran A4 portrait. Status ditulis sebagai teks tebal, karena warna latar sering tidak tercetak.

### 6.8 Halaman error

Kolom 360 px seperti halaman login: kode, judul, penyebab dan langkah berikutnya, lalu satu tombol utama.

| Kode | Judul | Pesan | Tombol |
|---|---|---|---|
| 403 | Akses ditolak | Akun ini tidak punya izin untuk membuka halaman tersebut. | Ke dashboard |
| 404 | Halaman tidak ditemukan | Alamatnya salah, atau alatnya sudah dihapus. | Ke dashboard |
| 419 | Sesi sudah berakhir | Halaman terlalu lama dibuka, jadi isian terakhir belum tersimpan. Login lagi untuk melanjutkan. | Ke halaman login |
| 429 | Terlalu banyak permintaan | Tunggu satu menit, lalu coba lagi. | Ke dashboard |
| 500 | Terjadi kesalahan di sistem | Coba lagi. Kalau masih terjadi, hubungi pengelola SIKAL. | Ke dashboard |
| 503 | SIKAL sedang diperbaiki | Tunggu beberapa menit, lalu muat ulang halaman ini. | Muat ulang |

### 6.9 Label QR

- Ukuran 70 × 37 mm, 24 label per lembar A4 (3 × 8), tanpa jarak antarlabel.
- Isi: QR di kiri, lalu logo, kode (paling besar), nama, rentang ukur, lokasi, dan "Pindai untuk status".
- Tanggal jatuh tempo tidak dicetak, karena basi setelah kalibrasi berikutnya.
- Garis potong putus-putus hanya di layar.
- Kalau `QR_URL` masih `localhost`, halaman menampilkan peringatan bahwa QR tidak bisa dibuka dari HP.

### 6.10 Hasil scan

- Satu kolom untuk HP, tanpa login dan tanpa sidebar.
- Isi: kode dan nama, kotak status besar beserta artinya, lalu jatuh tempo, kalibrasi terakhir, rentang ukur, dan lokasi.
- Kalau sedang login: tombol "Buka detail alat" dan bar bawah ikut tampil.
- Overdue: "Lewat N hari. Jangan dipakai sebelum dikalibrasi." Segera: "Jatuh tempo N hari lagi. Siapkan jadwal kalibrasi." Aman: "Masih dalam masa kalibrasi."

## 7. Komponen

### 7.1 Tombol

| Varian | Tampilan | Contoh |
|---|---|---|
| Utama | Latar `--primary`, teks putih | Simpan alat, Masuk, Catat kalibrasi |
| Sekunder | Latar putih, border `--line-strong`, teks `--ink` | Ubah, Label QR |
| Bahaya | Latar `--danger`, teks putih | Hapus (hanya di dialog) |
| Link | Teks `--primary`, tanpa latar | Batal, Reset filter |
| Ikon | 36 × 36 px, tanpa latar, latar `--primary-soft` saat disorot | Lihat, Ubah, Label QR, Hapus |

- Tinggi 36 px, padding horizontal 16 px.
- Label berupa kata kerja yang spesifik. Hindari "Submit" atau "OK".
- Tidak ada ikon panah dekoratif.
- Tombol yang sedang mengirim form dinonaktifkan dan labelnya berubah ("Menyimpan...") supaya tidak terkirim dua kali.

### 7.2 Badge status

- Teks status selalu tertulis ("Overdue", "Segera", "Aman"). Warna tidak pernah jadi satu-satunya pembeda.
- Padding 2 × 8 px, radius 4 px, ukuran 12 px berat 500.
- Tanpa titik, tanpa glow, tanpa animasi.

### 7.3 Pesan flash

- Muncul di atas judul halaman, `role="status"`.
- Sukses: latar `#ECFDF3`, contoh "Alat AU-013 berhasil ditambahkan."
- Error umum: latar `#FEF3F2`, contoh "Data gagal disimpan. Coba lagi."
- Bisa ditutup dengan tombol "Tutup". Tidak hilang otomatis.

### 7.4 Tabel

- Header latar `--table-head`, teks 13 px berat 500.
- Baris dipisah garis `--line`. Tanpa zebra.
- Hover baris: latar `#F8FAFC`.
- Layar sempit: tabel dibungkus `overflow-x: auto`, kolom nama tetap terlihat.

### 7.5 Dropdown

- Memakai `<select>` asli dengan kelas `pilihan`, bukan komponen JavaScript.
- Kotak dan panahnya sama di semua browser. Daftar pilihannya bergaya di browser yang mendukung `appearance: base-select`; di browser lain memakai bawaan browser.
- Layar sentuh memakai pemilih bawaan perangkat, karena lebih mudah dipakai dengan jari.
- Pilihan terpilih: teks `--primary` dan tanda centang di kanan.

### 7.6 Ikon

Satu set: Phosphor, gaya regular, 20 px, lisensi MIT. Dipilih karena bentuknya terisi dan tetap jelas di 20 px, bukan karena bawaan shadcn/ui (Lucide). Hanya ikon yang dipakai yang disalin ke komponen `icon`.

| Ikon | Arti |
|---|---|
| Mata | Lihat detail |
| Pensil | Ubah |
| QR | Cetak label QR |
| Tong sampah | Hapus |
| Centang | Catat kalibrasi |
| Tambah, kaca pembesar, printer | Menemani teks di tombol |
| Kotak, rahang, dokumen, keluar, panel | Menu sidebar |

- Tombol berisi ikon saja wajib punya `aria-label` yang menyebut alatnya ("Ubah AU-004") dan keterangan yang muncul saat disorot atau difokus.
- Aksi utama dan isi dialog tetap memakai teks.

## 8. Teks antarmuka

- Bahasa Indonesia baku tapi singkat. Istilah teknis yang sudah umum di pabrik tetap dipakai: *overdue*, *dial gauge*, *pin gauge*.
- Format tanggal: `17 Des 2026`. Di form memakai input `date` bawaan browser.
- Satu istilah untuk satu hal: "alat" (bukan bergantian dengan "barang" atau "item"), "jatuh tempo", "kalibrasi terakhir".
- Tidak ada emoji.
- Data contoh fiktif tapi masuk akal: `AU-001 Jangka Sorong Digital 0–150 mm, Line A`. Tidak memakai nama orang atau perusahaan asli.

## 9. Aksesibilitas

- Kontras teks ≥ 4.5:1, komponen UI ≥ 3:1.
- Focus ring terlihat di semua elemen interaktif: outline 2 px `--primary`, offset 2 px. Di atas navy, warnanya putih (penanda `data-navy`).
- Semua aksi bisa dijalankan dengan keyboard, termasuk dialog konfirmasi.
- Setiap input punya `<label for>`. Error dihubungkan dengan `aria-describedby`.
- Tabel memakai `<th scope="col">`.
- Bahasa halaman `lang="id"`.
- Hormati `prefers-reduced-motion`: matikan semua transisi.

## 10. Yang dilarang

- Gradien, glow, glassmorphism, latar grid atau titik.
- Badge berbentuk pil dengan titik atau tulisan kapital.
- Ubin statistik dengan angka atau persentase karangan, termasuk delta "+12%".
- Grafik yang tidak menjawab pertanyaan spesifik.
- Menu titik tiga di setiap baris.
- Emoji dan ikon "AI" (sparkle, petir, robot).
- Animasi masuk, loop, atau skeleton.
- Data contoh bergaya "John Doe" atau "Lorem ipsum".

## 11. Checklist sebelum code freeze (29 Des)

Diulang setelah perubahan tampilan 20 Des 2026 (T-19, T-20).

- [ ] Semua halaman memakai token warna di bagian 2. Tidak ada hex lain di Blade.
- [ ] Satu tombol utama per layar.
- [ ] Status selalu punya teks, bukan hanya warna.
- [ ] Keadaan kosong, filter kosong, dan error validasi sudah dicek di setiap halaman.
- [ ] Laporan tercetak rapi di A4 (cek lewat Print Preview).
- [ ] Seluruh alur demo bisa dijalankan hanya dengan keyboard.
- [ ] Kontras diperiksa dengan alat kontras.
- [ ] Tampilan dicek di lebar 1280 px (laptop demo) dan 768 px.
