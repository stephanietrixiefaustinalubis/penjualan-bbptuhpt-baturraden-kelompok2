<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ekspedisi extends Model
{
    protected $table = 'ekspedisi';
    protected $primaryKey = 'id_ekspedisi';

    protected $fillable = ['kurir', 'layanan', 'estimasi', 'biaya', 'status_aktif'];

    protected function casts(): array
    {
        return [
            'biaya' => 'decimal:2',
            'status_aktif' => 'boolean',
        ];
    }
}