
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisSampah extends Model
{
    protected $table = 'jenis_sampah';

    protected $fillable = [
        'nama',
        'harga_per_kg',
    ];

    public function detailSetoran(): HasMany
    {
        return $this->hasMany(DetailSetoran::class);
    }
}
