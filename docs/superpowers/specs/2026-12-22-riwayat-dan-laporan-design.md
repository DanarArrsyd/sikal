# Desain: riwayat kalibrasi dan pusat laporan

- **Tanggal:** 22 Des 2026
- **Status:** Disetujui Danar (22 Des 2026)
- **Target:** di-merge paling lambat 26 Des, supaya tim sempat menguji sebelum code freeze 29 Des

## Tujuan

Admin QC bisa mencetak laporan yang siap diberikan ke atasan: alat yang harus dikalibrasi, riwayat kalibrasi satu atau beberapa alat, dan daftar semua alat.

Saat ini riwayat tidak ada. Tombol "Tandai sudah dikalibrasi" menimpa tanggal sebelumnya, jadi pencatatannya harus dibuat lebih dulu.

## Di luar lingkup

- Hasil "Tidak lulus" dan status baru. Yang dicatat hanya kalibrasi yang lulus.
- Upload sertifikat, peminjaman alat, evaluasi interval, notifikasi, role Supervisor, dan ekspor Excel.
- Perubahan aturan Overdue, Segera, Aman, label QR, dan halaman hasil scan.
- Package baru.

## Pilihan yang dipertimbangkan

| Hal | Pilihan | Dipilih |
|---|---|---|
| Lingkup | Paket 1 (inti), Paket 2 (dengan hasil Tidak lulus dan status baru) | **Paket 1** (Danar). Aturan status yang sudah diuji tidak berubah |
| Laporan riwayat | A per alat, B satu tabel urut tanggal | **A** (Danar) |
| Tanggal terakhir di `alat_ukur` | Dihapus dan selalu dihitung dari riwayat, atau tetap disimpan dan disamakan oleh model | **Tetap disimpan.** Filter, dashboard, dan scan tidak perlu diubah |
| Halaman laporan | Satu halaman dengan pilihan jenis, atau satu halaman per jenis | **Satu halaman**, supaya menu tidak bertambah |

## Data

Tabel baru `riwayat_kalibrasi`:

| Kolom | Tipe | Aturan |
|---|---|---|
| id | bigint PK | auto |
| alat_ukur_id | FK | ikut terhapus saat alat dihapus |
| tanggal | date | wajib, tidak boleh lebih dari hari ini, satu catatan per alat per tanggal |
| pelaksana | varchar(100) | wajib di form catat. Kosong hanya untuk catatan awal, tampil "Tidak tercatat" |
| nomor_sertifikat | varchar(50) | opsional |
| catatan | text | opsional, maks 500 karakter |
| jatuh_tempo | date | diisi model dari tanggal + interval saat itu |

Migration membuat satu catatan awal untuk setiap alat yang sudah ada, dari `tgl_kalibrasi_terakhir` dan `jatuh_tempo`-nya. Data lama tidak dihapus.

## Aturan

1. Jatuh tempo alat mengikuti catatan dengan tanggal terbaru. Mencatat kalibrasi lama tidak mengubah jatuh tempo sekarang.
2. Tanggal kalibrasi hanya diisi di form Tambah alat (menjadi catatan awal) dan form Catat kalibrasi. Di form Ubah alat, tanggal itu tidak bisa diubah.
3. Catatan bisa diubah dan dihapus. Catatan yang tinggal satu tidak bisa dihapus. Jatuh tempo alat dihitung ulang sesudahnya.
4. Mengubah interval alat menghitung ulang jatuh tempo alat dan catatan terbarunya. Catatan yang lebih lama tidak berubah.
5. Menghapus alat ikut menghapus riwayatnya. Dialog konfirmasi menyebutkan jumlah catatannya.
6. Catat, ubah, dan hapus berjalan dalam satu transaksi, supaya riwayat dan tanggal di alat tidak pernah berbeda.

Semua aturan tinggal di model `AlatUkur`, sesuai ARCHITECTURE bagian 3.

## Layar

### Detail alat

