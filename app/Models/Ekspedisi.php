<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

// Modul 3
class Ekspedisi extends Model
{
    protected $table = 'ekspedisi';
    protected $primaryKey = 'id_ekspedisi';
    public $timestamps = false;

    protected $fillable = ['kurir', 'layanan', 'estimasi', 'biaya', 'status_aktif'];

    protected function casts(): array
    {
        return ['biaya' => 'decimal:2', 'status_aktif' => 'boolean'];
    }

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'id_ekspedisi', 'id_ekspedisi');
    }
}
