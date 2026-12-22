@extends('layouts.app')

@section('judul', 'Data Barang')

@section('isi')
    <div class="bar">
        <div>
            <h1>Data Barang ✿</h1>
            <p class="sub" style="margin:0">Daftar barang yang dapat dipesan (pengadaan).</p>
        </div>
        @if (session('idrole') == 1)
            <a class="tombol" href="/barang/tambah">+ Tambah Barang</a>
        @endif
    </div>

    <div class="bungkus-tabel">
        <table>
            <thead>
                <tr>
                    <th>ID Barang</th>
                    <th>Jenis</th>
                    <th>Nama Barang</th>
                    <th>Satuan</th>
                    <th>Vendor</th>
                    <th>Status</th>
                    <th class="kanan-angka">Harga</th>
                    @if (session('idrole') == 1)
                        <th>Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($barang as $b)
                    <tr>
                        <td>{{ $b->idbarang }}</td>
                        <td>{{ $b->jenis }}</td>
                        <td>{{ $b->nama }}</td>
                        <td>{{ $b->nama_satuan }}</td>
                        <td>{{ $b->nama_vendor }}</td>
                        <td>
                            @if ($b->status == 1)
                                <span class="lencana hijau">Aktif</span>
                            @else
                                <span class="lencana abu-muda">Nonaktif</span>
                            @endif
                        </td>
                        <td class="kanan-angka">Rp{{ number_format($b->harga, 0, ',', '.') }}</td>
                        @if (session('idrole') == 1)
                            <td>
                                <div class="aksi">
                                    <a class="tombol kecil abu" href="/barang/{{ $b->idbarang }}/edit">Edit</a>
                                    <form method="POST" action="/barang/{{ $b->idbarang }}/hapus"
                                        onsubmit="return confirm('Hapus barang ini?')">
                                        @csrf
                                        <button type="submit" class="tombol kecil merah">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="kosong">Belum ada data barang.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
