<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

// Modul 3
class Pesanan extends Model
{
    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';
    public $timestamps = false;

    protected $fillable = ['no_pesanan', 'id_pengguna', 'id_ekspedisi', 'nama_penerima', 'no_hp', 'alamat_kirim', 'catatan', 'metode_pengiriman', 'ongkos_kirim', 'total', 'status', 'alasan_penolakan', 'no_antrean', 'no_resi', 'estimasi_tanggal', 'jenis_estimasi', 'batas_bayar'];

    protected function casts(): array
    {
        return ['ongkos_kirim' => 'decimal:2', 'total' => 'decimal:2', 'estimasi_tanggal' => 'date', 'tanggal_pesan' => 'datetime', 'batas_bayar' => 'datetime'];
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function ekspedisi(): BelongsTo
    {
        return $this->belongsTo(Ekspedisi::class, 'id_ekspedisi', 'id_ekspedisi');
    }

    public function itemPesanan(): HasMany
    {
        return $this->hasMany(ItemPesanan::class, 'id_pesanan', 'id_pesanan');
    }

    public function percakapan(): HasMany
    {
        return $this->hasMany(Percakapan::class, 'id_pesanan', 'id_pesanan');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'id_pesanan', 'id_pesanan');
    }
}
