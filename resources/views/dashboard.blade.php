@extends('layouts.app')

@section('judul', 'Dashboard')

@section('isi')
    <h1>Selamat datang, {{ session('username') }} ✿</h1>
    <p class="sub">Anda masuk sebagai <strong>{{ session('nama_role') }}</strong>.</p>

    <div class="menu">
        @if (in_array(session('idrole'), [1, 4, 5]))
            <a href="/barang">
                <strong>Data Barang ☆</strong>
                <span>Daftar barang yang bisa dipesan, lengkap dengan harga dan status.</span>
            </a>
        @endif

        @if (in_array(session('idrole'), [1, 4, 5]))
            <a href="/pengadaan">
                <strong>Pengadaan Barang ☆</strong>
                <span>Pemesanan barang kepada vendor.</span>
            </a>
        @endif

        @if (in_array(session('idrole'), [1, 2, 4, 5]))
            <a href="/penerimaan">
                <strong>Penerimaan Barang ☆</strong>
                <span>Penerimaan barang dari pengadaan yang sudah disetujui.</span>
            </a>
        @endif

        @if (in_array(session('idrole'), [1, 3, 4, 5]))
            <a href="/penjualan">
                <strong>Penjualan ☆</strong>
                <span>Transaksi penjualan barang (nota).</span>
            </a>
        @endif

        @if (in_array(session('idrole'), [1, 2, 4, 5]))
            <a href="/kartu-stok">
                <strong>Kartu Stok ☆</strong>
                <span>Riwayat barang masuk, barang keluar, dan sisa stok.</span>
            </a>
        @endif

        @if (session('idrole') == 1)
            <a href="/margin">
                <strong>Margin Penjualan ☆</strong>
                <span>Atur margin untuk harga jual.</span>
            </a>
        @endif
    </div>
@endsection
