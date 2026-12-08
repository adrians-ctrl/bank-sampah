<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Nasabah extends Model
{
    protected $table = 'nasabah';

    protected $fillable = [
        'user_id',
        'nomor_nasabah',
        'alamat',
        'no_hp',
        'saldo',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function setoran(): HasMany
    {
        return $this->hasMany(Setoran::class, 'nasabah_id');
    }

    public function penarikan(): HasMany
    {
        return $this->hasMany(Penarikan::class, 'nasabah_id');
    }
}