<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Soal extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'soal';
    protected $primaryKey = 'id_soal';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_periode',
        'id_kategori_tema',
        'judul_tema',
        'waktu_tema',
        'tujuan_tema',
        'skenario_klinik',
        'tugas',
        'instruksi_penguji',
        'instruksi_klien_standar',
        'setting_station',
        'gambar_setting_station',
        'status_laboran',
        'tugas_laboran',
        'penulis',
        'referensi',
    ];

    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function periode(): BelongsTo
    {
        return $this->belongsTo(Periode::class, 'id_periode', 'id_periode');
    }

    public function kategoriTema(): BelongsTo
    {
        return $this->belongsTo(KategoriTema::class, 'id_kategori_tema', 'id_kategori_tema');
    }

    public function detailKompetensi(): HasMany
    {
        return $this->hasMany(DetailKompetensi::class, 'id_soal', 'id_soal');
    }

    public function kompetensi(): BelongsToMany
    {
        return $this->belongsToMany(Kompetensi::class, 'detail_kompetensi', 'id_soal', 'id_kompetensi', 'id_soal', 'id_kompetensi')
            ->withPivot('bobot', 'skor_0', 'skor_1', 'skor_2', 'skor_3')
            ->withTimestamps();
    }

    public function detailAlat(): HasMany
    {
        return $this->hasMany(DetailAlat::class, 'id_soal', 'id_soal');
    }

    public function alat(): BelongsToMany
    {
        return $this->belongsToMany(Alat::class, 'detail_alat', 'id_soal', 'id_alat', 'id_soal', 'id_alat')
            ->withPivot('jumlah')
            ->withTimestamps();
    }

    public function jadwal(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'id_soal', 'id_soal');
    }
}
