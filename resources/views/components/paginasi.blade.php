@props(['paginator'])

@if ($paginator->hasPages())
    @php
        $kelas = 'inline-flex h-9 min-w-9 items-center justify-center rounded-md px-3 text-body tabular-nums';
        $kelasLink = $kelas.' text-primary underline-offset-4 hover:underline';
    @endphp

    <nav aria-label="Halaman daftar" {{ $attributes->class('flex flex-wrap items-center gap-1') }}>
        @if ($paginator->previousPageUrl())
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $kelasLink }}">Sebelumnya</a>
        @endif

        {{-- Elemen pertama dan terakhir adalah tombol sebelumnya/berikutnya bawaan Laravel. --}}
        @foreach ($paginator->onEachSide(1)->linkCollection()->slice(1, -1) as $link)
            @if ($link['active'])
                <span aria-current="page" class="{{ $kelas }} border border-line-strong bg-surface font-medium text-ink">{{ $link['label'] }}</span>
            @elseif ($link['url'])
                <a href="{{ $link['url'] }}" aria-label="Halaman {{ $link['label'] }}" class="{{ $kelasLink }}">{{ $link['label'] }}</a>
            @else
                <span class="{{ $kelas }} text-muted">{{ $link['label'] }}</span>
            @endif
        @endforeach

        @if ($paginator->nextPageUrl())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $kelasLink }}">Berikutnya</a>
        @endif
    </nav>
@endif
