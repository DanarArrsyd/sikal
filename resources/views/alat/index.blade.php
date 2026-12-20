@extends('layouts.app')

@section('title', 'Alat Ukur')

@php($belumAdaAlat = $daftarAlat->isEmpty() && ! $adaFilter)

@if (! $belumAdaAlat)
    @section('actions')
        <x-button variant="secondary" :href="route('label')"><x-icon name="qr" />Cetak semua label</x-button>
        <x-button :href="route('alat.create')"><x-icon name="tambah" />Tambah alat</x-button>
    @endsection
@endif

@section('content')
    @if ($belumAdaAlat)
        <x-empty-state title="Belum ada alat ukur.">
            Tambahkan alat pertama untuk mulai memantau kalibrasi.
            <x-slot:action>
                <x-button :href="route('alat.create')"><x-icon name="tambah" />Tambah alat</x-button>
            </x-slot:action>
        </x-empty-state>
    @else
        <form method="GET" action="{{ route('alat.index') }}" role="search" class="mb-6 flex flex-wrap items-end gap-4">
            <x-field name="q" label="Cari kode atau nama" type="search" :value="$filter['q']" maxlength="100" autocomplete="off" class="w-72" />
            <x-field name="status" label="Status" type="select" placeholder="Semua status" :options="App\Models\AlatUkur::STATUS" :value="$filter['status']" class="w-40" />
            <x-field name="tipe" label="Tipe" type="select" placeholder="Semua tipe" :options="App\Models\AlatUkur::TIPE" :value="$filter['tipe']" class="w-40" />
            <x-button variant="secondary"><x-icon name="cari" />Terapkan</x-button>
            @if ($adaFilter)
                <x-button variant="link" :href="route('alat.index')">Reset</x-button>
            @endif
        </form>

        @if ($daftarAlat->isEmpty())
            <x-empty-state :title="match (true) {
                $filter['q'] === null => 'Tidak ada alat yang cocok dengan filter ini.',
                $filter['status'] !== null || $filter['tipe'] !== null => 'Tidak ada alat dengan kata kunci \''.$filter['q'].'\' pada filter ini.',
                default => 'Tidak ada alat dengan kata kunci \''.$filter['q'].'\'.',
            }" class="break-words">
                <x-slot:action>
                    <x-button variant="link" :href="route('alat.index')">Reset filter</x-button>
                </x-slot:action>
            </x-empty-state>
        @else
            <p class="mb-3 text-muted tabular-nums">Menampilkan {{ $daftarAlat->firstItem() }}–{{ $daftarAlat->lastItem() }} dari {{ $daftarAlat->total() }} alat, urut dari jatuh tempo terdekat</p>

            <x-tabel-alat :daftar="$daftarAlat" />

            <x-paginasi :paginator="$daftarAlat" class="mt-4" />
        @endif
    @endif
@endsection
