<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

// Modul 1
class Percakapan extends Model
{
    protected $table = 'percakapan';
    protected $primaryKey = 'id_percakapan';
    public $timestamps = false;

    protected $fillable = ['id_pengguna', 'id_pesanan'];

    protected function casts(): array
    {
        return ['terakhir_diperbarui' => 'datetime'];
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan', 'id_pesanan');
    }

    public function pesanChat(): HasMany
    {
        return $this->hasMany(PesanChat::class, 'id_percakapan', 'id_percakapan');
    }
}
