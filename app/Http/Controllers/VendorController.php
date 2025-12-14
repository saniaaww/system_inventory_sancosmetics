<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function index(Request $r)
    {
        $query = Vendor::query();

        // Filter Nama Vendor
        if ($r->nama_vendor) {
            $query->where('nama_vendor', 'like', '%' . $r->nama_vendor . '%');
        }

        // Filter Badan Hukum
        if ($r->badan_hukum) {
            $query->where('badan_hukum', $r->badan_hukum);
        }

        // Filter Status
        if ($r->status != '') {
            $query->where('status', $r->status);
        }

        $vendors = $query->get();

        return view('admin.vendor.index', compact('vendors'));
    }

    public function create()
    {
        return view('admin.vendor.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_vendor' => 'required|string|max:100',
            'badan_hukum' => 'required|in:P,C,Y',
            'status' => 'required|in:A,N',
        ]);

        Vendor::create($request->all());
        return redirect()->route('vendor.index')->with('success', 'Vendor berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $vendor = Vendor::findOrFail($id);
        return view('admin.vendor.edit', compact('vendor'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_vendor' => 'required|string|max:100',
            'badan_hukum' => 'required|in:P,C,Y',
            'status' => 'required|in:A,N',
        ]);

        $vendor = Vendor::findOrFail($id);
        $vendor->update($request->all());

        return redirect()->route('vendor.index')->with('success', 'Vendor berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Vendor::destroy($id);
        return redirect()->route('vendor.index')->with('success', 'Vendor berhasil dihapus!');
    }
}
