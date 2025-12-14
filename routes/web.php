<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\PengadaanController;
use App\Http\Controllers\PenerimaanController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MarginPenjualanController;
use App\Http\Controllers\RoleController;



// 🔐 Auth routes (Breeze)
require __DIR__.'/auth.php';

// 🏠 Redirect ke login
Route::get('/', function () {
    return redirect('/login');
});

// 🧑‍💻 Hanya bisa diakses jika sudah login
Route::middleware(['auth'])->group(function () {

    // Dashboard utama berdasarkan role
    Route::get('/dashboard', function () {
        $user = Auth::user();
        if ($user->idrole == 1) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->idrole == 2) {
            return redirect()->route('superadmin.dashboard');
        }
        return view('dashboard');
    })->name('dashboard');

    // Halaman dashboard masing-masing role
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/superadmin/dashboard', [SuperAdminController::class, 'index'])->name('superadmin.dashboard');

    // ✅ CRUD utama (tanpa duplikasi)
    Route::resource('barang', BarangController::class);
    Route::resource('vendor', VendorController::class);
    Route::resource('satuan', SatuanController::class);
    
   // PENGADAAN
    Route::get('/pengadaan', [PengadaanController::class, 'index'])->name('pengadaan.index');
    Route::get('/pengadaan/create', [PengadaanController::class, 'create'])->name('pengadaan.create');
    Route::post('/pengadaan/store', [PengadaanController::class, 'store'])->name('pengadaan.store');
    // DETAIL PENGADAAN
    Route::get('/pengadaan/detail/{id}', [PengadaanController::class, 'detail'])->name('pengadaan.detail');
    Route::post('/pengadaan/detail/add/{id}', [PengadaanController::class, 'detailAdd'])->name('pengadaan.detail.add');
    Route::get('/pengadaan/detail/delete/{id}', [PengadaanController::class, 'detailDelete'])->name('pengadaan.detail.delete');
    Route::get('/pengadaan/{id}/edit', [PengadaanController::class, 'edit'])->name('pengadaan.edit');
    Route::put('/pengadaan/{id}', [PengadaanController::class, 'update'])->name('pengadaan.update');
    Route::get('/pengadaan/delete/{id}', [PengadaanController::class, 'Delete'])->name('pengadaan.destroy');
    Route::get('/pengadaan/{id}/detail', [PengadaanController::class, 'detail'])->name('pengadaan.detail');
    Route::post('/pengadaan/{id}/terima', [PengadaanController::class, 'terima'])->name('pengadaan.terima');
    Route::post('/pengadaan/{id}/selesai', [PengadaanController::class, 'selesai'])->name('pengadaan.selesai');

// PENERIMAAN
    // PENERIMAAN (CRUD)
    Route::get('/penerimaan', [PenerimaanController::class, 'index'])->name('penerimaan.index');
    Route::get('/penerimaan/create', [PenerimaanController::class, 'create'])->name('penerimaan.create');
    Route::post('/penerimaan/store', [PenerimaanController::class, 'store'])->name('penerimaan.store');
    Route::get('/penerimaan/{id}', [PenerimaanController::class, 'show'])->name('penerimaan.show');
    Route::delete('/penerimaan/{id}', [PenerimaanController::class, 'destroy'])->name('penerimaan.destroy');

    // DETAIL PENERIMAAN (CRUD)
    Route::post('/penerimaan/{id}/detail/add', [PenerimaanController::class, 'detailAdd'])->name('penerimaan.detail.add');
    Route::delete('/penerimaan/detail/{iddetail}', [PenerimaanController::class, 'detailDelete'])->name('penerimaan.detail.delete');
    Route::post('penerimaan/{id}/detail', [PenerimaanController::class, 'storeDetail'])->name('penerimaan.detail.store');
    Route::delete('penerimaan/{id}/detail/{iddetail}', [PenerimaanController::class, 'destroyDetail'])->name('penerimaan.detail.destroy');
   
    // PENJUALAN
    Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
    Route::get('/penjualan/create', [PenjualanController::class, 'create'])->name('penjualan.create');
    Route::post('/penjualan/store', [PenjualanController::class, 'store'])->name('penjualan.store');
    Route::get('/penjualan/detail/{id}', [PenjualanController::class, 'detail'])->name('penjualan.detail');

    Route::post('/penjualan/detail/add/{id}', [PenjualanController::class, 'detailAdd'])->name('penjualan.detail.add');
    Route::delete('/penjualan/detail/delete/{id}', [PenjualanController::class, 'detailDelete'])->name('penjualan.detail.delete');

    Route::delete('/penjualan/delete/{id}', [PenjualanController::class, 'delete'])->name('penjualan.delete');

    Route::resource('user', UserController::class);
    Route::resource('margin_penjualan', MarginPenjualanController::class);
    Route::resource('satuan', SatuanController::class);
    Route::resource('role', RoleController::class);
    Route::get('/kartu-stok', [App\Http\Controllers\KartuStokController::class, 'index'])
    ->name('kartu_stok.index');


    // 🔧 Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 🚪 Logout
    Route::post('/logout', function () {
        Auth::logout();
        return redirect('/login');
    })->name('logout');
});
