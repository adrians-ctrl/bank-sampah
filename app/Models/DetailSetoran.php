<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailSetoran extends Model
{
    protected $table = 'detail_setoran';

    protected $fillable = [
        'setoran_id',
        'jenis_sampah_id',
        'berat_kg',
        'harga_satuan',
        'subtotal',
    ];

    public function setoran(): BelongsTo
    {
        return $this->belongsTo(Setoran::class, 'setoran_id');
    }

    public function jenisSampah(): BelongsTo
    {
        return $this->belongsTo(JenisSampah::class, 'jenis_sampah_id');
    }
}