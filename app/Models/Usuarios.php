<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Usuario extends Model
{
    protected $table = 'usuarios';

    protected $primaryKey = 'id_usuario';

    public $incrementing = false; // IMPORTANTE para UUID
    protected $keyType = 'string'; // IMPORTANTE

    protected $fillable = [
        'correo',
        'password'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->id_usuario = (string) Str::uuid();
        });
    }
}