<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Pengadaan;
use App\Models\Barang;
use App\Models\DetailPengadaan;

class PengadaanController extends Controller
{
    /* ============================================
     *  INDEX
     * ============================================ */
    public function index(Request $request)
    {
        $query = DB::table('view_pengadaan');

        if ($request->tanggal_awal) {
            $query->whereDate('timestamp', '>=', $request->tanggal_awal);
        }

        if ($request->tanggal_akhir) {
            $query->whereDate('timestamp', '<=', $request->tanggal_akhir);
        }

        if ($request->vendor_idvendor) {
            $query->where('vendor_idvendor', $request->vendor_idvendor);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $pengadaan = $query->get();
        $vendor = DB::table('vendor')->get();

        return view('admin.pengadaan.index', compact('pengadaan', 'vendor'));
    }

    /* ============================================
     *  CREATE
     * ============================================ */
    public function create()
    {
        $barang = Barang::all();
        $vendor = DB::table('vendor')->get();

        return view('admin.pengadaan.create', compact('barang', 'vendor'));
    }

    /* ============================================
     *  STORE
     * ============================================ */
    public function store(Request $request)
    {
        // Simpan header pengadaan
        $idpengadaan = DB::table('pengadaan')->insertGetId([
            'timestamp'        => now(),
            'user_iduser'      => auth()->id(),
            'vendor_idvendor'  => $request->vendor_idvendor,
            'subtotal_nilai'   => 0,
            'ppn'              => 0,
            'total_nilai'      => 0,
            'status'           => 'P'
        ]);

        // Simpan detail
        DB::table('detail_pengadaan')->insert([
            'idpengadaan' => $idpengadaan,
            'idbarang'    => $request->idbarang,
            'jumlah'      => $request->jumlah,
            'harga_satuan'=> $request->harga,
            'sub_total'   => $request->jumlah * $request->harga,
        ]);

        // Hitung subtotal
        $subtotal = DB::selectOne(
            "SELECT fn_hitung_subtotal(?) AS subtotal",
            [$idpengadaan]
        )->subtotal;

        // Hitung ppn
        $ppn = DB::selectOne(
            "SELECT fn_hitung_ppn(?) AS ppn",
            [$idpengadaan]
        )->ppn;

        DB::table('pengadaan')->where('idpengadaan', $idpengadaan)->update([
            'subtotal_nilai' => $subtotal,
            'ppn'            => $ppn,
            'total_nilai'    => $subtotal + $ppn,
        ]);

        return redirect()->route('pengadaan.index')->with('success', 'Pengadaan berhasil ditambahkan!');
    }

    /* ============================================
     *  EDIT
     * ============================================ */
    public function edit($id)
    {
        $pengadaan = DB::table('pengadaan')->where('idpengadaan', $id)->first();
        $detail = DB::table('view_detail_pengadaan')->where('idpengadaan', $id)->get();
        $vendor = DB::table('vendor')->get();

        return view('admin.pengadaan.edit', compact('pengadaan', 'detail', 'vendor'));
    }

    /* ============================================
     *  UPDATE
     * ============================================ */
    public function update(Request $request, $id)
    {
        DB::table('pengadaan')->where('idpengadaan', $id)->update([
            'vendor_idvendor' => $request->vendor_idvendor
        ]);

        // Hitung ulang subtotal
        $subtotal = DB::selectOne(
            "SELECT fn_hitung_subtotal(?) AS subtotal",
            [$id]
        )->subtotal;

        // Hitung ulang PPN
        $ppn = DB::selectOne(
            "SELECT fn_hitung_ppn(?) AS ppn",
            [$id]
        )->ppn;

        DB::table('pengadaan')->where('idpengadaan', $id)->update([
            'subtotal_nilai' => $subtotal,
            'ppn'            => $ppn,
            'total_nilai'    => $subtotal + $ppn
        ]);

        return redirect()->route('pengadaan.index')->with('success', 'Pengadaan berhasil diupdate!');
    }

    /* ============================================
     *  DETAIL
     * ============================================ */
    public function detail($id)
    {
        $pengadaan = DB::table('view_pengadaan')->where('idpengadaan', $id)->first();

        $detail = DB::table('view_detail_pengadaan')
            ->where('idpengadaan', $id)
            ->get();

        return view('admin.pengadaan.detail', compact('pengadaan', 'detail'));
    }

    /* ============================================
     *  TERIMA PENGADAAN (UPDATE STOK)
     * ============================================ */
    public function terima(Request $request, $id)
    {
        foreach ($request->jumlah_diterima as $iddetail => $jumlah) {

            $detail = DB::table('detail_pengadaan')->where('iddetail_pengadaan', $iddetail)->first();

            // Update jumlah diterima
            DB::table('detail_pengadaan')->where('iddetail_pengadaan', $iddetail)->update([
                'jumlah_diterima' => $jumlah
            ]);

            // Kartu stok masuk
           
        }

        return back()->with('success', 'Pengadaan diterima & stok diperbarui!');
    }

    /* ============================================
     *  SELESAIKAN PENGADAAN
     * ============================================ */
    public function selesai($id)
    {
        DB::table('pengadaan')->where('idpengadaan', $id)->update([
            'status'     => 'S',
            'timestamp'  => now()
        ]);

        return redirect()->route('pengadaan.index')
            ->with('success', 'Pengadaan berhasil diselesaikan.');
    }

    /* ============================================
     *  DELETE
     * ============================================ */
    public function destroy($id)
    {
        DB::table('detail_pengadaan')->where('idpengadaan', $id)->delete();
        DB::table('pengadaan')->where('idpengadaan', $id)->delete();

        return redirect()->route('pengadaan.index')->with('success', 'Pengadaan berhasil dihapus!');
    }
}
