@props(['terbalik' => false])

{{-- Dua rahang jangka sorong mengapit benda kerja. terbalik: untuk dipakai di atas latar primary. --}}
<svg viewBox="0 0 64 64" aria-hidden="true" {{ $attributes->class('shrink-0') }}>
    <rect width="64" height="64" rx="12" @class([$terbalik ? 'fill-surface' : 'fill-primary']) />
    <path d="M26 12H12v40h14l-5-9V21zM38 12h14v40H38l5-9V21z" @class([$terbalik ? 'fill-primary' : 'fill-surface']) />
    <circle cx="32" cy="32" r="8" @class([$terbalik ? 'fill-line-strong' : 'fill-primary-light']) />
</svg>
