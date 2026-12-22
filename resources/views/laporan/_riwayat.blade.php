@foreach ($isi as ['alat' => $alat, 'lanjutan' => $lanjutan, 'baris' => $baris])
    <section @class(['mt-4' => ! $loop->first])>
        <div class="border border-b-0 border-line-strong px-2 py-1.5">
            <h3 class="mb-1 text-label font-semibold">{{ $alat->kode }} {{ $alat->nama }}{{ $lanjutan ? ' (lanjutan)' : '' }}</h3>
            <x-data-laporan :data="['Rentang ukur' => $alat->rentang_ukur, 'Interval' => $alat->interval_bulan.' bulan', 'Lokasi' => $alat->lokasi, 'Status' => $alat->status]" />
        </div>
        @if ($baris->isEmpty())
            <p class="border border-line-strong px-2 py-1.5">Tidak ada kalibrasi di periode ini.</p>
        @else
            <x-tabel-laporan class="table-fixed" :kolom="['No.', 'Tanggal Kalibrasi', 'Pelaksana', 'No. Sertifikat', 'Jatuh Tempo Berikutnya']">
                @foreach ($baris as $urutan => $catatan)
                    <tr class="break-inside-avoid">
                        <td class="nomor-urut">{{ $urutan + 1 }}</td>
                        <th scope="row" class="text-center font-normal tabular-nums">{{ $catatan->tanggal->translatedFormat('d M Y') }}</th>
                        <td>{{ $catatan->pelaksana ?? '-' }}</td>
                        <td>{{ $catatan->nomor_sertifikat ?? '-' }}</td>
                        <td class="text-center tabular-nums">{{ $catatan->jatuh_tempo->translatedFormat('d M Y') }}</td>
                    </tr>
                @endforeach
            </x-tabel-laporan>
        @endif
    </section>
@endforeach
