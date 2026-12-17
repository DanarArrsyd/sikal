@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <h1 class="text-h1 font-semibold text-ink">SIKAL</h1>
    <p class="mt-1 text-body text-muted">Kontrol kalibrasi alat ukur</p>

    <div class="mt-8">
        <x-flash />

        <form method="POST" action="{{ route('login') }}" novalidate class="space-y-4 rounded-lg border border-line bg-surface p-6">
            @csrf
            <x-field name="email" label="Email" type="email" required autocomplete="username" autofocus
                placeholder="email@contoh.com" />
            <x-field name="password" label="Password" type="password" required autocomplete="current-password" />
            <x-button loading="Memproses..." class="w-full">Masuk</x-button>
        </form>
    </div>
@endsection
