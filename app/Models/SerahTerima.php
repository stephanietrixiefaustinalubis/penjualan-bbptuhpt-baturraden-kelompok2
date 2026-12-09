<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

// Modul 4
class SerahTerima extends Model
{
    protected $table = 'serah_terima';
    protected $primaryKey = 'id_serah_terima';
    public $timestamps = false;

    protected $fillable = ['id_permohonan', 'jadwal', 'lokasi', 'dokumen_diterima', 'dikonfirmasi', 'tanggal_selesai'];

    protected function casts(): array
    {
        return ['jadwal' => 'datetime', 'dikonfirmasi' => 'boolean', 'tanggal_selesai' => 'date'];
    }

    public function permohonan(): BelongsTo
    {
        return $this->belongsTo(Permohonan::class, 'id_permohonan', 'id_permohonan');
    }
}
