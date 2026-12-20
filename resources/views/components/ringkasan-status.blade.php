@props(['jumlah'])

{{-- Satu baris, bukan tiga kartu: angkanya cukup dibaca sekilas, tabel di bawahnya yang utama. --}}
<ul {{ $attributes->class('grid divide-y divide-line overflow-hidden rounded-lg border border-line bg-surface sm:grid-cols-3 sm:divide-x sm:divide-y-0') }}>
    @foreach ($jumlah as $status => $banyak)
        <li>
            <a href="{{ route('alat.index', ['status' => $status]) }}" class="flex h-full items-center gap-4 px-5 py-4 -outline-offset-2 transition-colors duration-150 hover:bg-row-hover">
                <span @class([
                    'text-angka font-semibold tabular-nums',
                    match ($status) {
                        'Overdue' => 'text-overdue',
                        'Segera' => 'text-segera',
                        'Aman' => 'text-aman',
                    },
                ])>{{ $banyak }}</span>
                <span>
                    <span class="block font-medium">{{ $status }}</span>
                    <span class="block text-help text-muted">{{ match ($status) {
                        'Overdue' => 'Perlu dikalibrasi sekarang',
                        'Segera' => 'Jatuh tempo dalam '.App\Models\AlatUkur::BATAS_SEGERA_HARI.' hari',
                        'Aman' => 'Belum perlu tindakan',
                    } }}</span>
                </span>
            </a>
        </li>
    @endforeach
</ul>
