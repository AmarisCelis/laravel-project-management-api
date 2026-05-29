<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $table = 'usuarios';
    protected $primaryKey = 'id_usuario';
    public $timestamps = false;
    protected $guarded = [];
    protected $hidden = ['password'];

    public function equipos()
    {
        return $this->belongsToMany(Equipo::class, 'equipos_has_usuarios', 'Usuarios_id_usuario', 'Equipos_id_equipo')
                    ->using(EquipoUsuario::class)
                    ->withPivot('Roles_id_rol');
    }
}
