@extends('layouts.app')

@section('title', 'Tambah alat')

@section('content')
    @include('alat._form', [
        'aksi' => route('alat.store'),
        'metode' => 'POST',
        'batal' => route('alat.index'),
    ])
@endsection
