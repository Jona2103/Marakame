<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Usuario extends Model
{
    protected $table = 'usuarios';

    protected $primaryKey = 'id_usuario';

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'correo',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id_usuario)) {
                $model->id_usuario = (string) Str::uuid();
            }
        });
    }

    public function personal(): HasOne
    {
        return $this->hasOne(Personal::class, 'id_usuario', 'id_usuario');
    }
}