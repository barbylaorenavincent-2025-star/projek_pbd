<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class MarginController extends Controller
{
    // Menampilkan pilihan margin (hanya Super Admin)
    public function index()
    {
        if (! session('iduser')) {
            return redirect('/login');
        }
        if (session('idrole') != 1) {
            return response()->view('akses-ditolak', [], 403);
        }

        // Hanya tiga pilihan yang ditampilkan: 15, 20, 25 persen
        $margin = DB::select(
            'SELECT idmargin_penjualan, person, status
               FROM margin_penjualan
              WHERE person IN (15, 20, 25)
              ORDER BY person'
        );

        return view('margin.index', ['margin' => $margin]);
    }

    // Mengaktifkan satu margin, yang lain dinonaktifkan
    public function aktifkan($id)
    {
        if (! session('iduser')) {
            return redirect('/login');
        }
        if (session('idrole') != 1) {
            return response()->view('akses-ditolak', [], 403);
        }

        // Pastikan yang dipilih memang salah satu dari tiga pilihan
        $ada = DB::selectOne(
            'SELECT idmargin_penjualan FROM margin_penjualan
              WHERE idmargin_penjualan = ? AND person IN (15, 20, 25)',
            [$id]
        );
        if (! $ada) {
            return redirect('/margin')->with('galat', 'Pilihan margin tidak valid.');
        }

        DB::transaction(function () use ($id) {
            // semua margin lain dimatikan
            DB::update('UPDATE margin_penjualan SET status = 0 WHERE idmargin_penjualan <> ?', [$id]);
            // margin yang dipilih diaktifkan, dan dicatat siapa yang mengaktifkan
            DB::update(
                'UPDATE margin_penjualan SET status = 1, iduser = ? WHERE idmargin_penjualan = ?',
                [session('iduser'), $id]
            );
        });

        return redirect('/margin')->with('sukses', 'Margin berhasil diganti. Berlaku untuk penjualan berikutnya.');
    }
}
