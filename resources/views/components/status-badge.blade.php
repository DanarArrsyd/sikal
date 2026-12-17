@props(['status'])

{{-- Teks status selalu tertulis; warna hanya penguat, bukan satu-satunya pembeda. --}}
<span {{ $attributes->class([
    'inline-flex items-center rounded-sm border px-2 py-0.5 text-badge font-medium',
    match ($status) {
        'Overdue' => 'border-overdue-line bg-overdue-bg text-overdue',
        'Segera' => 'border-segera-line bg-segera-bg text-segera',
        'Aman' => 'border-aman-line bg-aman-bg text-aman',
        default => 'border-line bg-canvas text-ink',
    },
]) }}>{{ $status }}</span>
