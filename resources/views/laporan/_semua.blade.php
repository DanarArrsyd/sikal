<x-tabel-laporan :kolom="['No.', 'Kode', 'Nama Alat', 'Tipe', 'Rentang Ukur', 'Lokasi', 'Kalibrasi Terakhir', 'Jatuh Tempo', 'Status']">
    @foreach ($isi as $urutan => $alat)
        <tr class="break-inside-avoid">
            <td class="nomor-urut">{{ $urutan + 1 }}</td>
            <th scope="row" class="text-center font-normal whitespace-nowrap tabular-nums">{{ $alat->kode }}</th>
            <td>{{ $alat->nama }}</td>
            <td>{{ $alat->tipe }}</td>
            <td>{{ $alat->rentang_ukur }}</td>
            <td>{{ $alat->lokasi }}</td>
            <td class="text-center whitespace-nowrap tabular-nums">{{ $alat->tgl_kalibrasi_terakhir->translatedFormat('d M Y') }}</td>
            <td class="text-center whitespace-nowrap tabular-nums">{{ $alat->jatuh_tempo->translatedFormat('d M Y') }}</td>
            <td class="text-center font-semibold">{{ $alat->status }}</td>
        </tr>
    @endforeach
</x-tabel-laporan>
