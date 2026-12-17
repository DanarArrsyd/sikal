---
name: sikal-testing
description: Menulis, menjalankan, dan memperbaiki feature test PHPUnit SIKAL sesuai docs/TESTING.md, termasuk test logika status dengan waktu dibekukan. Pakai saat menambah perilaku baru, saat test gagal, atau sebelum PR dan demo.
---

# sikal-testing

## Prinsip

- Setiap perilaku di PRD punya test. Peta lengkap ada di `docs/TESTING.md` bagian 2.
- Test membuktikan perilaku yang dilihat user, bukan detail implementasi.
- Test yang gagal adalah informasi. Jangan mengubah assert supaya lulus tanpa memahami penyebabnya.

## Menulis test baru

1. Cari baris skenario di `docs/TESTING.md`. Pakai nama file dan nama method dari tabel itu.
2. Pakai `RefreshDatabase` dan factory `AlatUkur::factory()` dengan state `overdue()`, `segera()`, `aman()`.
3. Untuk apa pun yang bergantung tanggal, bekukan waktu di awal test:
   ```php
   $this->travelTo(Carbon::parse('2026-12-17'));
   ```
4. Login dengan `actingAs(User::factory()->create())`.
5. Satu perilaku per method. Arrange, act, assert dipisah baris kosong.
6. Assert yang disarankan:
   - redirect dan flash: `assertRedirect()`, `assertSessionHas('success')`
   - validasi: `assertSessionHasErrors(['kode'])`, `assertDatabaseMissing(...)`
   - tampilan: `assertSee('Overdue')`, `assertDontSee('AU-002')`, `assertSeeInOrder([...])` untuk urutan

## Test status (jangan dilewatkan)

Uji batas hari ini, +30, dan +31 hari, serta kasus akhir bulan. Setiap kasus diuji lewat accessor **dan** scope. Tabel kasus ada di `docs/TESTING.md` bagian 3.

## Menjalankan

```bash
docker compose exec app php artisan test
docker compose exec app php artisan test --filter=NamaTest
docker compose exec app php artisan test --stop-on-failure
```

## Saat test gagal

1. Baca pesan gagal pertama saja dulu.
2. Jalankan ulang test itu sendiri dengan `--filter`.
3. Tentukan: kode yang salah, atau test yang tidak sesuai PRD? PRD yang menentukan.
4. Kalau test lama gagal karena perubahan baru, laporkan ke pemilik task. Jangan menghapus test lama.
5. Hindari query khusus MariaDB. Test memakai SQLite (ADR-007).

## Sebelum demo

Anggota D menjalankan seluruh test di laptop demo, lalu uji manual sesuai `docs/TESTING.md` bagian 6, dan mencatat hasilnya untuk laporan.
