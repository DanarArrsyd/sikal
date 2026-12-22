@extends('layouts.app')

@section('title', 'Label QR')
@section('tanpa-judul-cetak', true)

@if ($daftarAlat->isNotEmpty())
    @section('description', $daftarAlat->count().' label · 70 × 37 mm, 24 label per lembar A4')

    @section('actions')
        @if ($dipilih)
            <x-button variant="secondary" :href="route('label')"><x-icon name="qr" />Semua alat</x-button>
        @endif
        <x-button type="button" data-print><x-icon name="cetak" />Cetak</x-button>
    @endsection
@endif

@section('content')
    @if ($daftarAlat->isEmpty())
        <x-empty-state title="Tidak ada label untuk dicetak.">
            {{ $dipilih ? 'Alat yang dipilih tidak ditemukan atau sudah dihapus.' : 'Tambahkan alat dulu, lalu cetak labelnya dari sini.' }}
            <x-slot:action>
                <x-button variant="secondary" :href="route('alat.index')">Lihat daftar alat</x-button>
            </x-slot:action>
        </x-empty-state>
    @else
        <div class="mb-6 space-y-2 print:hidden">
            @if ($hanyaLokal)
                <p role="alert" class="rounded-lg border border-segera-line bg-segera-bg px-4 py-3">
                    <strong class="font-semibold">QR ini belum bisa dibuka dari HP.</strong>
                    Alamatnya masih {{ config('sikal.qr_url') }}. Isi QR_URL di file .env dengan alamat komputer ini di jaringan, lalu muat ulang halaman ini. Caranya ada di README.
                </p>
            @endif
            <p class="text-muted">Di dialog cetak, pilih kertas A4, margin "None", dan skala 100%.</p>
        </div>

        {{-- Di sini, bukan "@page label" di app.css: Safari tidak mendukung halaman bernama, jadi margin laporan ikut dipakai dan label mengecil. --}}
        <style>@@page { margin: 0; }</style>

        <div class="overflow-x-auto print:overflow-visible">
            <div class="lembar-label">
                @foreach ($daftarAlat as $alat)
                    <x-label-alat :alat="$alat" />
                @endforeach
            </div>
        </div>
    @endif
@endsection
