<?php

namespace App\Models;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BerkasPendaftaran extends Model
{
    use HasFactory;

    protected $table = 'berkas_pendaftaran';
    protected $primaryKey = 'id_berkas_pendaftaran';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_pendaftaran',
        'id_syarat',
        'file',
    ];

    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class, 'id_pendaftaran', 'id_pendaftaran');
    }

    public function syarat(): BelongsTo
    {
        return $this->belongsTo(Syarat::class, 'id_syarat', 'id_syarat');
    }
}
