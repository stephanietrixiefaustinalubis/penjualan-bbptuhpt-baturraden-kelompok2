<?php

namespace App\Models;

use App\Enums\StatusPermohonan;
use App\Enums\TahapPermohonan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

// Modul 4
class Permohonan extends Model
{
    use HasFactory;

    protected $table = 'permohonan';

    protected $primaryKey = 'id_permohonan';

    public $timestamps = false;

    // no_permohonan, tahap, status, dan batas_surat_balasan sengaja TIDAK fillable.
    // Keempatnya hanya diisi oleh PermohonanService, bukan dari input pengguna.
    protected $fillable = [
        'id_pengguna', 'id_produk', 'jenis', 'jumlah', 'satuan',
        'jenis_kelamin', 'umur', 'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tahap' => TahapPermohonan::class,
            'status' => StatusPermohonan::class,
            'tanggal_kirim' => 'datetime',
            'batas_surat_balasan' => 'date',
        ];
    }

    // ---------- Relasi ----------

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

    // ---------- Relasi tunggal: baris terbaru ----------

    public function suratBalasanTerakhir(): HasOne
    {
        return $this->hasOne(SuratBalasan::class, 'id_permohonan', 'id_permohonan')
            ->latestOfMany('id_surat');
    }

    public function koordinasiTerakhir(): HasOne
    {
        return $this->hasOne(KoordinasiPetugas::class, 'id_permohonan', 'id_permohonan')
            ->latestOfMany('id_koordinasi');
    }

    public function kontrakTerakhir(): HasOne
    {
        return $this->hasOne(Kontrak::class, 'id_permohonan', 'id_permohonan')
            ->latestOfMany('id_kontrak');
    }

    public function serahTerimaTerakhir(): HasOne
    {
        return $this->hasOne(SerahTerima::class, 'id_permohonan', 'id_permohonan')
            ->latestOfMany('id_serah_terima');
    }

    public function pembayaranTerakhir(): HasOne
    {
        return $this->hasOne(Pembayaran::class, 'id_permohonan', 'id_permohonan')
            ->where('jenis', 'permohonan')
            ->latestOfMany('id_pembayaran');
    }

    // ---------- Scope ----------

    public function scopeMilik(Builder $query, int $idPengguna): Builder
    {
        return $query->where('id_pengguna', $idPengguna);
    }

    public function scopeBerjalan(Builder $query): Builder
    {
        return $query->whereIn('status', [
            StatusPermohonan::Diproses->value,
            StatusPermohonan::Disetujui->value,
        ]);
    }

    public function scopeJenis(Builder $query, string $jenis): Builder
    {
        return $query->where('jenis', $jenis);
    }

    public function scopeCari(Builder $query, ?string $kata): Builder
    {
        if (! $kata) {
            return $query;
        }

        return $query->where(function (Builder $w) use ($kata) {
            $w->where('no_permohonan', 'like', "%{$kata}%")
                ->orWhereHas('pengguna', fn ($p) => $p->where('nama_lengkap', 'like', "%{$kata}%"))
                ->orWhereHas('produk', fn ($p) => $p->where('nama_produk', 'like', "%{$kata}%"));
        });
    }

    // ---------- Helper ----------

    public function isBibit(): bool
    {
        return $this->jenis === 'bibit';
    }

    /** Boleh dibatalkan selama belum kontrak (FR-4.11). */
    public function bisaDibatalkan(): bool
    {
        return ! $this->status->berakhir()
            && in_array($this->tahap, [
                TahapPermohonan::Pengajuan,
                TahapPermohonan::SuratBalasan,
                TahapPermohonan::Koordinasi,
            ], true);
    }

    /** Contoh: "Sapi Perah ×1 ekor". Muat relasi produk dengan with('produk'). */
    public function getRingkasanAttribute(): string
    {
        return sprintf('%s ×%d %s', $this->produk?->nama_produk ?? '-', $this->jumlah, $this->satuan);
    }
}
