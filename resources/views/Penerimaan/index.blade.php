@extends('layouts.app')

@section('judul', 'Penerimaan')

@section('isi')
    <div class="bar">
        <div>
            <h1>Penerimaan ✿</h1>
            <p class="sub" style="margin:0">Setujui pengadaan, terima barang (boleh dicicil), dan lihat riwayatnya.</p>
        </div>
    </div>

    {{-- BAGIAN 1: SETUJUI PENGADAAN --}}
    <h2>1. Setujui Pengadaan</h2>
    <div class="bungkus-tabel">
        <table>
            <thead>
                <tr>
                    <th>ID Pengadaan</th>
                    <th>Tanggal</th>
                    <th>Vendor</th>
                    <th class="kanan-angka">Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pending as $p)
                    <tr>
                        <td>{{ $p->idpengadaan }}</td>
                        <td>{{ $p->tanggal }}</td>
                        <td>{{ $p->nama_vendor }}</td>
                        <td class="kanan-angka">Rp{{ number_format($p->total_nilai, 0, ',', '.') }}</td>
                        <td>
                            <div class="aksi">
                                <a class="tombol kecil abu" href="/pengadaan/{{ $p->idpengadaan }}">Detail</a>
                                @if (in_array(session('idrole'), [1, 4]))
                                    <form method="POST" action="/penerimaan/{{ $p->idpengadaan }}/setujui"
                                        onsubmit="return confirm('Setujui pengadaan ini?')">
                                        @csrf
                                        <button type="submit" class="tombol kecil">Setujui</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="kosong">Tidak ada pengadaan yang menunggu persetujuan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- BAGIAN 2: TERIMA PENGADAAN --}}
    <h2 style="margin-top:28px">2. Terima Pengadaan</h2>
    <div class="bungkus-tabel">
        <table>
            <thead>
                <tr>
                    <th>ID Pengadaan</th>
                    <th>Tanggal</th>
                    <th>Vendor</th>
                    <th class="kanan-angka">Diterima / Dipesan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($menunggu as $m)
                    <tr>
                        <td>{{ $m->idpengadaan }}</td>
                        <td>{{ $m->tanggal }}</td>
                        <td>{{ $m->nama_vendor }}</td>
                        <td class="kanan-angka">{{ $m->diterima }} / {{ $m->dipesan }}</td>
                        <td>
                            <div class="aksi">
                                <a class="tombol kecil abu" href="/pengadaan/{{ $m->idpengadaan }}">Detail</a>
                                @if (in_array(session('idrole'), [1, 2]))
                                    <a class="tombol kecil" href="/penerimaan/{{ $m->idpengadaan }}/terima">Terima</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="kosong">Tidak ada pengadaan yang menunggu diterima.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- BAGIAN 3: RIWAYAT PENERIMAAN --}}
    <h2 style="margin-top:28px">3. Riwayat Penerimaan</h2>
    <div class="bungkus-tabel">
        <table>
            <thead>
                <tr>
                    <th>No. Penerimaan</th>
                    <th>Tanggal</th>
                    <th>Dari Pengadaan</th>
                    <th>Vendor</th>
                    <th>Diterima Oleh</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($riwayat as $r)
                    <tr>
                        <td>{{ $r->idpenerimaan }}</td>
                        <td>{{ $r->tanggal }}</td>
                        <td>#{{ $r->idpengadaan }}</td>
                        <td>{{ $r->nama_vendor }}</td>
                        <td>{{ $r->diterima_oleh }}</td>
                        <td>
                            <a class="tombol kecil abu" href="/penerimaan/{{ $r->idpenerimaan }}">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="kosong">Belum ada penerimaan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
