@extends('layouts.guest')

@section('title', 'Masuk')

@section('panel')
    <div class="flex items-center gap-3 text-h1 font-semibold"><x-logo terbalik class="size-10" />SIKAL</div>
    <div class="max-w-lg">
        <p class="text-sambutan font-semibold text-balance">Ukuran yang benar dimulai dari alat yang terkalibrasi.</p>
        <p class="mt-4 text-pengantar text-primary-pale">Catat semua alat ukur di satu tempat, lihat yang jatuh tempo, dan cetak daftarnya saat audit.</p>
    </div>
@endsection

@section('content')
    <div class="mb-8 flex items-center gap-3 text-h2 font-semibold lg:hidden"><x-logo class="size-10" />SIKAL</div>

    <h1 class="mb-6 text-h1 font-semibold text-ink">Masuk</h1>

    <x-flash />

    <form method="POST" action="{{ route('login') }}" novalidate class="space-y-4">
        @csrf
        <x-field name="email" label="Email" type="email" required autocomplete="username" autofocus
            placeholder="email@contoh.com" />
        <x-field name="password" label="Password" type="password" required autocomplete="current-password" />
        <x-button loading="Memproses..." class="w-full">Masuk</x-button>
    </form>
@endsection
