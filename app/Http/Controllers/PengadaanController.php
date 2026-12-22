<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PengadaanController extends Controller
{
    // Menampilkan daftar pengadaan
    public function index()
    {
        if (! session('iduser')) {
            return redirect('/login');
        }
        if (! in_array(session('idrole'), [1, 4, 5])) {
            return response()->view('akses-ditolak', [], 403);
        }

        $pengadaan = DB::select(
            'SELECT p.idpengadaan, p.`timestamp` AS tanggal, v.nama_vendor,
                    u.username AS dibuat_oleh, p.total_nilai, p.status
               FROM pengadaan p
               LEFT JOIN vendor v ON v.idvendor = p.vendor_idvendor
               LEFT JOIN `user` u ON u.iduser = p.user_iduser
              ORDER BY p.idpengadaan DESC'
        );

        return view('pengadaan.index', ['pengadaan' => $pengadaan]);
    }
    // Menampilkan formulir tambah pengadaan
    public function create()
    {
        if (! session('iduser')) {
            return redirect('/login');
        }
        if (session('idrole') != 1) {
            return response()->view('akses-ditolak', [], 403);
        }

        $vendors = DB::select("SELECT idvendor, nama_vendor FROM vendor WHERE status = '1' ORDER BY nama_vendor");

        $barang = DB::select(
            'SELECT b.idbarang, b.nama, b.harga, b.idvendor, s.nama_satuan
               FROM barang b
               LEFT JOIN satuan s ON s.idsatuan = b.idsatuan
              WHERE b.status = 1 AND b.idvendor IS NOT NULL
              ORDER BY b.nama'
        );

        return view('pengadaan.create', ['vendors' => $vendors, 'barang' => $barang]);
    }

    // Menyimpan pengadaan baru (status pending)
    public function store(Request $request)
    {
        if (! session('iduser')) {
            return redirect('/login');
        }
        if (session('idrole') != 1) {
            return response()->view('akses-ditolak', [], 403);
        }

        $request->validate([
            'idvendor'         => 'required|integer',
            'items'            => 'required|array|min:1',
            'items.*.idbarang' => 'required|integer',
            'items.*.jumlah'   => 'required|integer|min:1',
        ], [
            'required' => ':attribute wajib diisi.',
            'integer'  => ':attribute harus berupa angka bulat.',
            'min'      => ':attribute tidak valid.',
        ], [
            'idvendor'         => 'Vendor',
            'items'            => 'Daftar barang',
            'items.*.idbarang' => 'Barang',
            'items.*.jumlah'   => 'Jumlah',
        ]);

        $idvendor = $request->idvendor;
        $items    = $request->items;

        // Barang harus aktif dan milik vendor yang dipilih. Harga diambil dari database.
        $baris = [];
        foreach ($items as $it) {
            $b = DB::selectOne(
                'SELECT idbarang, harga FROM barang WHERE idbarang = ? AND idvendor = ? AND status = 1',
                [$it['idbarang'], $idvendor]
            );
            if (! $b) {
                return back()->with('galat', 'Ada barang yang tidak dijual oleh vendor yang dipilih.');
            }
            $baris[] = ['idbarang' => $b->idbarang, 'harga' => $b->harga, 'jumlah' => $it['jumlah']];
        }

        try {
            DB::transaction(function () use ($idvendor, $baris) {
                DB::insert(
                    "INSERT INTO pengadaan (user_iduser, status, vendor_idvendor, subtotal_nilai, ppn, total_nilai)
                     VALUES (?, '0', ?, 0, 0, 0)",
                    [session('iduser'), $idvendor]
                );
                $idpengadaan = DB::getPdo()->lastInsertId();

                foreach ($baris as $r) {
                    DB::insert(
                        'INSERT INTO detail_pengadaan (harga_satuan, jumlah, subtotal, idbarang, idpengadaan)
                         VALUES (?, ?, 0, ?, ?)',
                        [$r['harga'], $r['jumlah'], $r['idbarang'], $idpengadaan]
                    );
                }

                // Subtotal, PPN, dan total dihitung oleh stored procedure
                // NAH SP NYA DIPANGGIL NIH DISINI
                DB::statement('CALL sp_hitung_pengadaan(?)', [$idpengadaan]);
            });
        } catch (\Exception $e) {
            return back()->with('galat', 'Gagal menyimpan pengadaan: ' . $e->getMessage());
        }

        return redirect('/pengadaan')->with('sukses', 'Pengadaan berhasil dibuat dengan status Pending.');
    }

    // Menampilkan detail satu pengadaan
    public function show($id)
    {
        if (! session('iduser')) {
            return redirect('/login');
        }
        if (! in_array(session('idrole'), [1, 4, 5])) {
            return response()->view('akses-ditolak', [], 403);
        }

        $pengadaan = DB::selectOne(
            'SELECT p.idpengadaan, p.`timestamp` AS tanggal, v.nama_vendor,
                    u.username AS dibuat_oleh, p.subtotal_nilai, p.ppn, p.total_nilai, p.status
               FROM pengadaan p
               LEFT JOIN vendor v ON v.idvendor = p.vendor_idvendor
               LEFT JOIN `user` u ON u.iduser = p.user_iduser
              WHERE p.idpengadaan = ?',
            [$id]
        );
        if (! $pengadaan) {
            abort(404);
        }

        $detail = DB::select(
            'SELECT b.nama, s.nama_satuan, d.jumlah, d.harga_satuan, d.subtotal
               FROM detail_pengadaan d
               JOIN barang b ON b.idbarang = d.idbarang
               LEFT JOIN satuan s ON s.idsatuan = b.idsatuan
              WHERE d.idpengadaan = ?
              ORDER BY d.iddetail_pengadaan',
            [$id]
        );

        return view('pengadaan.show', ['pengadaan' => $pengadaan, 'detail' => $detail]);
    }
}
