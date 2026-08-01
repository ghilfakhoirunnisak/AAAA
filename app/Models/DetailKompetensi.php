<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DetailKompetensi extends Model
{
    protected $table = 'detail_kompetensi';
    protected $primaryKey = 'id_detail_kompetensi';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_soal',
        'id_kompetensi',
        'bobot',
        'skor_0',
        'skor_1',
        'skor_2',
        'skor_3',
    ];

    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function soal(): BelongsTo
    {
        return $this->belongsTo(Soal::class, 'id_soal', 'id_soal');
    }

    public function kompetensi(): BelongsTo
    {
        return $this->belongsTo(Kompetensi::class, 'id_kompetensi', 'id_kompetensi');
    }

    public function rubrik(): HasMany
    {
        return $this->hasMany(Rubrik::class, 'id_detail_kompetensi', 'id_detail_kompetensi');
    }
}
