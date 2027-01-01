<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Penjadwalan extends Model
{
    protected $table = 'penjadwalan';

    protected $primaryKey = 'id_jadwal';

    protected $fillable = ['id_pasien', 'id_admin', 'id_dokter', 'tanggal_kunjungan', 'jam_kunjungan', 'keluhan_awal', 'prioritas', 'jenis_tindakan', 'status_antrian'];

    protected function casts(): array
    {
        return ['tanggal_kunjungan' => 'date'];
    }

    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class, 'id_pasien');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'id_admin');
    }

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class, 'id_dokter');
    }

    public function catatan(): HasOne
    {
        return $this->hasOne(CatatanKunjungan::class, 'id_jadwal');
    }

    public function getKodeJadwalAttribute(): string
    {
        return 'JAD-'.str_pad($this->id_jadwal, 4, '0', STR_PAD_LEFT);
    }

    public static function bentrok(int $idDokter, string $tanggal, string $jam, ?int $exceptId = null): bool
    {
        return static::where('id_dokter', $idDokter)->whereDate('tanggal_kunjungan', $tanggal)
            ->where('jam_kunjungan', strlen($jam) === 5 ? $jam.':00' : $jam)
            ->when($exceptId, fn ($q) => $q->where('id_jadwal', '!=', $exceptId))
            ->exists();
    }
}
