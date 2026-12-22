{{-- Pilihan jenis dan filternya. Tidak ikut tercetak. --}}
<div class="mb-6 space-y-4 print:hidden">
    <nav aria-label="Jenis laporan" class="flex flex-col rounded-md border border-line-strong bg-surface p-0.5 sm:w-fit sm:flex-row">
        @foreach (App\Http\Controllers\LaporanController::JENIS as $kunci => $nama)
            <a
                href="{{ route('laporan', $loop->first ? [] : ['jenis' => $kunci]) }}"
                @if ($jenis === $kunci) aria-current="page" @endif
                @class([
                    'flex h-9 items-center rounded-sm px-4 whitespace-nowrap transition-colors duration-150 sm:h-7.5',
                    'bg-primary font-medium text-surface' => $jenis === $kunci,
                    'text-ink hover:bg-primary-soft' => $jenis !== $kunci,
                ])
            >{{ $nama }}</a>
        @endforeach
    </nav>

    @if ($jenis !== 'kalibrasi')
        <form method="GET" action="{{ route('laporan') }}" class="flex flex-wrap items-start gap-4">
            <input type="hidden" name="jenis" value="{{ $jenis }}">
            @if ($jenis === 'riwayat')
                <x-pilih-alat :pilihan="$pilihanAlat" :dipilih="$dipilih" class="w-full sm:w-80" />
                <x-field name="dari" label="Dari tanggal" type="date" :value="$dari?->toDateString()" class="w-full sm:w-44" />
                <x-field name="sampai" label="Sampai tanggal" type="date" :value="$sampai?->toDateString()" class="w-full sm:w-44" />
                <div class="flex items-center gap-4 sm:mt-6">
                    <x-button variant="secondary">Tampilkan</x-button>
                    @if ($adaFilter)
                        <x-button variant="link" :href="route('laporan', ['jenis' => $jenis])">Reset</x-button>
                    @endif
                </div>
            @else
                <x-field name="status" label="Status" type="select" placeholder="Semua status" :options="App\Models\AlatUkur::STATUS" :value="$status" data-langsung class="w-full sm:w-44" />
                <x-field name="tipe" label="Tipe" type="select" placeholder="Semua tipe" :options="App\Models\AlatUkur::TIPE" :value="$tipe" data-langsung class="w-full sm:w-44" />
                <div class="flex items-center gap-4 sm:mt-6">
                    <noscript><x-button variant="secondary">Tampilkan</x-button></noscript>
                    @if ($adaFilter)
                        <x-button variant="link" :href="route('laporan', ['jenis' => $jenis])" class="h-9">Reset</x-button>
                    @endif
                </div>
            @endif
        </form>
    @endif
</div>
