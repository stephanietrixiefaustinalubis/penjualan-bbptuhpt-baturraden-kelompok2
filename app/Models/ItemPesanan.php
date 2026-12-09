<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

// Modul 3
class ItemPesanan extends Model
{
    protected $table = 'item_pesanan';
    protected $primaryKey = 'id_item';
    public $timestamps = false;

    protected $fillable = ['id_pesanan', 'id_produk', 'ukuran', 'rasa', 'jumlah', 'harga_satuan', 'subtotal'];

    protected function casts(): array
    {
        return ['harga_satuan' => 'decimal:2', 'subtotal' => 'decimal:2'];
    }

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan', 'id_pesanan');
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }
}
