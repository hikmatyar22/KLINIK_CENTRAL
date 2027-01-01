<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaksi extends Model
{
    protected $table = 'transaksi';

    protected $primaryKey = 'id_transaksi';

    protected $fillable = ['id_catatan', 'id_admin', 'total_harga', 'metode_pembayaran', 'tanggal_pembayaran', 'status_pembayaran'];

    protected function casts(): array
    {
        return ['tanggal_pembayaran' => 'date:Y-m-d'];
    }

    public function catatan(): BelongsTo
    {
        return $this->belongsTo(CatatanKunjungan::class, 'id_catatan');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'id_admin');
    }

    public function getKodeAttribute(): string
    {
        return 'TX-'.str_pad($this->id_transaksi, 4, '0', STR_PAD_LEFT);
    }

    public function getTotalRupiahAttribute(): string
    {
        return 'Rp '.number_format($this->total_harga, 0, ',', '.');
    }
}
