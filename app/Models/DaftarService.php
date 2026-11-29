<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DaftarService extends Model
{
    protected $table = 'daftar_services';

    protected $primaryKey = 'id_servis_pelanggan';

    protected $fillable = [
        'id_pelanggan',
        'id_kendaraan',
        'keluhan_kendaraan',
        'tanggal_servis',
    ];

    protected $casts = [
        'tanggal_servis' => 'date',
    ];

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(
            Pelanggan::class,
            'id_pelanggan',
            'id_pelanggan'
        );
    }

    public function kendaraan(): BelongsTo
    {
        return $this->belongsTo(
            Kendaraan::class,
            'id_kendaraan',
            'id_kendaraan'
        );
    }

    public function dataServices(): HasMany
    {
        return $this->hasMany(
            DataService::class,
            'id_servis_pelanggan',
            'id_servis_pelanggan'
        );
    }

    public function pembayarans(): HasMany
    {
        return $this->hasMany(
            Pembayaran::class,
            'id_servis_pelanggan',
            'id_servis_pelanggan'
        );
    }
}
