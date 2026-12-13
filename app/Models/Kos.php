<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kos extends Model
{
    protected $table = 'kos';

    protected $fillable = [
        'user_id',
        'nama_kos',
        'alamat',
        'deskripsi',
        'foto',
        'logo_kos',
    ];

    // Relasi ke pemilik kos
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke seluruh kamar milik kos
    public function kamars(): HasMany
    {
        return $this->hasMany(Kamar::class, 'kos_id');
    }
}
