@props(['variant' => 'primary', 'href' => null, 'type' => 'submit', 'loading' => null])

@php
    $kelas = [
        'inline-flex h-9 items-center justify-center gap-2 rounded-md text-body font-medium transition-colors duration-150',
        'disabled:cursor-not-allowed disabled:opacity-60',
        match ($variant) {
            'secondary' => 'border border-line-strong bg-surface px-4 text-ink hover:bg-canvas',
            'danger' => 'bg-danger px-4 text-surface hover:bg-danger/90',
            'link' => 'px-0 text-primary underline-offset-4 hover:underline',
            // Pembuka dialog hapus; tombol merah penuh hanya ada di dalam dialog (DESIGN.md 6.5).
            'danger-link' => 'px-0 text-danger underline-offset-4 hover:underline',
            default => 'bg-primary px-4 text-surface hover:bg-primary-hover',
        },
    ];
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($kelas) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" @if ($loading) data-loading="{{ $loading }}" @endif {{ $attributes->class($kelas) }}>{{ $slot }}</button>
@endif
