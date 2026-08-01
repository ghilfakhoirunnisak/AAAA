<?php

namespace App\Models;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Illuminate\Database\Eloquent\Relations\HasMany;

class Sesi extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'sesi';
    protected $primaryKey = 'id_sesi';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'nama_sesi',
        'waktu_mulai',
        'waktu_selesai',
        'status',
    ];

    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function jadwal(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'id_sesi', 'id_sesi');
    }
}
