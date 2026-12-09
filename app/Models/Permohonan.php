<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

// Modul 4
class Permohonan extends Model
{
    protected $table = 'permohonan';
    protected $primaryKey = 'id_permohonan';
    public $timestamps = false;

    protected $fillable = ['no_permohonan', 'id_pengguna', 'id_produk', 'jenis', 'jumlah', 'satuan', 'jenis_kelamin', 'umur', 'catatan', 'tahap', 'status', 'batas_surat_balasan'];

    protected function casts(): array
    {
        return ['tanggal_kirim' => 'datetime', 'batas_surat_balasan' => 'date'];
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'id_permohonan', 'id_permohonan');
    }

    public function berkasPermohonan(): HasMany
    {
        return $this->hasMany(BerkasPermohonan::class, 'id_permohonan', 'id_permohonan');
    }

    public function suratBalasan(): HasMany
    {
        return $this->hasMany(SuratBalasan::class, 'id_permohonan', 'id_permohonan');
    }

    public function koordinasiPetugas(): HasMany
    {
        return $this->hasMany(KoordinasiPetugas::class, 'id_permohonan', 'id_permohonan');
    }

    public function kontrak(): HasMany
    {
        return $this->hasMany(Kontrak::class, 'id_permohonan', 'id_permohonan');
    }

    public function serahTerima(): HasMany
    {
        return $this->hasMany(SerahTerima::class, 'id_permohonan', 'id_permohonan');
    }
}
