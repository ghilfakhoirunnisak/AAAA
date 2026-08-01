<?php

namespace App\Models;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kompetensi extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'kompetensi';
    protected $primaryKey = 'id_kompetensi';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'nama_kompetensi',
        'deskripsi',
        'status',
    ];

    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function detailKompetensi(): HasMany
    {
        return $this->hasMany(DetailKompetensi::class, 'id_kompetensi', 'id_kompetensi');
    }

    public function soal(): BelongsToMany
    {
        return $this->belongsToMany(Soal::class, 'detail_kompetensi', 'id_kompetensi', 'id_soal', 'id_kompetensi', 'id_soal')
            ->withPivot('bobot', 'skor_0', 'skor_1', 'skor_2', 'skor_3')
            ->withTimestamps();
    }
}
