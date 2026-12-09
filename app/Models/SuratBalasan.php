<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

// Modul 4
class SuratBalasan extends Model
{
    protected $table = 'surat_balasan';
    protected $primaryKey = 'id_surat';
    public $timestamps = false;

    protected $fillable = ['id_permohonan', 'id_petugas', 'keputusan', 'alasan', 'nama_file', 'tanggal_terbit'];

    protected function casts(): array
    {
        return ['tanggal_terbit' => 'date'];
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
