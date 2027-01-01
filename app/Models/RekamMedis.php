<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RekamMedis extends Model
{
    protected $table = 'rekam_medis';

    protected $primaryKey = 'id_rekam_medis';

    protected $fillable = ['id_pasien', 'tekanan_darah', 'penyakit_jantung', 'diabetes', 'hepatitis', 'penyakit_lainnya', 'alergi'];

    protected function casts(): array
    {
        return ['penyakit_jantung' => 'boolean', 'diabetes' => 'boolean', 'hepatitis' => 'boolean'];
    }

    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class, 'id_pasien');
    }

    public function catatanKunjungan(): HasMany
    {
        return $this->hasMany(CatatanKunjungan::class, 'id_rekam_medis');
    }

    public function getRiwayatPenyakitAttribute(): string
    {
        $list = array_keys(array_filter(['Penyakit jantung' => $this->penyakit_jantung, 'Diabetes' => $this->diabetes, 'Hepatitis' => $this->hepatitis]));
        if ($this->penyakit_lainnya) {
            $list[] = $this->penyakit_lainnya;
        }

        return $list ? implode(', ', $list) : '-';
    }
}
