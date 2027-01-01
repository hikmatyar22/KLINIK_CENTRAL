<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tindakan extends Model
{
    protected $table = 'tindakan';

    protected $primaryKey = 'id_tindakan';

    protected $fillable = ['kategori', 'nama_tindakan', 'harga', 'harga_maks'];

    public function getHargaRupiahAttribute(): string
    {
        if ($this->harga === null) {
            return 'Belum ditentukan';
        }

        return 'Rp '.number_format((int) $this->harga, 0, ',', '.');
    }

    public function getRentangHargaRupiahAttribute(): string
    {
        if ($this->harga !== null && $this->harga_maks && $this->harga_maks > $this->harga) {
            return 'Rp '.number_format((int) $this->harga, 0, ',', '.').' – Rp '.number_format((int) $this->harga_maks, 0, ',', '.');
        }

        return $this->harga_rupiah;
    }
}
