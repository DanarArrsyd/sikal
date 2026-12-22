@props(['pilihan', 'dipilih' => []])

@php
    $kode = $pilihan->whereIn('id', $dipilih)->pluck('kode');
@endphp

{{-- Memakai <details>, jadi daftarnya tetap bisa dibuka dan dicentang tanpa JavaScript. Kotak cari baru tampil lewat app.js. --}}
<div {{ $attributes }}>
    <p id="label-pilih-alat" class="text-label font-medium">Alat</p>
    <details data-pilih-alat class="relative mt-1">
        <summary aria-describedby="label-pilih-alat" class="pilihan flex h-9 list-none items-center rounded-md border border-line-strong bg-surface pl-3 [&::-webkit-details-marker]:hidden">
            <span data-pilih-teks class="truncate">{{ $kode->isEmpty() ? 'Semua alat' : $kode->join(', ') }}</span>
        </summary>
        <div class="absolute inset-x-0 z-10 mt-1 min-w-72 rounded-lg border border-line-strong bg-surface p-2">
            <input type="search" data-pilih-cari hidden aria-label="Cari di daftar alat" placeholder="Cari kode atau nama" autocomplete="off" class="mb-2 h-9 w-full rounded-md border border-line-strong bg-surface px-3">
            <ul class="max-h-60 overflow-y-auto">
                @foreach ($pilihan as $alat)
                    <li>
                        <label class="flex min-h-9 cursor-pointer items-center gap-3 rounded-md px-2 py-1.5 hover:bg-primary-soft">
                            <input type="checkbox" name="alat[]" value="{{ $alat->id }}" data-kode="{{ $alat->kode }}" @checked(in_array($alat->id, $dipilih, true)) class="size-4 shrink-0 accent-primary">
                            <span><span class="font-medium tabular-nums">{{ $alat->kode }}</span> {{ $alat->nama }}</span>
                        </label>
                    </li>
                @endforeach
            </ul>
            <p data-pilih-kosong hidden class="px-2 py-1.5 text-muted">Tidak ada alat yang cocok.</p>
        </div>
    </details>
    <p class="mt-1 text-help text-muted">Kosong berarti semua alat</p>
</div>
