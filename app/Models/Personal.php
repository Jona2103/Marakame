<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Personal extends Model
{
    protected $table = 'personal';

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_usuario',
        'nombre',
        'apellido',
        'id_area',
        'puesto',
        'telefono',
        'sueldo',
        'fecha_ingreso',
        'rfc',
        'reg_pat_imss',
        'activo',
    ];

    protected $casts = [
        'fecha_ingreso' => 'date',
        'sueldo'        => 'decimal:2',
        'activo'        => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = (string) Str::uuid();
            }
        });
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_usuario');
    }

    public function areaRelation(): BelongsTo
    {
        return $this->belongsTo(Area::class, 'id_area');
    }
}
