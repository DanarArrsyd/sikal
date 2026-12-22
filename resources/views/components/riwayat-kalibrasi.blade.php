@props(['alat'])

<section aria-labelledby="judul-riwayat" {{ $attributes->class('overflow-hidden rounded-lg border border-line bg-surface') }}>
    <div class="flex flex-wrap items-center justify-between gap-x-4 px-6 py-3">
        <h2 id="judul-riwayat" class="text-h2 font-semibold">Riwayat kalibrasi ({{ $alat->riwayat->count() }})</h2>
        <x-button variant="link" :href="route('laporan', ['jenis' => 'riwayat', 'alat' => [$alat->id]])"><x-icon name="cetak" />Cetak riwayat</x-button>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="border-y border-line bg-table-head text-label whitespace-nowrap">
                <tr>
                    <th scope="col" class="px-6 py-3 font-medium">Tanggal</th>
                    <th scope="col" class="px-4 py-3 font-medium">Dikerjakan oleh</th>
                    <th scope="col" class="px-4 py-3 font-medium">No. sertifikat</th>
                    <th scope="col" class="px-4 py-3 font-medium">Jatuh tempo berikutnya</th>
                    <th scope="col" class="px-4 py-3 font-medium">Catatan</th>
                    <th scope="col" class="w-px px-4 py-3 font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @foreach ($alat->riwayat as $catatan)
                    @php($tanggal = $catatan->tanggal->translatedFormat('d M Y'))
                    <tr class="hover:bg-row-hover">
                        <th scope="row" class="px-6 py-2.5 font-medium whitespace-nowrap tabular-nums">{{ $tanggal }}</th>
                        <td @class(['min-w-40 px-4 py-2.5', 'text-muted' => ! $catatan->pelaksana])>{{ $catatan->pelaksana ?? 'Tidak tercatat' }}</td>
                        <td @class(['px-4 py-2.5 whitespace-nowrap', 'text-muted' => ! $catatan->nomor_sertifikat])>{{ $catatan->nomor_sertifikat ?? 'Tidak diisi' }}</td>
                        <td class="px-4 py-2.5 whitespace-nowrap tabular-nums">{{ $catatan->jatuh_tempo->translatedFormat('d M Y') }}</td>
                        <td @class(['min-w-48 px-4 py-2.5 break-words whitespace-pre-line', 'text-muted' => ! $catatan->catatan])>{{ $catatan->catatan ?? 'Tidak diisi' }}</td>
                        <td class="px-4 py-2.5">
                            <div class="flex items-center gap-1">
                                <x-icon-button icon="pensil" tip="Ubah" label="Ubah catatan {{ $tanggal }}" :href="route('alat.kalibrasi.edit', [$alat, $catatan])" />
                                @if ($alat->riwayat->count() > 1)
                                    <x-icon-button icon="sampah" tip="Hapus" label="Hapus catatan {{ $tanggal }}" bahaya data-dialog="dialog-catatan-{{ $catatan->id }}" class="ml-3" />
                                    <x-confirm-dialog id="dialog-catatan-{{ $catatan->id }}" title="Hapus catatan kalibrasi" confirm="Hapus" variant="danger" :action="route('alat.kalibrasi.destroy', [$alat, $catatan])" method="DELETE">
                                        Hapus kalibrasi {{ $alat->kode }} tanggal {{ $tanggal }}? Data tidak bisa dikembalikan, dan jatuh tempo alat dihitung ulang.
                                    </x-confirm-dialog>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
