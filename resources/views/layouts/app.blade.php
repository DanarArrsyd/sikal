<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('layouts._kepala')
        {{-- Harus inline di head: kalau menunggu app.js, sidebar sempat tampil lebar lalu mengecil di setiap halaman. --}}
        <script>
            try { if (localStorage.getItem('sikal-sidebar') === 'kecil') document.documentElement.dataset.sidebar = 'kecil' } catch {}
        </script>
    </head>
    <body class="lg:flex print:block">
        <aside id="sidebar" data-sidebar-tetap data-navy class="sticky top-0 hidden h-dvh w-sidebar shrink-0 flex-col bg-sidebar px-3 py-4 lg:flex kecil:w-16 print:hidden">
            <a href="{{ route('dashboard') }}" class="mb-5 flex items-center gap-3 rounded-md px-1 text-h2 font-semibold text-surface">
                <x-logo terbalik class="size-8" /><span class="kecil:sr-only">SIKAL</span>
            </a>

            @include('layouts._menu')

            <button type="button" data-lipat aria-controls="sidebar" aria-expanded="true" data-tip-kecil="Lebarkan menu" class="mt-1 flex h-10 w-full items-center gap-3 rounded-md px-2.5 text-sidebar-ink transition-colors duration-150 hover:bg-sidebar-hover hover:text-surface">
                <x-icon name="panel" /><span data-lipat-teks class="kecil:sr-only">Kecilkan menu</span>
            </button>
        </aside>

        <header data-navy class="bg-sidebar px-6 py-2 lg:hidden print:hidden">
            <a href="{{ route('dashboard') }}" class="inline-flex h-11 items-center gap-3 rounded-md text-h2 font-semibold text-surface"><x-logo terbalik class="size-8" />SIKAL</a>
        </header>

        <main class="min-w-0 flex-1 px-6 pt-8 pb-32 lg:pb-8 print:p-0">
            <div class="mx-auto max-w-content print:max-w-none">
                <x-flash />

                <div class="flex flex-wrap items-start justify-between gap-4 @hasSection('tanpa-judul-cetak') print:hidden @endif">
                    <div>
                        <h1 class="text-h1 font-semibold text-ink">@yield('title')</h1>
                        @hasSection('description')
                            <p class="mt-1 text-body text-muted">@yield('description')</p>
                        @endif
                    </div>
                    @hasSection('actions')
                        <div class="flex flex-wrap items-center gap-3">@yield('actions')</div>
                    @endif
                </div>

                <div class="mt-8 @hasSection('tanpa-judul-cetak') print:mt-0 @endif">
                    @yield('content')
                </div>
            </div>
        </main>

        @auth
            @include('layouts._bar-bawah')
        @endauth
    </body>
</html>
