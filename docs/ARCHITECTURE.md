# ARCHITECTURE — SIKAL

Gambaran teknis untuk agent dan anggota tim. Aturan bisnis ada di `PRD.md`. Dokumen ini menjelaskan di mana logika itu tinggal dan bagaimana request mengalir.

## 1. Gambaran umum

Monolit Laravel 13 dengan view Blade, dijalankan di Docker Compose.

```
Browser ──HTTP──▶ app (php artisan serve :8000) ──PDO──▶ db (MariaDB 11 :3306)
                    │
                    └─ public/build  (aset Vite hasil build, di-commit)
```

Tidak ada API terpisah, queue, cache server, atau SPA.

## 2. Lapisan dan tanggung jawab

| Lapisan | Lokasi | Tanggung jawab | Tidak boleh |
|---|---|---|---|
| Route | `routes/web.php` | Memetakan URL ke controller, memasang middleware `auth` dan `guest` | Logika bisnis |
| Controller | `app/Http/Controllers` | Ambil input tervalidasi, panggil model, kembalikan view/redirect + flash | Hitung status, query mentah |
| Form Request | `app/Http/Requests` (`AlatUkurRequest`, `KalibrasiRequest`, `LoginRequest`) | Aturan validasi + pesan bahasa Indonesia | Menyimpan data |
| Model | `app/Models/AlatUkur.php`, `RiwayatKalibrasi.php` | Kolom fillable, cast, hitung `jatuh_tempo`, accessor `status`/`sisa_hari`, scope `cari`/`status`/`tipe`/`perluTindakan` | Tahu soal view |
| View | `resources/views` | Menampilkan data, memakai komponen Blade | Query DB, hitung status |
| Komponen | `resources/views/components` | Tombol, badge status, flash, field form, dialog | Data selain dari props |

## 3. Model `AlatUkur`

Satu-satunya tempat logika domain.

```php
class AlatUkur extends Model
{
    public const BATAS_SEGERA_HARI = 30;

    public const TIPE = [
        'Jangka Sorong', 'Mikrometer', 'Dial Gauge',
        'Height Gauge', 'Pin Gauge', 'Lainnya',
    ];

    protected $table = 'alat_ukur';

    protected $fillable = [
        'kode', 'nama', 'tipe', 'merek', 'rentang_ukur', 'lokasi',
        'tgl_kalibrasi_terakhir', 'interval_bulan', 'keterangan',
    ]; // jatuh_tempo sengaja tidak fillable

    protected function casts(): array
    {
        return [
            'tgl_kalibrasi_terakhir' => 'date',
            'jatuh_tempo' => 'date',
            'interval_bulan' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (AlatUkur $alat) {
            $alat->jatuh_tempo = $alat->tgl_kalibrasi_terakhir
                ->copy()->addMonthsNoOverflow($alat->interval_bulan);
        });
    }

    // accessor: status (Overdue|Segera|Aman), sisa_hari (int, bisa negatif)
    // scope: cari($q), status($status), tipe($tipe), perluTindakan()
    // relasi: riwayat() -> catatan kalibrasi, terbaru di atas
    // aksi: catatKalibrasi($data), ubahKalibrasi($catatan, $data), hapusKalibrasi($catatan)
}
```

Sketsa di atas adalah kontrak, bukan kode final. Nama method dan konstanta wajib dipakai apa adanya supaya semua anggota dan test merujuk hal yang sama.

### 3.1 Aturan scope `status`

Dengan `$hariIni = today()` dan `$batas = today()->addDays(30)`:

| Status | Kondisi query |
|---|---|
| Overdue | `jatuh_tempo < $hariIni` |
| Segera | `jatuh_tempo BETWEEN $hariIni AND $batas` |
| Aman | `jatuh_tempo > $batas` |

Accessor `status` wajib memakai batas yang sama persis dengan scope. Test di `AlatUkurStatusTest` mengunci kesamaan ini.

### 3.2 Tanggal "hari ini"

Selalu pakai `today()` / `now()` dari Laravel, jangan `date()`. Test memakai `$this->travelTo(...)` untuk membekukan waktu.

