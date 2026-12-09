<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

// Modul 1
class PesanChat extends Model
{
    protected $table = 'pesan_chat';
    protected $primaryKey = 'id_pesan';
    public $timestamps = false;

    protected $fillable = ['id_percakapan', 'id_pengirim', 'isi', 'dibaca'];

    protected function casts(): array
    {
        return ['waktu' => 'datetime', 'dibaca' => 'boolean'];
    }

    public function percakapan(): BelongsTo
    {
        return $this->belongsTo(Percakapan::class, 'id_percakapan', 'id_percakapan');
    }

    public function pengirim(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengirim', 'id_pengguna');
    }
}
