@props(['href', 'active' => false])

{{-- Garis bawah menandai halaman yang sedang dibuka (DESIGN.md bagian 5), bukan dekorasi. --}}
<a
    href="{{ $href }}"
    @if ($active) aria-current="page" @endif
    {{ $attributes->class([
        'inline-flex border-b-2 py-3.5 text-body transition-colors duration-150',
        'border-primary font-medium text-primary' => $active,
        'border-transparent text-muted hover:text-ink' => ! $active,
    ]) }}
>{{ $slot }}</a>
