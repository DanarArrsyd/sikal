@props(['kolom'])

@php
    // Lebar awal; browser tetap menyesuaikan dengan isi kolom lain.
    $lebar = ['No.' => 'w-9', 'Nama Alat' => 'w-1/5', 'Pelaksana' => 'w-1/3', 'Lokasi' => 'w-19', 'Rentang Ukur' => 'w-19'];
@endphp

{{-- Isi baris lewat slot. Sel tengah memakai kelas text-center di barisnya. --}}
<table {{ $attributes->class('w-full text-left [&_td]:border [&_td]:border-line-strong [&_td]:px-1.5 [&_td]:py-1.5 [&_th]:border [&_th]:border-line-strong [&_th]:px-1.5 [&_th]:py-1.5') }}>
    <thead>
        <tr class="bg-table-head text-center">
            @foreach ($kolom as $judul)
                <th scope="col" @class(['font-semibold', $lebar[$judul] ?? null])>{{ $judul }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>{{ $slot }}</tbody>
</table>
