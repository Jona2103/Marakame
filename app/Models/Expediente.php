<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Expediente extends Model
{
    protected $table      = 'EXPEDIENTE';
    protected $primaryKey = 'UUID';
    public $incrementing  = false;
    protected $keyType    = 'string';
    public $timestamps    = false;

    protected $fillable = [
        'UUID', 'ID_PACIENTE_FK', 'STATUS', 'STATUS_ATENCION',
        'ORIGEN', 'TIEMPO_ESPERA_MIN',
    ];

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function ($m) {
            if (empty($m->UUID)) {
                $m->UUID = (string) Str::uuid();
            }
        });
    }

    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class, 'ID_PACIENTE_FK', 'id_paciente');
    }

    public function sesiones(): HasMany
    {
        return $this->hasMany(SesionClinica::class, 'ID_EXPEDIENTE', 'UUID');
    }
}
