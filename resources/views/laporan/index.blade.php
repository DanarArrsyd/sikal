@extends('layouts.app')

@section('title', 'Laporan')
@section('tanpa-judul-cetak', true)

@if ($lembar->isNotEmpty())
    @section('description', $lembar->count().' lembar · kertas A4 tegak')

    @section('actions')
        <x-button type="button" data-print><x-icon name="cetak" />Cetak</x-button>
    @endsection
@endif

@section('content')
    @include('laporan._filter')

    @if ($terbalik ?? false)
        <p role="alert" class="rounded-lg border border-overdue-line bg-overdue-bg px-4 py-3">Tanggal awal tidak boleh lebih dari tanggal akhir.</p>
    @elseif ($lembar->isEmpty() && $jenis === 'kalibrasi')
        <x-empty-state title="Tidak ada alat yang harus dikalibrasi saat ini.">
            Laporan terisi saat ada alat berstatus Overdue atau Segera.
            <x-slot:action>
                <x-button variant="secondary" :href="route('alat.index')">Lihat daftar alat</x-button>
            </x-slot:action>
        </x-empty-state>
    @elseif ($lembar->isEmpty() && $adaFilter)
        <x-empty-state :title="$jenis === 'riwayat' ? 'Tidak ada kalibrasi yang cocok dengan filter ini.' : 'Tidak ada alat yang cocok dengan filter ini.'">
            <x-slot:action>
                <x-button variant="link" :href="route('laporan', ['jenis' => $jenis])">Reset filter</x-button>
            </x-slot:action>
        </x-empty-state>
    @elseif ($lembar->isEmpty())
        <x-empty-state title="Belum ada alat ukur.">
            Tambahkan alat pertama untuk mulai memantau kalibrasi.
            <x-slot:action>
                <x-button variant="secondary" :href="route('alat.create')">Tambah alat</x-button>
            </x-slot:action>
        </x-empty-state>
    @else
        @foreach ($lembar as $isi)
            <x-lembar-laporan :judul="$judul" :ringkasan="$ringkasan" :nomor="$nomor" :halaman="$loop->iteration" :total="$loop->count">
                @include('laporan._'.$jenis)
            </x-lembar-laporan>
        @endforeach
    @endif
@endsection
