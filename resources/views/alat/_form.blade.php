{{-- Dipakai create dan edit. Butuh: $alat, $aksi (URL), $metode, $batal (URL). --}}
@if ($errors->any())
    <div role="alert" class="mb-6 max-w-form rounded-lg border border-overdue-line bg-overdue-bg px-4 py-3 text-ink">
        Periksa {{ count($errors->keys()) }} isian yang belum benar.
    </div>
@endif

<form method="POST" action="{{ $aksi }}" novalidate class="max-w-form space-y-8 rounded-lg border border-line bg-surface p-6">
    @csrf
    @method($metode)

    <fieldset class="space-y-4">
        <legend class="text-h2 font-semibold">Identitas alat</legend>
        <x-field name="kode" label="Kode" required help="Format: AU-001" :value="$alat->kode" maxlength="20" autocomplete="off" />
        <x-field name="nama" label="Nama" required :value="$alat->nama" maxlength="100" autocomplete="off" />
        <x-field name="tipe" label="Tipe" type="select" required placeholder="Pilih tipe" :options="App\Models\AlatUkur::TIPE" :value="$alat->tipe" />
        <x-field name="merek" label="Merek (opsional)" :value="$alat->merek" maxlength="50" autocomplete="off" />
        <x-field name="rentang_ukur" label="Rentang ukur" required help="Contoh: 0–150 mm" :value="$alat->rentang_ukur" maxlength="50" autocomplete="off" />
    </fieldset>

    <fieldset class="space-y-4">
        <legend class="text-h2 font-semibold">Penempatan</legend>
        <x-field name="lokasi" label="Lokasi" required help="Contoh: Line A, QC Room" :value="$alat->lokasi" maxlength="50" autocomplete="off" />
    </fieldset>

    <fieldset class="space-y-4">
        <legend class="text-h2 font-semibold">Kalibrasi</legend>
        <x-field name="tgl_kalibrasi_terakhir" label="Tanggal kalibrasi terakhir" type="date" required :max="today()->toDateString()" :value="$alat->tgl_kalibrasi_terakhir?->toDateString()" />
        <x-field name="interval_bulan" label="Interval (bulan)" type="number" required help="1–60 bulan. Jatuh tempo dihitung otomatis." min="1" max="60" :value="$alat->interval_bulan" />
        <x-field name="keterangan" label="Keterangan (opsional)" type="textarea" help="Maksimal 500 karakter" :value="$alat->keterangan" maxlength="500" />
    </fieldset>

    <div class="flex items-center gap-4">
        <x-button loading="Menyimpan...">Simpan alat</x-button>
        <x-button variant="link" :href="$batal">Batal</x-button>
    </div>
</form>
