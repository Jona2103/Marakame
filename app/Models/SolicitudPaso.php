<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SolicitudPaso extends Model
{
    protected $table = 'solicitudes_paso';

    protected $fillable = [
        'solicitante_id',
        'tipo_material',
        'area_origen',
        'area_destino',
        'descripcion',
        'justificacion',
        'estatus',
        'firmado_por',
        'firmado_at',
        'autorizado_por',
        'autorizado_at',
        'motivo_rechazo',
        'notificado',
    ];

    protected $casts = [
        'firmado_at'   => 'datetime',
        'autorizado_at'=> 'datetime',
        'notificado'   => 'boolean',
    ];

    public static array $estatusLabels = [
        'pendiente'           => 'Pendiente',
        'firmado_materiales'  => 'Firmado por Materiales',
        'autorizado'          => 'Autorizado',
        'rechazado'           => 'Rechazado',
    ];

    public static array $tiposMaterial = [
        'medicamento_controlado' => 'Medicamento controlado',
        'material_medico'        => 'Material médico',
        'insumo_limpieza'        => 'Insumo de limpieza',
        'alimentos'              => 'Alimentos',
        'papeleria'              => 'Papelería',
        'otro'                   => 'Otro',
    ];

    public function solicitante()
    {
        return $this->belongsTo(User::class, 'solicitante_id', 'id_usuario');
    }

    public function firmante()
    {
        return $this->belongsTo(User::class, 'firmado_por', 'id_usuario');
    }

    public function autorizante()
    {
        return $this->belongsTo(User::class, 'autorizado_por', 'id_usuario');
    }
}
