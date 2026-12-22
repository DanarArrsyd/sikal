@extends('layouts.app')

@section('title', ($catatan->exists ? 'Ubah catatan kalibrasi ' : 'Catat kalibrasi ').$alat->kode)
@section('description', $alat->nama.' '.$alat->rentang_ukur.' · interval '.$alat->interval_bulan.' bulan')

@section('content')
    @if ($errors->any())
        <div role="alert" class="mb-6 rounded-lg border border-overdue-line bg-overdue-bg px-4 py-3 text-ink">
            Periksa {{ count($errors->keys()) }} isian yang belum benar.
        </div>
    @endif

    <form method="POST" action="{{ $catatan->exists ? route('alat.kalibrasi.update', [$alat, $catatan]) : route('alat.kalibrasi.store', $alat) }}" novalidate>
        @csrf
        @method($catatan->exists ? 'PUT' : 'POST')

        <div class="grid gap-4 rounded-lg border border-line bg-surface p-6 sm:grid-cols-2">
            <x-field name="tanggal" label="Tanggal kalibrasi" type="date" required help="Jatuh tempo mengikuti catatan dengan tanggal terbaru" :max="today()->toDateString()" :value="$catatan->tanggal->toDateString()" />
            <x-field name="pelaksana" label="Dikerjakan oleh" required help="Contoh: Lab Kalibrasi A, Internal QC" :value="$catatan->pelaksana" maxlength="100" autocomplete="off" />
            <x-field name="nomor_sertifikat" label="Nomor sertifikat (opsional)" :value="$catatan->nomor_sertifikat" maxlength="50" autocomplete="off" />
            <x-field name="catatan" label="Catatan (opsional)" type="textarea" help="Maksimal 500 karakter" :value="$catatan->catatan" maxlength="500" class="sm:col-span-2" />
        </div>

        <div class="mt-6 flex items-center justify-end gap-6">
            <x-button variant="link" :href="route('alat.show', $alat)">Batal</x-button>
            <x-button loading="Menyimpan...">Simpan kalibrasi</x-button>
        </div>
    </form>
@endsection
