@extends('layouts.app')

@section('title', 'Laporan kalibrasi')
@section('tanpa-judul-cetak', true)

@if ($daftarAlat->isNotEmpty())
    @section('description', $daftarAlat->count().' alat harus dikalibrasi · kertas A4 tegak')

    @section('actions')
        <x-button type="button" data-print><x-icon name="cetak" />Cetak</x-button>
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
        @foreach ($lembar as $baris)
            <article class="lembar-laporan" aria-label="Laporan halaman {{ $loop->iteration }}">
                <div class="flex flex-wrap items-start justify-between gap-4 border-b-2 border-ink pb-3">
                    <div class="flex items-center gap-3">
                        <x-logo class="size-11" />
                        <div>
                            <p class="text-h2 font-semibold">SIKAL</p>
                            <p>Sistem Informasi Kontrol Kalibrasi Alat Ukur</p>
                        </div>
                    </div>
                    <dl class="grid grid-cols-[auto_auto] gap-x-3 gap-y-1 pt-1 tabular-nums">
                        <dt>Nomor</dt><dd class="font-medium">{{ $nomor }}</dd>
                        <dt>Tanggal</dt><dd class="font-medium">{{ today()->translatedFormat('d M Y') }}</dd>
                    </dl>
                </div>

                <h2 class="mt-6 text-center text-h2 font-semibold">Laporan alat ukur yang harus dikalibrasi</h2>
                <p class="mt-1 text-center text-body">Dari {{ $terdaftar }} alat terdaftar, {{ $jumlah->get('Overdue', 0) }} alat overdue dan {{ $jumlah->get('Segera', 0) }} alat jatuh tempo dalam {{ App\Models\AlatUkur::BATAS_SEGERA_HARI }} hari.</p>

                <div class="mt-6 overflow-x-auto print:overflow-visible">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-y border-ink bg-table-head">
                                @foreach (['No', 'Kode', 'Nama alat', 'Lokasi', 'Kalibrasi terakhir', 'Jatuh tempo', 'Status', 'Keterangan'] as $judul)
                                    <th scope="col" @class(['px-1.5 py-2 align-bottom font-semibold', 'text-right' => in_array($judul, ['No', 'Kalibrasi terakhir', 'Jatuh tempo'])])>{{ $judul }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($baris as $urutan => $alat)
                                <tr class="break-inside-avoid border-b border-line">
                                    <td class="nomor-urut">{{ $urutan + 1 }}</td>
                                    <th scope="row" class="px-1.5 py-1.5 font-medium whitespace-nowrap tabular-nums">{{ $alat->kode }}</th>
                                    <td class="px-1.5 py-1.5">{{ $alat->nama }}</td>
                                    <td class="px-1.5 py-1.5">{{ $alat->lokasi }}</td>
                                    <td class="px-1.5 py-1.5 text-right whitespace-nowrap tabular-nums">{{ $alat->tgl_kalibrasi_terakhir->translatedFormat('d M Y') }}</td>
                                    <td class="px-1.5 py-1.5 text-right whitespace-nowrap tabular-nums">{{ $alat->jatuh_tempo->translatedFormat('d M Y') }}</td>
                                    <td class="px-1.5 py-1.5 font-semibold">{{ $alat->status }}</td>
                                    <td class="px-1.5 py-1.5 whitespace-nowrap"><x-sisa-hari :hari="$alat->sisa_hari" /></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($loop->last)
                    {{-- Nama sengaja kosong: diisi tangan setelah dicetak. --}}
                    <div class="mt-10 grid break-inside-avoid grid-cols-3 gap-4 text-center sm:gap-8">
                        @foreach (['Dibuat oleh' => 'Admin QC', 'Diperiksa oleh' => 'Supervisor QC', 'Disetujui oleh' => 'Direktur'] as $peran => $jabatan)
                            <div>
                                <p>{{ $peran }}</p>
                                <p class="font-medium">{{ $jabatan }}</p>
                                <p class="mt-16 border-t border-ink pt-1">Nama dan tanggal</p>
                            </div>
                        @endforeach
                    </div>
                @endif

                <p class="mt-auto flex justify-between pt-6 text-muted tabular-nums print:text-ink"><span>{{ $nomor }}</span><span>Halaman {{ $loop->iteration }} dari {{ $loop->count }}</span></p>
            </article>
        @endforeach
    @endif
@endsection
