# Masukan pengembangan — SIKAL

Hasil tinjauan 31 Des 2026. Tidak ada yang menghalangi demo. Setelah code freeze, tidak satu pun dikerjakan tanpa persetujuan Danar.

## Temuan kecil di kode

| Temuan | Dampak | Usulan |
|---|---|---|
| Mengubah kode alat tidak memberi peringatan bahwa label QR lama mati | Label di alat menuju halaman 404, atau ke alat lain bila kodenya dipakai ulang | Teks bantu di form Ubah alat |
| Mencari `%` atau `_` menampilkan semua alat | Hasil cari membingungkan, bukan masalah keamanan | Escape karakter itu di `scopeCari` |
| Dua catatan bertanggal sama yang dikirim bersamaan | Satu tersimpan, satu lagi berakhir di halaman error 500 | Tangkap pelanggaran unik dan tampilkan pesan validasi |
| Kode dibatasi `AU-000` sampai `AU-999` | Cukup untuk demo, kurang untuk pabrik besar | Longgarkan format bila dipakai sungguhan |
| Tidak ada cara mengganti password dari aplikasi | Password demo tertulis di README | Halaman ganti password sebelum dipakai sungguhan |

## Rencana setelah UAS, urut prioritas

1. Hasil kalibrasi "Tidak lulus" dan status tidak layak pakai. Paling penting untuk QC.
2. Peran Operator dan Supervisor, termasuk siapa yang mencatat setiap perubahan.
3. Unggah berkas sertifikat di setiap catatan kalibrasi.
4. Pengingat otomatis menjelang jatuh tempo.
5. Pemasangan di server dengan HTTPS. `php artisan serve` hanya untuk pengembangan.
