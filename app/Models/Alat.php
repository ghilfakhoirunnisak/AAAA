<?php

namespace App\Models;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Alat extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'alat';
    protected $primaryKey = 'id_alat';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'kode_alat',
        'nama_alat',
        'jenis_alat',
        'satuan',
        'deskripsi',
    ];

    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function detailAlat(): HasMany
    {
        return $this->hasMany(DetailAlat::class, 'id_alat', 'id_alat');
    }

    public function soal(): BelongsToMany
    {
        return $this->belongsToMany(Soal::class, 'detail_alat', 'id_alat', 'id_soal', 'id_alat', 'id_soal')
            ->withPivot('jumlah')
            ->withTimestamps();
    }
}
