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
        <aside id="sidebar" data-sidebar-tetap class="sticky top-0 hidden h-dvh w-sidebar shrink-0 flex-col border-r border-line bg-surface px-3 py-4 lg:flex kecil:w-16 print:hidden">
            <a href="{{ route('dashboard') }}" class="mb-5 flex items-center gap-3 rounded-md px-1 text-h2 font-semibold">
                <x-logo class="size-8" /><span class="kecil:sr-only">SIKAL</span>
            </a>

            @include('layouts._menu')

            <button type="button" data-lipat aria-controls="sidebar" aria-expanded="true" data-tip-kecil="Lebarkan menu" class="mt-1 flex h-10 w-full items-center gap-3 rounded-md px-2.5 text-muted transition-colors duration-150 hover:bg-canvas hover:text-ink">
                <x-icon name="panel" /><span data-lipat-teks class="kecil:sr-only">Kecilkan menu</span>
            </button>
        </aside>

        <header class="flex items-center justify-between border-b border-line bg-surface px-6 py-2 lg:hidden print:hidden">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-md text-h2 font-semibold"><x-logo class="size-8" />SIKAL</a>
            <button type="button" data-dialog="menu-utama" class="inline-flex h-11 items-center gap-2 rounded-md px-3 font-medium text-primary"><x-icon name="menu" />Menu</button>
        </header>

        <dialog id="menu-utama" aria-label="Menu" class="m-0 h-dvh max-h-none w-64 max-w-none border-r border-line bg-surface p-3 text-ink shadow-dialog lg:hidden">
            <div class="flex h-full flex-col">
                <form method="dialog" class="mb-2 flex justify-end">
                    <button class="inline-flex h-11 items-center gap-2 rounded-md px-3 font-medium text-primary"><x-icon name="tutup" />Tutup</button>
                </form>
                @include('layouts._menu')
            </div>
        </dialog>

        <main class="min-w-0 flex-1 px-6 py-8 print:p-0">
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
    </body>
</html>
