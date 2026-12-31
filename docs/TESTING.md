# TESTING — SIKAL

Dua lapis pengujian:

1. **Feature test otomatis** (PHPUnit), dijalankan setiap sebelum PR dan sebelum demo.
2. **Uji manual** mengikuti skenario PRD bagian 9. Hasilnya masuk tabel pengujian di laporan.

## 1. Menjalankan test

```bash
docker compose exec app php artisan test
docker compose exec app php artisan test --filter=AlatUkurStatusTest
```

Database test: SQLite in-memory (ADR-007). Tidak menyentuh data MariaDB lokal.

## 2. Pemetaan skenario ke test

| No PRD | Skenario | File test | Nama method |
|---|---|---|---|
| 1 | Login benar | `AuthTest` | `test_admin_bisa_login` |
| 2 | Login salah | `AuthTest` | `test_login_gagal_dengan_password_salah` |
| 3 | Akses tanpa login | `AuthTest` | `test_tamu_diarahkan_ke_login` |
| — | Logout | `AuthTest` | `test_admin_bisa_logout` |
| 4 | Tambah data valid | `AlatUkurCrudTest` | `test_tambah_alat_valid` |
| 5 | Tambah data tidak valid | `AlatUkurValidasiTest` | satu method per aturan (lihat 4) |
| 6 | Ubah data | `AlatUkurCrudTest` | `test_ubah_alat_menghitung_ulang_jatuh_tempo` |
| 7 | Hapus data | `AlatUkurCrudTest` | `test_hapus_alat` |
| 8 | Cari nama | `AlatUkurFilterTest` | `test_cari_berdasarkan_nama_atau_kode` |
| 9 | Filter status | `AlatUkurFilterTest` | `test_filter_status_overdue` |
| 10 | Catat kalibrasi | `RiwayatKalibrasiTest` | `test_catat_kalibrasi_mengubah_status_ke_aman_dan_menyimpan_riwayat_lama` |
| 11 | Pencarian kosong | `AlatUkurFilterTest` | `test_pencarian_tanpa_hasil_menampilkan_pesan` |
| 12 | Laporan | `LaporanTest` | `test_laporan_hanya_overdue_dan_segera_urut_jatuh_tempo` |
| 15 | Catat kalibrasi lama | `RiwayatKalibrasiTest` | `test_mencatat_kalibrasi_lama_tidak_mengubah_jatuh_tempo` |
| 16 | Laporan riwayat | `PusatLaporanTest` | `test_riwayat_beberapa_alat_dikelompokkan_per_alat`, `test_riwayat_disaring_periode_termasuk_hari_batas` |
| 17 | Laporan daftar alat | `PusatLaporanTest` | `test_daftar_semua_alat_disaring_status_dan_tipe` |
| — | Logika status | `AlatUkurStatusTest` | lihat bagian 3 |
| — | Dashboard | `DashboardTest` | `test_angka_ubin_sama_dengan_hasil_filter_di_daftar_alat` |
| — | Alur demo (PRD bagian 10) | `AlurDemoTest` | `test_alur_demo_dari_login_sampai_logout` |

## 3. Test logika status (wajib, unit paling penting)

Bekukan waktu, lalu uji batas-batasnya:

```php
$this->travelTo(Carbon::parse('2026-12-17'));
```

| Kasus | jatuh_tempo | Status diharapkan |
|---|---|---|
| Kemarin | 2026-12-16 | Overdue |
| Hari ini | 2026-12-17 | Segera |
| +30 hari | 2027-01-16 | Segera |
| +31 hari | 2027-01-17 | Aman |
| Akhir bulan | tgl 2026-01-31, interval 1 | jatuh_tempo 2026-02-28 (`addMonthsNoOverflow`) |

Setiap kasus diuji dua kali: lewat accessor `status` dan lewat scope `status()`. Keduanya harus sepakat.

## 4. Test validasi

Satu method per aturan supaya pesan gagalnya jelas:

| Input | Harus gagal karena |
|---|---|
| `kode` kosong | wajib |
| `kode` sudah ada | unik |
| `kode` = `AU1` | format `AU-000` |
| `interval_bulan` = 0 atau 61 | rentang 1–60 |
| `tgl_kalibrasi_terakhir` = besok | tidak boleh di masa depan |
| `tipe` di luar daftar | harus salah satu `AlatUkur::TIPE` |
| Field wajib lain kosong | wajib |
| Teks melebihi panjang kolom | batas karakter PRD 7.2 |
| Tanggal atau interval salah format | format |
| `jatuh_tempo` dikirim dari form | diabaikan, tetap dihitung model |
| Ubah alat dengan kode miliknya sendiri | **lolos** (unik mengabaikan id sendiri) |

## 5. Pola test

```php
class AlatUkurCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create();
    }

    public function test_tambah_alat_valid(): void
    {
        $data = AlatUkur::factory()->raw(['kode' => 'AU-099']);

        $this->actingAs($this->admin)
            ->post(route('alat.store'), $data)
            ->assertRedirect(route('alat.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('alat_ukur', ['kode' => 'AU-099']);
    }
}
```

- Pakai factory, jangan menulis array data panjang di setiap test.
- Satu perilaku per method. Nama method menjelaskan perilaku dalam bahasa Indonesia.
- Assert isi halaman dengan `assertSee` / `assertDontSee` untuk teks yang dilihat user.

## 6. Uji manual sebelum demo

Dijalankan agent di laptop Danar (keputusan Danar, 31 Des), setelah data contoh dimuat.

| Tanggal | Test otomatis | 17 skenario PRD (skrip peramban WebKit) | Catatan |
|---|---|---|---|
| 22 Des 2026 | 177 lulus | 17 lulus | Skenario 13 lulus setelah margin cetak label diperbaiki (T-29) |
| 31 Des 2026 | 177 lulus | 17 lulus | Instalasi dari nol sesuai README juga berhasil |

Skrip ada di `luaran/alat-uji/uji.swift` dan screenshot di `luaran/bukti-uji*/`, keduanya lokal. Skenario 14 diuji dengan membaca QR di laptop, bukan dengan HP. Ukuran label diuji dari PDF, bukan kertas.

Template tabel (dipakai di laporan):

| No | Skenario | Hasil diharapkan | Hasil aktual | Status | Perbaikan |
|---|---|---|---|---|---|
| 1 | Login benar | Masuk dashboard | | Lulus/Gagal | |

Tambahan cek non-fungsional:

- [ ] Seluruh alur demo bisa dijalankan dengan keyboard saja
- [ ] Laporan rapi di Print Preview A4
- [ ] Tampilan benar di lebar 1280 px
- [ ] Tidak ada error di console browser
- [ ] `docker compose up` dari kondisi mati sampai halaman login < 1 menit
