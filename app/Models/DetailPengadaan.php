<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DetailPengadaan extends Model
{
    use HasFactory;

    protected $table = 'detail_pengadaan';
    protected $primaryKey = 'iddetail_pengadaan';
    public $timestamps = false;

    protected $fillable = [
        'idpengadaan',
        'idbarang',
        'jumlah',
        'harga_satuan',
        'sub_total'
    ];
}
