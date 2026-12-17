---
name: sikal-review
description: Checklist review pull request SIKAL untuk scope, kebenaran logika status, validasi, keamanan, UI sesuai DESIGN.md, test, dan kerapian. Pakai saat diminta mereview PR, diff, atau branch sebelum merge.
---

# sikal-review

Reviewer menjalankan branch di lokal, bukan hanya membaca diff.

```bash
git fetch origin && git switch <branch>
docker compose exec app php artisan migrate:fresh --seed
docker compose exec app php artisan test
docker compose exec app ./vendor/bin/pint --test
```

## Checklist

### Scope
- [ ] Perubahan sesuai task T-xx di `docs/TASKS.md`
- [ ] Tidak ada fitur dari daftar "Di luar lingkup" PRD 6.3
- [ ] Tidak ada package baru tanpa ADR
- [ ] Tidak mengubah migration yang sudah di-merge

### Logika
- [ ] Status hanya dihitung di model `AlatUkur`
- [ ] Batas 30 hari memakai `AlatUkur::BATAS_SEGERA_HARI`
- [ ] `jatuh_tempo` tidak bisa diisi dari request
- [ ] Tanggal memakai `today()`/`now()`, bukan `date()`

### Validasi dan keamanan
- [ ] Input lewat `AlatUkurRequest` dan memakai `$request->validated()`
- [ ] Route data berada di grup middleware `auth`
- [ ] Form punya `@csrf`; hapus/ubah memakai `@method`
- [ ] Output Blade memakai `{{ }}`, tidak ada `{!! !!}` untuk data user
- [ ] Tidak ada `.env`, kredensial, atau data asli di commit

### UI
- [ ] Sesuai `docs/DESIGN.md` dan checklist skill `sikal-ui`
- [ ] Lolos Delivery Gate `antislop` dan UI Skill Checklist `antislop-ui`
- [ ] Keadaan kosong dan error sudah ada
- [ ] `public/build` diperbarui bila CSS/JS berubah

### Test
- [ ] Test baru untuk perilaku baru, nama sesuai `docs/TESTING.md`
- [ ] Semua test lulus di lokal reviewer

### Kerapian
- [ ] Commit mengikuti format `docs/WORKFLOW.md`
- [ ] Tidak ada kode mati, `dd()`, `dump()`, atau `console.log`
- [ ] `docs/TASKS.md` diperbarui

## Format komentar

Satu baris per temuan:

```
[wajib] app/Http/Controllers/AlatUkurController.php:42 — status dihitung di controller; pindahkan ke accessor model.
[saran] resources/views/alat/index.blade.php:18 — pakai <x-empty-state>.
```

`[wajib]` harus diperbaiki sebelum merge. `[saran]` boleh ditunda.

## Keputusan

- **Setujui** bila tidak ada `[wajib]`.
- **Minta perubahan** bila ada `[wajib]`.
- Setelah code freeze, tolak semua perubahan yang bukan perbaikan bug.
