@props(['kolom', 'kanan' => []])

{{-- kanan: judul kolom yang rata kanan (tanggal dan nomor). Isi baris lewat slot. --}}
<div {{ $attributes->class('overflow-x-auto print:overflow-visible') }}>
    <table class="w-full text-left [&_td]:px-1.5 [&_td]:py-1.5 [&_tbody_th]:px-1.5 [&_tbody_th]:py-1.5">
        <thead>
            <tr class="border-y border-ink bg-table-head">
                @foreach ($kolom as $judul)
                    <th scope="col" @class(['px-1.5 py-2 align-bottom font-semibold', 'text-right' => in_array($judul, ['No', ...$kanan], true)])>{{ $judul }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>{{ $slot }}</tbody>
    </table>
</div>
