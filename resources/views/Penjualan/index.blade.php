@extends('layouts.app')

@section('judul', 'Penjualan')

@section('isi')
    <div class="bar">
        <div>
            <h1>Penjualan ✿</h1>
            <p class="sub" style="margin:0">Daftar nota penjualan kasir.</p>
        </div>
        @if (in_array(session('idrole'), [1, 3]))
            <a class="tombol" href="/penjualan/tambah">+ Tambah Penjualan</a>
        @endif
    </div>

    <div class="bungkus-tabel">
        <table>
            <thead>
                <tr>
                    <th>ID Nota</th>
                    <th>Tanggal</th>
                    <th>Kasir</th>
                    <th class="kanan-angka">Subtotal</th>
                    <th class="kanan-angka">PPN</th>
                    <th class="kanan-angka">Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($penjualan as $p)
                    <tr>
                        <td>{{ $p->idpenjualan }}</td>
                        <td>{{ $p->tanggal }}</td>
                        <td>{{ $p->kasir }}</td>
                        <td class="kanan-angka">Rp{{ number_format($p->subtotal_nilai, 0, ',', '.') }}</td>
                        <td class="kanan-angka">Rp{{ number_format($p->ppn, 0, ',', '.') }}</td>
                        <td class="kanan-angka">Rp{{ number_format($p->total_nilai, 0, ',', '.') }}</td>
                        <td>
                            <a class="tombol kecil abu" href="/penjualan/{{ $p->idpenjualan }}">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="kosong">Belum ada penjualan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