- Tombol utama "Catat kalibrasi" menggantikan "Tandai sudah dikalibrasi".
- Panel "Riwayat kalibrasi (N)" di bawah dua panel yang ada, terbaru di atas: Tanggal, Dikerjakan oleh, No. sertifikat, Jatuh tempo berikutnya, Catatan, dan ikon ubah serta hapus.
- Link "Cetak riwayat" membuka laporan riwayat untuk alat itu.

### Form Catat dan Ubah catatan

- Field: Tanggal kalibrasi (awal: hari ini), Dikerjakan oleh, Nomor sertifikat (opsional), Catatan (opsional).
- Setelah disimpan, kembali ke detail alat dengan pesan "Kalibrasi AU-004 tanggal 22 Des 2026 tercatat. Jatuh tempo berikutnya 22 Jun 2027."
- Tanggal yang sudah tercatat: "AU-004 sudah punya catatan di tanggal itu."

### Pusat laporan

| Jenis | Filter | Nomor dokumen |
|---|---|---|
| Perlu dikalibrasi (awal) | tidak ada | `LAP-KAL/<tanggal>` |
| Riwayat kalibrasi | satu atau beberapa alat, tanggal dari dan sampai | `RWY-KAL/<tanggal>` |
| Daftar semua alat | status dan tipe | `DFT-ALAT/<tanggal>` |

- `/laporan` tanpa parameter tetap menampilkan laporan yang sekarang.
- Filter kosong berarti semua alat dan semua periode. Tanggal terbalik menampilkan pesan, bukan laporan kosong.
- Pemilih alat berupa daftar centang dengan kotak cari. Tanpa JavaScript, daftarnya tetap bisa dicentang.
- Kop, ringkasan, tanda tangan, dan nomor halaman sama untuk ketiganya.
- Laporan riwayat dikelompokkan per alat, urut kode. Alat yang dipilih tetapi tidak punya kalibrasi di periode itu tetap tampil dengan "Tidak ada kalibrasi di periode ini."
- Alat dengan riwayat panjang dilanjutkan ke lembar berikutnya dengan judul "(lanjutan)".

## Route

| Route | Method | Keterangan |
|---|---|---|
| `/alat/{alat}/kalibrasi/create` | GET | Form catat |
| `/alat/{alat}/kalibrasi` | POST | Simpan. Menggantikan PATCH di alamat yang sama |
| `/alat/{alat}/kalibrasi/{riwayat}/edit` | GET | Form ubah catatan |
| `/alat/{alat}/kalibrasi/{riwayat}` | PUT, DELETE | Ubah dan hapus catatan |
| `/laporan` | GET | Query: `jenis`, `alat[]`, `dari`, `sampai`, `status`, `tipe` |

Semuanya di balik `auth`. Catatan milik alat lain menghasilkan 404.

## Data contoh

Seeder memberi setiap alat 2 sampai 4 catatan fiktif ("Lab Kalibrasi A", "Lab Kalibrasi B", "Internal QC"). Komposisi 4 Overdue, 3 Segera, 5 Aman tidak berubah.

## Pengerjaan

| Task | Isi | Test utama |
|---|---|---|
| T-26 | Tabel, model, form catat dan ubah, riwayat di detail, seeder | Aturan 1 sampai 6, migration data lama, 404 untuk catatan alat lain |
| T-27 | Pusat laporan tiga jenis, DEMO dan TESTING | Filter alat dan periode, pembagian lembar, nomor dokumen, laporan lama tidak berubah |

## Selesai bila

- Semua test dan `pint --test` lulus, dan `public/build` sudah di-build ulang.
- Migration dijalankan di data lokal tanpa menghapus data.
- Ketiga laporan diuji cetak lewat mesin WebKit, termasuk yang lebih dari satu lembar.
- Layar dicek di lebar 1366, 768, dan 375 px, dan bisa dipakai dengan keyboard.
- PRD, ARCHITECTURE, DESIGN, TESTING, DEMO, dan HANDOFF sesuai.
