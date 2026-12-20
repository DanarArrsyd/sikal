@props(['icon', 'tip', 'label', 'href' => null, 'bahaya' => false])

{{-- tip: keterangan singkat saat disorot atau difokus. label: nama lengkap untuk pembaca layar, menyebut alatnya. --}}
@php
    $kelas = [
        'inline-flex size-9 items-center justify-center rounded-md transition-colors duration-150',
        $bahaya ? 'text-danger hover:bg-overdue-bg' : 'text-primary hover:bg-primary-soft',
    ];
@endphp

@if ($href)
    <a href="{{ $href }}" aria-label="{{ $label }}" data-tip="{{ $tip }}" {{ $attributes->class($kelas) }}><x-icon :name="$icon" /></a>
@else
    <button type="button" aria-label="{{ $label }}" data-tip="{{ $tip }}" {{ $attributes->class($kelas) }}><x-icon :name="$icon" /></button>
@endif