Timezone aplikasi: `Asia/Jakarta` (`config/app.php`). Locale: `id` untuk format tanggal.

## 4. Alur request

### 4.1 Daftar dengan filter

```
GET /alat?q=mikro&status=Overdue&tipe=Mikrometer&page=2
 → auth middleware
 → AlatUkurController@index
     AlatUkur::query()
        ->cari($q)->status($status)->tipe($tipe)
        ->orderBy('jatuh_tempo')
        ->paginate(10)->withQueryString()
 → view alat.index (filter tetap terisi)
```

### 4.2 Simpan

```
POST /alat
 → AlatUkurRequest (gagal → kembali + error per field + old input)
 → AlatUkur::create($request->validated())   // saving hook isi jatuh_tempo
 → redirect /alat + flash "Alat AU-013 berhasil ditambahkan."
```

### 4.3 Catat kalibrasi

```
POST /alat/{alat}/kalibrasi
 → KalibrasiRequest (tanggal tidak boleh besok, satu catatan per tanggal)
 → $alat->catatKalibrasi($data)
     satu transaksi: simpan catatan, lalu samakan tanggal dan jatuh tempo alat dengan catatan terbaru
 → redirect ke detail + flash "Kalibrasi AU-004 tanggal 17 Des 2026 tercatat. Jatuh tempo berikutnya 17 Jun 2027."
```

Tabel `riwayat_kalibrasi` hanya diubah lewat tiga method di `AlatUkur` (ADR-011). Menambah alat otomatis membuat catatan awal.

### 4.4 Label dan hasil scan

```
GET /label?alat[]=4          (tanpa alat[] = semua alat)
 → auth middleware
 → LabelController → QrAlat::gambar($alat)   // SVG, isi: QR_URL + /cek/AU-004
 → view label.index, dicetak dari browser

Scan label (kamera HP, atau tombol Scan QR di layar kecil)
 → GET /cek/AU-004           (tanpa login, 60 permintaan per menit)
 → CekAlatController → view cek.show, status dihitung saat dibuka
```

Tombol Scan QR membaca foto di HP dengan `resources/js/scan.js` dan hanya membuka path `/cek/AU-000` di server ini (ADR-010).

### 4.5 Laporan

```
GET /laporan?jenis=riwayat&alat[]=4&dari=2026-01-01&sampai=2026-12-31
 → auth middleware
 → LaporanController (filter tidak valid diabaikan)
 → LembarRiwayat::bagi($daftarAlat)   // pembagian lembar A4
 → view laporan.index, dicetak dari browser
```

`jenis` kosong berarti laporan alat yang perlu dikalibrasi.

## 5. Route

```php
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('alat', AlatUkurController::class)
        ->parameters(['alat' => 'alat']);
    Route::resource('alat.kalibrasi', KalibrasiController::class)->except(['index', 'show'])
        ->parameters(['alat' => 'alat', 'kalibrasi' => 'riwayat']);
    Route::get('/laporan', LaporanController::class)->name('laporan');
    Route::get('/label', LabelController::class)->name('label');
});

// Dibuka dari scan QR, jadi tanpa login (ADR-008).
Route::get('/cek/{alat:kode}', CekAlatController::class)
    ->middleware('throttle:60,1')->name('cek');
```

`/contoh-komponen` (katalog komponen UI) hanya terdaftar di `APP_ENV=local`.

Batas login 5 percobaan gagal per menit memakai `RateLimiter` di `AuthController` (kunci email + IP), bukan middleware `throttle:5,1`. Dengan begitu pesan "Terlalu banyak percobaan. Coba lagi dalam N detik." tampil di form login, bukan halaman error 429, dan login yang berhasil tidak ikut dihitung.

Route model binding memakai `id`, kecuali `/cek/{alat:kode}` yang memakai `kode`. Akibatnya, label harus dicetak ulang bila kode alat diubah. Model `AlatUkur` dipetakan ke parameter `{alat}`.

## 6. Struktur view

