<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

// Modul 4
class BerkasPermohonan extends Model
{
    protected $table = 'berkas_permohonan';
    protected $primaryKey = 'id_berkas';
    public $timestamps = false;

    protected $fillable = ['id_permohonan', 'jenis_berkas', 'nama_file'];

    protected function casts(): array
    {
        return [];
    }

    public function permohonan(): BelongsTo
    {
        return $this->belongsTo(Permohonan::class, 'id_permohonan', 'id_permohonan');
    }
}
