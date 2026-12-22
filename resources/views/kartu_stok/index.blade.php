@extends('layouts.app')

@section('judul', 'Kartu Stok')

@section('isi')
    <div class="bar">
        <div>
            <h1>Kartu Stok ✿</h1>
            <p class="sub" style="margin:0">Riwayat barang masuk dan keluar.</p>
        </div>
    </div>

    <div class="kotak">
        <div class="ringkasan">Stok saat ini: <b class="besar">{{ $stokSaatIni }}</b></div>
        <div class="ringkasan">Total masuk: <b>{{ $totalMasuk }}</b></div>
        <div class="ringkasan">Total keluar: <b>{{ $totalKeluar }}</b></div>
    </div>

    <form method="GET" action="/kartu-stok" class="kotak" style="margin-top:16px">
        <div class="grid-form">
            <div>
                <label>Cari nama barang</label>
                <input type="text" name="cari" value="{{ $cari }}" placeholder="contoh: aqua">
            </div>

            <div>
                <label>Jenis transaksi</label>
                <select name="jenis">
                    <option value="" {{ $jenis == '' ? 'selected' : '' }}>Semua</option>
                    <option value="M" {{ $jenis == 'M' ? 'selected' : '' }}>Barang Masuk</option>
                    <option value="K" {{ $jenis == 'K' ? 'selected' : '' }}>Barang Keluar</option>
                </select>
            </div>

            <div>
                <label>Tanggal (pilih dari kalender)</label>
                <input type="date" name="tanggal" value="{{ $tanggal }}" onkeydown="return event.key === 'Tab'"
                    onpaste="return false" onclick="this.showPicker()">
            </div>
        </div>

        <div class="aksi" style="margin-top:12px">
            <button type="submit" class="tombol">Terapkan</button>
            <a class="tombol abu" href="/kartu-stok">Reset</a>
        </div>
    </form>

    <div class="bungkus-tabel" style="margin-top:16px">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tanggal</th>
                    <th>Nama Barang</th>
                    <th>Transaksi</th>
                    <th>ID Transaksi</th>
                    <th class="kanan-angka">Masuk</th>
                    <th class="kanan-angka">Keluar</th>
                    <th class="kanan-angka">Stok Akhir</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($riwayat as $r)
                    <tr>
                        <td>{{ $r->idkartu_stok }}</td>
                        <td>{{ $r->created_at }}</td>
                        <td>{{ $r->nama_barang }}</td>
                        <td>
                            @if ($r->jenis_transaksi == 'D')
                                <span class="lencana hijau">Masuk</span>
                            @elseif ($r->jenis_transaksi == 'J')
                                <span class="lencana kuning">Keluar</span>
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ $r->idtransaksi }}</td>
                        <td class="kanan-angka">{{ $r->masuk }}</td>
                        <td class="kanan-angka">{{ $r->keluar }}</td>
                        <td class="kanan-angka">{{ $r->stok }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="kosong">Tidak ada data kartu stok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
