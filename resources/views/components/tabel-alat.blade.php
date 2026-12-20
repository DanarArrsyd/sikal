@props(['daftar', 'aksi' => 'kelola'])

{{-- aksi: "kelola" (Lihat, Ubah) untuk daftar alat, "tandai" untuk dashboard. --}}
{{-- Border di pembungkus luar, supaya isi yang digeser tidak mengintip di tepi kolom kode. --}}
<div class="overflow-hidden rounded-lg border border-line bg-surface">
    <div class="overflow-x-auto">
        {{-- Garis baris dipasang di sel: border milik tr tertutup kolom sticky. --}}
        <table class="w-full border-separate border-spacing-0 text-left whitespace-nowrap">
            <thead class="bg-canvas text-label">
                <tr>
                    {{-- Kolom kode menempel di kiri saat tabel digeser di layar sempit. --}}
                    <th scope="col" class="sticky left-0 bg-canvas px-4 py-3 font-medium">Kode</th>
                    <th scope="col" class="px-4 py-3 font-medium">Nama alat</th>
                    <th scope="col" class="px-4 py-3 font-medium">Lokasi</th>
                    <th scope="col" class="px-4 py-3 text-right font-medium">Jatuh tempo</th>
                    <th scope="col" class="px-4 py-3 text-right font-medium">Sisa hari</th>
                    <th scope="col" class="px-4 py-3 font-medium">Status</th>
                    <th scope="col" class="px-4 py-3 font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="[&>tr>*]:border-t [&>tr>*]:border-line">
                @foreach ($daftar as $alat)
                    <tr class="group hover:bg-row-hover">
                        <th scope="row" class="sticky left-0 bg-surface px-4 py-3 font-medium tabular-nums group-hover:bg-row-hover">
                            @if ($aksi === 'tandai')
                                {{-- py-1 memperbesar area klik (minimal 24 px) tanpa mengubah tinggi baris. --}}
                                <a href="{{ route('alat.show', $alat) }}" class="-my-1 inline-block py-1 text-primary underline-offset-4 hover:underline">{{ $alat->kode }}</a>
                            @else
                                {{ $alat->kode }}
                            @endif
                        </th>
                        <td class="px-4 py-3">
                            {{ $alat->nama }}
                            <span class="block text-help text-muted">{{ $alat->tipe }} · {{ $alat->rentang_ukur }}</span>
                        </td>
                        <td class="px-4 py-3">{{ $alat->lokasi }}</td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ $alat->jatuh_tempo->translatedFormat('d M Y') }}</td>
                        <td class="px-4 py-3 text-right"><x-sisa-hari :hari="$alat->sisa_hari" /></td>
                        <td class="px-4 py-3"><x-status-badge :status="$alat->status" /></td>
                        <td class="px-4 py-3">
                            @if ($aksi === 'tandai')
                                <x-tandai-dikalibrasi :alat="$alat" variant="secondary" aria-label="Tandai sudah dikalibrasi: {{ $alat->kode }}" />
                            @else
                                <div class="flex gap-4">
                                    <x-button variant="link" :href="route('alat.show', $alat)" aria-label="Lihat {{ $alat->kode }}">Lihat</x-button>
                                    <x-button variant="link" :href="route('alat.edit', $alat)" aria-label="Ubah {{ $alat->kode }}">Ubah</x-button>
                                </div>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
