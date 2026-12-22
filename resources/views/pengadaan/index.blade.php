@extends('layouts.app')

@section('judul', 'Pengadaan')

@section('isi')
    <div class="bar">
        <div>
            <h1>Pengadaan ✿</h1>
            <p class="sub" style="margin:0">Pemesanan barang ke vendor.</p>
        </div>
        @if (session('idrole') == 1)
            <a class="tombol" href="/pengadaan/tambah">+ Tambah Pengadaan</a>
        @endif
    </div>

    <div class="bungkus-tabel">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tanggal</th>
                    <th>Vendor</th>
                    <th>Dibuat Oleh</th>
                    <th class="kanan-angka">Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pengadaan as $p)
                    <tr>
                        <td>{{ $p->idpengadaan }}</td>
                        <td>{{ $p->tanggal }}</td>
                        <td>{{ $p->nama_vendor }}</td>
                        <td>{{ $p->dibuat_oleh }}</td>
                        <td class="kanan-angka">Rp{{ number_format($p->total_nilai, 0, ',', '.') }}</td>
                        <td>
                            @if ($p->status == 1)
                                <span class="lencana hijau">Sukses</span>
                            @else
                                <span class="lencana kuning">Pending</span>
                            @endif
                        </td>
                        <td>
                            <a class="tombol kecil abu" href="/pengadaan/{{ $p->idpengadaan }}">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="kosong">Belum ada pengadaan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
