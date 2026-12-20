@extends('layouts.app')

@section('title', 'Alat Ukur')

@php($belumAdaAlat = $daftarAlat->isEmpty() && ! $adaFilter)

@if (! $belumAdaAlat)
    @section('actions')
        <x-button :href="route('alat.create')">Tambah alat</x-button>
    @endsection
@endif

@section('content')
    @if ($belumAdaAlat)
        <x-empty-state title="Belum ada alat ukur.">
            Tambahkan alat pertama untuk mulai memantau kalibrasi.
            <x-slot:action>
                <x-button :href="route('alat.create')">Tambah alat</x-button>
            </x-slot:action>
        </x-empty-state>
    @else
        <form method="GET" action="{{ route('alat.index') }}" role="search" class="mb-6 flex flex-wrap items-end gap-4">
            <x-field name="q" label="Cari kode atau nama" type="search" :value="$filter['q']" maxlength="100" autocomplete="off" class="w-72" />
            <x-field name="status" label="Status" type="select" placeholder="Semua status" :options="App\Models\AlatUkur::STATUS" :value="$filter['status']" class="w-40" />
            <x-field name="tipe" label="Tipe" type="select" placeholder="Semua tipe" :options="App\Models\AlatUkur::TIPE" :value="$filter['tipe']" class="w-40" />
            <x-button variant="secondary">Terapkan</x-button>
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

            {{-- Border di pembungkus luar, supaya isi yang digeser tidak mengintip di tepi kolom kode. --}}
            <div class="overflow-hidden rounded-lg border border-line bg-surface">
                <div class="overflow-x-auto">
                    {{-- Garis baris dipasang di sel: border milik tr tertutup kolom sticky. --}}
                    <table class="w-full border-separate border-spacing-0 text-left whitespace-nowrap">
                        <thead class="bg-canvas text-label">
                            <tr>
                                {{-- Kolom kode menempel di kiri saat tabel digeser di layar sempit. --}}
                                <th scope="col" class="sticky left-0 bg-canvas px-4 py-3 font-medium">Kode</th>
                                <th scope="col" class="px-4 py-3 font-medium">Nama alat</th>
                                <th scope="col" class="px-4 py-3 font-medium">Lokasi</th>
                                <th scope="col" class="px-4 py-3 text-right font-medium">Jatuh tempo</th>
                                <th scope="col" class="px-4 py-3 text-right font-medium">Sisa hari</th>
                                <th scope="col" class="px-4 py-3 font-medium">Status</th>
                                <th scope="col" class="px-4 py-3 font-medium">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="[&>tr>*]:border-t [&>tr>*]:border-line">
                            @foreach ($daftarAlat as $alat)
                                <tr class="group hover:bg-row-hover">
                                    <th scope="row" class="sticky left-0 bg-surface px-4 py-3 font-medium tabular-nums group-hover:bg-row-hover">{{ $alat->kode }}</th>
                                    <td class="px-4 py-3">
                                        {{ $alat->nama }}
                                        <span class="block text-help text-muted">{{ $alat->tipe }} · {{ $alat->rentang_ukur }}</span>
                                    </td>
                                    <td class="px-4 py-3">{{ $alat->lokasi }}</td>
                                    <td class="px-4 py-3 text-right tabular-nums">{{ $alat->jatuh_tempo->translatedFormat('d M Y') }}</td>
                                    <td class="px-4 py-3 text-right"><x-sisa-hari :hari="$alat->sisa_hari" /></td>
                                    <td class="px-4 py-3"><x-status-badge :status="$alat->status" /></td>
                                    <td class="px-4 py-3">
                                        <div class="flex gap-4">
                                            <x-button variant="link" :href="route('alat.show', $alat)" aria-label="Lihat {{ $alat->kode }}">Lihat</x-button>
                                            <x-button variant="link" :href="route('alat.edit', $alat)" aria-label="Ubah {{ $alat->kode }}">Ubah</x-button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <x-paginasi :paginator="$daftarAlat" class="mt-4" />
        @endif
    @endif
@endsection
