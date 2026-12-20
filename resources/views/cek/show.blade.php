@extends('layouts.guest')

@section('title', $alat->kode.' '.$alat->nama)

@section('content')
    <p class="flex items-center gap-2 font-semibold"><x-logo class="size-7" />SIKAL</p>

    <h1 class="mt-6 text-h1 font-semibold break-words">
        <span class="tabular-nums">{{ $alat->kode }}</span><br>{{ $alat->nama }}
    </h1>

    <div @class([
        'mt-4 rounded-lg border px-4 py-4',
        match ($alat->status) {
            'Overdue' => 'border-overdue-line bg-overdue-bg text-overdue',
            'Segera' => 'border-segera-line bg-segera-bg text-segera',
            'Aman' => 'border-aman-line bg-aman-bg text-aman',
        },
    ])>
        <p class="text-h1 font-semibold">{{ $alat->status }}</p>
        <p class="mt-1">{{ match (true) {
            $alat->status === 'Overdue' => 'Lewat '.abs($alat->sisa_hari).' hari. Jangan dipakai sebelum dikalibrasi.',
            $alat->sisa_hari === 0 => 'Jatuh tempo hari ini. Siapkan jadwal kalibrasi.',
            $alat->status === 'Segera' => 'Jatuh tempo '.$alat->sisa_hari.' hari lagi. Siapkan jadwal kalibrasi.',
            default => 'Masih dalam masa kalibrasi.',
        } }}</p>
    </div>

    <dl class="mt-4 divide-y divide-line rounded-lg border border-line bg-surface px-4">
        @foreach ([
            'Jatuh tempo' => $alat->jatuh_tempo->translatedFormat('d M Y'),
            'Kalibrasi terakhir' => $alat->tgl_kalibrasi_terakhir->translatedFormat('d M Y'),
            'Rentang ukur' => $alat->rentang_ukur,
            'Lokasi' => $alat->lokasi,
        ] as $label => $nilai)
            <div class="flex justify-between gap-4 py-3">
                <dt class="text-muted">{{ $label }}</dt>
                <dd class="min-w-0 text-right break-words tabular-nums">{{ $nilai }}</dd>
            </div>
        @endforeach
    </dl>

    {{-- Yang memindai lewat kamera HP tanpa login tidak melihat ini. --}}
    @auth
        <x-button :href="route('alat.show', $alat)" class="mt-4 w-full">Buka detail alat</x-button>
    @endauth
@endsection

@auth
    @section('bar')
        @include('layouts._bar-bawah')
    @endsection
@endauth
