<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Setoran extends Model
{
    protected $table = 'setoran';

    protected $fillable = [
        'nasabah_id',
        'petugas_id',
        'tanggal',
        'total_nilai',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'total_nilai' => 'decimal:2',
        ];
    }

    public function nasabah(): BelongsTo
    {
        return $this->belongsTo(Nasabah::class, 'nasabah_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function detailSetoran(): HasMany
    {
        return $this->hasMany(DetailSetoran::class, 'setoran_id');
    }
}