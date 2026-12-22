<x-tabel-laporan class="mt-6" :kolom="['No', 'Kode', 'Nama alat', 'Lokasi', 'Kalibrasi terakhir', 'Jatuh tempo', 'Status', 'Keterangan']" :kanan="['Kalibrasi terakhir', 'Jatuh tempo']">
    @foreach ($isi as $urutan => $alat)
        <tr class="break-inside-avoid border-b border-line">
            <td class="nomor-urut">{{ $urutan + 1 }}</td>
            <th scope="row" class="font-medium whitespace-nowrap tabular-nums">{{ $alat->kode }}</th>
            <td>{{ $alat->nama }}</td>
            <td>{{ $alat->lokasi }}</td>
            <td class="text-right whitespace-nowrap tabular-nums">{{ $alat->tgl_kalibrasi_terakhir->translatedFormat('d M Y') }}</td>
            <td class="text-right whitespace-nowrap tabular-nums">{{ $alat->jatuh_tempo->translatedFormat('d M Y') }}</td>
            <td class="font-semibold">{{ $alat->status }}</td>
            <td class="whitespace-nowrap"><x-sisa-hari :hari="$alat->sisa_hari" /></td>
        </tr>
    @endforeach
</x-tabel-laporan>
