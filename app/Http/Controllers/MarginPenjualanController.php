<?php

namespace App\Http\Controllers;

use App\Models\MarginPenjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MarginPenjualanController extends Controller
{
    public function index()
    {
        $margins = MarginPenjualan::with('user')->get();
        return view('admin.margin_penjualan.index', compact('margins'));
    }

    public function create()
    {
        return view('admin.margin_penjualan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'persen' => 'required|numeric|min:0|max:100',
            'status' => 'required|in:0,1',
        ]);

        MarginPenjualan::create([
            'persen' => $request->persen,
            'status' => $request->status,
            'iduser' => Auth::id(),
        ]);

        return redirect()->route('margin_penjualan.index')->with('success', 'Data margin penjualan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $margin = MarginPenjualan::findOrFail($id);
        return view('admin.margin_penjualan.edit', compact('margin'));
    }

    public function update(Request $request, $id)
    {
        $margin = MarginPenjualan::findOrFail($id);

        $request->validate([
            'persen' => 'required|numeric|min:0|max:100',
            'status' => 'required|in:0,1',
        ]);

        $margin->update([
            'persen' => $request->persen,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.margin_penjualan.index')->with('success', 'Data margin penjualan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        MarginPenjualan::destroy($id);
        return redirect()->route('margin_penjualan.index')->with('success', 'Data margin penjualan berhasil dihapus.');
    }
}
