<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $table = 'penjualan';
    protected $primaryKey = 'idpenjualan';
    public $timestamps = false;

    protected $fillable = [
        'subtotal_nilai',
        'ppn',
        'total_nilai',
        'iduser',
        'idmargin_penjualan'
    ];

    public function details()
    {
        return $this->hasMany(DetailPenjualan::class, 'penjualan_idpenjualan', 'idpenjualan');
    }
}
