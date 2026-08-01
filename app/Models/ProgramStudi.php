<?php

namespace App\Models;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProgramStudi extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'program_studi';
    protected $primaryKey = 'id_program_studi';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $fillable = [
        'kode_program_studi',
        'nama_program_studi',
        'jenjang',
        'status'
    ];

    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function periode(): HasMany
    {
        return $this->hasMany(Periode::class, 'id_program_studi', 'id_program_studi');
    }

    public function mahasiswa(): HasMany
    {
        return $this->hasMany(Mahasiswa::class, 'id_program_studi', 'id_program_studi');
    }
}
