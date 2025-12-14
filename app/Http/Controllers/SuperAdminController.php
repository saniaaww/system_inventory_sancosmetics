<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Barang;

class SuperAdminController extends Controller
{
    public function index()
    {
        $user = User::count();
        $barang = Barang::count();

        return view('superadmin.dashboard', compact('user', 'barang'));
    }
}
