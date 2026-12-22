<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    // Menampilkan daftar barang
    public function index()
    {
        if (! session('iduser')) {
            return redirect('/login');
        }
        if (! in_array(session('idrole'), [1, 4, 5])) {
            return response()->view('akses-ditolak', [], 403);
        }

        $barang = DB::select(
            'SELECT b.idbarang, b.jenis, b.nama, s.nama_satuan, b.status, b.harga, v.nama_vendor
               FROM barang b
               LEFT JOIN satuan s ON s.idsatuan = b.idsatuan
               LEFT JOIN vendor v ON v.idvendor = b.idvendor
              ORDER BY b.idbarang'
        );

        return view('barang.index', ['barang' => $barang]);
    }

    // Menampilkan formulir tambah barang
    public function create()
    {
        if (! session('iduser')) {
            return redirect('/login');
        }
        if (session('idrole') != 1) {
            return response()->view('akses-ditolak', [], 403);
        }

        return view('barang.form', $this->pilihan() + ['barang' => null]);
    }

    // Menyimpan barang baru
    public function store(Request $request)
    {
        if (! session('iduser')) {
            return redirect('/login');
        }
        if (session('idrole') != 1) {
            return response()->view('akses-ditolak', [], 403);
        }

        $d = $this->validasi($request);

        DB::insert(
            'INSERT INTO barang (jenis, nama, idsatuan, status, harga, idvendor) VALUES (?, ?, ?, ?, ?, ?)',
            [$d['jenis'], $d['nama'], $d['idsatuan'], $d['status'], $d['harga'], $d['idvendor']]
        );

        return redirect('/barang')->with('sukses', 'Barang berhasil ditambahkan.');
    }

    // Data untuk pilihan satuan dan vendor di formulir
    private function pilihan()
    {
        return [
            'satuan'  => DB::select('SELECT idsatuan, nama_satuan FROM satuan WHERE status = 1 ORDER BY nama_satuan'),
            'vendors' => DB::select("SELECT idvendor, nama_vendor FROM vendor WHERE status = '1' ORDER BY nama_vendor"),
        ];
    }

    // Aturan isian formulir (dipakai juga untuk edit nanti)
    private function validasi(Request $request)
    {
        return $request->validate([
            'jenis'    => 'required|string|size:1',
            'nama'     => 'required|string|max:45',
            'idsatuan' => 'required|integer',
            'status'   => 'required|in:0,1',
            'harga'    => 'required|integer|min:0',
            'idvendor' => 'required|integer',
        ], [
            'required' => ':attribute wajib diisi.',
            'size'     => ':attribute harus 1 karakter.',
            'max'      => ':attribute maksimal :max karakter.',
            'integer'  => ':attribute harus berupa angka bulat.',
            'min'      => ':attribute minimal :min.',
            'in'       => ':attribute tidak valid.',
        ], [
            'jenis'    => 'Jenis',
            'nama'     => 'Nama barang',
            'idsatuan' => 'Satuan',
            'status'   => 'Status',
            'harga'    => 'Harga',
            'idvendor' => 'Vendor',
        ]);
    }

    // Menampilkan formulir edit (terisi data barang)
    public function edit($id)
    {
        if (! session('iduser')) {
            return redirect('/login');
        }
        if (session('idrole') != 1) {
            return response()->view('akses-ditolak', [], 403);
        }

        $barang = DB::selectOne('SELECT * FROM barang WHERE idbarang = ?', [$id]);
        if (! $barang) {
            abort(404);
        }

        return view('barang.form', $this->pilihan() + ['barang' => $barang]);
    }

    // Menyimpan perubahan barang
    public function update(Request $request, $id)
    {
        if (! session('iduser')) {
            return redirect('/login');
        }
        if (session('idrole') != 1) {
            return response()->view('akses-ditolak', [], 403);
        }

        $ada = DB::selectOne('SELECT idbarang FROM barang WHERE idbarang = ?', [$id]);
        if (! $ada) {
            abort(404);
        }

        $d = $this->validasi($request);

        DB::update(
            'UPDATE barang SET jenis = ?, nama = ?, idsatuan = ?, status = ?, harga = ?, idvendor = ? WHERE idbarang = ?',
            [$d['jenis'], $d['nama'], $d['idsatuan'], $d['status'], $d['harga'], $d['idvendor'], $id]
        );

        return redirect('/barang')->with('sukses', 'Barang berhasil diperbarui.');
    }

    // Menghapus barang
    public function destroy($id)
    {
        if (! session('iduser')) {
            return redirect('/login');
        }
        if (session('idrole') != 1) {
            return response()->view('akses-ditolak', [], 403);
        }

        try {
            DB::delete('DELETE FROM barang WHERE idbarang = ?', [$id]);
        } catch (\Exception $e) {
            return redirect('/barang')->with(
                'galat',
                'Barang tidak bisa dihapus karena sudah dipakai di transaksi. Ubah statusnya menjadi nonaktif saja.'
            );
        }

        return redirect('/barang')->with('sukses', 'Barang berhasil dihapus.');
    }
}
