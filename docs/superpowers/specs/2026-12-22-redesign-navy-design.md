# Desain: tampilan navy, filter, form, dan laporan resmi

- **Tanggal:** 22 Des 2026
- **Status:** Disetujui Danar (22 Des 2026)
- **Target:** di-merge paling lambat 28 Des, sebelum uji manual T-14 dan code freeze 29 Des

## Tujuan

Tampilan SIKAL lebih enak dilihat dan lebih mudah dipakai Admin QC, dan laporannya layak diserahkan ke Supervisor atau Direktur.

Permintaan Danar:

1. Tombol "Tandai" di kolom aksi dashboard dihapus.
2. Laporan cetak dibuat seperti dokumen resmi.
3. Form Tambah alat tidak memanjang ke bawah dan tidak menyisakan ruang kosong di samping.
4. Filter, menu, dan kontrol lain tidak lagi berpenampilan bawaan browser.
5. Tema seluruh aplikasi diganti.

## Di luar lingkup

- Fitur bisnis, tabel, kolom database, atau package baru.
- Perubahan aturan status, validasi, URL, dan isi QR.
- Mode gelap, grafik, dan kalender buatan sendiri.
- Label QR dan isi halaman hasil scan. Keduanya hanya ikut warna tema.

## Pilihan yang dipertimbangkan

| Hal | Pilihan | Dipilih |
|---|---|---|
| Tema | Navy industri, monokrom, petrol dengan menu di atas | **Navy industri** (Danar). Logo dan struktur menu tetap |
| Laporan | A surat resmi, B ringkasan eksekutif | **A** (Danar). Tetap rapi di printer hitam putih |
| Dropdown | Komponen JavaScript sendiri, atau `<select>` asli yang digayakan lewat CSS `appearance: base-select` | **`<select>` asli**. Keyboard, pembaca layar, dan pengiriman form tetap bawaan browser |

Konsekuensi dropdown: daftar pilihannya bergaya penuh hanya di browser yang mendukung `base-select` (Chrome dan Edge versi baru). Di browser lain kotaknya tetap bergaya, tetapi daftar yang terbuka memakai bawaan browser.

## Desain

### 1. Tema dan menu

- Token baru untuk sidebar: latar `#14304D`, teks `#C9D8E6`, menu aktif `#285A8A` dengan teks putih.
- Warna aksi utama tetap `#1F4E79`. Warna status tidak berubah.
- Header tabel memakai `#EEF2F6`.
- Focus ring di dalam sidebar berwarna putih, karena ring biru tidak terlihat di atas navy.
- Panel kiri halaman login ikut navy.
- Sidebar tetap bisa dikecilkan. Di HP, bar bawah dan tombol Scan QR tetap ada; bar atas ikut navy.

### 2. Dashboard

- Tombol "Tandai" dan dialognya hilang dari tabel. Aksi ini tetap ada di halaman detail alat (F-12).
- Ringkasan status dan kotak pencarian tetap ada.

### 3. Filter daftar alat

- Status menjadi empat tab berupa link: Semua, Overdue, Segera, Aman, masing-masing dengan jumlah.
- Jumlah di tab mengikuti kata kunci dan tipe yang sedang aktif, jadi angkanya sama dengan hasil setelah tab diklik.
- Tipe tetap `<select>` dan langsung menyaring saat dipilih. Pencarian jalan dengan Enter.
- Tanpa JavaScript, tombol "Terapkan" tampil sebagai gantinya.
- Tab, tipe, kata kunci, dan halaman tetap memakai parameter URL yang sama. Link "Reset" dan pesan hasil kosong tetap ada.

### 4. Form tambah dan ubah

- Selebar halaman, dua panel di layar 1024 px ke atas:
  - **Identitas alat** (dua kolom): Kode, Nama, Tipe, Merek, Rentang ukur, Lokasi, Keterangan.
  - **Kalibrasi**: Kalibrasi terakhir, Interval, keterangan bahwa jatuh tempo dan status dihitung otomatis setelah disimpan.
- Tombol Batal dan Simpan alat di kanan bawah.
- Target: muat tanpa scroll di 1366 × 768 saat belum ada error.
- Di layar kecil menjadi satu kolom.
- Halaman detail alat ikut dirapikan supaya tidak menyisakan ruang kosong di kanan.
- Jatuh tempo tidak dipratinjau di browser, supaya rumusnya tetap hanya ada di model `AlatUkur`.
- Kolom tanggal digayakan, kalendernya tetap bawaan browser.

### 5. Laporan cetak

- **Kop:** logo, SIKAL, nama lengkap sistem, nomor dokumen, dan tanggal cetak, dengan garis bawah tebal.
- **Judul:** "Laporan alat ukur yang harus dikalibrasi".
- **Ringkasan:** "Dari 12 alat terdaftar, 4 alat overdue dan 3 alat jatuh tempo dalam 30 hari."
- **Tabel:** No, Kode, Nama alat, Lokasi, Kalibrasi terakhir, Jatuh tempo, Status, Keterangan ("Lewat 17 hari" atau "4 hari lagi"). Kolom Tipe dihapus supaya kolom Keterangan muat.
- **Tanda tangan:** Dibuat oleh Admin QC, Diperiksa oleh Supervisor QC, Disetujui oleh Direktur. Nama dan tanggal diisi tangan. Blok ini tidak boleh terpotong antarhalaman.
- **Kaki halaman:** nomor dokumen dan "Halaman X dari Y". Kop dan kepala tabel berulang di setiap halaman.
- **Nomor dokumen:** `LAP-KAL/` diikuti tanggal cetak. Tidak disimpan, jadi cetakan di hari yang sama bernomor sama.
- Di layar, laporan tampil sebagai lembar kertas dengan tombol Cetak di atasnya.
- Laporan dibagi per lembar di server, 11 alat per lembar. Rencana awal memakai CSS `@page` diganti saat T-25, karena Safari tidak mendukung nomor halaman dan tidak mengulang kepala tabel.

## Pengerjaan

Satu task satu PR, berurutan.

| Task | Isi | Test yang ditambah atau diubah |
|---|---|---|
| T-22 | Token, sidebar, bar, login, `<select>`; bagian terkait di DESIGN.md | TampilanTest |
| T-23 | Dashboard tanpa Tandai, tab status, filter langsung | DashboardTest, AlatUkurFilterTest: jumlah tab sama dengan hasil filter |
| T-24 | Form dua panel | Test CRUD dan validasi yang ada harus tetap lulus |
| T-25 | Laporan resmi | LaporanTest: ringkasan, nomor dokumen, keterangan, tiga penanda tangan |

## Selesai bila

- Semua test dan `pint --test` lulus, dan `public/build` sudah di-build ulang.
- Kontras teks minimal 4.5:1 dan komponen minimal 3:1, termasuk di atas navy.
- Semua kontrol bisa dipakai dengan keyboard.
- Semua layar dicek di lebar 1366, 768, dan 375 px.
- Laporan dicek di Print Preview A4, termasuk data lebih dari satu halaman.
- DESIGN.md, TASKS.md, dan DEMO.md sesuai dengan tampilan baru.
