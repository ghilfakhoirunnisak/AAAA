<?php

namespace App\Models;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Syarat extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'syarat';
    protected $primaryKey = 'id_syarat';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $fillable = [
        'nama_syarat',
        'deskripsi',
        'status',
    ];

    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function detailSyarat(): HasMany
    {
        return $this->hasMany(DetailSyarat::class, 'id_syarat', 'id_syarat');
    }

    public function periode(): BelongsToMany
    {
        return $this->belongsToMany(Periode::class, 'detail_syarat', 'id_syarat', 'id_periode', 'id_syarat', 'id_periode')
            ->withTimestamps();
    }
}
