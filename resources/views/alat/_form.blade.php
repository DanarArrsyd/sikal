{{-- Dipakai create dan edit. Butuh: $alat, $aksi (URL), $metode, $batal (URL). --}}
@if ($errors->any())
    <div role="alert" class="mb-6 rounded-lg border border-overdue-line bg-overdue-bg px-4 py-3 text-ink">
        Periksa {{ count($errors->keys()) }} isian yang belum benar.
    </div>
@endif

<form method="POST" action="{{ $aksi }}" novalidate>
    @csrf
    @method($metode)

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-lg border border-line bg-surface p-6 lg:col-span-2">
            <fieldset class="grid min-w-0 gap-4 sm:grid-cols-2">
                <legend class="mb-4 text-h2 font-semibold">Identitas alat</legend>
                <x-field name="kode" label="Kode" required help="Format: AU-001" :value="$alat->kode" maxlength="20" autocomplete="off" />
                <x-field name="nama" label="Nama" required :value="$alat->nama" maxlength="100" autocomplete="off" />
                <x-field name="tipe" label="Tipe" type="select" required placeholder="Pilih tipe" :options="App\Models\AlatUkur::TIPE" :value="$alat->tipe" />
                <x-field name="merek" label="Merek (opsional)" :value="$alat->merek" maxlength="50" autocomplete="off" />
                <x-field name="rentang_ukur" label="Rentang ukur" required help="Contoh: 0–150 mm" :value="$alat->rentang_ukur" maxlength="50" autocomplete="off" />
                <x-field name="lokasi" label="Lokasi" required help="Contoh: Line A, QC Room" :value="$alat->lokasi" maxlength="50" autocomplete="off" />
                <x-field name="keterangan" label="Keterangan (opsional)" type="textarea" help="Maksimal 500 karakter" :value="$alat->keterangan" maxlength="500" class="sm:col-span-2" />
            </fieldset>
        </div>

        <div class="rounded-lg border border-line bg-surface p-6">
            <fieldset class="grid min-w-0 gap-4">
                <legend class="mb-4 text-h2 font-semibold">Kalibrasi</legend>
                @if ($alat->exists)
                    <div>
                        <p class="text-label font-medium">Kalibrasi terakhir</p>
                        <p class="mt-1 tabular-nums">{{ $alat->tgl_kalibrasi_terakhir->translatedFormat('d M Y') }}</p>
                        <p class="mt-1 text-help text-muted">Diubah lewat riwayat kalibrasi di halaman detail</p>
                    </div>
                @else
                    <x-field name="tgl_kalibrasi_terakhir" label="Tanggal kalibrasi terakhir" type="date" required :max="today()->toDateString()" />
                @endif
                <x-field name="interval_bulan" label="Interval (bulan)" type="number" required help="1–60 bulan" min="1" max="60" :value="$alat->interval_bulan" />
                <p class="rounded-md bg-primary-soft px-3 py-2.5">Jatuh tempo dan status dihitung otomatis setelah disimpan.</p>
            </fieldset>
        </div>
    </div>

    <div class="mt-6 flex items-center justify-end gap-6">
        <x-button variant="link" :href="$batal">Batal</x-button>
        <x-button loading="Menyimpan...">Simpan alat</x-button>
    </div>
</form>
