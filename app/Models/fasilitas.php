<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Fasilitas extends Model
{
    protected $table = 'fasilitas';

    protected $fillable = [
        'nama_fasilitas',
        'deskripsi',
        'lokasi',
        'kondisi',
    ];

    public function kamars(): BelongsToMany
    {
        return $this->belongsToMany(
            Kamar::class,
            'fasilitas_kamar',
            'fasilitas_id',
            'kamar_id'
        )->withTimestamps();
    }
}
