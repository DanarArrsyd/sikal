@extends('layouts.app')

@section('title', $alat->kode.' '.$alat->nama)

@section('description')
    <x-status-badge :status="$alat->status" class="mr-2" />
    Jatuh tempo {{ $alat->jatuh_tempo->translatedFormat('d M Y') }}
    <x-sisa-hari :hari="$alat->sisa_hari" kalimat />
@endsection

@section('actions')
    <x-button variant="secondary" :href="route('alat.edit', $alat)">Ubah</x-button>
    <x-tandai-dikalibrasi :alat="$alat" />
@endsection

@section('content')
    <dl class="max-w-form divide-y divide-line rounded-lg border border-line bg-surface px-6">
        @foreach ([
            'Tipe' => $alat->tipe,
            'Merek' => $alat->merek ?? 'Tidak diisi',
            'Rentang ukur' => $alat->rentang_ukur,
            'Lokasi' => $alat->lokasi,
            'Kalibrasi terakhir' => $alat->tgl_kalibrasi_terakhir->translatedFormat('d M Y'),
            'Interval' => $alat->interval_bulan.' bulan',
            'Keterangan' => $alat->keterangan ?? 'Tidak diisi',
        ] as $label => $nilai)
            <div class="grid grid-cols-3 gap-4 py-3">
                <dt class="text-muted">{{ $label }}</dt>
                <dd class="col-span-2 break-words whitespace-pre-line tabular-nums">{{ $nilai }}</dd>
            </div>
        @endforeach
    </dl>

    <div class="mt-8 flex max-w-form items-center justify-between">
        <x-button variant="link" :href="route('alat.index')">Kembali ke daftar</x-button>
        <x-button variant="danger-link" type="button" data-dialog="dialog-hapus">Hapus</x-button>
    </div>

    <x-confirm-dialog id="dialog-hapus" title="Hapus alat" confirm="Hapus" variant="danger" :action="route('alat.destroy', $alat)" method="DELETE">
        Hapus {{ $alat->kode }} {{ $alat->nama }} {{ $alat->rentang_ukur }}? Data tidak bisa dikembalikan.
    </x-confirm-dialog>
@endsection
