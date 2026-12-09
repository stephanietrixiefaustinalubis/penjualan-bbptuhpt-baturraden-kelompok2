<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

// Modul 4
class KoordinasiPetugas extends Model
{
    protected $table = 'koordinasi_petugas';
    protected $primaryKey = 'id_koordinasi';
    public $timestamps = false;

    protected $fillable = ['id_permohonan', 'id_petugas', 'stok_tersedia', 'tanggal_pengambilan', 'waktu_dihubungi', 'catatan'];

    protected function casts(): array
    {
        return ['tanggal_pengambilan' => 'date', 'waktu_dihubungi' => 'datetime'];
    }

    public function permohonan(): BelongsTo
    {
        return $this->belongsTo(Permohonan::class, 'id_permohonan', 'id_permohonan');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_petugas', 'id_pengguna');
    }
}
