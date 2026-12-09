<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

// Modul 2
class FotoProduk extends Model
{
    protected $table = 'foto_produk';
    protected $primaryKey = 'id_foto';
    public $timestamps = false;

    protected $fillable = ['id_produk', 'nama_file', 'urutan'];

    protected function casts(): array
    {
        return [];
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }
}
