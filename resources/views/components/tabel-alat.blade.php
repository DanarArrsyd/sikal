@props(['daftar', 'tandai' => false])

{{-- tandai: tampilkan tombol Tandai di tiap baris (dashboard). --}}
{{-- Border di pembungkus luar, supaya isi yang digeser tidak mengintip di tepi kolom nama. --}}
<div class="overflow-hidden rounded-lg border border-line bg-surface">
    <div class="overflow-x-auto">
        {{-- Garis baris dipasang di sel: border milik tr tertutup kolom sticky. --}}
        <table class="w-full border-separate border-spacing-0 text-left whitespace-nowrap">
            <thead class="bg-canvas text-label">
                <tr>
                    {{-- Kolom nama menempel di kiri saat tabel digeser di layar sempit. --}}
                    <th scope="col" class="sticky left-0 bg-canvas px-4 py-3 font-medium">Nama alat</th>
                    <th scope="col" class="px-4 py-3 font-medium">Lokasi</th>
                    <th scope="col" class="px-4 py-3 font-medium">Status</th>
                    <th scope="col" class="px-4 py-3 text-right font-medium">Jatuh tempo</th>
                    <th scope="col" class="px-4 py-3 font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="[&>tr>*]:border-t [&>tr>*]:border-line">
                @foreach ($daftar as $alat)
                    <tr class="group hover:bg-row-hover">
                        <th scope="row" class="sticky left-0 bg-surface px-4 py-2.5 font-medium group-hover:bg-row-hover">
                            {{ $alat->nama }}
                            <span class="block text-help font-normal text-muted tabular-nums">{{ $alat->kode }} · {{ $alat->rentang_ukur }}</span>
                        </th>
                        <td class="px-4 py-2.5">{{ $alat->lokasi }}</td>
                        <td class="px-4 py-2.5"><x-status-badge :status="$alat->status" /></td>
                        <td class="px-4 py-2.5 text-right tabular-nums">
                            {{ $alat->jatuh_tempo->translatedFormat('d M Y') }}
                            <x-sisa-hari :hari="$alat->sisa_hari" class="block text-help" />
                        </td>
                        <td class="px-4 py-2.5">
                            <div class="flex items-center gap-1">
                                @if ($tandai)
                                    <x-tandai-dikalibrasi :alat="$alat" variant="secondary" teks="Tandai" class="mr-2" aria-label="Tandai sudah dikalibrasi: {{ $alat->kode }}" />
                                @endif
                                <x-icon-button icon="mata" tip="Lihat" label="Lihat {{ $alat->kode }}" :href="route('alat.show', $alat)" />
                                <x-icon-button icon="pensil" tip="Ubah" label="Ubah {{ $alat->kode }}" :href="route('alat.edit', $alat)" />
                                @if (Route::has('label'))
                                    <x-icon-button icon="qr" tip="Label QR" label="Cetak label QR {{ $alat->kode }}" :href="route('label', ['alat' => [$alat->id]])" />
                                @endif
                                {{-- Diberi jarak supaya tidak salah klik. --}}
                                <x-hapus-alat :alat="$alat" ikon class="ml-3" />
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
