<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

// Modul 4
class Kontrak extends Model
{
    protected $table = 'kontrak';
    protected $primaryKey = 'id_kontrak';
    public $timestamps = false;

    protected $fillable = ['id_permohonan', 'nilai_kontrak', 'nama_file', 'disetujui', 'tanggal_tanda_tangan'];

    protected function casts(): array
    {
        return ['nilai_kontrak' => 'decimal:2', 'disetujui' => 'boolean', 'tanggal_tanda_tangan' => 'date'];
    }

    public function permohonan(): BelongsTo
    {
        return $this->belongsTo(Permohonan::class, 'id_permohonan', 'id_permohonan');
    }
}
