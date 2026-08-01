<?php

namespace App\Models;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Periode extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'periode';
    protected $primaryKey = 'id_periode';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $fillable = [
        'id_program_studi',
        'nama_periode',
        'tahun_akademik',
        'semester',
        'tanggal_mulai',
        'tanggal_selesai',
        'file_tata_tertib',
    ];

    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function programStudi(): BelongsTo
    {
        return $this->belongsTo(ProgramStudi::class, 'id_program_studi', 'id_program_studi');
    }

    public function detailSyarat(): HasMany
    {
        return $this->hasMany(DetailSyarat::class, 'id_periode', 'id_periode');
    }

    public function syarat(): BelongsToMany
    {
        return $this->belongsToMany(Syarat::class, 'detail_syarat', 'id_periode', 'id_syarat', 'id_periode', 'id_syarat')
            ->withTimestamps();
    }

    public function soal(): HasMany
    {
        return $this->hasMany(Soal::class, 'id_periode', 'id_periode');
    }

    public function pendaftaran(): HasMany
    {
        return $this->hasMany(Pendaftaran::class, 'id_periode', 'id_periode');
    }

    public function jadwal(): HasManyThrough
    {
        return $this->hasManyThrough(Jadwal::class, Pendaftaran::class, 'id_periode', 'id_pendaftaran', 'id_periode', 'id_pendaftaran');
    }
}
