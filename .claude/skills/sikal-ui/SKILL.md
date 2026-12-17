---
name: sikal-ui
description: Menerapkan docs/DESIGN.md ke view Blade SIKAL dengan token warna, komponen, keadaan kosong/error, aksesibilitas, dan aturan anti-slop. Pakai saat membuat atau mengubah file di resources/views atau resources/css.
---

# sikal-ui

`docs/DESIGN.md` adalah sumber kebenaran arah desain. Skill `antislop` + `antislop-ui` + `antislop-human` adalah filternya. Skill ini adalah cara menerapkan keduanya di kode repo ini.

Mode antislop: **Mode 1 (During)**. Dial: **ENERGY 1 / RHYTHM 1 / MOTION 1**. Keduanya sudah ditetapkan, jadi tidak perlu ditanyakan ke user.

## Sebelum menulis view

1. Baca bagian DESIGN.md untuk halaman yang dikerjakan (bagian 6.x).
2. Cek komponen yang sudah ada di `resources/views/components/`. Pakai, jangan membuat ulang.
3. Cek token di `resources/css/app.css`.

## Token (Tailwind v4)

Token didefinisikan sekali di `resources/css/app.css`:

```css
@import "tailwindcss";
@import "@fontsource/inter/400.css";
@import "@fontsource/inter/500.css";
@import "@fontsource/inter/600.css";

@theme {
  --font-sans: "Inter", ui-sans-serif, system-ui, sans-serif;
  --color-ink: #142033;
  --color-muted: #5B6677;
  --color-line: #D9DEE5;
  --color-line-strong: #868F9E; /* border input + tombol sekunder */
  --color-canvas: #F4F6F8;
  --color-surface: #FFFFFF;
  --color-primary: #1F4E79;
  --color-primary-hover: #183E61;
  --color-danger: #B42318;
  --color-overdue: #B42318;
  --color-overdue-bg: #FEF3F2;
  --color-overdue-line: #FECDCA;
  --color-segera: #B54708;
  --color-segera-bg: #FFFAEB;
  --color-segera-line: #FEDF89;
  --color-aman: #067647;
  --color-aman-bg: #ECFDF3;
  --color-aman-line: #ABEFC6;
}
```

Di Blade pakai kelas token: `text-ink`, `bg-canvas`, `border-line`, `bg-primary`. **Tidak ada hex dan tidak ada warna Tailwind bawaan** (`blue-600`, `gray-200`, dst.).

## Komponen

| Komponen | Pemakaian |
|---|---|
| `<x-button variant="primary">` | primary, secondary, danger, link |
| `<x-status-badge :status="$alat->status" />` | Selalu berisi teks status |
| `<x-flash />` | Di layout, membaca `session('success')` / `session('error')` |
| `<x-field name="kode" label="Kode" required help="Format: AU-001" />` | Label + input + help + error + `aria-describedby` |
| `<x-confirm-dialog id="..." title="..." confirm="Hapus" variant="danger">` | `<dialog>` native |
| `<x-empty-state title="..." :action="...">` | Kosong / filter kosong |

## Aturan wajib

- Satu tombol `primary` per layar.
- Status selalu teks + warna, tidak pernah warna saja.
- Angka, kode, dan tanggal: `tabular-nums`, sisa hari rata kanan.
- Tabel: `<th scope="col">`, tanpa zebra, tanpa menu titik tiga.
- Setiap input punya `<label for>`. Field wajib bertuliskan "(wajib)".
- Focus ring: `focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary`.
- Transisi hanya warna, 150 ms, dan `motion-reduce:transition-none`.
- Teks UI bahasa Indonesia, tanpa emoji. Pakai kalimat persis dari DESIGN.md bila sudah ditulis di sana.
- Setiap halaman daftar punya tiga keadaan: ada data, kosong total, dan filter tanpa hasil.

## Dilarang

Gradien, glow, blur/glassmorphism, bayangan selain dialog, radius pil, badge berisi titik, ikon dekoratif, sidebar, grafik, ubin dengan angka karangan, animasi masuk atau loop, data "John Doe". Daftar lengkap ada di DESIGN.md bagian 10.

## Cek sebelum selesai

- [ ] Tidak ada hex atau warna Tailwind bawaan di file Blade yang diubah (`grep -nE "#[0-9a-fA-F]{3,6}|(gray|blue|red|green|slate)-[0-9]" resources/views`)
- [ ] Tab dari atas ke bawah halaman: semua elemen terjangkau dan fokus terlihat
- [ ] Keadaan kosong dan error sudah dicoba di browser
- [ ] Tampilan dicek di 1280 px dan 768 px
- [ ] `npm run build` dijalankan dan `public/build` ikut di-commit
- [ ] Delivery Gate di skill `antislop` dan UI Skill Checklist di `antislop-ui` dijalankan, semua jawaban sesuai
