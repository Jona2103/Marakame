<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    protected $table = 'areas';
    
    protected $fillable = [
        'nombre',
        'id_jefe',
    ];

    public function personal()
    {
        return $this->hasMany(Personal::class, 'id_area');
    }
}
