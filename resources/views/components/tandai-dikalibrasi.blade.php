@props(['alat', 'variant' => 'primary', 'teks' => 'Tandai sudah dikalibrasi'])

{{-- Tombol dan dialognya. Tidak tampil bila alat sudah dikalibrasi hari ini: menandai lagi tidak mengubah apa pun. --}}
@unless ($alat->sudahDikalibrasiHariIni())
    <x-button :variant="$variant" type="button" data-dialog="dialog-tandai-{{ $alat->id }}" {{ $attributes }}><x-icon name="centang" />{{ $teks }}</x-button>

    <x-confirm-dialog id="dialog-tandai-{{ $alat->id }}" title="Tandai sudah dikalibrasi" confirm="Tandai" :action="route('alat.kalibrasi', $alat)" method="PATCH">
        Tandai {{ $alat->kode }} sudah dikalibrasi hari ini, {{ today()->translatedFormat('d M Y') }}?
        Jatuh tempo berikutnya: {{ $alat->jatuhTempoBila(today())->translatedFormat('d M Y') }}.
    </x-confirm-dialog>
@endunless
