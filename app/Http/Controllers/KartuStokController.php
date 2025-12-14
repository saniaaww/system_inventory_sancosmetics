<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class KartuStokController extends Controller
{
    public function index(Request $r)
    {
        // Ambil daftar barang
        $barang = DB::table('barang')->orderBy('nama')->get();

        // Query dasar
        $query = DB::table('kartu_stok')
                    ->join('barang', 'barang.idbarang', '=', 'kartu_stok.idbarang')
                    ->select(
                        'kartu_stok.*',
                        'barang.nama as nama_barang'
                    )
                    ->orderBy('kartu_stok.created_at', 'ASC');

        // Filter Barang
        if ($r->idbarang) {
            $query->where('kartu_stok.idbarang', $r->idbarang);
        }

        // Filter Tanggal
        if ($r->from) {
            $query->whereDate('kartu_stok.created_at', '>=', $r->from);
        }

        if ($r->to) {
            $query->whereDate('kartu_stok.created_at', '<=', $r->to);
        }

        $data = $query->get();

        return view('admin.kartu_stok.index', compact('barang', 'data'));
    }
}
