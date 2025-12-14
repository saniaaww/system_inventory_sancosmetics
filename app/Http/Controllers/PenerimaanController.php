<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Penerimaan;
use App\Models\DetailPenerimaan;
use App\Models\Barang;
use App\Models\Pengadaan;

class PenerimaanController extends Controller
{
    /* ============================================================
        INDEX + FILTER
    ============================================================ */
    public function index(Request $request)
    {
        $filter = $request->filter_status;

        $data = DB::table('view_penerimaan')
            ->when($filter, function($q) use ($filter){
                return $q->where('status', $filter);
            })
            ->orderBy('idpenerimaan', 'DESC')
            ->get();

        return view('admin.penerimaan.index', compact('data', 'filter'));
    }

    /* ============================================================
        CREATE FORM
    ============================================================ */
    public function create()
    {
        $pengadaan = Pengadaan::all();
        return view('admin.penerimaan.create', compact('pengadaan'));
    }

    /* ============================================================
        STORE PENERIMAAN
    ============================================================ */
    public function store(Request $request)
    {
        $id = DB::table('penerimaan')->insertGetId([
            'created_at'   => now(),
            'status'       => 'N',
            'idpengadaan'  => $request->idpengadaan,
            'iduser'       => auth()->id(),
        ]);

        return redirect()->route('penerimaan.show', $id);
    }

    /* ============================================================
        SHOW DETAIL
    ============================================================ */
    public function show($id)
    {
        $penerimaan = Penerimaan::findOrFail($id);

        $barang = Barang::all();

        $detail = DetailPenerimaan::with('barang')
            ->where('idpenerimaan', $id)
            ->get();

        return view('admin.penerimaan.detail',
            compact('penerimaan', 'barang', 'detail')
        );
    }

    /* ============================================================
        DELETE PENERIMAAN
    ============================================================ */
    public function destroy($id)
    {
        DB::table('penerimaan')->where('idpenerimaan', $id)->delete();
        return redirect()->route('penerimaan.index');
    }

    /* ============================================================
        DETAIL — STORE
    ============================================================ */
 public function storeDetail(Request $request, $id)
{
    // Validasi
    $request->validate([
        'idbarang' => 'required|integer',
        'jumlah'   => 'required|integer|min:1'
    ]);

    // Ambil data barang
    $barang = Barang::find($request->idbarang);

    if (!$barang) {
        return back()->with('error', 'Barang tidak ditemukan!');
    }

    // Hitung subtotal otomatis
    $harga = $barang->harga;
    $subtotal = $harga * $request->jumlah;

    // Insert ke tabel detail_penerimaan (TANPA created_at, updated_at)
    DB::table('detail_penerimaan')->insert([
        'idpenerimaan'        => $id,
        'barang_idbarang'     => $barang->idbarang,
        'jumlah_terima'       => $request->jumlah,
        'harga_satuan_terima' => $harga,
        'sub_total_terima'    => $subtotal
    ]);

    // Update stok barang
    

    return back()->with('success', 'Detail berhasil ditambahkan!');
}


    /* ============================================================
        DETAIL — DELETE
    ============================================================ */
    public function destroyDetail($id, $detailId)
    {
        DB::table('detail_penerimaan')
            ->where('iddetail_penerimaan', $detailId)
            ->delete();

        return back();
    }
    public function detailDelete($id)
{
    DB::table('detail_penerimaan')
        ->where('iddetail_penerimaan', $id)
        ->delete();

    return back();
}

}
