@extends('layouts.app')

@section('title', 'Contoh komponen')
@section('description', 'Katalog komponen untuk pengembangan. Hanya tersedia saat APP_ENV=local dan tidak mengubah data.')

@section('content')
    <div class="space-y-8">
        <section aria-labelledby="judul-navigasi" class="rounded-lg border border-line bg-surface p-6">
            <h2 id="judul-navigasi" class="text-h2 font-semibold">Menu sidebar</h2>
            <p class="mt-1 text-help text-muted">Menu aktif berlatar biru di atas navy.</p>
            <nav aria-label="Contoh menu" data-navy class="mt-4 flex max-w-sidebar flex-col gap-1 rounded-lg bg-sidebar p-3">
                <x-nav-link href="#judul-navigasi" icon="dashboard" :active="true">Dashboard</x-nav-link>
                <x-nav-link href="#judul-tombol" icon="alat">Alat ukur</x-nav-link>
                <x-nav-link href="#judul-badge" icon="laporan">Laporan</x-nav-link>
            </nav>
        </section>

        <section aria-labelledby="judul-tombol" class="rounded-lg border border-line bg-surface p-6">
            <h2 id="judul-tombol" class="text-h2 font-semibold">Tombol</h2>
            <p class="mt-1 text-help text-muted">Tombol utama menonaktifkan diri dan berganti label saat form dikirim.</p>
            <form method="POST" action="{{ url('/contoh-komponen') }}" class="mt-4 flex flex-wrap items-center gap-4">
                @csrf
                <x-button loading="Menyimpan...">Simpan alat</x-button>
                <x-button variant="secondary" type="button">Ubah</x-button>
                <x-button variant="danger" type="button" data-dialog="dialog-hapus">Hapus</x-button>
                <x-button variant="link" href="#judul-tombol">Batal</x-button>
            </form>
        </section>

        <section aria-labelledby="judul-badge" class="rounded-lg border border-line bg-surface p-6">
            <h2 id="judul-badge" class="text-h2 font-semibold">Badge status</h2>
            <div class="mt-4 flex gap-3">
                <x-status-badge status="Overdue" />
                <x-status-badge status="Segera" />
                <x-status-badge status="Aman" />
            </div>
        </section>

        <section aria-labelledby="judul-form" class="rounded-lg border border-line bg-surface p-6">
            <h2 id="judul-form" class="text-h2 font-semibold">Field form</h2>
            <div class="mt-4 max-w-form space-y-4">
                <x-field name="kode" label="Kode" required help="Format: AU-001" />
                <x-field name="kode_salah" label="Kode (contoh error)" required help="Format: AU-001" value="AU-004" />
                <x-field name="tipe" label="Tipe" type="select" required placeholder="Pilih tipe"
                    :options="['Jangka Sorong', 'Mikrometer', 'Dial Gauge', 'Height Gauge', 'Pin Gauge', 'Lainnya']" />
                <x-field name="tgl_kalibrasi_terakhir" label="Tanggal kalibrasi terakhir" type="date" required
                    :max="today()->toDateString()" />
                <x-field name="keterangan" label="Keterangan" type="textarea" help="Opsional, maksimal 500 karakter." />
            </div>
        </section>

        <section aria-labelledby="judul-dialog" class="rounded-lg border border-line bg-surface p-6">
            <h2 id="judul-dialog" class="text-h2 font-semibold">Dialog konfirmasi</h2>
            <p class="mt-1 text-help text-muted">Fokus awal pada Batal. Esc menutup dialog.</p>
            <div class="mt-4 flex gap-4">
                <x-button variant="secondary" type="button" data-dialog="dialog-hapus">Buka dialog hapus</x-button>
                <x-button variant="secondary" type="button" data-dialog="dialog-tandai">Buka dialog tandai</x-button>
            </div>
        </section>

        <section aria-labelledby="judul-kosong" class="space-y-4">
            <h2 id="judul-kosong" class="text-h2 font-semibold">Keadaan kosong</h2>
            <x-empty-state title="Belum ada alat ukur.">
                Tambahkan alat pertama untuk mulai memantau kalibrasi.
                <x-slot:action>
                    <x-button variant="secondary" href="#judul-form">Tambah alat</x-button>
                </x-slot:action>
            </x-empty-state>
            <x-empty-state title="Tidak ada alat dengan kata kunci 'xyz'.">
                <x-slot:action>
                    <x-button variant="link" href="#judul-kosong">Reset filter</x-button>
                </x-slot:action>
            </x-empty-state>
        </section>
    </div>

    <x-confirm-dialog id="dialog-hapus" title="Hapus alat" confirm="Hapus" variant="danger"
        :action="url('/contoh-komponen')" method="DELETE">
        Hapus AU-004 Mikrometer 0–25 mm? Data tidak bisa dikembalikan.
    </x-confirm-dialog>

    <x-confirm-dialog id="dialog-tandai" title="Tandai sudah dikalibrasi" confirm="Tandai"
        :action="url('/contoh-komponen')" method="PATCH">
        Tandai AU-004 sudah dikalibrasi hari ini, 17 Des 2026? Jatuh tempo berikutnya: 17 Jun 2027.
    </x-confirm-dialog>
@endsection
