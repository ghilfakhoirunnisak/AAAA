<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailAlat extends Model
{
    protected $table = 'detail_alat';
    protected $primaryKey = 'id_detail_alat';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_soal',
        'id_alat',
        'jumlah',
    ];

    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function soal(): BelongsTo
    {
        return $this->belongsTo(Soal::class, 'id_soal', 'id_soal');
    }

    public function alat(): BelongsTo
    {
        return $this->belongsTo(Alat::class, 'id_alat', 'id_alat');
    }
}
