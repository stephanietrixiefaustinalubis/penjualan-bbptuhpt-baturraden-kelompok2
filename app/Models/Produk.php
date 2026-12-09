<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

// Modul 2
class Produk extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'id_produk';
    public $timestamps = false;

    protected $fillable = ['id_kategori', 'sku', 'nama_produk', 'deskripsi', 'jenis_ras', 'satuan', 'stok', 'cara_jual', 'status_aktif'];

    protected function casts(): array
    {
        return ['status_aktif' => 'boolean'];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function fotoProduk(): HasMany
    {
        return $this->hasMany(FotoProduk::class, 'id_produk', 'id_produk');
    }

    public function varianHarga(): HasMany
    {
        return $this->hasMany(VarianHarga::class, 'id_produk', 'id_produk');
    }

    public function riwayatStok(): HasMany
    {
        return $this->hasMany(RiwayatStok::class, 'id_produk', 'id_produk');
    }

    public function itemKeranjang(): HasMany
    {
        return $this->hasMany(ItemKeranjang::class, 'id_produk', 'id_produk');
    }

    public function itemPesanan(): HasMany
    {
        return $this->hasMany(ItemPesanan::class, 'id_produk', 'id_produk');
    }

    public function permohonan(): HasMany
    {
        return $this->hasMany(Permohonan::class, 'id_produk', 'id_produk');
    }
}
