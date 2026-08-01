<?php

namespace App\Models;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Nilai extends Model
{
    use HasFactory;

    protected $table = 'nilai';
    protected $primaryKey = 'id_nilai';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_presensi',
        'actual_mark',
        'global_rating',
        'catatan',
        'locked_at',
        'locked_by',
        'unlocked_until',
        'unlocked_by',
    ];

    protected $casts = [
        'locked_at' => 'datetime',
        'unlocked_until' => 'datetime',
    ];

    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function presensi(): BelongsTo
    {
        return $this->belongsTo(Presensi::class, 'id_presensi', 'id_presensi');
    }

    public function rubrik(): HasMany
    {
        return $this->hasMany(Rubrik::class, 'id_nilai', 'id_nilai');
    }

    public function history(): HasMany
    {
        return $this->hasMany(NilaiHistory::class, 'id_nilai', 'id_nilai')->orderByDesc('archived_at');
    }

    public function lockedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'locked_by', 'id');
    }

    public function unlockedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'unlocked_by', 'id');
    }

    public function isLocked(): bool
    {
        if (!$this->locked_at) {
            return false;
        }

        if ($this->unlocked_until && now()->lt($this->unlocked_until)) {
            return false;
        }

        return true;
    }
}
