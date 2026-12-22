@extends('layouts.app')

@section('judul', 'Margin Penjualan')

@section('isi')
    <div class="bar">
        <div>
            <h1>Margin Penjualan</h1>
            <p class="sub" style="margin:0">Pilih margin yang dipakai untuk menghitung harga jual.</p>
        </div>
    </div>

    <div class="bungkus-tabel">
        <table>
            <thead>
                <tr>
                    <th>Margin</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($margin as $m)
                    <tr>
                        <td><b>{{ $m->person + 0 }}%</b></td>
                        <td>
                            @if ($m->status == 1)
                                <span class="lencana hijau">Aktif</span>
                            @else
                                <span class="lencana abu-muda">Tidak aktif</span>
                            @endif
                        </td>
                        <td>
                            @if ($m->status != 1)
                                <form method="POST" action="/margin/{{ $m->idmargin_penjualan }}/aktifkan"
                                    onsubmit="return confirm('Aktifkan margin {{ $m->person + 0 }}%?')">
                                    @csrf
                                    <button type="submit" class="tombol kecil">Aktifkan</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <p class="sub" style="margin-top:16px">
        Harga jual = harga dasar barang + margin. Mengganti margin hanya mempengaruhi penjualan berikutnya,
        nota yang sudah dibuat tidak berubah.
    </p>
@endsection
