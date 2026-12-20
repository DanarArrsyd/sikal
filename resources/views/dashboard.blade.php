@extends('layouts.app')

@section('title', 'Dashboard')

@if ($jumlah->sum() > 0)
    @section('description', $jumlah->sum().' alat terdaftar · per '.today()->translatedFormat('d M Y'))
@endif

@section('content')
    @if ($jumlah->sum() === 0)
        <x-empty-state title="Belum ada alat ukur.">
            Tambahkan alat pertama untuk mulai memantau kalibrasi.
            <x-slot:action>
                <x-button :href="route('alat.create')">Tambah alat</x-button>
            </x-slot:action>
        </x-empty-state>
    @else
        <div class="grid gap-4 sm:grid-cols-3">
            @foreach ($jumlah as $status => $banyak)
                <x-ubin-status :status="$status" :jumlah="$banyak" />
            @endforeach
        </div>

        <section aria-labelledby="judul-perlu-tindakan" class="mt-8">
            <h2 id="judul-perlu-tindakan" class="mb-3 text-h2 font-semibold">Perlu tindakan ({{ $perluTindakan->count() }})</h2>

            @if ($perluTindakan->isEmpty())
                <x-empty-state title="Semua alat masih dalam masa kalibrasi.">
                    Jatuh tempo terdekat: {{ $terdekat->kode }}, {{ $terdekat->jatuh_tempo->translatedFormat('d M Y') }}.
                </x-empty-state>
            @else
                <x-tabel-alat :daftar="$perluTindakan" aksi="tandai" />
            @endif
        </section>
    @endif
@endsection
