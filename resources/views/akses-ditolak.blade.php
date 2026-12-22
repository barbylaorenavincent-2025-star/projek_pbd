@extends('layouts.app')

@section('judul', 'Akses ditolak')

@section('isi')
    <h1>Akses ditolak</h1>
    <p class="sub">Role Anda tidak memiliki izin untuk membuka halaman ini.</p>
    <a class="tombol" href="/dashboard">Kembali ke Dashboard</a>
@endsection
