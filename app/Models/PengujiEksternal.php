<?php

namespace App\Models;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PengujiEksternal extends Authenticatable
{
    use HasFactory, SoftDeletes, HasRoles;

    protected $table = 'penguji_eksternal';
    protected $primaryKey = 'id_penguji_eksternal';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $guard_name = 'web';

    protected $fillable = [
        'nama_penguji_eksternal',
        'no_hp',
        'foto',
        'email',
        'password',
        'instansi',
    ];

    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function jadwal(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'id_penguji_eksternal', 'id_penguji_eksternal');
    }

}
