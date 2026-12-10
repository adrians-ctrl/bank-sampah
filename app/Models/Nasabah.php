<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nasabah extends Model
{
    protected $table = 'nasabah';
    protected $fillable = ['user_id', 'nomor_nasabah', 'alamat', 'no_hp', 'saldo'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function setoran()
    {
        return $this->hasMany(Setoran::class);
    }

    public function penarikan()
    {
        return $this->hasMany(Penarikan::class);
    }
}