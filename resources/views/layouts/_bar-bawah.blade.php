{{-- Navigasi layar kecil (di bawah 1024 px). Di atas itu sidebar yang dipakai. --}}
@php
    $tautan = fn (string $route, string $aktif, string $ikon, string $teks) => compact('route', 'aktif', 'ikon', 'teks');
    $kiri = [$tautan('dashboard', 'dashboard', 'dashboard', 'Dashboard'), $tautan('alat.index', 'alat.*', 'alat', 'Alat ukur')];
    $kanan = [$tautan('laporan', 'laporan', 'laporan', 'Laporan')];
    $kelas = 'flex h-16 flex-col items-center justify-center gap-1 rounded-md text-bar font-medium -outline-offset-2';
@endphp

<nav aria-label="Menu bawah" class="bar-bawah fixed inset-x-0 bottom-0 z-10 grid border-t border-line bg-surface px-1 lg:hidden print:hidden">
    @foreach ($kiri as $item)
        <a href="{{ route($item['route']) }}" @if (request()->routeIs($item['aktif'])) aria-current="page" @endif @class([$kelas, request()->routeIs($item['aktif']) ? 'text-primary' : 'text-muted'])><x-icon :name="$item['ikon']" class="size-6" />{{ $item['teks'] }}</a>
    @endforeach

    {{-- Kamera langsung diblokir browser di alamat http, jadi dipakai kamera bawaan HP lewat input file (ADR-010). --}}
    <div class="relative flex h-16 items-end justify-center pb-2.5">
        <input type="file" id="scan-qr" accept="image/*" capture="environment" data-scan class="peer sr-only">
        <label for="scan-qr" class="scan-tombol text-bar font-semibold text-primary">
            <span class="scan-lingkaran"><x-icon name="qr" class="size-9" /></span>
            <span data-scan-teks>Scan QR</span>
        </label>
    </div>

    @foreach ($kanan as $item)
        <a href="{{ route($item['route']) }}" @if (request()->routeIs($item['aktif'])) aria-current="page" @endif @class([$kelas, request()->routeIs($item['aktif']) ? 'text-primary' : 'text-muted'])><x-icon :name="$item['ikon']" class="size-6" />{{ $item['teks'] }}</a>
    @endforeach

    <button type="button" data-dialog="menu-bawah" aria-haspopup="dialog" class="{{ $kelas }} text-muted"><x-icon name="menu" class="size-6" />Menu</button>
</nav>

<dialog id="menu-bawah" aria-label="Menu" data-tutup-luar class="lembar-bawah lg:hidden">
    <div class="flex items-center justify-between pb-2">
        <p class="truncate font-semibold">{{ auth()->user()->name }}</p>
        <form method="dialog"><button class="inline-flex h-11 items-center gap-2 rounded-md px-3 font-medium text-primary"><x-icon name="tutup" />Tutup</button></form>
    </div>
    <ul class="divide-y divide-line border-t border-line">
        <li><a href="{{ route('alat.create') }}" class="flex h-12 items-center gap-3 rounded-md px-2"><x-icon name="tambah" />Tambah alat</a></li>
        <li><a href="{{ route('label') }}" class="flex h-12 items-center gap-3 rounded-md px-2"><x-icon name="qr" />Cetak semua label</a></li>
        <li>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex h-12 w-full items-center gap-3 rounded-md px-2"><x-icon name="keluar" />Keluar</button>
            </form>
        </li>
    </ul>
</dialog>

<dialog id="scan-gagal" aria-labelledby="scan-gagal-judul" class="m-auto w-[calc(100%-2rem)] max-w-md rounded-lg border border-line bg-surface p-6 text-ink shadow-dialog">
    <h2 id="scan-gagal-judul" data-scan-judul class="text-h2 font-semibold"></h2>
    <p data-scan-pesan class="mt-2 text-muted"></p>
    <div class="mt-6 flex items-center justify-end gap-4">
        <form method="dialog"><x-button variant="link">Tutup</x-button></form>
        <x-button type="button" data-scan-ulang autofocus>Foto ulang</x-button>
    </div>
</dialog>
