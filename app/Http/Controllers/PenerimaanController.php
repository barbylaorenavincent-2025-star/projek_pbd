<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenerimaanController extends Controller
{
    // Menampilkan tiga bagian: setujui, terima, riwayat
    public function index()
    {
        if (! session('iduser')) {
            return redirect('/login');
        }
        if (! in_array(session('idrole'), [1, 2, 4, 5])) {
            return response()->view('akses-ditolak', [], 403);
        }

        // Bagian 1: pengadaan yang masih Pending (menunggu persetujuan)
        $pending = DB::select(
            "SELECT p.idpengadaan, p.`timestamp` AS tanggal, v.nama_vendor, p.total_nilai
               FROM pengadaan p
               LEFT JOIN vendor v ON v.idvendor = p.vendor_idvendor
              WHERE p.status = '0'
              ORDER BY p.idpengadaan"
        );

        // Bagian 2: pengadaan Sukses yang barangnya belum diterima semua
        $menunggu = DB::select(
            "SELECT * FROM (
                SELECT p.idpengadaan, p.`timestamp` AS tanggal, v.nama_vendor,
                       (SELECT IFNULL(SUM(d.jumlah), 0)
                          FROM detail_pengadaan d
                         WHERE d.idpengadaan = p.idpengadaan) AS dipesan,
                       (SELECT IFNULL(SUM(dp.jumlah_terima), 0)
                          FROM detail_penerimaan dp
                          JOIN penerimaan r ON r.idpenerimaan = dp.idpenerimaan
                         WHERE r.idpengadaan = p.idpengadaan) AS diterima
                  FROM pengadaan p
                  LEFT JOIN vendor v ON v.idvendor = p.vendor_idvendor
                 WHERE p.status = '1'
             ) t
             WHERE t.dipesan > t.diterima
             ORDER BY t.idpengadaan"
        );

        // Bagian 3: riwayat semua penerimaan
        $riwayat = DB::select(
            'SELECT r.idpenerimaan, r.created_at AS tanggal, r.idpengadaan,
                    v.nama_vendor, u.username AS diterima_oleh
               FROM penerimaan r
               JOIN pengadaan p ON p.idpengadaan = r.idpengadaan
               LEFT JOIN vendor v ON v.idvendor = p.vendor_idvendor
               LEFT JOIN `user` u ON u.iduser = r.iduser
              ORDER BY r.idpenerimaan DESC'
        );

        return view('penerimaan.index', [
            'pending'  => $pending,
            'menunggu' => $menunggu,
            'riwayat'  => $riwayat,
        ]);
    }

    // Menyetujui pengadaan: Pending -> Sukses (Super Admin dan Manager)
    public function setujui($idpengadaan)
    {
        if (! session('iduser')) {
            return redirect('/login');
        }
        if (! in_array(session('idrole'), [1, 4])) {
            return response()->view('akses-ditolak', [], 403);
        }

        $berubah = DB::update(
            "UPDATE pengadaan SET status = '1' WHERE idpengadaan = ? AND status = '0'",
            [$idpengadaan]
        );

        if ($berubah == 0) {
            return redirect('/penerimaan')->with('galat', 'Pengadaan ini sudah disetujui atau tidak ditemukan.');
        }

        return redirect('/penerimaan')->with(
            'sukses',
            'Pengadaan #' . $idpengadaan . ' disetujui. Sekarang barangnya bisa diterima di bagian Terima Pengadaan.'
        );
    }

    // Menampilkan detail satu penerimaan

    // Menampilkan formulir terima (bisa dicicil)
    public function formTerima($idpengadaan)
    {
        if (! session('iduser')) {
            return redirect('/login');
        }
        if (! in_array(session('idrole'), [1, 2])) {
            return response()->view('akses-ditolak', [], 403);
        }

        $pengadaan = DB::selectOne(
            "SELECT p.idpengadaan, p.`timestamp` AS tanggal, v.nama_vendor, p.status
               FROM pengadaan p
               LEFT JOIN vendor v ON v.idvendor = p.vendor_idvendor
              WHERE p.idpengadaan = ?",
            [$idpengadaan]
        );
        if (! $pengadaan) {
            abort(404);
        }
        if ($pengadaan->status != 1) {
            return redirect('/penerimaan')->with('galat', 'Pengadaan ini belum disetujui, belum bisa diterima.');
        }

        $barang = $this->daftarSisa($idpengadaan);

        return view('penerimaan.terima', ['pengadaan' => $pengadaan, 'barang' => $barang]);
    }

    // Menyimpan penerimaan (satu cicilan)
    public function terima(Request $request, $idpengadaan)
    {
        if (! session('iduser')) {
            return redirect('/login');
        }
        if (! in_array(session('idrole'), [1, 2])) {
            return response()->view('akses-ditolak', [], 403);
        }

        $jumlah = $request->jumlah;     // bentuknya: [idbarang => jumlah yang diterima sekarang]
        if (! is_array($jumlah)) {
            $jumlah = [];
        }

        try {
            DB::transaction(function () use ($idpengadaan, $jumlah) {
                // Kunci baris pengadaan supaya tidak diproses dua kali bersamaan
                $p = DB::selectOne('SELECT status FROM pengadaan WHERE idpengadaan = ? FOR UPDATE', [$idpengadaan]);
                if (! $p) {
                    throw new \Exception('Pengadaan tidak ditemukan.');
                }
                if ($p->status != 1) {
                    throw new \Exception('Pengadaan belum disetujui, belum bisa diterima.');
                }

                // Periksa tiap barang: tidak boleh minus, tidak boleh melebihi sisa
                $baris = [];
                foreach ($this->daftarSisa($idpengadaan) as $r) {
                    $n = (int) ($jumlah[$r->idbarang] ?? 0);
                    if ($n < 0) {
                        throw new \Exception('Jumlah ' . $r->nama . ' tidak valid.');
                    }
                    if ($n > $r->sisa) {
                        throw new \Exception('Jumlah ' . $r->nama . ' melebihi sisa pesanan (' . $r->sisa . ').');
                    }
                    if ($n > 0) {
                        $baris[] = ['idbarang' => $r->idbarang, 'harga' => $r->harga_satuan, 'jumlah' => $n];
                    }
                }
                if (count($baris) == 0) {
                    throw new \Exception('Isi jumlah diterima minimal pada satu barang.');
                }

                // Buat penerimaan (header)
                DB::insert(
                    "INSERT INTO penerimaan (status, idpengadaan, iduser) VALUES ('1', ?, ?)",
                    [$idpengadaan, session('iduser')]
                );
                $idpenerimaan = DB::getPdo()->lastInsertId();

                // Isi barang yang diterima. Subtotal dihitung function fn_subtotal,
                // dan trigger menambah stok di kartu stok.
                foreach ($baris as $r) {
                    DB::insert(
                        'INSERT INTO detail_penerimaan
                                (idpenerimaan, barang_idbarang, jumlah_terima, harga_satuan_terima, sub_total_terima)
                         VALUES (?, ?, ?, ?, fn_subtotal(?, ?))',
                        [$idpenerimaan, $r['idbarang'], $r['jumlah'], $r['harga'], $r['harga'], $r['jumlah']]
                    );
                }
            });
        } catch (\Exception $e) {
            return back()->with('galat', $e->errorInfo[2] ?? $e->getMessage());
        }

        return redirect('/penerimaan')->with(
            'sukses',
            'Penerimaan untuk pengadaan #' . $idpengadaan . ' berhasil disimpan. Stok sudah bertambah.'
        );
    }

    // Daftar barang satu pengadaan beserta dipesan, diterima, dan sisanya
    // Jadi ini isinya barang yang dipesan berapa, yang udh diterima brp, dan yg blm diterima brp
    private function daftarSisa($idpengadaan)
    {
        $baris = DB::select(
            'SELECT b.idbarang, b.nama, s.nama_satuan, x.harga_satuan, x.dipesan,
                    IFNULL((SELECT SUM(dp.jumlah_terima)
                              FROM detail_penerimaan dp
                              JOIN penerimaan r ON r.idpenerimaan = dp.idpenerimaan
                             WHERE r.idpengadaan = ?
                               AND dp.barang_idbarang = x.idbarang), 0) AS diterima
               FROM (SELECT idbarang, SUM(jumlah) AS dipesan, MIN(harga_satuan) AS harga_satuan
                       FROM detail_pengadaan
                      WHERE idpengadaan = ?
                      GROUP BY idbarang) x
               JOIN barang b ON b.idbarang = x.idbarang
               LEFT JOIN satuan s ON s.idsatuan = b.idsatuan
              ORDER BY b.nama',
            [$idpengadaan, $idpengadaan]
        );

        foreach ($baris as $r) {
            $r->sisa = $r->dipesan - $r->diterima;
        }

        return $baris;
    }

    public function show($id)
    {
        if (! session('iduser')) {
            return redirect('/login');
        }
        if (! in_array(session('idrole'), [1, 2, 4, 5])) {
            return response()->view('akses-ditolak', [], 403);
        }

        $penerimaan = DB::selectOne(
            'SELECT r.idpenerimaan, r.created_at AS tanggal, r.idpengadaan,
                    v.nama_vendor, u.username AS diterima_oleh,
                    (SELECT SUM(d.sub_total_terima)
                       FROM detail_penerimaan d
                      WHERE d.idpenerimaan = r.idpenerimaan) AS total_terima
               FROM penerimaan r
               JOIN pengadaan p ON p.idpengadaan = r.idpengadaan
               LEFT JOIN vendor v ON v.idvendor = p.vendor_idvendor
               LEFT JOIN `user` u ON u.iduser = r.iduser
              WHERE r.idpenerimaan = ?',
            [$id]
        );
        if (! $penerimaan) {
            abort(404);
        }

        $detail = DB::select(
            'SELECT b.nama, s.nama_satuan, d.jumlah_terima, d.harga_satuan_terima, d.sub_total_terima
               FROM detail_penerimaan d
               JOIN barang b ON b.idbarang = d.barang_idbarang
               LEFT JOIN satuan s ON s.idsatuan = b.idsatuan
              WHERE d.idpenerimaan = ?
              ORDER BY d.iddetail_penerimaan',
            [$id]
        );

        // PPN dan total dihitung oleh function database
        $sub    = $penerimaan->total_terima ?? 0;
        $hitung = DB::selectOne('SELECT fn_ppn(?) AS ppn, fn_total(?) AS total', [$sub, $sub]);

        return view('penerimaan.show', [
            'penerimaan' => $penerimaan,
            'detail'     => $detail,
            'hitung'     => $hitung,
        ]);
    }
}
