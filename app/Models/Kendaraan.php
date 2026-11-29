<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kendaraan extends Model
{
    protected $table = 'kendaraans';

    protected $primaryKey = 'id_kendaraan';

    protected $fillable = [
        'no_plat_kendaraan',
        'jenis_kendaraan',
        'no_stnk',
        'tahun_pembuatan',
        'nama_pemilik',
        'warna_kendaraan',
    ];

    public function daftarServices(): HasMany
    {
        return $this->hasMany(
            DaftarService::class,
            'id_kendaraan',
            'id_kendaraan'
        );
    }
}
