@props(['jumlah', 'filter'])

{{-- Berupa link, jadi jalan tanpa JavaScript. Parameter page sengaja tidak dibawa: hasil baru mulai dari halaman pertama. --}}
@php
    $tab = [
        ['nama' => 'Semua', 'status' => null, 'banyak' => $jumlah->sum()],
        ...$jumlah->map(fn (int $banyak, string $status) => ['nama' => $status, 'status' => $status, 'banyak' => $banyak])->values(),
    ];
@endphp

<nav aria-label="Filter status" {{ $attributes->class('flex rounded-md border border-line-strong bg-surface p-0.5') }}>
    @foreach ($tab as ['nama' => $nama, 'status' => $status, 'banyak' => $banyak])
        <a
            href="{{ route('alat.index', array_filter([...$filter, 'status' => $status], fn ($nilai) => $nilai !== null)) }}"
            @if ($filter['status'] === $status) aria-current="true" @endif
            @class([
                'flex h-7.5 flex-1 items-center justify-center gap-1.5 rounded-sm px-2 whitespace-nowrap transition-colors duration-150 sm:px-3',
                'bg-primary font-medium text-surface' => $filter['status'] === $status,
                'text-ink hover:bg-primary-soft' => $filter['status'] !== $status,
            ])
        >{{ $nama }} <span @class(['tabular-nums', 'text-muted' => $filter['status'] !== $status])>{{ $banyak }}</span></a>
    @endforeach
</nav>
