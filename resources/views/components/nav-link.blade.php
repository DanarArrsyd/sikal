@props(['href', 'icon', 'active' => false])

{{-- Saat sidebar kecil, teks tetap ada untuk pembaca layar dan muncul lewat data-tip-kecil. --}}
<a
    href="{{ $href }}"
    data-tip-kecil="{{ trim($slot) }}"
    @if ($active) aria-current="page" @endif
    {{ $attributes->class([
        'flex h-10 items-center gap-3 rounded-md px-2.5 text-body transition-colors duration-150',
        'bg-primary-soft font-medium text-primary' => $active,
        'text-muted hover:bg-canvas hover:text-ink' => ! $active,
    ]) }}
><x-icon :name="$icon" /><span class="kecil:sr-only">{{ $slot }}</span></a>
