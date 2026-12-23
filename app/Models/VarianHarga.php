<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Modul 2
class VarianHarga extends Model
{
    protected $table = 'varian_harga';
    protected $primaryKey = 'id_varian';
    public $timestamps = false;

    protected $fillable = ['id_produk', 'jenis_kelamin', 'rentang_umur', 'rentang_berat', 'ukuran', 'rasa', 'harga', 'tambahan_harga'];

    protected function casts(): array
    {
        return ['harga' => 'decimal:2', 'tambahan_harga' => 'decimal:2'];
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }

    protected function hargaAkhir(): Attribute
    {
        return Attribute::get(fn () => $this->harga + $this->tambahan_harga);
    }
}