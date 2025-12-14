<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Barang;
use App\Models\MarginPenjualan;
use Illuminate\Support\Facades\Auth;


class PenjualanController extends Controller
{
    public function index()
    {
        $data = Penjualan::with(['details.barang'])
            ->join('user', 'user.iduser', '=', 'penjualan.iduser')
            ->select('penjualan.*', 'user.username')
            ->get();

        return view('admin.penjualan.index', compact('data'));
    }

    public function create()
    {
        $margin = MarginPenjualan::all();
        $barang = Barang::all();

        return view('admin.penjualan.create', compact('margin','barang'));
    }

    public function store(Request $r)
    {
        $p = Penjualan::create([
            'subtotal_nilai' => 0,
            'ppn' => 0,
            'total_nilai' => 0,
            'iduser' => Auth::user()->iduser,
            'idmargin_penjualan' => $r->idmargin_penjualan
        ]);

        return redirect()->route('penjualan.detail', $p->idpenjualan);
    }

    public function detail($id)
    {
        $penjualan = Penjualan::find($id);
        $barang = Barang::all();

        $detail = DetailPenjualan::where('penjualan_idpenjualan', $id)
                    ->with('barang')
                    ->get();

        return view('admin.penjualan.detail', compact('penjualan','barang','detail'));
    }

    public function detailAdd(Request $r, $id)
    {
        $barang = Barang::find($r->idbarang);

        $subtotal = $barang->harga * $r->jumlah;

        DetailPenjualan::create([
            'penjualan_idpenjualan' => $id,
            'idbarang' => $r->idbarang,
            'jumlah' => $r->jumlah,
            'harga_satuan' => $barang->harga,
            'subtotal' => $subtotal
        ]);

        $this->updateSummary($id);

        return back();
    }

    public function detailDelete($id)
    {
        $detail = DetailPenjualan::find($id);
        $penjualanId = $detail->penjualan_idpenjualan;
        $detail->delete();

        $this->updateSummary($penjualanId);

        return back();
    }

    private function updateSummary($id)
    {
        $penjualan = Penjualan::find($id);

        $subtotal = DetailPenjualan::where('penjualan_idpenjualan', $id)->sum('subtotal');

        $margin = MarginPenjualan::find($penjualan->idmargin_penjualan)->persen;
        $ppn = $subtotal * ($margin / 100);
        $total = $subtotal + $ppn;

        $penjualan->update([
            'subtotal_nilai' => $subtotal,
            'ppn' => $ppn,
            'total_nilai' => $total
        ]);
    }

    public function delete($id)
    {
        DetailPenjualan::where('penjualan_idpenjualan', $id)->delete();
        Penjualan::where('idpenjualan', $id)->delete();

        return back();
    }
}
