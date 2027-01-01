<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailTindakan extends Model
{
    protected $table = 'detail_tindakan';

    protected $primaryKey = 'id_detail';

    protected $fillable = ['id_catatan', 'id_tindakan', 'nama_tindakan', 'deskripsi', 'harga'];

    public function catatan(): BelongsTo
    {
        return $this->belongsTo(CatatanKunjungan::class, 'id_catatan');
    }

    public function tindakan(): BelongsTo
    {
        return $this->belongsTo(Tindakan::class, 'id_tindakan');
    }

    public function isCustom(): bool
    {
        return $this->id_tindakan === null;
    }

    public function isHargaTetap(): bool
    {
        return $this->tindakan?->harga !== null && $this->tindakan?->harga_maks === null;
    }

    public function getHargaRupiahAttribute(): string
    {
        return $this->harga === null ? 'Belum diisi admin' : 'Rp '.number_format($this->harga, 0, ',', '.');
    }
}
