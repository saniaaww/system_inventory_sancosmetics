<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Satuan;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index(Request $r)
    {
        $query = Barang::with('satuan');

        // Filter Nama
        if ($r->nama) {
            $query->where('nama', 'like', '%' . $r->nama . '%');
        }

        // Filter Jenis
        if ($r->jenis) {
            $query->where('jenis', $r->jenis);
        }

        // Filter Status
        if ($r->status != '') {
            $query->where('status', $r->status);
        }

        // Get Data
        $barang = $query->get();

        return view('admin.barang.index', compact('barang'));
    }

    public function create()
    {
        $satuan = Satuan::all();
        return view('admin.barang.create', compact('satuan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:45',
            'harga' => 'required|integer|min:0',
            'idsatuan' => 'required|exists:satuan,idsatuan',
            'jenis' => 'required|in:M,K',
            'status' => 'required|boolean',
        ]);

        Barang::create($request->all());

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        $satuan = Satuan::all();
        return view('admin.barang.edit', compact('barang', 'satuan'));
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:45',
            'harga' => 'required|integer|min:0',
            'idsatuan' => 'required|exists:satuan,idsatuan',
            'jenis' => 'required|in:M,K',
            'status' => 'required|boolean',
        ]);

        $barang->update($request->all());

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil diupdate!');
    }

    public function destroy($id)
    {
        Barang::destroy($id);
        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil dihapus!');
    }
}
