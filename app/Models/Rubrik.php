<?php

namespace App\Models;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rubrik extends Model
{
    use HasFactory;

    protected $table = 'rubrik';
    protected $primaryKey = 'id_rubrik';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_nilai',
        'id_detail_kompetensi',
        'skor',
        'nilai_kompetensi',
    ];

    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function nilai(): BelongsTo
    {
        return $this->belongsTo(Nilai::class, 'id_nilai', 'id_nilai');
    }

    public function detailKompetensi(): BelongsTo
    {
        return $this->belongsTo(DetailKompetensi::class, 'id_detail_kompetensi', 'id_detail_kompetensi');
    }
}
