<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarginPenjualan extends Model
{
    use HasFactory;

    protected $table = 'margin_penjualan';
    protected $primaryKey = 'idmargin_penjualan';
    public $timestamps = true;

    protected $fillable = [
        'persen',
        'status',
        'iduser',
    ];

    

    public function user()
    {
        return $this->belongsTo(User::class, 'iduser', 'iduser');
    }

    public function penjualan()
    {
        return $this->hasMany(Penjualan::class, 'idmargin_penjualan', 'idmargin_penjualan');
    }
}
