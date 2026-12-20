@extends('layouts.app')

@section('title', 'Dashboard')

@if ($jumlah->sum() > 0)
    @section('description', $jumlah->sum().' alat terdaftar · per '.today()->translatedFormat('d M Y'))

    @section('actions')
        <x-button :href="route('alat.create')"><x-icon name="tambah" />Tambah alat</x-button>
    @endsection
@endif

@section('content')
    @if ($jumlah->sum() === 0)
        <x-empty-state title="Belum ada alat ukur.">
            Tambahkan alat pertama untuk mulai memantau kalibrasi.
            <x-slot:action>
                <x-button :href="route('alat.create')"><x-icon name="tambah" />Tambah alat</x-button>
            </x-slot:action>
        </x-empty-state>
    @else
        <x-ringkasan-status :jumlah="$jumlah" />

        <section aria-labelledby="judul-perlu-tindakan" class="mt-8">
            <div class="mb-4 flex flex-wrap items-end justify-between gap-4">
                <h2 id="judul-perlu-tindakan" class="text-h2 font-semibold">Perlu tindakan ({{ $perluTindakan->count() }})</h2>

                <form method="GET" action="{{ route('alat.index') }}" role="search" class="flex w-full items-end gap-3 sm:w-auto">
                    <x-field name="q" label="Cari di semua alat" type="search" placeholder="Kode atau nama" maxlength="100" autocomplete="off" class="min-w-0 flex-1 sm:w-64 sm:flex-none" />
                    <x-button variant="secondary"><x-icon name="cari" />Cari</x-button>
                </form>
            </div>

            @if ($perluTindakan->isEmpty())
                <x-empty-state title="Semua alat masih dalam masa kalibrasi.">
                    Jatuh tempo terdekat: {{ $terdekat->kode }}, {{ $terdekat->jatuh_tempo->translatedFormat('d M Y') }}.
                </x-empty-state>
            @else
                <x-tabel-alat :daftar="$perluTindakan" tandai />
            @endif
        </section>
    @endif
@endsection
