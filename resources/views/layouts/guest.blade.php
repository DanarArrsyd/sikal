<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('layouts._kepala')
    </head>
    <body class="flex min-h-dvh">
        @hasSection('panel')
            <div class="hidden flex-1 flex-col justify-between bg-primary p-12 text-surface lg:flex">@yield('panel')</div>
        @endif
        <main class="flex flex-1 items-center justify-center px-6 py-12">
            <div class="w-full max-w-login">
                @yield('content')
            </div>
        </main>
    </body>
</html>
