<?php

namespace App\Models;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class KategoriTema extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'kategori_tema';
    protected $primaryKey = 'id_kategori_tema';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'nama_kategori_tema',
        'deskripsi',
        'status',
    ];

    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function soal(): HasMany
    {
        return $this->hasMany(Soal::class, 'id_kategori_tema', 'id_kategori_tema');
    }
}