```
resources/views/
  layouts/app.blade.php        # sidebar, flash, slot konten
  layouts/guest.blade.php      # halaman login dan hasil scan
  layouts/_menu.blade.php      # isi sidebar (1024 px ke atas)
  layouts/_bar-bawah.blade.php # navigasi dan Scan QR di layar kecil
  components/
    button.blade.php           # varian: primary|secondary|danger|link
    status-badge.blade.php     # props: status
    flash.blade.php
    field.blade.php            # label + input/select + help + error
    confirm-dialog.blade.php   # <dialog> konfirmasi
    empty-state.blade.php
    tabel-alat.blade.php       # tabel di dashboard dan daftar alat
    label-alat.blade.php       # satu label QR 70 × 37 mm
    ...                        # lainnya: lihat folder
  auth/login.blade.php
  dashboard.blade.php
  alat/index|create|edit|show|_form.blade.php
  kalibrasi/form.blade.php     # catat dan ubah catatan kalibrasi
  laporan/index.blade.php      # tiga jenis laporan; isinya di _kalibrasi, _riwayat, _semua
  label/index.blade.php        # lembar label siap cetak
  cek/show.blade.php           # hasil scan, tanpa login
  errors/                      # halaman error bahasa Indonesia
resources/js/app.js, scan.js   # dialog, sidebar, pembaca QR
resources/css/app.css          # Tailwind v4 @theme berisi token DESIGN.md
```

## 7. Docker

### 7.1 `docker-compose.yml` (acuan)

```yaml
services:
  app:
    build: .
    ports: ["8000:8000"]
    volumes: [".:/var/www/html"]
    depends_on:
      db: { condition: service_healthy }
    command: php artisan serve --host=0.0.0.0 --port=8000

  db:
    image: mariadb:11
    environment:
      MARIADB_DATABASE: sikal
      MARIADB_USER: sikal
      MARIADB_PASSWORD: sikal
      MARIADB_ROOT_PASSWORD: root
    ports: ["127.0.0.1:3307:3306"]
    volumes: [dbdata:/var/lib/mysql]
    healthcheck:
      test: ["CMD", "healthcheck.sh", "--connect", "--innodb_initialized"]
      interval: 5s
      retries: 10

  node:
    image: node:22-alpine
    working_dir: /app
    volumes: [".:/app"]
    ports: ["5173:5173"]
    profiles: ["tools"]

volumes:
  dbdata:
```

Service `app` sengaja tidak memakai `env_file: .env`. Laravel sudah membaca `.env` dari volume. Kalau `.env` dimuat sebagai environment container, nilai `<env>` di `phpunit.xml` (SQLite in-memory) kalah, dan `RefreshDatabase` akan menghapus data MariaDB lokal.

Port `db` di-bind ke `127.0.0.1` supaya MariaDB (password demo) tidak bisa diakses dari perangkat lain di jaringan Wi-Fi yang sama.

### 7.2 `Dockerfile` (acuan)

```dockerfile
FROM php:8.4-cli
RUN apt-get update && apt-get install -y --no-install-recommends git unzip libicu-dev libzip-dev \
 && docker-php-ext-install pdo_mysql intl zip \
 && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
```

### 7.3 `.env` untuk Docker

```
QR_URL=http://localhost:8000   # ganti dengan IP komputer supaya label bisa discan HP
APP_TIMEZONE=Asia/Jakarta
APP_LOCALE=id
DB_CONNECTION=mariadb
DB_HOST=db
DB_PORT=3306
DB_DATABASE=sikal
DB_USERNAME=sikal
DB_PASSWORD=sikal
```

### 7.4 Catatan MacBook M1

- Semua image di atas punya varian `linux/arm64`. Jangan menambah image yang hanya `amd64`.
- `public/build` di-commit supaya laptop demo tidak perlu menjalankan service `node`.
- Akses DB dari host (TablePlus/DBeaver): `127.0.0.1:3307`.

## 8. Test

- PHPUnit feature test, database SQLite in-memory (`phpunit.xml` bawaan Laravel).
- Trait `RefreshDatabase` di setiap test yang menyentuh DB.
- Detail ada di `TESTING.md`.
