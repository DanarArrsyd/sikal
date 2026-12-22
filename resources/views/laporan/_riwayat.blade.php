@foreach ($isi as ['alat' => $alat, 'lanjutan' => $lanjutan, 'baris' => $baris])
    <section class="mt-5">
        <h3 class="mb-1.5"><span class="font-semibold">{{ $alat->kode }} {{ $alat->nama }}{{ $lanjutan ? ' (lanjutan)' : '' }}</span> <span class="text-muted print:text-ink">{{ $alat->rentang_ukur }}, {{ $alat->lokasi }}, interval {{ $alat->interval_bulan }} bulan, {{ $alat->status }}</span></h3>
        @if ($baris->isEmpty())
            <p class="border-y border-line px-1.5 py-1.5">Tidak ada kalibrasi di periode ini.</p>
        @else
            <x-tabel-laporan :kolom="['No', 'Tanggal', 'Dikerjakan oleh', 'No. sertifikat', 'Jatuh tempo berikutnya']">
                @foreach ($baris as $urutan => $catatan)
                    <tr class="break-inside-avoid border-b border-line">
                        <td class="nomor-urut">{{ $urutan + 1 }}</td>
                        <th scope="row" class="w-1/5 font-medium whitespace-nowrap tabular-nums">{{ $catatan->tanggal->translatedFormat('d M Y') }}</th>
                        <td class="w-3/10">{{ $catatan->pelaksana ?? 'Tidak tercatat' }}</td>
                        <td class="w-1/4">{{ $catatan->nomor_sertifikat ?? 'Tidak diisi' }}</td>
                        <td class="whitespace-nowrap tabular-nums">{{ $catatan->jatuh_tempo->translatedFormat('d M Y') }}</td>
                    </tr>
                @endforeach
            </x-tabel-laporan>
        @endif
    </section>
@endforeach
