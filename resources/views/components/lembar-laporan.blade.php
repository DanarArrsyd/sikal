@props(['judul', 'nomor', 'info', 'halaman', 'total'])

{{-- Satu lembar A4 bergaya formulir mutu: kop berbingkai, data singkat, isi, dan tanda tangan di lembar terakhir (DESIGN 6.7). --}}
<article class="lembar-laporan" aria-label="Laporan halaman {{ $halaman }}">
    {{-- Di HP lembarnya digeser, bukan dilipat, supaya bentuknya sama dengan hasil cetak. --}}
    <div class="min-w-160 p-px print:min-w-0">
        <table class="w-full [&_td]:border [&_td]:border-ink">
            <tr>
                <td class="w-1/4 px-3 py-2.5">
                    <div class="flex items-center justify-center gap-2.5"><x-logo class="size-10" /><span class="text-h2 font-semibold">SIKAL</span></div>
                </td>
                <td class="px-3 py-2.5 text-center"><h2 class="text-pengantar leading-5.5 font-semibold text-balance">{{ $judul }}</h2></td>
                <td class="w-1/3 px-3 py-2.5">
                    <dl class="grid grid-cols-[auto_1fr] gap-x-3 gap-y-0.5 whitespace-nowrap tabular-nums">
                        <dt>No. Dokumen</dt><dd>: {{ $nomor }}</dd>
                        <dt>Tanggal</dt><dd>: {{ today()->translatedFormat('d M Y') }}</dd>
                        <dt>Halaman</dt><dd>: {{ $halaman }} dari {{ $total }}</dd>
                    </dl>
                </td>
            </tr>
        </table>

        <x-data-laporan :data="$info" class="my-3 px-1" />

        {{ $slot }}

        @if ($halaman === $total)
            {{-- Nama sengaja kosong: diisi tangan setelah dicetak. --}}
            @php($penanda = ['Dibuat oleh' => 'Admin QC', 'Diperiksa oleh' => 'Supervisor QC', 'Disetujui oleh' => 'Direktur'])
            <table class="mt-6 w-full table-fixed break-inside-avoid text-center [&_td]:border [&_td]:border-line-strong [&_td]:px-2 [&_td]:py-1.5">
                <tr>@foreach ($penanda as $peran => $jabatan)<td>{{ $peran }}</td>@endforeach</tr>
                <tr aria-hidden="true">@foreach ($penanda as $peran)<td class="h-18"></td>@endforeach</tr>
                <tr>@foreach ($penanda as $jabatan)<td class="font-semibold">{{ $jabatan }}</td>@endforeach</tr>
                <tr>@foreach ($penanda as $jabatan)<td class="text-left">Nama:<br>Tanggal:</td>@endforeach</tr>
            </table>
        @endif
    </div>
</article>
