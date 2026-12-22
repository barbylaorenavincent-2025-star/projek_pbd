@extends('layouts.app')

@section('judul', $barang ? 'Edit Barang' : 'Tambah Barang')

@section('isi')
    <div class="bar">
        <h1>{{ $barang ? 'Edit Barang' : 'Tambah Barang' }}</h1>
        <a class="tombol abu" href="/barang">← Kembali</a>
    </div>

    <div class="kotak">
        <form method="POST" action="{{ $barang ? '/barang/' . $barang->idbarang . '/ubah' : '/barang/simpan' }}"
            onsubmit="document.getElementById('tombol-simpan').disabled = true">
            @csrf

            <div class="grid-form">
                <div>
                    <label>Nama Barang</label>
                    <input type="text" name="nama" maxlength="45" value="{{ old('nama', $barang->nama ?? '') }}">
                </div>

                <div>
                    <label>Jenis (1 huruf, contoh: A)</label>
                    <input type="text" name="jenis" maxlength="1" value="{{ old('jenis', $barang->jenis ?? '') }}">
                </div>

                <div>
                    <label>Satuan</label>
                    <select name="idsatuan">
                        <option value="">-- pilih satuan --</option>
                        @foreach ($satuan as $s)
                            <option value="{{ $s->idsatuan }}"
                                {{ old('idsatuan', $barang->idsatuan ?? '') == $s->idsatuan ? 'selected' : '' }}>
                                {{ $s->nama_satuan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label>Vendor</label>
                    <select name="idvendor">
                        <option value="">-- pilih vendor --</option>
                        @foreach ($vendors as $v)
                            <option value="{{ $v->idvendor }}"
                                {{ old('idvendor', $barang->idvendor ?? '') == $v->idvendor ? 'selected' : '' }}>
                                {{ $v->nama_vendor }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label>Harga (Rp)</label>
                    <input type="number" name="harga" min="0" value="{{ old('harga', $barang->harga ?? '') }}">
                </div>

                <div>
                    <label>Status</label>
                    <select name="status">
                        <option value="1" {{ old('status', $barang->status ?? 1) == 1 ? 'selected' : '' }}>Aktif
                        </option>
                        <option value="0" {{ old('status', $barang->status ?? 1) == 0 ? 'selected' : '' }}>Nonaktif
                        </option>
                    </select>
                </div>
            </div>

            <div style="margin-top:16px">
                <button type="submit" class="tombol" id="tombol-simpan">Simpan</button>
            </div>
        </form>
    </div>
@endsection
