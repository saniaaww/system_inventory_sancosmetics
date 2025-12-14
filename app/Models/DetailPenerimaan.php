<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;


class DetailPenerimaan extends Model
{
    protected $table = 'detail_penerimaan';
    protected $primaryKey = 'iddetail_penerimaan';

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_idbarang', 'idbarang');
    }
}
