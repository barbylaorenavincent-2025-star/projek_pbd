@extends('layouts.app')

@section('judul', 'Detail Nota')

@section('isi')
    <div class="bar">
        <h1>Nota #{{ $nota->idpenjualan }}</h1>
        <a class="tombol abu" href="/penjualan">← Kembali</a>
    </div>

    <div class="kotak">
        <div class="ringkasan">Tanggal: <b>{{ $nota->tanggal }}</b></div>
        <div class="ringkasan">Kasir: <b>{{ $nota->kasir }}</b></div>
    </div>

    <div class="bungkus-tabel" style="margin-top:16px">
        <table>
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Satuan</th>
                    <th class="kanan-angka">Jumlah</th>
                    <th class="kanan-angka">Harga Satuan</th>
                    <th class="kanan-angka">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($detail as $d)
                    <tr>
                        <td>{{ $d->nama }}</td>
                        <td>{{ $d->nama_satuan }}</td>
                        <td class="kanan-angka">{{ $d->jumlah }}</td>
                        <td class="kanan-angka">Rp{{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                        <td class="kanan-angka">Rp{{ number_format($d->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="kotak" style="margin-top:16px">
        <div class="ringkasan">Subtotal: <b>Rp{{ number_format($nota->subtotal_nilai, 0, ',', '.') }}</b></div>
        <div class="ringkasan">PPN 11%: <b>Rp{{ number_format($nota->ppn, 0, ',', '.') }}</b></div>
        <div class="ringkasan">Total: <b class="besar">Rp{{ number_format($nota->total_nilai, 0, ',', '.') }}</b></div>
    </div>
@endsection
