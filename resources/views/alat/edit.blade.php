@extends('layouts.app')

@section('title', 'Ubah '.$alat->kode)
@section('description', $alat->nama.' '.$alat->rentang_ukur)

@section('content')
    @include('alat._form', [
        'aksi' => route('alat.update', $alat),
        'metode' => 'PUT',
        'batal' => route('alat.show', $alat),
    ])
@endsection
