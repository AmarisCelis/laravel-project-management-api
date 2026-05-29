<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class EquipoUsuario extends Pivot
{
    protected $table = 'equipos_has_usuarios';
    
    // Agregamos este campo extra al JSON del pivot automáticamente
    protected $appends = ['nombre_rol_asignado'];

    // Relación: Este registro pivote pertenece a un Rol
    public function rol()
    {
        return $this->belongsTo(Rol::class, 'Roles_id_rol', 'id_rol');
    }

    // Accesor: Trae el nombre del rol usando la relación
    public function getNombreRolAsignadoAttribute()
    {
        return $this->rol ? $this->rol->nombre_rol : 'Sin rol';
    }
}
