@extends('layouts.app')

@section('title', $alat->kode.' '.$alat->nama)

@section('description')
    <x-status-badge :status="$alat->status" class="mr-2" />
    Jatuh tempo {{ $alat->jatuh_tempo->translatedFormat('d M Y') }}
    <x-sisa-hari :hari="$alat->sisa_hari" kalimat />
@endsection

@section('actions')
    <x-button variant="secondary" :href="route('label', ['alat' => [$alat->id]])"><x-icon name="qr" />Label QR</x-button>
    <x-button variant="secondary" :href="route('alat.edit', $alat)"><x-icon name="pensil" />Ubah</x-button>
    <x-button :href="route('alat.kalibrasi.create', $alat)"><x-icon name="centang" />Catat kalibrasi</x-button>
@endsection

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        @foreach ([
            'Identitas alat' => ['lg:col-span-2', [
                'Tipe' => $alat->tipe,
                'Merek' => $alat->merek ?? 'Tidak diisi',
                'Rentang ukur' => $alat->rentang_ukur,
                'Lokasi' => $alat->lokasi,
                'Keterangan' => $alat->keterangan ?? 'Tidak diisi',
            ]],
            'Kalibrasi' => ['', [
                'Kalibrasi terakhir' => $alat->tgl_kalibrasi_terakhir->translatedFormat('d M Y'),
                'Interval' => $alat->interval_bulan.' bulan',
                'Jatuh tempo' => $alat->jatuh_tempo->translatedFormat('d M Y'),
            ]],
        ] as $judul => [$lebar, $data])
            <section class="rounded-lg border border-line bg-surface p-6 {{ $lebar }}">
                <h2 class="text-h2 font-semibold">{{ $judul }}</h2>
                <dl class="mt-2 divide-y divide-line">
                    @foreach ($data as $label => $nilai)
                        <div class="grid grid-cols-[9rem_minmax(0,1fr)] gap-4 py-3">
                            <dt class="text-muted">{{ $label }}</dt>
                            <dd class="break-words whitespace-pre-line tabular-nums">{{ $nilai }}</dd>
                        </div>
                    @endforeach
                </dl>
            </section>
        @endforeach
    </div>

    <x-riwayat-kalibrasi :alat="$alat" class="mt-6" />

    <div class="mt-6 flex items-center justify-between">
        <x-button variant="link" :href="route('alat.index')"><x-icon name="kembali" />Kembali ke daftar</x-button>
        <x-hapus-alat :alat="$alat" />
    </div>
@endsection
