<?php

namespace App\Models;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NilaiHistory extends Model
{
    protected $table = 'nilai_history';
    protected $primaryKey = 'id_nilai_history';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_nilai',
        'actual_mark',
        'global_rating',
        'catatan',
        'rubrik_snapshot',
        'changed_by',
        'archived_at',
    ];

    protected $casts = [
        'rubrik_snapshot' => 'array',
        'archived_at' => 'datetime',
    ];

    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function nilai(): BelongsTo
    {
        return $this->belongsTo(Nilai::class, 'id_nilai', 'id_nilai');
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by', 'id');
    }
}
