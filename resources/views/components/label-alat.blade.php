@props(['alat'])

@php($qr = App\Support\QrAlat::gambar($alat))

{{-- Ukuran fisik 70 × 37 mm diatur di kelas label-alat (app.css). Tanggal tidak dicetak karena basi setelah kalibrasi. --}}
<article {{ $attributes->class('label-alat') }} aria-label="Label {{ $alat->kode }}">
    <svg viewBox="0 0 {{ $qr['ukuran'] }} {{ $qr['ukuran'] }}" shape-rendering="crispEdges" role="img" aria-label="QR {{ $alat->kode }}" class="label-qr"><path d="{{ $qr['path'] }}" class="fill-ink" /></svg>
    <div class="flex min-w-0 flex-1 flex-col justify-between self-stretch">
        <p class="flex items-center gap-1 font-semibold"><x-logo class="size-3.5" />SIKAL</p>
        <p class="text-h2 leading-tight font-semibold tabular-nums">{{ $alat->kode }}</p>
        <p class="line-clamp-2 font-medium">{{ $alat->nama }}</p>
        <div>
            <p class="truncate">{{ $alat->rentang_ukur }}</p>
            <p class="truncate">{{ $alat->lokasi }}</p>
        </div>
        <p>Pindai untuk status</p>
    </div>
</article>
