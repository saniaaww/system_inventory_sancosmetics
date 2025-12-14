<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Vendor;

class AdminController extends Controller
{
    public function index()
    {
        $barang = Barang::count();
        $vendor = Vendor::count();

        return view('admin.dashboard', compact('barang', 'vendor'));
    }
}
