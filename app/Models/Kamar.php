<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kamar extends Model
{
    
    protected $fillable = [
        'nomor_kamar',
        'tipe_kamar',
        'tipe_sewa',
        'harga',
        'harga_harian',
        'harga_mingguan',
        'harga_bulanan',
        'status',
        'deskripsi',
    ];


    public function pemesanans(): HasMany
    {
        return $this->hasMany(Pemesanan::class);
    }

    public function fotos(): HasMany
    {
        return $this->hasMany(KamarFoto::class);
    }

    public function fasilitas(): BelongsToMany
    {
        return $this->belongsToMany(
            Fasilitas::class,
            'fasilitas_kamar',
            'kamar_id',
            'fasilitas_id'
        )->withTimestamps();
    }

    public function kos(): BelongsTo
    {
        return $this->belongsTo(Kos::class, 'kos_id');
    }
}
