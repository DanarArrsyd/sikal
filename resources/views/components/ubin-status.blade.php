@props(['status', 'jumlah'])

<a href="{{ route('alat.index', ['status' => $status]) }}" {{ $attributes->class([
    'block rounded-lg border px-4 py-3 transition-colors duration-150',
    match ($status) {
        'Overdue' => 'border-overdue-line bg-overdue-bg text-overdue hover:border-overdue',
        'Segera' => 'border-segera-line bg-segera-bg text-segera hover:border-segera',
        'Aman' => 'border-aman-line bg-aman-bg text-aman hover:border-aman',
    },
]) }}>
    <span class="block text-label font-medium">{{ $status }}</span>
    <span class="block text-stat font-semibold tabular-nums">{{ $jumlah }}</span>
    <span class="block text-help underline underline-offset-4">Lihat</span>
</a>
