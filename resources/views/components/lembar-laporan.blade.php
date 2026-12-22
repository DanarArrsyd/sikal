@props(['judul', 'ringkasan', 'nomor', 'halaman', 'total'])

{{-- Satu lembar A4: kop, judul, isi, tanda tangan di lembar terakhir, dan nomor halaman (DESIGN 6.7). --}}
<article class="lembar-laporan" aria-label="Laporan halaman {{ $halaman }}">
    <div class="flex flex-wrap items-start justify-between gap-4 border-b-2 border-ink pb-3">
        <div class="flex items-center gap-3">
            <x-logo class="size-11" />
            <div>
                <p class="text-h2 font-semibold">SIKAL</p>
                <p>Sistem Informasi Kontrol Kalibrasi Alat Ukur</p>
            </div>
        </div>
        <dl class="grid grid-cols-[auto_auto] gap-x-3 gap-y-1 pt-1 tabular-nums">
            <dt>Nomor</dt><dd class="font-medium">{{ $nomor }}</dd>
            <dt>Tanggal</dt><dd class="font-medium">{{ today()->translatedFormat('d M Y') }}</dd>
        </dl>
    </div>

    <h2 class="mt-6 text-center text-h2 font-semibold">{{ $judul }}</h2>
    <p class="mt-1 text-center text-body">{{ $ringkasan }}</p>

    {{ $slot }}

    @if ($halaman === $total)
        {{-- Nama sengaja kosong: diisi tangan setelah dicetak. --}}
        <div class="mt-8 grid break-inside-avoid grid-cols-3 gap-4 text-center sm:gap-8">
            @foreach (['Dibuat oleh' => 'Admin QC', 'Diperiksa oleh' => 'Supervisor QC', 'Disetujui oleh' => 'Direktur'] as $peran => $jabatan)
                <div>
                    <p>{{ $peran }}</p>
                    <p class="font-medium">{{ $jabatan }}</p>
                    <p class="mt-14 border-t border-ink pt-1">Nama dan tanggal</p>
                </div>
            @endforeach
        </div>
    @endif

    <p class="mt-auto flex justify-between pt-3 text-muted tabular-nums print:text-ink"><span>{{ $nomor }}</span><span>Halaman {{ $halaman }} dari {{ $total }}</span></p>
</article>
