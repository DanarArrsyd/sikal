@extends('errors.layout')

@section('kode', '419')
@section('title', 'Sesi sudah berakhir')
@section('pesan', 'Halaman terlalu lama dibuka, jadi isian terakhir belum tersimpan. Login lagi untuk melanjutkan.')
@section('tujuan', url('/login'))
@section('aksi', 'Ke halaman login')
