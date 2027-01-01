<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CatatanKunjungan extends Model
{
    protected $table = 'catatan_kunjungan';

    protected $primaryKey = 'id_catatan';

    protected $fillable = ['id_rekam_medis', 'id_dokter', 'id_jadwal', 'tanggal_periksa', 'tekanan_darah', 'anamnesis', 'pemeriksaan_objektif', 'elemen_gigi', 'permukaan_gigi', 'diagnosa'];

    protected function casts(): array
    {
        return ['tanggal_periksa' => 'date', 'elemen_gigi' => 'array', 'permukaan_gigi' => 'array'];
    }

    public function rekamMedis(): BelongsTo
    {
        return $this->belongsTo(RekamMedis::class, 'id_rekam_medis');
    }

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class, 'id_dokter');
    }

    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(Penjadwalan::class, 'id_jadwal');
    }

    public function detailTindakan(): HasMany
    {
        return $this->hasMany(DetailTindakan::class, 'id_catatan')->orderBy('id_detail');
    }

    public function transaksi(): HasOne
    {
        return $this->hasOne(Transaksi::class, 'id_catatan');
    }

    public static function sisiGigi(int $nomor): array
    {
        return $nomor % 10 >= 4 ? ['atas', 'bawah', 'kiri', 'kanan', 'tengah'] : ['atas', 'bawah', 'kiri', 'kanan'];
    }

    public function getPermukaanTerpilihAttribute(): array
    {
        return $this->permukaan_gigi ?: collect($this->elemen_gigi ?? [])->mapWithKeys(fn ($g) => [(string) $g => self::sisiGigi((int) $g)])->all();
    }

    public function getTindakanGigiAttribute(): string
    {
        return $this->detailTindakan->pluck('nama_tindakan')->implode(', ');
    }

    public function totalHarga(): int
    {
        return (int) $this->detailTindakan()->sum('harga');
    }
}
