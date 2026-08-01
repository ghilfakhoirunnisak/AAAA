<?php

namespace App\Models;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pendaftaran extends Model
{
    use HasFactory;

    protected $table = 'pendaftaran';
    protected $primaryKey = 'id_pendaftaran';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_periode',
        'id_mahasiswa',
        'setuju_tata_tertib',
        'status_pendaftaran',
        'catatan_verifikasi',
        'verified_by',
        'verified_at',
    ];

    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function periode(): BelongsTo
    {
        return $this->belongsTo(Periode::class, 'id_periode', 'id_periode');
    }

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class, 'id_mahasiswa', 'id_mahasiswa');
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by', 'id');
    }

    public function berkasPendaftaran(): HasMany
    {
        return $this->hasMany(BerkasPendaftaran::class, 'id_pendaftaran', 'id_pendaftaran');
    }

    public function jadwal(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'id_pendaftaran', 'id_pendaftaran');
    }
}
