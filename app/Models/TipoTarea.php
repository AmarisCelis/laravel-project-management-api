<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoTarea extends Model
{
    protected $table = 'tipo_tarea';
    protected $primaryKey = 'id_tipo_tarea';
    public $timestamps = false;

    protected $fillable = [
        'nombre_tipo_tarea'
    ];
}
