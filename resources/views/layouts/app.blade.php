@php
    // Menu hanya tampil bila route-nya sudah ada, supaya tidak ada link mati
    // selama fitur Dashboard, Alat Ukur, dan Laporan belum dibuat.
    $menu = [
        ['label' => 'Dashboard', 'route' => 'dashboard', 'aktif' => 'dashboard'],
        ['label' => 'Alat Ukur', 'route' => 'alat.index', 'aktif' => 'alat.*'],
        ['label' => 'Laporan', 'route' => 'laporan', 'aktif' => 'laporan'],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@hasSection('title')@yield('title') · @endif{{ config('app.name') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <header class="border-b border-line bg-surface print:hidden">
            <div class="mx-auto flex max-w-content flex-wrap items-center gap-x-8 px-6">
                @if (Route::has('dashboard'))
                    <a href="{{ route('dashboard') }}" class="py-4 text-body font-semibold text-ink">SIKAL</a>
                @else
                    <span class="py-4 text-body font-semibold text-ink">SIKAL</span>
                @endif

                <nav aria-label="Menu utama" class="flex gap-6">
                    @foreach ($menu as $item)
                        @if (Route::has($item['route']))
                            <x-nav-link :href="route($item['route'])" :active="request()->routeIs($item['aktif'])">
                                {{ $item['label'] }}
                            </x-nav-link>
                        @endif
                    @endforeach
                </nav>

                @auth
                    <div class="ml-auto flex items-center gap-4 py-4">
                        <span class="text-body text-muted">{{ auth()->user()->name }}</span>
                        @if (Route::has('logout'))
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-button variant="link">Keluar</x-button>
                            </form>
                        @endif
                    </div>
                @endauth
            </div>
        </header>

        <main class="mx-auto max-w-content px-6 py-8 print:max-w-none print:p-0">
            <x-flash />

            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h1 class="text-h1 font-semibold text-ink">@yield('title')</h1>
                    @hasSection('description')
                        <p class="mt-1 text-body text-muted">@yield('description')</p>
                    @endif
                </div>
                @hasSection('actions')
                    <div class="flex items-center gap-3">@yield('actions')</div>
                @endif
            </div>

            <div class="mt-8">
                @yield('content')
            </div>
        </main>
    </body>
</html>
