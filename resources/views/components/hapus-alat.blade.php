@props(['alat', 'ikon' => false])

{{-- Pembuka hapus dan dialognya. ikon: untuk baris tabel. --}}
@if ($ikon)
    <x-icon-button icon="sampah" tip="Hapus" label="Hapus {{ $alat->kode }}" bahaya data-dialog="dialog-hapus-{{ $alat->id }}" {{ $attributes }} />
@else
    <x-button variant="danger-link" type="button" data-dialog="dialog-hapus-{{ $alat->id }}" {{ $attributes }}><x-icon name="sampah" />Hapus</x-button>
@endif

<x-confirm-dialog id="dialog-hapus-{{ $alat->id }}" title="Hapus alat" confirm="Hapus" variant="danger" :action="route('alat.destroy', $alat)" method="DELETE">
    Hapus {{ $alat->kode }} {{ $alat->nama }} {{ $alat->rentang_ukur }}? Data tidak bisa dikembalikan.
</x-confirm-dialog>
