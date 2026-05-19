<?php

namespace App\Models;

use App\Helpers\PermissionHelper;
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
        'rol_clave',
        'telefono',
        'sueldo',
        'fecha_ingreso',
        'rfc',
        'reg_pat_imss',
        'cedula_profesional',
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

    public function rol(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'rol_clave', 'clave');
    }

    public static function jefeMedicoActivo(): ?self
    {
        return self::where('rol_clave', 'jefe_medico')
            ->where('activo', true)
            ->first();
    }

    public static function jefeClinicoActivo(): ?self
    {
        return self::where('rol_clave', 'jefe_clinico')
            ->where('activo', true)
            ->first();
    }

    public static function jefaAdmisionesActiva(): ?self
    {
        return self::where('rol_clave', 'jefa_admisiones')
            ->where('activo', true)
            ->first();
    }

    public static function jefaAdministracionActiva(): ?self
    {
        return self::where('rol_clave', 'jefa_administracion')
            ->where('activo', true)
            ->first();
    }

    public function getRolConfigAttribute(): array
    {
        if (! $this->rol_clave) {
            return [];
        }

        return config("roles.roles.{$this->rol_clave}", []);
    }
}
