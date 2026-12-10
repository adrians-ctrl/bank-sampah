<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailSetoran extends Model
{
    protected $table = 'detail_setoran';
    protected $fillable = ['setoran_id', 'jenis_sampah_id', 'berat_kg', 'harga_satuan', 'subtotal'];

    public function setoran()
    {
        return $this->belongsTo(Setoran::class);
    }

    public function jenisSampah()
    {
        return $this->belongsTo(JenisSampah::class);
    }
}