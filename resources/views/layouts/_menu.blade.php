{{-- Isi sidebar, dipakai versi tetap (desktop) dan versi dialog (layar sempit). --}}
@php
    $menu = [
        ['label' => 'Dashboard', 'ikon' => 'dashboard', 'route' => 'dashboard', 'aktif' => ['dashboard']],
        ['label' => 'Alat ukur', 'ikon' => 'alat', 'route' => 'alat.index', 'aktif' => ['alat.*', 'label']],
        ['label' => 'Laporan', 'ikon' => 'laporan', 'route' => 'laporan', 'aktif' => ['laporan']],
    ];
@endphp

<nav aria-label="Menu utama" class="flex flex-col gap-1">
    @foreach ($menu as $item)
        <x-nav-link :href="route($item['route'])" :icon="$item['ikon']" :active="request()->routeIs(...$item['aktif'])">{{ $item['label'] }}</x-nav-link>
    @endforeach
</nav>

@auth
    <div class="mt-auto border-t border-line pt-3">
        <p class="truncate px-2.5 pb-1 font-medium kecil:sr-only">{{ auth()->user()->name }}</p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" data-tip-kecil="Keluar" class="flex h-10 w-full items-center gap-3 rounded-md px-2.5 text-muted transition-colors duration-150 hover:bg-canvas hover:text-ink">
                <x-icon name="keluar" /><span class="kecil:sr-only">Keluar</span>
            </button>
        </form>
    </div>
@endauth
