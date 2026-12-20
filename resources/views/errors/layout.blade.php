{{--
    Dasar semua halaman error. Memakai layout tamu karena status login belum tentu
    diketahui (mis. 404 di luar route) dan tidak boleh bergantung pada database (500, 503).
--}}
@extends('layouts.guest')

@section('content')
    <p class="text-body text-muted">SIKAL · Kode @yield('kode')</p>
    <h1 class="mt-1 text-h1 font-semibold text-ink">@yield('title')</h1>
    <p class="mt-2 text-body text-ink">@yield('pesan')</p>
    <x-button :href="$__env->yieldContent('tujuan', url('/'))" class="mt-6">@yield('aksi', 'Ke dashboard')</x-button>
@endsection
