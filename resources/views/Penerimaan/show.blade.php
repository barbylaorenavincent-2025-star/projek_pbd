@extends('layouts.app')

@section('judul', 'Detail Penerimaan')

@section('isi')
    <div class="bar">
        <h1>Penerimaan #{{ $penerimaan->idpenerimaan }}</h1>
        <a class="tombol abu" href="/penerimaan">← Kembali</a>
    </div>

    <div class="kotak">
        <div class="ringkasan">Tanggal: <b>{{ $penerimaan->tanggal }}</b></div>
        <div class="ringkasan">
            Dari pengadaan:
            <b><a href="/pengadaan/{{ $penerimaan->idpengadaan }}">#{{ $penerimaan->idpengadaan }}</a></b>
        </div>
        <div class="ringkasan">Vendor: <b>{{ $penerimaan->nama_vendor }}</b></div>
        <div class="ringkasan">Diterima oleh: <b>{{ $penerimaan->diterima_oleh }}</b></div>
    </div>

    <div class="bungkus-tabel" style="margin-top:16px">
        <table>
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Satuan</th>
                    <th class="kanan-angka">Jumlah Diterima</th>
                    <th class="kanan-angka">Harga Satuan</th>
                    <th class="kanan-angka">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($detail as $d)
                    <tr>
                        <td>{{ $d->nama }}</td>
                        <td>{{ $d->nama_satuan }}</td>
                        <td class="kanan-angka">{{ $d->jumlah_terima }}</td>
                        <td class="kanan-angka">Rp{{ number_format($d->harga_satuan_terima, 0, ',', '.') }}</td>
                        <td class="kanan-angka">Rp{{ number_format($d->sub_total_terima, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="kotak" style="margin-top:16px">
        <div class="ringkasan">Total nilai diterima (sebelum PPN): <b
                class="besar">Rp{{ number_format($penerimaan->total_terima, 0, ',', '.') }}</b></div>
    </div>
@endsection
