<?php

namespace App\Models;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailSyarat extends Model
{
    protected $table = 'detail_syarat';
    protected $primaryKey = 'id_detail_syarat';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $fillable = [
        'id_periode',
        'id_syarat',
    ];

    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function periode(): BelongsTo
    {
        return $this->belongsTo(Periode::class, 'id_periode', 'id_periode');
    }

    public function syarat(): BelongsTo
    {
        return $this->belongsTo(Syarat::class, 'id_syarat', 'id_syarat');
    }
}
