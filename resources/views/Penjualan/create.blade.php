@extends('layouts.app')

@section('judul', 'Tambah Penjualan')

@section('isi')
    <div class="bar">
        <div>
            <h1>Tambah Penjualan</h1>
            <p class="sub" style="margin:0">
                Margin aktif: <b>{{ $margin->person + 0 }}%</b> (harga di bawah sudah termasuk margin)
            </p>
        </div>
        <a class="tombol abu" href="/penjualan">← Kembali</a>
    </div>

    <form method="POST" action="/penjualan/simpan" onsubmit="document.getElementById('tombol-simpan').disabled = true">
        @csrf

        <div class="bungkus-tabel">
            <table>
                <thead>
                    <tr>
                        <th>Barang</th>
                        <th>Jumlah</th>
                        <th class="kanan-angka">Harga Jual</th>
                        <th class="kanan-angka">Subtotal</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="baris"></tbody>
            </table>
        </div>

        <div style="margin-top:12px">
            <button type="button" class="tombol abu" onclick="tambahBaris()">+ Tambah Barang</button>
        </div>

        <div class="kotak" style="margin-top:16px">
            <div class="ringkasan">Subtotal: <b id="t-subtotal">Rp0</b></div>
            <div class="ringkasan">PPN 11%: <b id="t-ppn">Rp0</b></div>
            <div class="ringkasan">Total: <b class="besar" id="t-total">Rp0</b></div>
            <p class="sub">Angka di atas hanya perkiraan. Angka resmi dihitung database saat disimpan.</p>
        </div>

        <div style="margin-top:16px">
            <button type="submit" class="tombol" id="tombol-simpan">Simpan</button>
        </div>
    </form>
@endsection

@push('skrip')
    <script>
        const semuaBarang = @json($barang);
        const tbody = document.getElementById('baris');
        let nomor = 0;

        function rupiah(n) {
            return 'Rp' + Number(n).toLocaleString('id-ID');
        }

        function tambahBaris() {
            let opsi = '';
            semuaBarang.forEach(function(b) {
                opsi += '<option value="' + b.idbarang + '" data-harga="' + b.harga_jual + '">' +
                    b.nama + ' (stok ' + b.stok + ')</option>';
            });

            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td><select name="items[' + nomor + '][idbarang]" onchange="hitung()">' + opsi + '</select></td>' +
                '<td><input type="number" name="items[' + nomor + '][jumlah]" min="1" value="1" oninput="hitung()"></td>' +
                '<td class="kanan-angka harga"></td>' +
                '<td class="kanan-angka sub"></td>' +
                '<td><button type="button" class="tombol kecil merah" onclick="this.closest(\'tr\').remove(); hitung()">Hapus</button></td>';
            tbody.appendChild(tr);
            nomor++;
            hitung();
        }

        function hitung() {
            let subtotal = 0;
            tbody.querySelectorAll('tr').forEach(function(tr) {
                const opt = tr.querySelector('select').selectedOptions[0];
                const harga = opt ? Number(opt.dataset.harga) : 0;
                const jumlah = Number(tr.querySelector('input').value) || 0;
                tr.querySelector('.harga').textContent = rupiah(harga);
                tr.querySelector('.sub').textContent = rupiah(harga * jumlah);
                subtotal += harga * jumlah;
            });
            const ppn = Math.round(subtotal * 0.11);
            document.getElementById('t-subtotal').textContent = rupiah(subtotal);
            document.getElementById('t-ppn').textContent = rupiah(ppn);
            document.getElementById('t-total').textContent = rupiah(subtotal + ppn);
        }

        // satu baris langsung tersedia saat halaman dibuka
        tambahBaris();
    </script>
@endpush
