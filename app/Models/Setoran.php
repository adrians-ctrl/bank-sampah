<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setoran extends Model
{
    protected $table = 'setoran';
    protected $fillable = ['nasabah_id', 'petugas_id', 'tanggal', 'total_nilai'];
    protected $casts = ['tanggal' => 'date'];

    public function nasabah()
    {
        return $this->belongsTo(Nasabah::class);
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function details()
    {
        return $this->hasMany(DetailSetoran::class);
    }
}