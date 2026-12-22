<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KartuStokController extends Controller
{
    // Menampilkan kartu stok dengan filter
    public function index(Request $request)
    {
        if (! session('iduser')) {
            return redirect('/login');
        }
        if (! in_array(session('idrole'), [1, 2, 4, 5])) {
            return response()->view('akses-ditolak', [], 403);
        }

        // Ambil isian filter
        $cari  = (string) $request->cari;
        $jenis = $request->jenis;
        if ($jenis != 'M' && $jenis != 'K') {
            $jenis = '';    // kosong = semua
        }
        $tanggal = $request->tanggal;
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $tanggal)) {
            $tanggal = null;    // kosong = semua tanggal
        }

        // Riwayat dari stored procedure
        $riwayat = DB::select('CALL sp_kartu_stok(?, ?, ?)', [$cari, $jenis, $tanggal]);

        // Total masuk dan keluar mengikuti filter, dijumlahkan dari baris yang tampil
        $totalMasuk  = 0;
        $totalKeluar = 0;
        foreach ($riwayat as $r) {
            $totalMasuk  += $r->masuk;
            $totalKeluar += $r->keluar;
        }

        // Stok saat ini: jumlah stok terakhir semua barang yang namanya cocok dengan pencarian
        $stok = DB::selectOne(
            'SELECT IFNULL(SUM(fn_stok_barang(idbarang)), 0) AS total
               FROM barang
              WHERE nama LIKE ?',
            ['%' . $cari . '%']
        );

        return view('kartu_stok.index', [
            'riwayat'     => $riwayat,
            'totalMasuk'  => $totalMasuk,
            'totalKeluar' => $totalKeluar,
            'stokSaatIni' => $stok->total,
            'cari'        => $cari,
            'jenis'       => $jenis,
            'tanggal'     => $tanggal,
        ]);
    }
}
