<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    // Menampilkan daftar nota penjualan
    public function index()
    {
        if (! session('iduser')) {
            return redirect('/login');
        }
        if (! in_array(session('idrole'), [1, 3, 4, 5])) {
            return response()->view('akses-ditolak', [], 403);
        }

        $penjualan = DB::select(
            'SELECT p.idpenjualan, p.created_at AS tanggal, u.username AS kasir,
                    p.subtotal_nilai, p.ppn, p.total_nilai
               FROM penjualan p
               LEFT JOIN `user` u ON u.iduser = p.iduser
              ORDER BY p.idpenjualan DESC'
        );

        return view('penjualan.index', ['penjualan' => $penjualan]);
    }

    // Menampilkan halaman kasir / tambah penjualan
    public function create()
    {
        if (! session('iduser')) {
            return redirect('/login');
        }
        if (! in_array(session('idrole'), [1, 3])) {
            return response()->view('akses-ditolak', [], 403);
        }

        $margin = $this->marginAktif();
        if (! $margin) {
            return redirect('/penjualan')->with(
                'galat',
                'Belum ada margin aktif. Minta Super Admin mengaktifkan margin di menu Margin Penjualan.'
            );
        }

        // harga_jual dihitung function fn_harga_jual, stok oleh fn_stok_barang
        $barang = DB::select(
            'SELECT b.idbarang, b.nama, b.harga,
                    fn_harga_jual(b.harga, ?) AS harga_jual,
                    s.nama_satuan, fn_stok_barang(b.idbarang) AS stok
               FROM barang b
               LEFT JOIN satuan s ON s.idsatuan = b.idsatuan
              WHERE b.status = 1
              ORDER BY b.nama',
            [$margin->person]
        );

        return view('penjualan.create', ['barang' => $barang, 'margin' => $margin]);
    }

    // Menyimpan nota penjualan baru
    public function store(Request $request)
    {
        if (! session('iduser')) {
            return redirect('/login');
        }
        if (! in_array(session('idrole'), [1, 3])) {
            return response()->view('akses-ditolak', [], 403);
        }

        $request->validate([
            'items'            => 'required|array|min:1',
            'items.*.idbarang' => 'required|integer',
            'items.*.jumlah'   => 'required|integer|min:1',
        ], [
            'required' => ':attribute wajib diisi.',
            'integer'  => ':attribute harus berupa angka bulat.',
            'min'      => ':attribute tidak valid.',
        ], [
            'items'            => 'Daftar barang',
            'items.*.idbarang' => 'Barang',
            'items.*.jumlah'   => 'Jumlah',
        ]);

        $margin = $this->marginAktif();
        if (! $margin) {
            return back()->with('galat', 'Belum ada margin aktif. Minta Super Admin mengaktifkannya dulu.');
        }

        $items = $request->items;

        // Harga jual dihitung database (harga dasar + margin aktif), bukan dari formulir
        $baris = [];
        foreach ($items as $it) {
            $b = DB::selectOne(
                'SELECT idbarang, fn_harga_jual(harga, ?) AS harga_jual
                   FROM barang
                  WHERE idbarang = ? AND status = 1',
                [$margin->person, $it['idbarang']]
            );
            if (! $b) {
                return back()->with('galat', 'Ada barang yang tidak ditemukan atau sudah nonaktif.');
            }
            $baris[] = ['idbarang' => $b->idbarang, 'harga' => $b->harga_jual, 'jumlah' => $it['jumlah']];
        }

        try {
            DB::transaction(function () use ($baris, $margin) {
                // margin yang dipakai ikut dicatat di nota
                DB::insert(
                    'INSERT INTO penjualan (subtotal_nilai, ppn, total_nilai, iduser, idmargin_penjualan)
                     VALUES (0, 0, 0, ?, ?)',
                    [session('iduser'), $margin->idmargin_penjualan]
                );
                $idpenjualan = DB::getPdo()->lastInsertId();

                foreach ($baris as $r) {
                    // Trigger menolak (SIGNAL) kalau stok kurang, lalu mencatat kartu stok
                    DB::insert(
                        'INSERT INTO detail_penjualan (harga_satuan, jumlah, subtotal, penjualan_idpenjualan, idbarang)
                         VALUES (?, ?, 0, ?, ?)',
                        [$r['harga'], $r['jumlah'], $idpenjualan, $r['idbarang']]
                    );
                }

                // Subtotal, PPN, dan total dihitung oleh stored procedure
                DB::statement('CALL sp_hitung_penjualan(?)', [$idpenjualan]);
            });
        } catch (\Exception $e) {
            // pesan dari trigger, misalnya "Stok tidak cukup untuk memenuhi penjualan ini."
            $pesan = $e->errorInfo[2] ?? $e->getMessage();
            return back()->with('galat', 'Penjualan ditolak: ' . $pesan);
        }

        return redirect('/penjualan')->with('sukses', 'Nota penjualan berhasil disimpan. Stok sudah dikurangi.');
    }

    // Menampilkan detail satu nota penjualan
    public function show($id)
    {
        if (! session('iduser')) {
            return redirect('/login');
        }
        if (! in_array(session('idrole'), [1, 3, 4, 5])) {
            return response()->view('akses-ditolak', [], 403);
        }

        $nota = DB::selectOne(
            'SELECT p.idpenjualan, p.created_at AS tanggal, u.username AS kasir,
                    p.subtotal_nilai, p.ppn, p.total_nilai
               FROM penjualan p
               LEFT JOIN `user` u ON u.iduser = p.iduser
              WHERE p.idpenjualan = ?',
            [$id]
        );
        if (! $nota) {
            abort(404);
        }

        $detail = DB::select(
            'SELECT b.nama, s.nama_satuan, d.jumlah, d.harga_satuan, d.subtotal
               FROM detail_penjualan d
               JOIN barang b ON b.idbarang = d.idbarang
               LEFT JOIN satuan s ON s.idsatuan = b.idsatuan
              WHERE d.penjualan_idpenjualan = ?
              ORDER BY d.iddetail_penjualan',
            [$id]
        );

        return view('penjualan.show', ['nota' => $nota, 'detail' => $detail]);
    }

    // Margin yang sedang aktif (status = 1), atau kosong kalau belum ada
    private function marginAktif()
    {
        return DB::selectOne(
            'SELECT idmargin_penjualan, person
               FROM margin_penjualan
              WHERE status = 1 AND person IN (15, 20, 25)
              LIMIT 1'
        );
    }
}
