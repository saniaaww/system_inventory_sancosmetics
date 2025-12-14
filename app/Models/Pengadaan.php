<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengadaan extends Model
{
    protected $table = 'pengadaan';
    protected $primaryKey = 'idpengadaan';

    protected $fillable = [
        'tanggal_pengadaan',
        'idvendor',
        'dibuat_oleh',
        'subtotal_nilai',
        'ppn',
        'total_nilai',
        'status_pengadaan'
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'idvendor');
    }
}
