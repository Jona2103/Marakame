<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class SesionClinica extends Model
{
    protected $table      = 'SESION';
    protected $primaryKey = 'UUID';
    public $incrementing  = false;
    protected $keyType    = 'string';
    public $timestamps    = false;

    protected $fillable = [
        'UUID', 'ID_EXPEDIENTE', 'ID_PERSONAL', 'FECHA',
        'TIPO_SESION', 'DESCRIPCION', 'OBSERVACIONES', 'DURACION_MINUTOS',
    ];

    protected $casts = [
        'FECHA' => 'datetime',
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

    public function expediente(): BelongsTo
    {
        return $this->belongsTo(Expediente::class, 'ID_EXPEDIENTE', 'UUID');
    }

    public function personal(): BelongsTo
    {
        return $this->belongsTo(Personal::class, 'ID_PERSONAL', 'id');
    }
}
