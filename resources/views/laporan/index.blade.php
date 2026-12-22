@extends('layouts.app')

@section('title', 'Daftar Alat Ukur yang Harus Dikalibrasi')

@if ($daftarAlat->isNotEmpty())
    @section('description')
        Dicetak {{ today()->translatedFormat('d M Y') }} · {{ $jumlah->get('Overdue', 0) }} overdue, {{ $jumlah->get('Segera', 0) }} segera
    @endsection

    @section('actions')
        <x-button type="button" data-print class="print:hidden"><x-icon name="cetak" />Cetak</x-button>
    @endsection
@endif

@section('content')
    @if ($daftarAlat->isEmpty())
        <x-empty-state title="Tidak ada alat yang harus dikalibrasi saat ini.">
            Laporan terisi saat ada alat berstatus Overdue atau Segera.
            <x-slot:action>
                <x-button variant="secondary" :href="route('alat.index')">Lihat daftar alat</x-button>
            </x-slot:action>
        </x-empty-state>
    @else
        {{-- Pembungkus dibuat netral saat cetak: overflow selain visible membuat tabel panjang terpotong. --}}
        <div class="overflow-hidden rounded-lg border border-line bg-surface print:overflow-visible print:rounded-none print:border-0">
            <div class="overflow-x-auto print:overflow-visible">
                <table class="w-full text-left print:text-badge">
                    <thead class="bg-table-head text-label print:bg-transparent print:text-badge">
                        <tr class="print:border-y print:border-ink">
                            @foreach (['No', 'Kode', 'Nama alat', 'Tipe', 'Lokasi', 'Kalibrasi terakhir', 'Jatuh tempo', 'Status'] as $judul)
                                <th scope="col" @class(['px-3 py-3 lg:px-4 font-medium print:px-2 print:py-2', 'text-right' => in_array($judul, ['No', 'Kalibrasi terakhir', 'Jatuh tempo'])])>{{ $judul }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($daftarAlat as $alat)
                            <tr class="break-inside-avoid border-t border-line">
                                <td class="px-3 py-3 lg:px-4 text-right tabular-nums print:px-2 print:py-2">{{ $loop->iteration }}</td>
                                <th scope="row" class="px-3 py-3 lg:px-4 font-medium whitespace-nowrap tabular-nums print:px-2 print:py-2">{{ $alat->kode }}</th>
                                <td class="px-3 py-3 lg:px-4 print:px-2 print:py-2">{{ $alat->nama }}</td>
                                <td class="px-3 py-3 lg:px-4 print:px-2 print:py-2">{{ $alat->tipe }}</td>
                                <td class="px-3 py-3 lg:px-4 print:px-2 print:py-2">{{ $alat->lokasi }}</td>
                                <td class="px-3 py-3 lg:px-4 text-right whitespace-nowrap tabular-nums print:px-2 print:py-2">{{ $alat->tgl_kalibrasi_terakhir->translatedFormat('d M Y') }}</td>
                                <td class="px-3 py-3 lg:px-4 text-right whitespace-nowrap tabular-nums print:px-2 print:py-2">{{ $alat->jatuh_tempo->translatedFormat('d M Y') }}</td>
                                <td class="px-3 py-3 lg:px-4 print:px-2 print:py-2"><x-status-badge :status="$alat->status" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Nama sengaja kosong: diisi tangan setelah dicetak. --}}
        <div class="mt-8 flex break-inside-avoid justify-between gap-8">
            @foreach (['Dibuat oleh', 'Diperiksa oleh'] as $peran)
                <div class="w-56">
                    <p>{{ $peran }}</p>
                    <p class="mt-16 border-t border-ink pt-1 text-help text-muted print:text-ink">Nama dan tanggal</p>
                </div>
            @endforeach
        </div>
    @endif
@endsection
