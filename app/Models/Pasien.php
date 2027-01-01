<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pasien extends Model
{
    protected $table = 'pasien';

    protected $primaryKey = 'id_pasien';

    protected $fillable = ['nama_pasien', 'no_handphone', 'tanggal_lahir', 'jenis_kelamin', 'pekerjaan', 'usia', 'alamat', 'status'];

    protected function casts(): array
    {
        return ['tanggal_lahir' => 'date'];
    }

    protected static function booted(): void
    {
        static::saving(function (self $p): void {
            if ($p->tanggal_lahir !== null) {
                $p->usia = $p->tanggal_lahir->age;
            }
        });
    }

    public function getUsiaAttribute(): int
    {
        if ($this->tanggal_lahir !== null) {
            return $this->tanggal_lahir->age;
        }

        return (int) ($this->attributes['usia'] ?? 0);
    }

    public function rekamMedis(): HasOne
    {
        return $this->hasOne(RekamMedis::class, 'id_pasien');
    }

    public function penjadwalan(): HasMany
    {
        return $this->hasMany(Penjadwalan::class, 'id_pasien');
    }

    public function jadwalAktif(): HasOne
    {
        return $this->hasOne(Penjadwalan::class, 'id_pasien')->where('status_antrian', '!=', 'selesai');
    }

    public function catatanKunjungan(): HasManyThrough
    {
        return $this->hasManyThrough(CatatanKunjungan::class, RekamMedis::class, 'id_pasien', 'id_rekam_medis', 'id_pasien', 'id_rekam_medis');
    }

    public function getKodePasienAttribute(): string
    {
        return 'CD-'.($this->created_at?->year ?? date('Y')).'-'.str_pad($this->id_pasien, 3, '0', STR_PAD_LEFT);
    }
}
