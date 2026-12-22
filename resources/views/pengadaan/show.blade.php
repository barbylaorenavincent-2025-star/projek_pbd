@extends('layouts.app')

@section('judul', 'Detail Pengadaan')

@section('isi')
    <div class="bar">
        <h1>Pengadaan #{{ $pengadaan->idpengadaan }}</h1>
        <a class="tombol abu" href="/pengadaan">← Kembali</a>
    </div>

    <div class="kotak">
        <div class="ringkasan">Tanggal: <b>{{ $pengadaan->tanggal }}</b></div>
        <div class="ringkasan">Vendor: <b>{{ $pengadaan->nama_vendor }}</b></div>
        <div class="ringkasan">Dibuat oleh: <b>{{ $pengadaan->dibuat_oleh }}</b></div>
        <div class="ringkasan">
            Status:
            @if ($pengadaan->status == 1)
                <span class="lencana hijau">Sukses</span>
            @else
                <span class="lencana kuning">Pending</span>
            @endif
        </div>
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
        <div class="ringkasan">Subtotal: <b>Rp{{ number_format($pengadaan->subtotal_nilai, 0, ',', '.') }}</b></div>
        <div class="ringkasan">PPN 11%: <b>Rp{{ number_format($pengadaan->ppn, 0, ',', '.') }}</b></div>
        <div class="ringkasan">Total: <b class="besar">Rp{{ number_format($pengadaan->total_nilai, 0, ',', '.') }}</b>
        </div>
    </div>

    @if ($pengadaan->status != 1)
        <p class="sub" style="margin-top:16px">Pengadaan ini menunggu persetujuan di menu Penerimaan.</p>
    @endif
@endsection
