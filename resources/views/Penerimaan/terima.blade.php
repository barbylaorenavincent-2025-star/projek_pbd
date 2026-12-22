@extends('layouts.app')

@section('judul', 'Terima Pengadaan')

@section('isi')
    <div class="bar">
        <h1>Terima Pengadaan #{{ $pengadaan->idpengadaan }}</h1>
        <a class="tombol abu" href="/penerimaan">← Kembali</a>
    </div>

    <div class="kotak">
        <div class="ringkasan">Tanggal pengadaan: <b>{{ $pengadaan->tanggal }}</b></div>
        <div class="ringkasan">Vendor: <b>{{ $pengadaan->nama_vendor }}</b></div>
    </div>

    <p class="sub" style="margin-top:16px">
        Isi jumlah yang diterima <b>sekarang</b>. Boleh sebagian saja, sisanya diterima di lain waktu.
        Isi 0 untuk barang yang belum datang.
    </p>

    <form method="POST" action="/penerimaan/{{ $pengadaan->idpengadaan }}/terima"
        onsubmit="document.getElementById('tombol-simpan').disabled = true">
        @csrf

        <div class="bungkus-tabel">
            <table>
                <thead>
                    <tr>
                        <th>Barang</th>
                        <th>Satuan</th>
                        <th class="kanan-angka">Dipesan</th>
                        <th class="kanan-angka">Sudah Diterima</th>
                        <th class="kanan-angka">Sisa</th>
                        <th>Diterima Sekarang</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($barang as $b)
                        <tr>
                            <td>{{ $b->nama }}</td>
                            <td>{{ $b->nama_satuan }}</td>
                            <td class="kanan-angka">{{ $b->dipesan }}</td>
                            <td class="kanan-angka">{{ $b->diterima }}</td>
                            <td class="kanan-angka">{{ $b->sisa }}</td>
                            <td>
                                @if ($b->sisa > 0)
                                    <input type="number" name="jumlah[{{ $b->idbarang }}]" min="0"
                                        max="{{ $b->sisa }}" value="0">
                                @else
                                    <span class="lencana hijau">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top:16px">
            <button type="submit" class="tombol" id="tombol-simpan">Simpan Penerimaan</button>
        </div>
    </form>
@endsection
