@props(['status'])

{{-- Teks status selalu tertulis; warna hanya penguat, bukan satu-satunya pembeda.
     Saat cetak jadi teks tebal berborder, karena warna latar sering tidak tercetak. --}}
<span {{ $attributes->class([
    'inline-flex items-center rounded-sm border px-2 py-0.5 text-badge font-medium',
    'print:border-ink print:bg-transparent print:font-semibold print:text-ink',
    match ($status) {
        'Overdue' => 'border-overdue-line bg-overdue-bg text-overdue',
        'Segera' => 'border-segera-line bg-segera-bg text-segera',
        'Aman' => 'border-aman-line bg-aman-bg text-aman',
        default => 'border-line bg-canvas text-ink',
    },
]) }}>{{ $status }}</span>
